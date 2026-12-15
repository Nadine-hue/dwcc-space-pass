<?php

namespace App\Services;

use App\Models\AuditEvent;
use App\Models\Category;
use App\Models\Collection;
use App\Models\EquipmentIncident;
use App\Models\EquipmentMovement;
use App\Models\EquipmentPropertyCode;
use App\Models\EquipmentSetComponent;
use App\Models\EquipmentSetInstance;
use App\Models\EquipmentSerialNumber;
use App\Models\Office;
use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\ResourceSerial;
use App\Models\ResourceUnavailability;
use App\Models\User;
use App\Policies\ResourcePolicy;
use App\Support\EquipmentSetMovementLedger;
use App\Support\RequestStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResourceManagementService
{
    public function __construct(
        private readonly ResourcePolicy $policy,
        private readonly EquipmentPropertyCodeService $propertyCodes,
    ) {}

    public function create(User $actor, array $data): Resource
    {
        return DB::transaction(function () use ($actor, $data) {
            $office = $this->officeFor($actor, $data['kind']);
            $office = Office::query()->whereKey($office->id)->lockForUpdate()->firstOrFail();
            abort_unless($office->active && (int) $office->manager_role_id === (int) $actor->role_id && (int) $office->id === (int) $actor->office_id, 403);
            if (($data['kind'] ?? null) === 'Equipment' && ($data['borrow_mode'] ?? null) === 'separate') {
                $data['facility_resource_id'] = null;
            }
            if (($data['kind'] ?? null) === 'Equipment' && ($data['borrow_mode'] ?? null) === 'facility_only' && empty($data['facility_resource_id'])) {
                $this->businessRule('facility_resource_id', 'Facility-only equipment must be assigned to a facility.');
            }
            if (($data['kind'] ?? null) === 'Equipment'
                && ($data['recording_method'] ?? null) === 'per_item'
                && ! $data['is_set']
                && blank($data['serial_number'] ?? null)
                && blank($data['code'] ?? null)) {
                $this->businessRule('serial_number', 'Enter at least one identifier: Manufacturer Serial Number or Property Identification Code.');
            }
            if (($data['kind'] ?? null) === 'Equipment' && ! empty($data['code'])) {
                $normalizedCode = mb_strtolower(trim((string) $data['code']));
                $resourceCodeExists = Resource::query()
                    ->whereRaw('LOWER(TRIM(code)) = ?', [$normalizedCode])
                    ->lockForUpdate()
                    ->exists();
                $centralCodeExists = EquipmentPropertyCode::query()
                    ->where('normalized_code', $normalizedCode)
                    ->lockForUpdate()
                    ->exists();
                if ($resourceCodeExists || $centralCodeExists) {
                    $this->businessRule('code', 'This property identification code is already assigned to another system record.');
                }
            }
            $resource = new Resource($this->resourceData($data, $data['kind']));
            $resource->office_id = $office->id;
            $resource->active = true;
            $this->validateBalances($resource);
            $resource->save();
            if (($data['kind'] ?? null) === 'Equipment') {
                $this->storeEquipmentDetails($resource, $data);
                $this->validateBalances($resource);
            }
            $this->audit($actor, $resource, 'resource.created', ['kind' => $resource->kind]);

            return $resource;
        });
    }

    public function update(User $actor, Resource $resource, array $data): Resource
    {
        abort_unless($this->policy->owns($actor, $resource), 403);

        return DB::transaction(function () use ($actor, $resource, $data) {
            $locked = Resource::query()->whereKey($resource->id)->lockForUpdate()->firstOrFail();
            if ($locked->kind === 'Equipment' && ($data['borrow_mode'] ?? null) === 'separate') {
                $data['facility_resource_id'] = $locked->facility_resource_id;
            }
            if ($locked->kind === 'Equipment' && ! array_key_exists('unavailable_quantity', $data)) {
                $data['unavailable_quantity'] = $locked->unavailable_quantity;
            }
            if ($locked->kind === 'Equipment' && ($data['borrow_mode'] ?? null) === 'facility_only' && empty($data['facility_resource_id'])) {
                $this->businessRule('facility_resource_id', 'Facility-only equipment must be assigned to a facility.');
            }
            if ($locked->kind === 'Equipment'
                && ($data['recording_method'] ?? null) === 'per_item'
                && ! ($data['is_set'] ?? false)
                && blank($data['serial_number'] ?? null)
                && blank($data['code'] ?? null)) {
                $this->businessRule('serial_number', 'Enter at least one identifier: Manufacturer Serial Number or Property Identification Code.');
            }
            $locked->fill($this->resourceData($data, $locked->kind));
            $this->validateBalances($locked);
            $locked->save();
            if ($locked->kind === 'Equipment') {
                $this->storeEquipmentDetails($locked, $data);
                $this->validateBalances($locked);
            }
            $this->audit($actor, $locked, 'resource.updated', ['kind' => $locked->kind]);

            return $locked;
        });
    }

    public function toggle(User $actor, Resource $resource, array $data = []): Resource
    {
        abort_unless($this->policy->owns($actor, $resource), 403);

        return DB::transaction(function () use ($actor, $resource, $data) {
            $locked = Resource::query()->whereKey($resource->id)->lockForUpdate()->firstOrFail();
            if ($locked->kind === 'Equipment') {
                $reasons = $locked->active
                    ? ['Beyond repair', 'Obsolete equipment', 'Permanent loss', 'Disposal', 'Transfer of ownership', 'No longer offered for borrowing', 'Incorrect inventory entry', 'Permanent retirement', 'Other']
                    : ['Equipment repaired or restored', 'Equipment returned to borrowing inventory', 'Previous deactivation corrected', 'Equipment approved for reuse', 'Other'];
                if (! in_array($data['reason'] ?? null, $reasons, true)) {
                    $this->businessRule('reason', 'Select a valid status-change reason.');
                }
                if (mb_strlen(trim((string) ($data['remarks'] ?? ''))) < 8) {
                    $this->businessRule('remarks', 'Explanatory remarks must contain at least eight characters.');
                }
            }
            if ($locked->active) {
                if ($locked->kind === 'Equipment') {
                    $blockers = $this->equipmentDeactivationBlockers($locked);
                    if ($blockers !== []) {
                        $this->businessRule('active', implode(' ', $blockers));
                    }
                } else {
                    $inventory = $this->inventoryFor($locked);
                    if ($inventory['borrowed'] > 0 || $inventory['reserved'] > 0
                        || $this->hasBlockingRequest($locked)
                        || $this->hasUnresolvedAccountability($locked)) {
                        $this->businessRule('active', 'This resource cannot be deactivated while it has outstanding or blocking requests.');
                    }
                }
            } else {
                $this->validateBalances($locked);
            }
            $previous = (bool) $locked->active;
            $locked->active = ! $locked->active;
            $locked->save();
            $this->audit($actor, $locked, $locked->active ? 'resource.activated' : 'resource.deactivated', ['resource_reference' => $locked->code, 'previous_status' => $previous ? 'Active' : 'Inactive', 'new_status' => $locked->active ? 'Active' : 'Inactive', 'reason' => $data['reason'] ?? null, 'remarks' => $data['remarks'] ?? null]);

            return $locked;
        });
    }

    public function updateIndividualSet(User $actor, Resource $resource, EquipmentSetInstance $instance, array $data): EquipmentSetInstance
    {
        abort_unless($this->policy->owns($actor, $resource) && $resource->is_set && (int) $instance->resource_id === (int) $resource->id, 403);

        return DB::transaction(function () use ($actor, $resource, $instance, $data) {
            $lockedResource = Resource::query()->whereKey($resource->id)->lockForUpdate()->firstOrFail();
            $locked = EquipmentSetInstance::query()->with('propertyCode')->whereKey($instance->id)->where('resource_id', $lockedResource->id)->lockForUpdate()->firstOrFail();
            $identifier = trim((string) ($data['internal_identifier'] ?? ''));
            if ($identifier !== '') $this->assertAvailableInternalIdentifier($identifier, $locked->id);
            $specifications = $locked->technical_specifications ?? [];
            if ($identifier === '') unset($specifications['internal_identifier']);
            else $specifications['internal_identifier'] = $identifier;
            $propertyCode = trim((string) ($data['property_code'] ?? '')) ?: ($locked->propertyCode?->code ?? '');
            $serial = trim((string) ($data['serial_number'] ?? '')) ?: (string) $locked->serial_number;
            if ($this->setHasOutstandingCustody($lockedResource, $locked->id)
                && ($serial !== (string) $locked->serial_number
                    || $propertyCode !== (string) ($locked->propertyCode?->code ?? '')
                    || $data['condition'] !== $locked->condition)) {
                $this->businessRule('set', 'Physical identity and condition cannot be changed while the set is in borrower custody.');
            }
            $beforeIdentity = ['property_code' => $locked->propertyCode?->code, 'serial_number' => $locked->serial_number];
            $locked->update([
                'set_name' => trim($data['set_name']),
                'serial_number' => $serial !== '' ? $serial : null,
                'normalized_serial' => $serial !== '' ? mb_strtolower($serial) : null,
                'manufacturer_name' => $data['manufacturer_name'] ?? null,
                'brand' => $data['brand'] ?? $locked->brand,
                'model' => $data['model'] ?? null,
                'date_purchased' => $data['date_purchased'] ?? null,
                'date_deployed' => $data['date_deployed'] ?? null,
                'condition' => $data['condition'],
                'technical_specifications' => $specifications === [] ? null : $specifications,
            ]);
            if ($propertyCode !== '') $this->propertyCodes->reserveSetInstanceCode($locked, $propertyCode);
            if ($serial !== '') $this->propertyCodes->reserveSetInstanceSerial($locked, $serial, $data['manufacturer_name'] ?? $locked->manufacturer_name ?? '');
            $this->syncSetAvailability($lockedResource);
            $this->validateBalances($lockedResource);
            $this->audit($actor, $locked, 'equipment_set.updated', ['set_name' => $locked->set_name, 'condition' => $locked->condition, 'before_identity' => $beforeIdentity, 'after_identity' => ['property_code' => $propertyCode ?: null, 'serial_number' => $serial ?: null]]);

            return $locked->fresh(['propertyCode', 'components.propertyCode']);
        }, 3);
    }

    public function toggleIndividualSet(User $actor, Resource $resource, EquipmentSetInstance $instance, bool $active, string $reason): EquipmentSetInstance
    {
        abort_unless($this->policy->owns($actor, $resource) && $resource->is_set && (int) $instance->resource_id === (int) $resource->id, 403);

        return DB::transaction(function () use ($actor, $resource, $instance, $active, $reason) {
            $lockedResource = Resource::query()->whereKey($resource->id)->lockForUpdate()->firstOrFail();
            $locked = EquipmentSetInstance::query()->whereKey($instance->id)->where('resource_id', $lockedResource->id)->lockForUpdate()->firstOrFail();
            if (! $active && $this->setHasOutstandingCustody($lockedResource, $locked->id)) {
                $this->businessRule('set', 'This set cannot be deactivated while its identity is still in borrower custody.');
            }
            $locked->active = $active;
            $locked->save();
            $this->syncSetAvailability($lockedResource);
            $this->validateBalances($lockedResource);
            $this->audit($actor, $locked, $active ? 'equipment_set.reactivated' : 'equipment_set.deactivated', ['set_name' => $locked->set_name, 'reason' => trim($reason)]);

            return $locked->fresh(['propertyCode', 'components.propertyCode']);
        }, 3);
    }

    public function setTemporaryAvailability(User $actor, Resource $resource, EquipmentSetInstance $instance, ?string $reason): EquipmentSetInstance
    {
        abort_unless($this->policy->owns($actor, $resource) && $resource->is_set && (int) $instance->resource_id === (int) $resource->id, 403);
        $reason = $reason === null ? null : trim($reason);
        if ($reason !== null && $reason === '') {
            $this->businessRule('reason', 'Enter a reason for temporary unavailability.');
        }

        return DB::transaction(function () use ($actor, $resource, $instance, $reason) {
            $lockedResource = Resource::query()->whereKey($resource->id)->lockForUpdate()->firstOrFail();
            $locked = EquipmentSetInstance::query()->whereKey($instance->id)->where('resource_id', $lockedResource->id)->lockForUpdate()->firstOrFail();
            $previous = ['reason' => $locked->temporary_unavailability_reason, 'temporarily_unavailable_at' => $locked->temporarily_unavailable_at?->toIso8601String()];
            if ($reason !== null) {
                if ($locked->temporary_unavailability_reason !== null) {
                    $this->businessRule('set', 'This set is already temporarily unavailable.');
                }
                if ($this->setHasOutstandingCustody($lockedResource, $locked->id)) {
                    $this->businessRule('set', 'A set in borrower custody cannot be marked temporarily unavailable.');
                }
                $locked->temporary_unavailability_reason = $reason;
                $locked->temporarily_unavailable_at = now();
            } else {
                if ($locked->temporary_unavailability_reason === null) {
                    $this->businessRule('set', 'This set is not temporarily unavailable.');
                }
                $locked->temporary_unavailability_reason = null;
                $locked->temporarily_unavailable_at = null;
            }
            $locked->save();
            $this->syncSetAvailability($lockedResource);
            $this->validateBalances($lockedResource);
            $this->audit($actor, $locked, $reason === null ? 'equipment_set.availability_restored' : 'equipment_set.temporarily_unavailable', [
                'set_name' => $locked->set_name,
                'previous_state' => $previous,
                'new_state' => ['reason' => $locked->temporary_unavailability_reason, 'temporarily_unavailable_at' => $locked->temporarily_unavailable_at?->toIso8601String()],
                'reason' => $reason ?? $previous['reason'],
            ]);

            return $locked->fresh(['propertyCode', 'components.propertyCode']);
        }, 3);
    }

    public function saveSetComponent(User $actor, Resource $resource, EquipmentSetInstance $instance, array $data, ?EquipmentSetComponent $component = null, bool $replace = false): EquipmentSetComponent
    {
        abort_unless($this->policy->owns($actor, $resource) && $resource->is_set && (int) $instance->resource_id === (int) $resource->id, 403);
        if ($component && (int) $component->set_instance_id !== (int) $instance->id) abort(404);

        return DB::transaction(function () use ($actor, $resource, $instance, $data, $component, $replace) {
            $lockedResource = Resource::query()->whereKey($resource->id)->lockForUpdate()->firstOrFail();
            $lockedSet = EquipmentSetInstance::query()->whereKey($instance->id)->where('resource_id', $lockedResource->id)->lockForUpdate()->firstOrFail();
            $lockedComponent = $component
                ? EquipmentSetComponent::query()->whereKey($component->id)->where('set_instance_id', $lockedSet->id)->lockForUpdate()->firstOrFail()
                : null;
            if ($this->setHasOutstandingCustody($lockedResource, $lockedSet->id)) {
                $this->businessRule('set', 'Components cannot be changed while the equipment set is in borrower custody.');
            }
            $serial = trim((string) ($data['serial_number'] ?? ''));
            $manufacturer = trim((string) ($data['manufacturer_name'] ?? ''));
            if ($lockedComponent && ! $replace) {
                $serial = $serial !== '' ? $serial : (string) $lockedComponent->serial_number;
                $manufacturer = $manufacturer !== '' ? $manufacturer : (string) $lockedComponent->manufacturer_name;
                if ($serial !== '' && mb_strtolower($serial) !== mb_strtolower((string) $lockedComponent->serial_number)) {
                    $this->businessRule('serial_number', 'Use Replace Component when recording a different physical component so the prior serial identity remains historical.');
                }
            }
            $propertyCode = trim((string) ($data['property_code'] ?? ''));
            if ($lockedComponent && ! $replace && $propertyCode === '') {
                $propertyCode = $lockedComponent->propertyCode?->code ?: (string) $lockedComponent->property_code;
            }
            if ($serial !== '') $this->validateComponentSerial($replace ? null : $lockedComponent, $serial, $manufacturer);
            $attributes = [
                'component_type' => trim($data['component_type']),
                'serial_number' => $serial !== '' ? $serial : null,
                'normalized_serial' => $serial !== '' ? mb_strtolower($serial) : null,
                'manufacturer_name' => $manufacturer !== '' ? $manufacturer : null,
                'brand' => $data['brand'] ?? ($manufacturer !== '' ? $manufacturer : null),
                'model' => $data['model'] ?? null,
                'property_code' => $propertyCode !== '' ? $propertyCode : null,
                'date_purchased' => $data['date_purchased'] ?? null,
                'date_deployed' => $data['date_deployed'] ?? null,
                'condition' => $data['condition'],
                'active' => ! in_array($data['condition'], ['Lost', 'Missing', 'Unusable'], true),
            ];
            if ($lockedComponent && $replace) {
                $lockedComponent->active = false;
                $lockedComponent->save();
                EquipmentPropertyCode::query()->where('component_id', $lockedComponent->id)->update(['active' => false]);
                EquipmentSerialNumber::query()->where('component_id', $lockedComponent->id)->update(['active' => false]);
                $saved = EquipmentSetComponent::query()->create(['set_instance_id' => $lockedSet->id] + $attributes);
                $this->audit($actor, $lockedComponent, 'equipment_component.replaced', ['replacement_component_id' => $saved->id]);
            } elseif ($lockedComponent) {
                $lockedComponent->update($attributes);
                $saved = $lockedComponent;
                $this->audit($actor, $saved, 'equipment_component.updated', ['set_instance_id' => $lockedSet->id]);
            } else {
                $saved = EquipmentSetComponent::query()->create(['set_instance_id' => $lockedSet->id] + $attributes);
                $this->audit($actor, $saved, 'equipment_component.created', ['set_instance_id' => $lockedSet->id]);
            }
            if ($serial !== '') $this->propertyCodes->reserveComponentSerial($saved, $serial, $manufacturer);
            if ($propertyCode !== '') $this->propertyCodes->reserveComponentCode($saved, $propertyCode);
            $this->syncSetAvailability($lockedResource);
            $this->validateBalances($lockedResource);

            return $saved->fresh('propertyCode');
        }, 3);
    }

    public function replaceSerial(User $actor, Resource $resource, ResourceSerial $original, array $data): ResourceSerial
    {
        return DB::transaction(function () use ($actor, $resource, $original, $data) {
            $lockedResource = Resource::query()->whereKey($resource->id)->lockForUpdate()->firstOrFail();
            $lockedOriginal = ResourceSerial::query()->whereKey($original->id)->where('resource_id', $lockedResource->id)->lockForUpdate()->firstOrFail();
            $lockedActor = User::query()->with('role')->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedResource->kind === 'Equipment' && $lockedActor->active
                && $lockedActor->hasVerifiedEmail() && $this->policy->owns($lockedActor, $lockedResource), 403);
            if (! Hash::check((string) $data['password'], $lockedActor->password)) {
                $this->businessRule('password', 'The current password is incorrect.');
            }
            $serial = trim((string) $data['serial_number']);
            $normalized = mb_strtolower($serial);
            if ($serial === '' || ResourceSerial::query()->whereRaw('LOWER(TRIM(serial_number)) = ?', [$normalized])->whereKeyNot($lockedOriginal->id)->exists()) {
                $this->businessRule('serial_number', 'The replacement serial number is already registered or is invalid.');
            }
            $notes = trim((string) ($data['notes'] ?? ''));
            if (mb_strlen($notes) < 8) {
                $this->businessRule('notes', 'Replacement remarks must contain at least eight characters.');
            }
            $stamp = now()->toIso8601String();
            $lockedOriginal->forceFill(['active' => false, 'condition_notes' => trim(($lockedOriginal->condition_notes ? $lockedOriginal->condition_notes.' ' : '')."Replaced {$stamp}: {$notes}")])->save();
            $replacement = ResourceSerial::create(['resource_id' => $lockedResource->id, 'serial_number' => $serial, 'normalized_serial' => $normalized, 'manufacturer_name' => $data['manufacturer_name'] ?? null, 'condition_notes' => "Replacement for serial {$lockedOriginal->serial_number} at {$stamp}: {$notes}", 'active' => true]);
            $this->audit($lockedActor, $lockedResource, 'resource.serial_replaced', ['original_serial_id' => $lockedOriginal->id, 'replacement_serial_id' => $replacement->id, 'notes' => $notes]);

            return $replacement;
        }, 3);
    }

    public function addUnavailability(User $actor, Resource $resource, array $data): ResourceUnavailability
    {
        abort_unless($this->policy->manageUnavailability($actor, $resource), 403);

        return DB::transaction(function () use ($actor, $resource, $data) {
            $locked = Resource::query()->whereKey($resource->id)->lockForUpdate()->firstOrFail();
            $times = $this->normaliseTimes($data);
            $quantity = $locked->kind === 'Facility' ? 1 : (int) $data['quantity'];
            $this->validateBlock($locked, $quantity, $times['starts_at'], $times['ends_at']);
            $block = $locked->unavailability()->create([
                'quantity' => $quantity, 'starts_at' => $times['starts_at'], 'ends_at' => $times['ends_at'],
                'reason' => $data['reason'], 'created_by' => $actor->id, 'active' => true,
            ]);
            $this->audit($actor, $block, 'resource_unavailability.created', ['resource_id' => $locked->id]);

            return $block;
        });
    }

    public function toggleUnavailability(User $actor, ResourceUnavailability $block): ResourceUnavailability
    {
        abort_unless($this->policy->owns($actor, $block->resource), 403);

        return DB::transaction(function () use ($actor, $block) {
            $resource = Resource::query()->whereKey($block->resource_id)->lockForUpdate()->firstOrFail();
            $lockedBlock = ResourceUnavailability::query()->whereKey($block->id)->lockForUpdate()->firstOrFail();
            if (! $lockedBlock->active) {
                $this->validateBlock($resource, $lockedBlock->quantity, CarbonImmutable::parse($lockedBlock->starts_at, config('app.timezone')), CarbonImmutable::parse($lockedBlock->ends_at, config('app.timezone')), $lockedBlock->id);
            }
            $lockedBlock->active = ! $lockedBlock->active;
            $lockedBlock->save();
            $this->audit($actor, $lockedBlock, $lockedBlock->active ? 'resource_unavailability.activated' : 'resource_unavailability.deactivated', ['resource_id' => $resource->id]);

            return $lockedBlock;
        });
    }

    public function updateUnavailability(User $actor, ResourceUnavailability $block, array $data): ResourceUnavailability
    {
        abort_unless($this->policy->owns($actor, $block->resource), 403);

        return DB::transaction(function () use ($actor, $block, $data) {
            $resource = Resource::query()->whereKey($block->resource_id)->lockForUpdate()->firstOrFail();
            $lockedBlock = ResourceUnavailability::query()->whereKey($block->id)->lockForUpdate()->firstOrFail();
            $times = $this->normaliseTimes($data);
            $quantity = $resource->kind === 'Facility' ? 1 : (int) $data['quantity'];
            if ($lockedBlock->active) {
                $this->validateBlock($resource, $quantity, $times['starts_at'], $times['ends_at'], $lockedBlock->id);
            }
            $lockedBlock->update(['quantity' => $quantity, 'starts_at' => $times['starts_at'], 'ends_at' => $times['ends_at'], 'reason' => $data['reason']]);
            $this->audit($actor, $lockedBlock, 'resource_unavailability.updated', ['resource_id' => $resource->id]);

            return $lockedBlock;
        });
    }

    public function inventoryFor(Resource $resource): array
    {
        $items = DB::table('request_items')->join('requests', 'requests.id', '=', 'request_items.request_id')
            ->leftJoin('requests as parents', 'parents.id', '=', 'requests.parent_request_id')
            ->where('request_items.resource_id', $resource->id)
            ->select(['request_items.id as item_id', 'request_items.request_id', 'request_items.requested_quantity', 'request_items.released_quantity', 'request_items.returned_quantity', 'request_items.lost_quantity', 'request_items.fulfillment_status', 'requests.type', 'requests.parent_request_id', 'requests.status', 'requests.ends_at', 'parents.type as parent_type', 'parents.status as parent_status', 'parents.ends_at as parent_ends_at'])->get();
        $integrityConflict = false;
        $authoritative = $items->filter(function ($item) use (&$integrityConflict) {
            if ($item->type === 'Facility') {
                $integrityConflict = true;

                return false;
            }
            if ($item->parent_request_id !== null && $item->parent_type !== 'Facility') {
                $integrityConflict = true;

                return false;
            }

            return true;
        });
        $borrowed = (int) $authoritative->sum(function ($item) use (&$integrityConflict) {
            $hasAllocation = (int) $item->released_quantity > 0 || EquipmentMovement::query()->where('request_item_id', $item->item_id)->where('type', 'release')->exists();
            if (! $hasAllocation) {
                return 0;
            }

            $returned = (int) $item->returned_quantity;
            $lost = (int) $item->lost_quantity;
            $recovered = $item->parent_request_id === null ? 0
                : (int) EquipmentMovement::query()->where('request_item_id', $item->item_id)->unitRecoveries()->sum('quantity');
            $value = (int) $item->released_quantity - $returned - $lost + $recovered;
            if ($value < 0 || (int) $item->released_quantity > (int) $item->requested_quantity || $returned + $lost > (int) $item->released_quantity) {
                $integrityConflict = true;
            }

            return max(0, $value);
        });
        $reserved = (int) $authoritative->filter(fn ($item) => ($item->fulfillment_status ?? 'Active') === 'Active')
            ->filter(function ($item) {
                $status = $item->parent_request_id !== null ? $item->parent_status : $item->status;
                $endsAt = $item->parent_request_id !== null ? $item->parent_ends_at : $item->ends_at;
                $hasAllocation = (int) $item->released_quantity > 0 || EquipmentMovement::query()->where('request_item_id', $item->item_id)->where('type', 'release')->exists();

                $reservesQuantity = $item->parent_request_id !== null
                    ? RequestStatus::reservesLinkedEquipment($status)
                    : RequestStatus::reservesEquipment($status);
                if ($status === 'Awaiting Requester Decision' && $endsAt !== null
                    && CarbonImmutable::parse($endsAt, config('app.timezone'))->lessThanOrEqualTo(CarbonImmutable::now(config('app.timezone')))) {
                    return false;
                }

                return $reservesQuantity && ($hasAllocation
                    ? (int) $item->requested_quantity > (int) $item->released_quantity
                    : $endsAt !== null);
            })
            ->sum(function ($item) {
                $hasAllocation = (int) $item->released_quantity > 0 || EquipmentMovement::query()->where('request_item_id', $item->item_id)->where('type', 'release')->exists();
                if ($hasAllocation) {
                    return max(0, (int) $item->requested_quantity - (int) $item->released_quantity);
                }
                $returned = (int) $item->returned_quantity + (int) EquipmentMovement::query()->where('request_item_id', $item->item_id)->where('type', 'return')->sum('quantity');
                $lost = (int) $item->lost_quantity + (int) EquipmentMovement::query()->where('request_item_id', $item->item_id)->where('type', 'loss')->sum('quantity');
                if ($item->parent_request_id !== null) {
                    $lost = max(0, $lost - (int) EquipmentMovement::query()->where('request_item_id', $item->item_id)->unitRecoveries()->sum('quantity'));
                }
                $returned += (int) EquipmentMovement::query()->where('request_item_id', $item->item_id)->where('type', 'never_collected')->sum('quantity');

                return max(0, (int) $item->requested_quantity - $returned - $lost);
            });
        $temporary = $this->temporaryPeak($resource);

        return ['borrowed' => $borrowed, 'reserved' => $reserved, 'temporary_unavailable' => $temporary, 'available' => max(0, (int) $resource->total_quantity - (int) $resource->unavailable_quantity - $borrowed - $reserved - $temporary), 'integrity_conflict' => $integrityConflict];
    }

    private function validateBalances(Resource $resource): void
    {
        if ($resource->kind === 'Facility' && ((int) $resource->total_quantity !== 1 || (int) $resource->unavailable_quantity !== 0 || ! $resource->capacity || $resource->capacity < 1)) {
            $this->businessRule('capacity', 'Facility capacity must be at least 1 and facility inventory must remain one available unit.');
        }
        $inventory = $this->inventoryFor($resource);
        if ($inventory['integrity_conflict']) {
            $this->businessRule('total_quantity', 'Conflicting linked request-item quantities must be reconciled before inventory can be changed.');
        }
        if ($inventory['borrowed'] < 0 || $inventory['reserved'] < 0) {
            $this->businessRule('total_quantity', 'Existing request movement data is inconsistent; inventory cannot be changed until it is corrected.');
        }
        if ((int) $resource->unavailable_quantity + $inventory['borrowed'] + $inventory['reserved'] + $inventory['temporary_unavailable'] > (int) $resource->total_quantity) {
            $this->businessRule('total_quantity', 'Total quantity must cover unavailable, borrowed, reserved, and active unavailability obligations.');
        }
    }

    private function validateBlock(Resource $resource, int $quantity, CarbonImmutable $startsAt, CarbonImmutable $endsAt, ?int $ignoreId = null): void
    {
        if ($quantity < 1 || $endsAt->lessThanOrEqualTo($startsAt)) {
            $this->businessRule('starts_at', 'Enter a positive quantity and an end time after the start time.');
        }
        if ($endsAt->lessThanOrEqualTo(CarbonImmutable::now(config('app.timezone')))) {
            $this->businessRule('ends_at', 'The end time must be in the future.');
        }
        if ($resource->kind === 'Facility' && $quantity !== 1) {
            $this->businessRule('quantity', 'A facility unavailability period must reserve the single facility unit.');
        }
        if ($this->hasBlockingRequest($resource, $startsAt, $endsAt)) {
            $this->businessRule('starts_at', 'This period conflicts with an active reservation.');
        }
        if ($resource->kind === 'Facility' && $resource->scheduleBlocks()->where('active', true)->where('starts_at', '<', $endsAt)->where('ends_at', '>', $startsAt)->exists()) {
            $this->businessRule('starts_at', 'This period conflicts with an institutional facility booking.');
        }
        $this->validateBalances($resource);
        $inventory = $this->inventoryFor($resource);
        if ((int) $resource->unavailable_quantity + $inventory['borrowed'] + $inventory['reserved'] + $this->temporaryPeak($resource, ['quantity' => $quantity, 'starts_at' => $startsAt, 'ends_at' => $endsAt, 'active' => true, 'id' => $ignoreId]) > (int) $resource->total_quantity) {
            $this->businessRule('quantity', 'Overlapping active unavailability periods exceed the available inventory. Adjacent periods are allowed.');
        }
    }

    private function temporaryPeak(Resource $resource, ?array $candidate = null): int
    {
        $now = CarbonImmutable::now(config('app.timezone'));
        $blocks = $resource->unavailability()->where('active', true)->get(['id', 'quantity', 'starts_at', 'ends_at'])->filter(fn ($block) => CarbonImmutable::parse($block->ends_at, config('app.timezone'))->greaterThan($now))->filter(fn ($block) => ! $candidate || $block->id !== ($candidate['id'] ?? null))->map(fn ($block) => ['id' => $block->id, 'quantity' => (int) $block->quantity, 'starts_at' => CarbonImmutable::parse($block->starts_at, config('app.timezone')), 'ends_at' => CarbonImmutable::parse($block->ends_at, config('app.timezone')), 'active' => true])->values()->all();
        if ($candidate && ($candidate['active'] ?? false)) {
            $blocks[] = $candidate;
        }
        $events = [];
        foreach ($blocks as $block) {
            $events[] = ['at' => $block['starts_at'], 'delta' => $block['quantity']];
            $events[] = ['at' => $block['ends_at'], 'delta' => -$block['quantity']];
        }
        usort($events, fn ($a, $b) => $a['at']->equalTo($b['at']) ? $a['delta'] <=> $b['delta'] : ($a['at']->lessThan($b['at']) ? -1 : 1));
        $current = 0;
        $peak = 0;
        foreach ($events as $event) {
            $current += $event['delta'];
            $peak = max($peak, $current);
        }

        return $peak;
    }

    private function hasBlockingRequest(Resource $resource, ?CarbonImmutable $startsAt = null, ?CarbonImmutable $endsAt = null): bool
    {
        $statuses = match ($resource->kind) {
            'Equipment' => RequestStatus::LINKED_EQUIPMENT_RESERVING,
            'Facility' => RequestStatus::FACILITY_BLOCKING,
            default => RequestStatus::BLOCKING,
        };
        $query = SpaceRequest::query()
            ->where(fn ($query) => $query->where('facility_resource_id', $resource->id)
                ->orWhere('service_resource_id', $resource->id)
                ->orWhereHas('items', fn ($items) => $items->where('resource_id', $resource->id)
                    ->where('fulfillment_status', 'Active')))
            ->where(function ($query) use ($statuses) {
                $query->whereIn('status', $statuses)
                    ->orWhereHas('parent', fn ($parent) => $parent->whereIn('status', $statuses));
            })
            ->orderBy('id');
        if (DB::transactionLevel() > 0) {
            $query->lockForUpdate();
        }
        $requests = $query->get();
        $parentIds = $requests->pluck('parent_request_id')->filter()->unique()->sort()->values();
        $parents = collect();
        if ($parentIds->isNotEmpty()) {
            $parentQuery = SpaceRequest::query()->whereIn('id', $parentIds)->orderBy('id');
            if (DB::transactionLevel() > 0) {
                $parentQuery->lockForUpdate();
            }
            $parents = $parentQuery->get()->keyBy('id');
        }
        foreach ($requests as $request) {
            $effective = $parents->get((int) $request->parent_request_id) ?? $request;
            if ($resource->kind === 'Equipment' && $effective->status === 'Awaiting Requester Decision'
                && $request->parent_request_id === null) {
                continue;
            }
            if ($effective->status === 'Awaiting Requester Decision'
                && $effective->ends_at?->lessThanOrEqualTo(CarbonImmutable::now(config('app.timezone')))) {
                continue;
            }
            if (! $startsAt || ! $endsAt || ($effective->starts_at && $effective->ends_at && $effective->starts_at->lt($endsAt) && $effective->ends_at->gt($startsAt))) {
                return true;
            }
        }

        return false;
    }

    private function hasUnresolvedAccountability(Resource $resource): bool
    {
        $query = EquipmentIncident::query()->where('resource_id', $resource->id)
            ->where(function ($query): void {
                $query->where('type', 'Damaged')->orWhere(function ($lost): void {
                    $lost->where('type', 'Lost')->whereColumn('recovered_quantity', '<', 'quantity');
                });
            });
        if (DB::transactionLevel() > 0) {
            $query->lockForUpdate();
        }

        return $query->exists();
    }

    /**
     * Return only obligations belonging to this equipment resource. A parent
     * multi-office request must not block deactivation when this resource's
     * approved quantity is fully reconciled; another office's item remains
     * independently accountable.
     */
    private function equipmentDeactivationBlockers(Resource $resource): array
    {
        $blockers = [];
        $inventory = $this->inventoryFor($resource);
        if ($inventory['borrowed'] > 0) {
            $blockers[] = "Outstanding custody or overdue accountability holds affect {$inventory['borrowed']} unit(s).";
        }
        if ($inventory['reserved'] > 0) {
            $blockers[] = "{$inventory['reserved']} unit(s) remain reserved.";
        }

        $items = RequestItem::query()->with('request.parent')
            ->where('resource_id', $resource->id)
            ->where('fulfillment_status', 'Active')
            ->get();
        foreach ($items as $item) {
            $request = $item->request;
            $effective = $request->parent ?: $request;
            $reservesQuantity = $request->parent_request_id !== null
                ? RequestStatus::reservesLinkedEquipment($effective->status)
                : RequestStatus::reservesEquipment($effective->status);
            $awaitingHoldExpired = $effective->status === 'Awaiting Requester Decision'
                && $effective->ends_at !== null
                && CarbonImmutable::parse($effective->ends_at, config('app.timezone'))
                    ->lessThanOrEqualTo(CarbonImmutable::now(config('app.timezone')));
            if (! $reservesQuantity || $awaitingHoldExpired) {
                continue;
            }
            $returned = max((int) $item->returned_quantity, (int) EquipmentMovement::query()->where('request_item_id', $item->id)->where('type', 'return')->sum('quantity'));
            $lost = max((int) $item->lost_quantity, (int) EquipmentMovement::query()->where('request_item_id', $item->id)->where('type', 'loss')->sum('quantity'));
            $neverCollected = (int) EquipmentMovement::query()->where('request_item_id', $item->id)->where('type', 'never_collected')->sum('quantity');
            $outstanding = max(0, (int) $item->requested_quantity - $returned - $lost - $neverCollected);
            $futureReservation = $effective->status === 'Approved' && $effective->starts_at && $effective->starts_at->timezone(config('app.timezone'))->isFuture();
            if ($outstanding > 0) {
                $blockers[] = "Request {$effective->public_reference} has {$outstanding} outstanding reserved unit(s) for this equipment.";
            } elseif ($futureReservation) {
                $blockers[] = "Request {$effective->public_reference} has an upcoming approved reservation for this equipment.";
            }
        }

        $incidents = EquipmentIncident::query()->where('resource_id', $resource->id)
            ->where(function ($query): void {
                $query->where('type', 'Damaged')->orWhere(function ($lost): void {
                    $lost->where('type', 'Lost')->whereColumn('recovered_quantity', '<', 'quantity');
                });
            })->get();
        foreach ($incidents as $incident) {
            $detail = filled($incident->details) ? ' — '.trim((string) $incident->details) : '';
            $blockers[] = "Unresolved {$incident->type} incident affects {$incident->quantity} unit(s){$detail}.";
        }

        return array_values(array_unique($blockers));
    }

    private function officeFor(User $actor, string $kind): Office
    {
        abort_unless($this->policy->canManageKind($actor, $kind), 403);

        return $this->policy->managerOffice($actor) ?? abort(403);
    }

    private function resourceData(array $data, string $kind): array
    {
        $result = [
            'kind' => $kind,
            'name' => $kind === 'Equipment' ? $this->equipmentName($data) : $data['name'],
            'code' => $data['code'] ?? null,
            'description' => $data['description'] ?? null,
        ];
        if (array_key_exists('category', $data)) {
            $result['category'] = $data['category'];
        }

        if ($kind === 'Facility') {
            return $result + [
                'capacity' => (int) $data['capacity'],
                'opening_time' => $data['opening_time'] ?? config('reservations.operating_hours.opening'),
                'closing_time' => $data['closing_time'] ?? config('reservations.operating_hours.closing'),
                'collection_id' => null,
                'category_id' => null,
                'facility_resource_id' => null,
                'total_quantity' => 1,
                'unavailable_quantity' => 0,
            ];
        }

        if ($kind === 'Service') {
            return $result + [
                'capacity' => null,
                'opening_time' => null,
                'closing_time' => null,
                'collection_id' => null,
                'category_id' => null,
                'facility_resource_id' => null,
                'total_quantity' => 1,
                'unavailable_quantity' => 0,
            ];
        }

        $recordingMethod = $data['recording_method'] ?? null;
        $isSet = (bool) ($data['is_set'] ?? false);
        $setCount = $isSet ? count($data['set_instances'] ?? []) : 0;
        $totalQuantity = $isSet
            ? $setCount
            : ($recordingMethod === 'per_item' ? 1 : (int) ($data['total_quantity'] ?? 0));
        $unavailableQuantity = $isSet
            ? 0
            : ($recordingMethod === 'per_item' ? 0 : (int) ($data['unavailable_quantity'] ?? 0));

        $equipment = [
            'capacity' => null,
            'opening_time' => null,
            'closing_time' => null,
            'collection_id' => $data['collection_id'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'facility_resource_id' => $data['facility_resource_id'] ?? null,
            'total_quantity' => $totalQuantity,
            'unavailable_quantity' => $unavailableQuantity,
            'recording_method' => $recordingMethod,
            'is_set' => $isSet,
            'borrow_mode' => $data['borrow_mode'] ?? null,
            'brand' => filled($data['manufacturer_brand'] ?? null)
                ? trim((string) $data['manufacturer_brand'])
                : (filled($data['additional_brand'] ?? null)
                    ? trim((string) $data['additional_brand'])
                    : ($data['brand'] ?? null)),
            'model' => $data['model'] ?? null,
            'accountable_person_name' => $data['accountable_person_name'] ?? null,
            'date_purchased' => $data['date_purchased'] ?? null,
            'date_deployed' => $data['date_deployed'] ?? null,
            'equipment_condition' => $data['equipment_condition'] ?? null,
        ];
        if (array_key_exists('technical_specifications', $data)) {
            $equipment['technical_specifications'] = $data['technical_specifications'] ?? null;
        }

        return $result + $equipment;
    }

    private function storeEquipmentDetails(Resource $resource, array $data): void
    {
        $recordingMethod = $data['recording_method'] ?? 'quantity';
        $isSet = (bool) ($data['is_set'] ?? false);

        if (! $isSet && filled($data['code'] ?? null)) {
            $this->propertyCodes->reserveResourceCode($resource, (string) $data['code']);
        } elseif (! $isSet) {
            $resource->forceFill(['code' => null])->save();
        }

        if (! $isSet && $recordingMethod === 'per_item') {
            if (filled($data['code'] ?? null)) {
                $this->propertyCodes->reserveResourceCode($resource, (string) $data['code']);
            } else {
                $resource->forceFill(['code' => null])->save();
            }
            $serial = trim((string) ($data['serial_number'] ?? ''));
            $manufacturer = trim((string) ($data['manufacturer_name'] ?? ''));
            if ($serial !== '') {
                $this->validateResourceSerial($resource, $serial, $manufacturer);
                $serialRecord = ResourceSerial::query()->updateOrCreate(
                    ['resource_id' => $resource->id],
                    [
                        'serial_number' => $serial !== '' ? $serial : null,
                        'manufacturer_name' => $manufacturer !== '' ? $manufacturer : null,
                        'normalized_serial' => $serial !== '' ? mb_strtolower($serial) : null,
                        'condition_notes' => $data['equipment_condition'] ?? null,
                        'active' => true,
                    ],
                );
                $this->propertyCodes->reserveResourceSerial($serialRecord, $serial, $manufacturer);
            } else {
                ResourceSerial::query()->where('resource_id', $resource->id)->update(['active' => false]);
            }
        } elseif (! $isSet) {
            ResourceSerial::query()->where('resource_id', $resource->id)->update(['active' => false]);
        }

        if ($isSet) {
            $instances = $data['set_instances'] ?? [];
            $submittedInstanceIds = collect($instances)->pluck('id')->filter()->map(fn ($id) => (int) $id);
            if ($submittedInstanceIds->count() !== $submittedInstanceIds->unique()->count()) {
                $this->businessRule('set_instances', 'A saved equipment set cannot be submitted more than once. No inventory changes were saved.');
            }
            $hasRemovedInstance = EquipmentSetInstance::query()
                ->where('resource_id', $resource->id)
                ->where('active', true)
                ->whereNotIn('id', $submittedInstanceIds)
                ->exists();
            $submittedComponentIds = collect($instances)->flatMap(fn ($instance) => collect($instance['components'] ?? [])->pluck('id'))
                ->filter()->map(fn ($id) => (int) $id);
            $hasRemovedComponent = EquipmentSetComponent::query()
                ->whereHas('setInstance', fn ($query) => $query->where('resource_id', $resource->id))
                ->where('active', true)
                ->whereNotIn('id', $submittedComponentIds)
                ->exists();
            if ($hasRemovedInstance || $hasRemovedComponent) {
                $this->assertSetChildrenMayBeDeactivated($resource);
            }
            $submittedInstanceIds = [];
            foreach ($instances as $instanceData) {
                $propertyCode = trim((string) ($instanceData['property_code'] ?? ''));
                $instanceId = isset($instanceData['id']) ? (int) $instanceData['id'] : 0;
                $instance = $instanceId > 0
                    ? EquipmentSetInstance::query()->whereKey($instanceId)->where('resource_id', $resource->id)->lockForUpdate()->first()
                    : null;
                if ($instanceId > 0 && ! $instance) {
                    $this->businessRule('set_instances', 'A submitted set does not belong to this equipment record. No inventory changes were saved.');
                }
                $internalIdentifier = trim((string) ($instanceData['internal_identifier'] ?? ''));
                if ($internalIdentifier !== '') {
                    $this->assertAvailableInternalIdentifier($internalIdentifier, $instance?->id);
                }
                $technicalSpecifications = $this->setTechnicalSpecifications($instance, $internalIdentifier);
                if ($instance) {
                    $instance->update([
                        'set_name' => $instanceData['set_name'] ?? null,
                        'serial_number' => $instanceData['serial_number'] ?? null,
                        'manufacturer_name' => $instanceData['manufacturer_name'] ?? null,
                        'normalized_serial' => filled($instanceData['serial_number'] ?? null)
                            ? mb_strtolower(trim((string) $instanceData['serial_number'])) : null,
                        'brand' => $instanceData['brand'] ?? null,
                        'model' => $instanceData['model'] ?? null,
                        'accountable_person_name' => $instanceData['accountable_person_name'] ?? null,
                        'date_purchased' => $instanceData['date_purchased'] ?? null,
                        'date_deployed' => $instanceData['date_deployed'] ?? null,
                        'condition' => $instanceData['condition'] ?? 'Good',
                        'technical_specifications' => $technicalSpecifications,
                        'active' => $instance->active,
                    ]);
                } else {
                    $instance = EquipmentSetInstance::query()->create([
                        'resource_id' => $resource->id,
                        'set_name' => $instanceData['set_name'] ?? null,
                        'serial_number' => $instanceData['serial_number'] ?? null,
                        'manufacturer_name' => $instanceData['manufacturer_name'] ?? null,
                        'normalized_serial' => filled($instanceData['serial_number'] ?? null)
                            ? mb_strtolower(trim((string) $instanceData['serial_number'])) : null,
                        'brand' => $instanceData['brand'] ?? null,
                        'model' => $instanceData['model'] ?? null,
                        'technical_specifications' => $technicalSpecifications,
                        'accountable_person_name' => $instanceData['accountable_person_name'] ?? null,
                        'date_purchased' => $instanceData['date_purchased'] ?? null,
                        'date_deployed' => $instanceData['date_deployed'] ?? null,
                        'condition' => $instanceData['condition'] ?? 'Good',
                        'active' => true,
                    ]);
                }
                $submittedInstanceIds[] = $instance->id;
                if ($propertyCode !== '') {
                    $this->propertyCodes->reserveSetInstanceCode($instance, $propertyCode);
                } else {
                    $this->propertyCodes->releaseOwner($instance);
                }
                $instanceSerial = trim((string) ($instanceData['serial_number'] ?? ''));
                $instanceManufacturer = trim((string) ($instanceData['manufacturer_name'] ?? ''));
                if ($instanceSerial !== '') {
                    $this->propertyCodes->reserveSetInstanceSerial($instance, $instanceSerial, $instanceManufacturer);
                } else {
                    $this->propertyCodes->releaseSerialOwner($instance);
                }

                $submittedComponentIds = [];
                $seenComponentIds = [];
                foreach ($instanceData['components'] ?? [] as $componentData) {
                    $componentId = isset($componentData['id']) ? (int) $componentData['id'] : 0;
                    if ($componentId > 0 && in_array($componentId, $seenComponentIds, true)) {
                        $this->businessRule('set_instances', 'A saved component cannot be submitted more than once; no component changes were saved.');
                    }
                    $component = null;
                    if ($componentId > 0) {
                        $component = EquipmentSetComponent::query()->whereKey($componentId)
                            ->where('set_instance_id', $instance->id)->lockForUpdate()->first();
                        if (! $component) {
                            $this->businessRule('set_instances', 'A submitted component does not belong to this equipment set; no component changes were saved.');
                        }
                        $seenComponentIds[] = $componentId;
                    }
                    $componentSerial = trim((string) ($componentData['serial_number'] ?? ''));
                    $componentManufacturer = trim((string) ($componentData['manufacturer_name'] ?? ''));
                    if ($componentSerial !== '') {
                        $this->validateComponentSerial(
                            $component,
                            $componentSerial,
                            $componentManufacturer,
                        );
                    }
                    $attributes = [
                        'component_type' => $componentData['component_type'],
                        'serial_number' => $componentData['serial_number'] ?? null,
                        'manufacturer_name' => $componentData['manufacturer_name'] ?? null,
                        'normalized_serial' => filled($componentData['serial_number'] ?? null)
                            ? mb_strtolower(trim((string) $componentData['serial_number']))
                            : null,
                        'property_code' => filled($componentData['property_code'] ?? null)
                            ? trim((string) $componentData['property_code'])
                            : null,
                        'brand' => $componentData['manufacturer_name'] ?? ($componentData['brand'] ?? null),
                        'model' => $componentData['model'] ?? null,
                        'accountable_person_name' => $componentData['accountable_person_name'] ?? null,
                        'date_purchased' => $componentData['date_purchased'] ?? null,
                        'date_deployed' => $componentData['date_deployed'] ?? null,
                        'photo_path' => $componentData['photo_path'] ?? null,
                        'condition' => $componentData['condition'] ?? 'Good',
                        'active' => ! in_array($componentData['condition'] ?? 'Good', ['Lost', 'Missing', 'Unusable'], true),
                    ];
                    if (array_key_exists('technical_specifications', $componentData)) {
                        $attributes['technical_specifications'] = $componentData['technical_specifications'] ?? null;
                    }
                    if ($component) {
                        $component->update($attributes);
                    } else {
                        $component = EquipmentSetComponent::query()->create(['set_instance_id' => $instance->id] + $attributes);
                    }
                    $submittedComponentIds[] = $component->id;
                    if ($componentSerial !== '') {
                        $this->propertyCodes->reserveComponentSerial($component, $componentSerial, $componentManufacturer);
                    }
                    $componentCode = trim((string) ($componentData['property_code'] ?? ''));
                    if ($componentCode !== '') {
                        $this->propertyCodes->reserveComponentCode($component, $componentCode);
                    }
                }
                $instance->components()
                    ->whereNotIn('id', $submittedComponentIds)
                    ->update(['active' => false]);
            }
            $resource->setInstances()
                ->whereNotIn('id', $submittedInstanceIds)
                ->update(['active' => false]);
            $this->syncSetAvailability($resource);
            $this->validateBalances($resource);
        }
    }

    private function validateResourceSerial(Resource $resource, string $serial, string $manufacturer): void
    {
        $normalizedSerial = mb_strtolower(trim($serial));
        $normalizedManufacturer = trim($manufacturer) !== '' ? mb_strtolower(trim($manufacturer)) : null;

        $duplicateSerial = ResourceSerial::query()
            ->where('resource_id', '!=', $resource->id)
            ->whereRaw('LOWER(TRIM(serial_number)) = ?', [$normalizedSerial])
            ->where(function ($query) use ($normalizedManufacturer): void {
                if ($normalizedManufacturer === null) {
                    $query->whereNull('manufacturer_name');
                } else {
                    $query->whereRaw('LOWER(TRIM(manufacturer_name)) = ?', [$normalizedManufacturer]);
                }
            })
            ->lockForUpdate()
            ->exists();

        $duplicateComponent = EquipmentSetComponent::query()
            ->whereRaw('LOWER(TRIM(serial_number)) = ?', [$normalizedSerial])
            ->where(function ($query) use ($normalizedManufacturer): void {
                if ($normalizedManufacturer === null) {
                    $query->whereNull('manufacturer_name');
                } else {
                    $query->whereRaw('LOWER(TRIM(manufacturer_name)) = ?', [$normalizedManufacturer]);
                }
            })
            ->lockForUpdate()
            ->exists();

        if ($duplicateSerial || $duplicateComponent) {
            $this->businessRule('serial_number', 'This manufacturer serial number is already assigned to another identifiable equipment record.');
        }
    }

    private function validateComponentSerial(?EquipmentSetComponent $component, string $serial, string $manufacturer): void
    {
        $normalizedSerial = mb_strtolower(trim($serial));
        $normalizedManufacturer = trim($manufacturer) !== '' ? mb_strtolower(trim($manufacturer)) : null;

        $duplicateResource = ResourceSerial::query()
            ->whereRaw('LOWER(TRIM(serial_number)) = ?', [$normalizedSerial])
            ->where(function ($query) use ($normalizedManufacturer): void {
                if ($normalizedManufacturer === null) {
                    $query->whereNull('manufacturer_name');
                } else {
                    $query->whereRaw('LOWER(TRIM(manufacturer_name)) = ?', [$normalizedManufacturer]);
                }
            })
            ->lockForUpdate()
            ->exists();

        $duplicateComponent = EquipmentSetComponent::query()
            ->when($component, fn ($query) => $query->whereKeyNot($component->id))
            ->whereRaw('LOWER(TRIM(serial_number)) = ?', [$normalizedSerial])
            ->where(function ($query) use ($normalizedManufacturer): void {
                if ($normalizedManufacturer === null) {
                    $query->whereNull('manufacturer_name');
                } else {
                    $query->whereRaw('LOWER(TRIM(manufacturer_name)) = ?', [$normalizedManufacturer]);
                }
            })
            ->lockForUpdate()
            ->exists();

        if ($duplicateResource || $duplicateComponent) {
            $this->businessRule('serial_number', 'This manufacturer serial number is already assigned to another identifiable equipment record.');
        }
    }

    private function setHasOutstandingCustody(Resource $resource, int $setId): bool
    {
        return isset(EquipmentSetMovementLedger::outstandingSetIds($resource)[$setId]);
    }

    private function setTechnicalSpecifications(?EquipmentSetInstance $instance, string $internalIdentifier): ?array
    {
        $specifications = $instance?->technical_specifications ?? [];
        if ($internalIdentifier === '') {
            unset($specifications['internal_identifier']);
        } else {
            $specifications['internal_identifier'] = $internalIdentifier;
        }

        return $specifications === [] ? null : $specifications;
    }

    private function assertAvailableInternalIdentifier(string $identifier, ?int $ignoreSetId = null): void
    {
        $normalized = mb_strtolower(trim($identifier));
        $duplicate = Resource::query()->whereRaw('LOWER(TRIM(code)) = ?', [$normalized])->exists()
            || EquipmentPropertyCode::query()->where('normalized_code', $normalized)->exists()
            || EquipmentSerialNumber::query()->where('normalized_serial', $normalized)->exists()
            || ResourceSerial::query()->whereRaw('LOWER(TRIM(serial_number)) = ?', [$normalized])->exists()
            || EquipmentSetInstance::query()->whereRaw('LOWER(TRIM(serial_number)) = ?', [$normalized])->exists()
            || EquipmentSetComponent::query()->where(function ($query) use ($normalized): void {
                $query->whereRaw('LOWER(TRIM(serial_number)) = ?', [$normalized])
                    ->orWhereRaw('LOWER(TRIM(property_code)) = ?', [$normalized]);
            })->exists()
            || EquipmentSetInstance::query()
                ->when($ignoreSetId, fn ($query) => $query->whereKeyNot($ignoreSetId))
                ->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(technical_specifications, '$.internal_identifier'))) = ?", [$normalized])
                ->exists();

        if ($duplicate) {
            $this->businessRule('set_instances', 'An internal identifier conflicts with an existing equipment, set, component, manufacturer serial, or property code. No inventory changes were saved.');
        }
    }

    private function syncSetAvailability(Resource $resource): void
    {
        if (! $resource->is_set) {
            return;
        }

        $instances = EquipmentSetInstance::query()->where('resource_id', $resource->id)->get();
        $inactive = 0;
        foreach ($instances as $instance) {
            $operational = $instance->active
                && $instance->temporary_unavailability_reason === null
                && $instance->temporarily_unavailable_at === null
                && ! in_array($instance->condition, ['Lost', 'Missing', 'Unusable'], true);
            $components = $instance->components()->get();
            foreach (['System unit', 'Monitor', 'Keyboard', 'Mouse'] as $essential) {
                $hasUsableComponent = $components->contains(fn (EquipmentSetComponent $component): bool =>
                    mb_strtolower(trim($component->component_type)) === mb_strtolower($essential)
                    && $component->active
                    && ! in_array($component->condition, ['Lost', 'Missing', 'Unusable'], true));
                if (! $hasUsableComponent) {
                    $operational = false;
                }
            }
            if (! $operational) {
                $inactive++;
            }
        }

        $resource->update([
            'total_quantity' => $instances->count(),
            'unavailable_quantity' => $inactive,
        ]);
    }

    private function assertSetChildrenMayBeDeactivated(Resource $resource): void
    {
        $inventory = $this->inventoryFor($resource);
        if ($inventory['borrowed'] > 0 || $inventory['reserved'] > 0
            || $this->hasBlockingRequest($resource) || $this->hasUnresolvedAccountability($resource)) {
            $this->businessRule('set_instances', 'Set or component records cannot be removed while the equipment has outstanding reservations, loans, requests, or unresolved incidents.');
        }
    }

    private function equipmentName(array $data): string
    {
        if (filled($data['name'] ?? null)) {
            return trim((string) $data['name']);
        }
        $collection = Collection::query()->find($data['collection_id'] ?? null);
        $category = Category::query()
            ->whereKey($data['category_id'] ?? null)
            ->where('collection_id', $collection?->id)
            ->first();

        return ($collection?->name ?? 'Equipment').' - '.($category?->name ?? 'Uncategorized')
            .' ('.$data['code'].')';
    }

    private function normaliseTimes(array $data): array
    {
        return ['starts_at' => CarbonImmutable::parse($data['starts_at'], config('app.timezone')), 'ends_at' => CarbonImmutable::parse($data['ends_at'], config('app.timezone'))];
    }

    private function businessRule(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }

    private function audit(User $actor, Model $subject, string $action, array $details = []): void
    {
        AuditEvent::create(['actor_id' => $actor->id, 'actor_role_snapshot' => $actor->role?->code, 'actor_department_snapshot' => $actor->department?->code, 'action' => $action, 'auditable_type' => $subject::class, 'auditable_id' => $subject->getKey(), 'outcome' => 'success', 'details' => $details, 'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
    }
}
