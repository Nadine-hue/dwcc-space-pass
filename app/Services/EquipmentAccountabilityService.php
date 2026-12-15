<?php

namespace App\Services;

use App\Models\AuditEvent;
use App\Models\EquipmentIncident;
use App\Models\EquipmentMovement;
use App\Models\EquipmentPropertyCode;
use App\Models\EquipmentSetInstance;
use App\Models\EquipmentSetComponent;
use App\Models\ResourceSerial;
use App\Models\Request as SpaceRequest;
use App\Models\RequestEvent;
use App\Models\RequestItem;
use App\Models\User;
use App\Policies\ResourcePolicy;
use App\Support\EquipmentAccountabilityStatus;
use App\Support\EquipmentInspectionCatalog;
use App\Support\EquipmentInspectionInput;
use App\Support\EquipmentSetMovementLedger;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class EquipmentAccountabilityService
{
    public function __construct(
        private readonly ReservationLockCoordinator $locks,
        private readonly ResourcePolicy $resources,
        private readonly ResourceManagementService $inventory,
        private readonly AvailabilityService $availability,
        private readonly RequestLifecycleNotificationService $lifecycleNotifications,
        private readonly ConditionLogService $conditionLogs,
    ) {}

    public function release(User $actor, RequestItem $item, array $data): EquipmentMovement
    {
        return $this->record($actor, $item, $data, true);
    }

    public function receive(User $actor, RequestItem $item, array $data): EquipmentMovement
    {
        return $this->record($actor, $item, $data, false);
    }

    public function inspect(User $actor, RequestItem $item, array $data): void
    {
        DB::transaction(function () use ($actor, $item, $data) {
            $root = SpaceRequest::query()->lockForUpdate()->findOrFail($item->request->parent_request_id ?: $item->request_id);
            $user = User::query()->with('role')->lockForUpdate()->findOrFail($actor->id);
            $resource = $this->locks->lockResources([$item->resource_id])->get($item->resource_id);
            $item = RequestItem::query()->lockForUpdate()->findOrFail($item->id);
            $item->setRelation('resource', $resource);
            abort_unless($user->active && $user->hasVerifiedEmail() && $resource->kind === 'Equipment' && $this->resources->owns($user, $resource), 403);
            if (! Hash::check($data['password'], $user->password)) $this->fail('password', 'The current password is incorrect.');
            if ($root->status !== 'Approved' || $item->fulfillment_status === 'Excluded') {
                $this->fail('inspection', 'Only outstanding approved equipment can be inspected.');
            }
            if ((int) $data['optimistic_version'] !== (int) $root->optimistic_version) {
                $this->fail('inspection', 'This inspection is out of date. Review the latest quantities and try again.');
            }
            $catalog = new EquipmentInspectionCatalog($item);
            $choices = $catalog->choices();
            $groups = EquipmentInspectionInput::groups($data, $catalog->mode($choices), $catalog->eligible($choices));
            $balance = EquipmentAccountabilityStatus::for($item, $root);
            if (array_sum(array_column($groups, 'quantity')) > ($balance['inspectable'] ?? $balance['outstanding'])) {
                $this->fail('inspection', 'The inspection quantity exceeds the currently eligible balance.');
            }
            foreach ($groups as $index => $group) {
                $this->receive($user, $item, array_replace([
                    'password' => $data['password'], 'notes' => $data['notes'] ?? null,
                    'inspection_notes' => $data['notes'] ?? null,
                    'early_return_confirmation' => $data['early_return_confirmation'] ?? false,
                    'early_return_notes' => $data['early_return_notes'] ?? null,
                ], $group, [
                    'optimistic_version' => $root->fresh()->optimistic_version,
                    'idempotency_key' => $index === 0 ? $data['idempotency_key'] : (string) Str::uuid(),
                ]));
            }
        }, 3);
    }

    public function reconcileNeverCollected(User $actor, RequestItem $item, array $data): EquipmentMovement
    {
        return DB::transaction(function () use ($actor, $item, $data) {
            $snapshot = RequestItem::query()->with(['request.parent', 'resource.office'])->findOrFail($item->id);
            $root = SpaceRequest::query()->whereKey($snapshot->request->parent_request_id ?: $snapshot->request_id)->lockForUpdate()->firstOrFail();
            $lockedActor = User::query()->with(['role', 'office'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedActor->active && $lockedActor->hasVerifiedEmail(), 403);
            $resource = $this->locks->lockResources([$snapshot->resource_id])->get($snapshot->resource_id);
            abort_unless($resource->kind === 'Equipment' && $this->resources->owns($lockedActor, $resource), 403);
            if (! Hash::check((string) ($data['password'] ?? ''), $lockedActor->password)) $this->fail('password', 'The current password is incorrect.');
            $lockedItem = RequestItem::query()->whereKey($snapshot->id)->lockForUpdate()->firstOrFail();
            if ($root->status !== 'Approved') $this->fail('request', 'Only approved equipment can be reconciled as never collected.');
            if ((int) ($data['optimistic_version'] ?? -1) !== (int) $root->optimistic_version) $this->fail('request', 'This request changed after the page was opened. Reload and try again.');
            if (EquipmentMovement::query()->where('actor_id', $lockedActor->id)->where('idempotency_key', $data['idempotency_key'])->exists()) $this->fail('request', 'This equipment action was already recorded.');
            $lockedItem->load('movements', 'incidents');
            $balance = EquipmentAccountabilityStatus::for($lockedItem, $root);
            $eligible = $balance['unconfirmedOutstanding']
                ?? max(0, $balance['requested'] - $balance['returned'] - $balance['lost'] - $balance['notCollected']);
            $catalog = new EquipmentInspectionCatalog($lockedItem);
            $choices = $catalog->choices();
            $keys = $data['inspection_keys'] ?? [];
            if ($catalog->mode($choices) !== 'quantity') {
                if ($keys === [] || count(array_unique($keys)) !== count($keys)
                    || $catalog->eligible($choices, neverCollected: true)->only($keys)->count() !== count($keys)) {
                    $this->fail('quantity', 'Select eligible physical identities that were confirmed never collected.');
                }
                $quantity = count($keys);
            } else {
                if ($keys !== []) $this->fail('quantity', 'Quantity-based equipment does not accept physical identifiers.');
                $quantity = (int) ($data['quantity'] ?? 0);
            }
            if (mb_strlen(trim((string) ($data['notes'] ?? ''))) < 8) $this->fail('notes', 'Enter remarks explaining how non-collection was verified.');
            if ($lockedItem->fulfillment_status === 'Excluded' || $quantity < 1 || $quantity > $eligible) {
                $this->fail('quantity', 'The never-collected quantity exceeds the approved quantity without confirmed custody.');
            }
            $movement = EquipmentMovement::create(['request_item_id' => $lockedItem->id, 'resource_id' => $resource->id, 'actor_id' => $lockedActor->id, 'type' => 'never_collected', 'quantity' => $quantity, 'item_condition' => 'Not Collected', 'remarks' => json_encode(['reconciliation_type' => 'never_collected', 'notes' => $data['notes'], 'inspection_keys' => $keys], JSON_THROW_ON_ERROR), 'occurred_at' => now(), 'idempotency_key' => $data['idempotency_key']]);
            RequestEvent::create(['request_id' => $root->id, 'actor_id' => $lockedActor->id, 'event_type' => 'equipment.never_collected', 'from_status' => $root->status, 'to_status' => $root->status, 'details' => ['request_item_id' => $lockedItem->id, 'resource_id' => $resource->id, 'quantity' => $quantity, 'notes' => $data['notes']], 'occurred_at' => now()]);
            $root->optimistic_version = (int) $root->optimistic_version + 1;
            $root->save();
            AuditEvent::create(['actor_id' => $lockedActor->id, 'actor_role_snapshot' => $lockedActor->role?->code, 'actor_department_snapshot' => $lockedActor->department?->code, 'action' => 'equipment.never_collected', 'auditable_type' => EquipmentMovement::class, 'auditable_id' => $movement->id, 'outcome' => 'success', 'details' => ['request_id' => $root->id, 'request_item_id' => $lockedItem->id, 'quantity' => $quantity, 'notes' => $data['notes']], 'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
            $this->lifecycleNotifications->equipmentMovement($root, 'equipment:'.$movement->id, 'equipment_update', 'Equipment reconciliation recorded', "{$quantity} unit(s) were confirmed as never collected.", $lockedActor, $data['notes']);
            $this->completeStandaloneIfReady($root, $lockedActor);
            return $movement;
        }, 3);
    }

    public function recover(User $actor, EquipmentIncident $incident, array $data): EquipmentMovement
    {
        return DB::transaction(function () use ($actor, $incident, $data) {
            $root = SpaceRequest::query()->lockForUpdate()->findOrFail($incident->request->parent_request_id ?: $incident->request_id);
            $lockedActor = User::query()->with(['role', 'office'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            $resource = $this->locks->lockResources([$incident->resource_id])->get($incident->resource_id);
            $item = RequestItem::query()->lockForUpdate()->findOrFail($incident->request_item_id);
            $lockedIncident = EquipmentIncident::query()->with('movement')->lockForUpdate()->findOrFail($incident->id);
            abort_unless($lockedActor->active && $lockedActor->hasVerifiedEmail() && $resource->kind === 'Equipment' && $this->resources->owns($lockedActor, $resource), 403);
            if (! Hash::check((string) ($data['password'] ?? ''), $lockedActor->password)) $this->fail('password', 'The current password is incorrect.');
            if ((int) ($data['optimistic_version'] ?? -1) !== (int) $root->optimistic_version) $this->fail('request', 'This request changed after the page was opened. Reload and try again.');
            if ($lockedIncident->type !== 'Lost' || $lockedIncident->resolved_at) $this->fail('incident', 'Only unresolved missing or lost incidents can be recovered.');
            $remaining = max(0, (int) $lockedIncident->quantity - (int) $lockedIncident->recovered_quantity);
            if ($remaining < 1) $this->fail('incident', 'This loss incident has already been fully recovered.');
            if (EquipmentMovement::query()->where('actor_id', $lockedActor->id)->where('idempotency_key', $data['idempotency_key'])->exists()) $this->fail('incident', 'This recovery action was already recorded.');
            $condition = $data['condition'] ?? null;
            if (! in_array($condition, ['Good', 'Damaged'], true)) $this->fail('condition', 'Select a recovery inspection condition.');
            $notes = trim((string) ($data['notes'] ?? ''));
            if (mb_strlen($notes) < 8) $this->fail('notes', 'Recovery remarks must explain how the equipment was recovered.');
            if ($condition === 'Damaged' && ! in_array($data['damage_usable'] ?? null, [true, false], true)) $this->fail('damage_usable', 'Indicate whether recovered damaged equipment remains usable.');
            $original = json_decode((string) ($lockedIncident->movement?->remarks ?? ''), true) ?: [];
            $catalog = new EquipmentInspectionCatalog($item);
            $recovery = $catalog->recovery($lockedIncident);
            $componentOnly = $recovery['mode'] === 'component';
            $keys = $data['inspection_keys'] ?? [];
            $componentConditions = [];
            $originalKeys = array_map('strval', array_merge($original['asset_ids'] ?? [], $original['set_instance_ids'] ?? [], $original['asset_identifiers'] ?? []));
            $recoveredKeys = [];
            foreach (EquipmentMovement::query()->where('recovery_incident_id', $lockedIncident->id)->lockForUpdate()->pluck('remarks') as $remarks) {
                $decoded = json_decode((string) $remarks, true) ?: [];
                $recoveredKeys = array_merge($recoveredKeys, array_map('strval', array_merge($decoded['asset_ids'] ?? [], $decoded['set_instance_ids'] ?? [], $decoded['asset_identifiers'] ?? [])));
            }
            $selectedKeys = array_map('strval', array_merge($data['asset_ids'] ?? [], $data['set_instance_ids'] ?? [], $data['asset_identifiers'] ?? []));
            if ($componentOnly) {
                if (! $recovery['component'] || $keys !== [] || $selectedKeys !== []) $this->fail('incident', 'The original missing component could not be verified.');
                $quantity = 1;
                $componentConditions[$recovery['component']->id] = $condition === 'Damaged' && ! $data['damage_usable'] ? 'Unusable' : $condition;
            } elseif ($keys !== []) {
                if ($selectedKeys !== [] || $recovery['choices']->only($keys)->count() !== count($keys)) {
                    $this->fail('asset_ids', 'Select only unresolved, active original identities from this loss incident.');
                }
                $quantity = count($keys);
            } elseif ($selectedKeys !== []) {
                $legacyKeys = $catalog->movementKeys($data, $recovery['choices']);
                if (array_diff($selectedKeys, array_diff($originalKeys, $recoveredKeys)) || count($legacyKeys) !== count($selectedKeys)) {
                    $this->fail('asset_ids', 'Select only unresolved, active original identities from this loss incident.');
                }
                $keys = $legacyKeys;
                $quantity = count($keys);
            } else {
                if ($recovery['mode'] !== 'quantity' || $originalKeys !== []) $this->fail('asset_ids', 'Select the original physical identity being recovered.');
                $quantity = (int) ($data['quantity'] ?? 0);
            }
            if ($quantity < 1 || $quantity > $remaining) $this->fail('quantity', 'The recovery quantity exceeds the unresolved loss balance.');
            $setIds = [];
            if ($recovery['mode'] === 'set') {
                if ($quantity !== 1) $this->fail('quantity', 'Inspect and recover one physical set at a time.');
                $set = $recovery['choices'][$keys[0]];
                $setIds = [$set['id']];
                $componentConditions = $data['recovery_components'] ?? [];
                if (array_diff($set['components']->modelKeys(), array_keys($componentConditions))
                    || array_diff(array_keys($componentConditions), $set['components']->modelKeys())) {
                    $this->fail('incident', 'Inspect every original component before recording set recovery.');
                }
                $componentConditions = array_map(fn ($value) => match ($value) {
                    'damaged-usable' => 'Damaged', 'damaged-unusable' => 'Unusable', default => 'Good',
                }, $componentConditions);
                if (array_diff($componentConditions, ['Good'])) $condition = 'Damaged';
            } elseif ($componentOnly) {
                $setIds = [$recovery['component']->set_instance_id];
            }
            if ($componentConditions) {
                $this->applyComponentInspection($resource, ['set_instance_ids' => $setIds], [
                    'component_conditions' => $componentConditions, 'notes' => $notes,
                ], $lockedActor, false);
            }
            if ($recovery['mode'] === 'set') {
                EquipmentSetInstance::query()->whereIn('id', $setIds)->update([
                    'condition' => $condition === 'Damaged' && ! ($data['damage_usable'] ?? true) ? 'Unusable' : $condition,
                ]);
            }
            $movement = EquipmentMovement::create(['request_item_id' => $item->id, 'resource_id' => $resource->id, 'actor_id' => $lockedActor->id, 'recovery_incident_id' => $lockedIncident->id, 'type' => 'recovery', 'quantity' => $quantity, 'item_condition' => $condition, 'remarks' => json_encode([
                'recovery_type' => 'equipment_recovery', 'notes' => $notes, 'inspection_keys' => $keys,
                'component_only' => $componentOnly, 'component_conditions' => $componentConditions,
                'damage_usable' => $data['damage_usable'] ?? null,
            ], JSON_THROW_ON_ERROR), 'occurred_at' => now(), 'idempotency_key' => $data['idempotency_key']]);
            $lockedIncident->recovered_quantity = (int) $lockedIncident->recovered_quantity + $quantity;
            if ($lockedIncident->recovered_quantity >= $lockedIncident->quantity) { $lockedIncident->resolved_at = now(); $lockedIncident->resolved_by = $lockedActor->id; }
            $lockedIncident->save();
            if ($condition === 'Damaged') EquipmentIncident::create(['request_id' => $root->id, 'request_item_id' => $item->id, 'resource_id' => $resource->id, 'movement_id' => $movement->id, 'reported_by' => $lockedActor->id, 'type' => 'Damaged', 'quantity' => $quantity, 'details' => $notes, 'occurred_at' => now()]);
            if ($componentOnly || $recovery['mode'] === 'set') {
                $this->refreshSetAvailability($resource);
            } elseif ($condition === 'Good' || ($condition === 'Damaged' && ($data['damage_usable'] ?? false))) {
                $resource->unavailable_quantity = max(0, (int) $resource->unavailable_quantity - $quantity); $resource->save();
            }
            RequestEvent::create(['request_id' => $root->id, 'actor_id' => $lockedActor->id, 'event_type' => 'equipment.recovered', 'from_status' => $root->status, 'to_status' => $root->status, 'details' => ['incident_id' => $lockedIncident->id, 'quantity' => $quantity, 'condition' => $condition, 'notes' => $notes], 'occurred_at' => now()]);
            $root->optimistic_version = (int) $root->optimistic_version + 1; $root->save();
            AuditEvent::create(['actor_id' => $lockedActor->id, 'actor_role_snapshot' => $lockedActor->role?->code, 'actor_department_snapshot' => $lockedActor->department?->code, 'action' => 'equipment.recovered', 'auditable_type' => EquipmentMovement::class, 'auditable_id' => $movement->id, 'outcome' => 'success', 'details' => ['incident_id' => $lockedIncident->id, 'quantity' => $quantity, 'condition' => $condition], 'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
            $this->lifecycleNotifications->equipmentMovement($root, 'equipment:'.$movement->id, 'equipment_update', 'Equipment recovery recorded', "{$quantity} unit(s) were recovered and inspected.", $lockedActor, $notes);
            return $movement;
        }, 3);
    }

    public function markAllGood(User $actor, RequestItem $item, array $data): EquipmentMovement
    {
        $current = RequestItem::query()->whereKey($item->id)->firstOrFail();
        $current->load('movements');
        $balance = EquipmentAccountabilityStatus::for($current, $current->request->parent ?: $current->request);
        $outstanding = $balance['inspectable'] ?? $balance['outstanding'];
        if ($outstanding < 1) {
            $this->fail('quantity', 'There is no outstanding custody to inspect.');
        }

        return $this->receive($actor, $current, array_replace($data, [
            'quantity' => $outstanding,
            'condition' => 'Good',
            'notes' => 'Mark All as Good inspection.',
        ]));
    }

    private function record(User $actor, RequestItem $item, array $data, bool $release): EquipmentMovement
    {
        return DB::transaction(function () use ($actor, $item, $data, $release) {
            $snapshot = RequestItem::query()->with(['request.parent', 'resource.office'])->findOrFail($item->id);
            $rootId = $snapshot->request->parent_request_id ?: $snapshot->request_id;
            $root = SpaceRequest::query()->whereKey($rootId)->lockForUpdate()->firstOrFail();
            $lockedActor = User::query()->with(['role', 'office'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            if (! is_string($data['password'] ?? null) || ! Hash::check((string) $data['password'], $lockedActor->password)) {
                $this->fail('password', 'The current password is incorrect.');
            }
            $child = $snapshot->request_id === $root->id ? null : SpaceRequest::query()->whereKey($snapshot->request_id)->lockForUpdate()->firstOrFail();
            $resource = $this->locks->lockResources([$snapshot->resource_id])->get($snapshot->resource_id);
            $lockedItem = RequestItem::query()->whereKey($snapshot->id)->lockForUpdate()->firstOrFail();

            abort_unless($lockedActor->active && $lockedActor->hasVerifiedEmail() && $resource->kind === 'Equipment' && (! $release || $resource->active) && $this->resources->owns($lockedActor, $resource), 403);
            if (($lockedItem->fulfillment_status ?? 'Active') === 'Excluded') $this->fail('request', 'Excluded equipment cannot be issued or returned.');
            abort_unless(! $child || ($child->type === 'Equipment' && (int) $child->parent_request_id === (int) $root->id), 409);
            if ($root->status !== 'Approved') $this->fail('request', 'Equipment may be processed only while its approved request is active.');
            if ((int) $data['optimistic_version'] !== (int) $root->optimistic_version) $this->fail('request', 'This request changed after the page was opened. Reload and try again.');
            if (EquipmentMovement::query()->where('actor_id', $lockedActor->id)->where('idempotency_key', $data['idempotency_key'])->exists()) {
                $this->fail('request', 'This equipment action was already recorded.');
            }

            $requested = (int) $lockedItem->requested_quantity;
            $released = (int) $lockedItem->released_quantity;
            $returned = (int) $lockedItem->returned_quantity;
            $lost = (int) $lockedItem->lost_quantity;
            $hasHistoricalAllocation = $released > 0 || EquipmentMovement::query()
                ->where('request_item_id', $lockedItem->id)->where('type', 'release')->exists();
            $quantity = (int) $data['quantity'];
            $balances = $this->inventory->inventoryFor($resource);
            if ($balances['integrity_conflict']) $this->fail('request', 'Existing inventory movement data must be reconciled before this action can continue.');
            $identities = $this->validateIdentities($resource, $lockedItem, $quantity, $data, $release);
            $componentConditions = $this->applyComponentInspection($resource, $identities, $data, $lockedActor, $release);

            if ($release) {
                $this->validateReleaseWindow($root);
                if ($quantity > $requested - $released) $this->fail('quantity', 'The release quantity exceeds the approved quantity remaining.');
                $physicalAvailable = (int) $resource->total_quantity - (int) $resource->unavailable_quantity - $balances['borrowed'];
                if ($quantity > $physicalAvailable) {
                    $this->fail('quantity', 'The recorded physical inventory cannot satisfy this release.');
                }
                $custodyStartsAt = CarbonImmutable::now(config('app.timezone'));
                $excludedRequestIds = array_values(array_filter([$root->id, $child?->id]));
                $allowFacilityRestricted = $root->type === 'Facility'
                    && $root->selectedFacilities()->contains('id', (int) $resource->facility_resource_id);
                if ($resource->borrow_mode === 'facility_only' && ! $allowFacilityRestricted) {
                    $this->fail('request', 'Facility-only equipment can be released only for its assigned facility.');
                }
                $eligibility = $this->availability->equipment($resource, $custodyStartsAt, $root->ends_at, null, $excludedRequestIds, $allowFacilityRestricted);
                if (! $eligibility->reservable) {
                    $message = $eligibility->conflicts[0]->message ?? 'Equipment availability data must be reconciled before release.';
                    $this->fail('quantity', $message);
                }
                if ($quantity > $eligibility->available) {
                    $restriction = $resource->unavailability()->where('active', true)
                        ->where('starts_at', '<', $root->ends_at)->where('ends_at', '>', $custodyStartsAt)
                        ->orderBy('starts_at')->first();
                    if ($restriction) {
                        $from = $restriction->starts_at->timezone(config('app.timezone'))->format('M j, Y g:i A');
                        $to = $restriction->ends_at->timezone(config('app.timezone'))->format('M j, Y g:i A');
                        $this->fail('quantity', "Equipment unavailability from {$from} to {$to} leaves insufficient quantity for this release.");
                    }
                    $this->fail('quantity', 'Other approved reservations or outstanding custody leave insufficient quantity for this release.');
                }
                $lockedItem->released_quantity = $released + $quantity;
                $condition = 'Released';
                $type = 'release';
            } else {
                $startsAt = $root->starts_at?->toImmutable()->setTimezone(config('app.timezone'));
                if ($data['condition'] !== 'Lost' && $startsAt && $startsAt->isFuture() && (! in_array($data['early_return_confirmation'] ?? false, [true, 1, '1', 'on', 'yes'], true) || mb_strlen(trim((string) ($data['early_return_notes'] ?? ''))) < 8)) {
                    $this->fail('early_return_confirmation', 'Future-reservation returns require explicit confirmation of actual borrowing and explanatory remarks.');
                }
                if (! $hasHistoricalAllocation) {
                    $returned = (int) EquipmentMovement::query()->where('request_item_id', $lockedItem->id)->where('type', 'return')->sum('quantity');
                    $lost = (int) EquipmentMovement::query()->where('request_item_id', $lockedItem->id)->where('type', 'loss')->sum('quantity');
                    $released = $requested;
                }
                $outstanding = $released - $returned - $lost;
                if ($root->type === 'Equipment') {
                    $outstanding = EquipmentAccountabilityStatus::for($lockedItem, $root)['inspectable'];
                }
                if ($quantity > $outstanding) $this->fail('quantity', 'The quantity exceeds the equipment currently outstanding.');
                $condition = $data['condition'];
                if (! $componentConditions && in_array($condition, ['Damaged', 'Lost'], true) && mb_strlen(trim((string) ($data['notes'] ?? ''))) < 8) {
                    $this->fail('notes', 'Remarks are required for damaged or missing equipment.');
                }
                if ($condition === 'Damaged' && ! $hasHistoricalAllocation && ! in_array($data['damage_usable'] ?? null, [true, false], true)) {
                    $this->fail('damage_usable', 'Indicate whether damaged equipment remains usable.');
                }
                $type = $condition === 'Lost' ? 'loss' : 'return';
                if ($hasHistoricalAllocation) {
                    if ($condition === 'Lost') $lockedItem->lost_quantity = $lost + $quantity;
                    else $lockedItem->returned_quantity = $returned + $quantity;
                }
                if ($condition === 'Lost' && $resource->is_set && isset($data['inspection_keys'])) {
                    EquipmentSetInstance::query()->whereIn('id', $identities['set_instance_ids'])->update(['condition' => 'Lost']);
                    $this->refreshSetAvailability($resource);
                } elseif (in_array($condition, ['Damaged', 'Lost'], true)
                    && ! ($condition === 'Damaged' && ($data['damage_usable'] ?? false))) {
                    if ((int) $resource->unavailable_quantity + $quantity > (int) $resource->total_quantity) $this->fail('quantity', 'Unavailable inventory would exceed total physical inventory.');
                    $resource->unavailable_quantity = (int) $resource->unavailable_quantity + $quantity;
                    $resource->save();
                }
            }

            $lockedItem->latest_condition = $condition;
            $lockedItem->save();
            $remarks = json_encode([
                'recipient' => $data['recipient'] ?? null,
                'notes' => $data['notes'] ?? null,
                'asset_ids' => $identities['asset_ids'],
                'set_instance_ids' => $identities['set_instance_ids'],
                'asset_identifiers' => $identities['asset_identifiers'],
                'movement_type' => $type,
                'component_conditions' => $componentConditions,
                'inspection_keys' => $data['inspection_keys'] ?? null,
                'damage_usable' => $condition === 'Damaged' ? ($data['damage_usable'] ?? null) : null,
                'inspection_notes' => $data['inspection_notes'] ?? null,
                'early_return_notes' => filled($data['early_return_confirmation'] ?? null) ? ($data['early_return_notes'] ?? null) : null,
            ], JSON_THROW_ON_ERROR);
            $movement = EquipmentMovement::create(['request_item_id' => $lockedItem->id, 'resource_id' => $resource->id, 'actor_id' => $lockedActor->id, 'type' => $type, 'quantity' => $quantity, 'item_condition' => $condition, 'remarks' => $remarks, 'occurred_at' => now(), 'idempotency_key' => $data['idempotency_key']]);

            $this->conditionLogs->record(
                $lockedActor,
                $root,
                $resource,
                $lockedItem,
                $release ? 'before' : 'after',
                $release ? ($data['before_condition'] ?? 'Good') : $condition,
                $quantity,
                $release ? ($data['before_notes'] ?? null) : ($data['notes'] ?? null),
            );
            $root->refresh();
            if ($child) $child->refresh();

            if (! $release && in_array($condition, ['Damaged', 'Lost'], true) && (! $componentConditions || ! isset($data['inspection_keys']))) {
                EquipmentIncident::create(['request_id' => $root->id, 'request_item_id' => $lockedItem->id, 'resource_id' => $resource->id, 'movement_id' => $movement->id, 'reported_by' => $lockedActor->id, 'type' => $condition, 'quantity' => $quantity, 'details' => $data['notes'], 'occurred_at' => now()]);
            }
            foreach ($componentConditions as $componentId => $componentCondition) {
                if ($componentCondition === 'Good') continue;
                EquipmentIncident::create([
                    'request_id' => $root->id, 'request_item_id' => $lockedItem->id, 'resource_id' => $resource->id,
                    'movement_id' => $movement->id, 'reported_by' => $lockedActor->id,
                    'type' => in_array($componentCondition, ['Lost', 'Missing'], true) ? 'Lost' : 'Damaged',
                    'quantity' => 1, 'details' => "Component {$componentId}: {$componentCondition}".(filled($data['component_notes'][$componentId] ?? null) ? ' — '.$data['component_notes'][$componentId] : ''), 'occurred_at' => now(),
                ]);
            }

            $eventType = $release ? 'equipment.released' : match ($condition) { 'Damaged' => 'equipment.damaged', 'Lost' => 'equipment.lost', default => 'equipment.returned' };
            RequestEvent::create(['request_id' => $root->id, 'actor_id' => $lockedActor->id, 'event_type' => $eventType, 'from_status' => $root->status, 'to_status' => $root->status, 'details' => ['request_item_id' => $lockedItem->id, 'resource_id' => $resource->id, 'quantity' => $quantity, 'condition' => $condition, 'recipient' => $data['recipient'] ?? null, 'notes' => $data['notes'] ?? null], 'occurred_at' => now()]);

            $root->optimistic_version = (int) $root->optimistic_version + 1;
            $root->save();
            if ($child) { $child->optimistic_version = (int) $child->optimistic_version + 1; $child->save(); }
            AuditEvent::create(['actor_id' => $lockedActor->id, 'actor_role_snapshot' => $lockedActor->role?->code, 'actor_department_snapshot' => $lockedActor->department?->code, 'action' => $eventType, 'auditable_type' => EquipmentMovement::class, 'auditable_id' => $movement->id, 'outcome' => 'success', 'details' => ['request_id' => $root->id, 'request_item_id' => $lockedItem->id, 'resource_id' => $resource->id, 'quantity' => $quantity, 'condition' => $condition], 'correlation_id' => (string) Str::uuid(), 'occurred_at' => now()]);
            $this->lifecycleNotifications->equipmentMovement($root, 'equipment:'.$movement->id, 'equipment_update',
                match ($eventType) {
                    'equipment.released' => 'Equipment released',
                    'equipment.damaged' => 'Equipment returned damaged',
                    'equipment.lost' => 'Equipment reported lost',
                    default => 'Equipment returned',
                },
                match ($eventType) {
                    'equipment.released' => "{$quantity} unit(s) of equipment were released by the managing office.",
                    'equipment.damaged' => "{$quantity} unit(s) of equipment were returned damaged.",
                    'equipment.lost' => "{$quantity} unit(s) of equipment were reported lost.",
                    default => "{$quantity} unit(s) of equipment were returned.",
                }, $lockedActor, $data['notes'] ?? null);
            $this->completeStandaloneIfReady($root, $lockedActor);
            return $movement;
        }, 3);
    }

    /**
     * Standalone equipment uses approved quantities as its accountability basis.
     * Physical allocation is optional; return, loss, and never-collected records
     * account for the approved quantity without fabricating custody.
     */
    private function completeStandaloneIfReady(SpaceRequest $request, User $actor): void
    {
        if ($request->type !== 'Equipment' || $request->status !== 'Approved') return;

        $items = RequestItem::query()
            ->where('request_id', $request->id)
            ->where('fulfillment_status', 'Active')
            ->lockForUpdate()
            ->with('movements', 'incidents')->get();
        if ($items->isEmpty()) return;

        foreach ($items as $item) {
            if (EquipmentAccountabilityStatus::for($item, $request)['outstanding'] > 0) return;
        }

        $fromStatus = $request->status;
        $request->forceFill([
            'status' => 'Completed',
            'lifecycle_status' => 'Completed/Successful',
            'completed_at' => now(),
            'optimistic_version' => (int) $request->optimistic_version + 1,
        ])->save();
        RequestEvent::create([
            'request_id' => $request->id,
            'actor_id' => $actor->id,
            'event_type' => 'request.completed',
            'from_status' => $fromStatus,
            'to_status' => 'Completed',
            'details' => ['reason' => 'Standalone equipment quantities reconciled without requiring digital allocation or before-use inspection.'],
            'occurred_at' => now(),
        ]);
        AuditEvent::create([
            'actor_id' => $actor->id,
            'actor_role_snapshot' => $actor->role?->code,
            'actor_department_snapshot' => $actor->department?->code,
            'action' => 'request.completed',
            'auditable_type' => SpaceRequest::class,
            'auditable_id' => $request->id,
            'outcome' => 'success',
            'details' => ['reason' => 'standalone_equipment_accountability_reconciled'],
            'correlation_id' => (string) Str::uuid(),
            'occurred_at' => now(),
        ]);
        $this->lifecycleNotifications->equipmentMovement($request, 'request:'.$request->id.':completed', 'request_update', 'Equipment request completed', 'All approved equipment quantities were accounted for.', $actor);
    }

    private function validateReleaseWindow(SpaceRequest $request): void
    {
        $window = EquipmentAccountabilityStatus::releaseWindow($request);
        if (! $window['earliest'] || ! $window['endsAt']) {
            $this->fail('request', 'The approved reservation and return schedule is incomplete.');
        }
        if ($window['now']->lessThan($window['earliest'])) {
            $this->fail('request', 'Equipment allocation opens '.$window['earliest']->format('M j, Y g:i A').' (30 minutes before the approved reservation starts).');
        }
        if ($window['now']->greaterThanOrEqualTo($window['endsAt'])) {
            $this->fail('request', 'Equipment cannot be released at or after the approved return deadline.');
        }
    }

    /**
     * Asset identity is optional for pooled stock, but mandatory when the
     * office supplies serialised assets or set instances. Components are
     * intentionally never accepted as borrowable identities.
     */
    private function validateIdentities($resource, RequestItem $item, int $quantity, array $data, bool $release): array
    {
        if (! $release && isset($data['inspection_keys'])) {
            $catalog = new EquipmentInspectionCatalog($item);
            $eligible = $catalog->eligible($catalog->choices());
            $keys = array_unique($data['inspection_keys']);
            if (count($keys) !== $quantity || $eligible->only($keys)->count() !== $quantity) {
                $this->fail('inspection', 'A physical identity has already been accounted for or is not eligible.');
            }
            return [
                'asset_ids' => $eligible->only($keys)->reject(fn ($choice, $key) => str_starts_with($key, 'set-'))->pluck('id')->all(),
                'set_instance_ids' => $eligible->only($keys)->filter(fn ($choice, $key) => str_starts_with($key, 'set-'))->pluck('id')->all(),
                'asset_identifiers' => [],
            ];
        }
        $assetIds = array_values(array_map('intval', $data['asset_ids'] ?? []));
        $setIds = array_values(array_map('intval', $data['set_instance_ids'] ?? []));
        $labels = array_values(array_map('strval', $data['asset_identifiers'] ?? []));
        if (! $release && ! $resource->is_set) {
            $catalog = new EquipmentInspectionCatalog($item);
            if ($catalog->mode($catalog->choices()) === 'quantity') {
                if ($assetIds || $setIds || $labels) $this->fail('asset_ids', 'Quantity-based equipment does not accept physical identities.');
                return ['asset_ids' => [], 'set_instance_ids' => [], 'asset_identifiers' => []];
            }
        }
        $hasRegistry = ResourceSerial::query()->where('resource_id', $resource->id)->where('active', true)->exists()
            || EquipmentPropertyCode::query()->where('resource_id', $resource->id)->whereNull('component_id')->where('active', true)->exists()
            || EquipmentSetInstance::query()->where('resource_id', $resource->id)->where('active', true)->exists();
        if (! $assetIds && ! $setIds && ! $labels) {
            if ($hasRegistry) {
                $this->fail('asset_ids', 'Select the exact serialised assets or equipment sets being processed.');
            }
            return ['asset_ids' => [], 'set_instance_ids' => [], 'asset_identifiers' => []];
        }
        if (count($assetIds) + count($setIds) + count($labels) !== $quantity) {
            $this->fail('asset_ids', 'The selected asset identities must match the processed quantity.');
        }
        $validSerials = ResourceSerial::query()->where('resource_id', $resource->id)->where('active', true)->whereIn('id', $assetIds)->pluck('id')->all();
        $validCodes = EquipmentPropertyCode::query()->where('resource_id', $resource->id)->whereNull('component_id')->where('active', true)->whereIn('id', $assetIds)->pluck('id')->all();
        if (count($validSerials) + count($validCodes) !== count($assetIds)) {
            $this->fail('asset_ids', 'One or more selected assets are inactive, component-only, or belong to another resource.');
        }
        // The resource row is already locked by the caller. Lock physical set rows
        // in stable order too, so concurrent releases for this parent serialize.
        $validSets = EquipmentSetInstance::query()->where('resource_id', $resource->id)->where('active', true)
            ->whereIn('id', $setIds)->orderBy('id')->lockForUpdate()->pluck('id')->all();
        if (count($validSets) !== count($setIds)) {
            $this->fail('set_instance_ids', 'One or more selected equipment sets are inactive or belong to another resource.');
        }
        if ($labels) {
            $serialLabels = ResourceSerial::query()->where('resource_id', $resource->id)->where('active', true)->whereIn('serial_number', $labels)->pluck('serial_number')->all();
            $setLabels = EquipmentSetInstance::query()->where('resource_id', $resource->id)->where('active', true)->whereIn('serial_number', $labels)->pluck('serial_number')->all();
            $codeLabels = EquipmentPropertyCode::query()->where('resource_id', $resource->id)->whereNull('component_id')->where('active', true)->whereIn('code', $labels)->pluck('code')->all();
            if (count(array_unique(array_merge($serialLabels, $setLabels, $codeLabels))) !== count($labels)) {
                $this->fail('asset_identifiers', 'One or more asset identifiers are inactive, component-only, or belong to another resource.');
            }
        }
        $movementQuery = EquipmentMovement::query()->where('request_item_id', $item->id)->orderBy('id');
        $hasReleaseMovement = (clone $movementQuery)->where('type', 'release')->exists();
        $current = $movementQuery->pluck('remarks');
        $outstanding = [];
        foreach ($current as $remark) {
            $decoded = json_decode((string) $remark, true) ?: [];
            $keys = array_merge($decoded['asset_ids'] ?? [], $decoded['set_instance_ids'] ?? [], $decoded['asset_identifiers'] ?? []);
            if (($decoded['movement_type'] ?? 'release') === 'return') {
                foreach ($keys as $key) unset($outstanding[(string) $key]);
            } else {
                foreach ($keys as $key) $outstanding[(string) $key] = true;
            }
        }
        $selected = array_map('strval', array_merge($assetIds, $setIds, $labels));
        if (! $release && ! $hasReleaseMovement && $selected === [] && $hasRegistry) {
            $this->fail('asset_ids', 'Select the exact returned asset identities for individually tracked equipment.');
        }
        if (! $release && $outstanding && ! $selected) {
            $this->fail('asset_ids', 'Select the exact outstanding asset identities being returned or inspected.');
        }
        if ($release && array_intersect($selected, array_keys($outstanding))) {
            $this->fail('asset_ids', 'An asset identity is already allocated to this request.');
        }
        if ($release && $setIds) {
            $globallyOutstanding = EquipmentSetMovementLedger::outstandingSetIds($resource);
            if (array_intersect($setIds, array_keys($globallyOutstanding))) {
                $this->fail('set_instance_ids', 'One or more equipment sets are already assigned to another active release.');
            }
            $sets = EquipmentSetInstance::query()->whereIn('id', $setIds)->with(['components' => fn ($query) => $query->where('active', true)])->get()->keyBy('id');
            foreach ($setIds as $id) {
                $set = $sets->get($id);
                $required = ['System unit', 'Monitor', 'Keyboard', 'Mouse'];
                $usable = $set && $set->temporary_unavailability_reason === null && $set->temporarily_unavailable_at === null
                    && ! in_array($set->condition, ['Lost', 'Missing', 'Unusable'], true);
                foreach ($required as $type) {
                    $usable = $usable && $set->components->contains(fn ($component) => mb_strtolower(trim($component->component_type)) === mb_strtolower($type)
                        && ! in_array($component->condition, ['Lost', 'Missing', 'Unusable'], true));
                }
                if (! $usable) $this->fail('set_instance_ids', 'Only active, usable, complete desktop sets may be released.');
            }
        }
        if (! $release && $hasReleaseMovement && array_diff($selected, array_keys($outstanding))) {
            $this->fail('asset_ids', 'A returned asset identity is not currently outstanding for this request.');
        }
        return ['asset_ids' => $assetIds, 'set_instance_ids' => $setIds, 'asset_identifiers' => $labels];
    }

    private function applyComponentInspection($resource, array $identities, array $data, User $actor, bool $release): array
    {
        $conditions = $data['component_conditions'] ?? [];
        if ($release || ! $conditions) return [];
        if (! $resource->is_set || ! $identities['set_instance_ids']) {
            $this->fail('component_conditions', 'Component inspection requires selected physical set instances.');
        }
        $components = EquipmentSetComponent::query()->whereIn('id', array_keys($conditions))
            ->whereHas('setInstance', fn ($query) => $query->where('resource_id', $resource->id)->whereIn('id', $identities['set_instance_ids']))
            ->lockForUpdate()->get()->keyBy('id');
        if ($components->count() !== count($conditions)) {
            $this->fail('component_conditions', 'One or more component identities do not belong to the selected physical sets.');
        }
        foreach ($conditions as $id => $condition) {
            $note = trim((string) (($data['component_notes'] ?? [])[$id] ?? $data['notes'] ?? ''));
            if (in_array($condition, ['Damaged', 'Lost', 'Missing', 'Unusable'], true) && mb_strlen($note) < 8) {
                $this->fail('component_notes', 'Remarks are required for damaged or missing components.');
            }
            $components->get((int) $id)->forceFill([
                'condition' => $condition,
                'active' => ! in_array($condition, ['Lost', 'Missing', 'Unusable'], true),
            ])->save();
        }
        $this->refreshSetAvailability($resource);
        return $conditions;
    }

    private function refreshSetAvailability($resource): void
    {
        $instances = EquipmentSetInstance::query()->where('resource_id', $resource->id)->with('components')->get();
        $unavailable = $instances->filter(fn ($instance) => ! $instance->active
            || in_array($instance->condition, ['Lost', 'Missing', 'Unusable'], true)
            || $instance->components->contains(fn ($component) => ! $component->active
                || in_array($component->condition, ['Lost', 'Missing', 'Unusable'], true)))->count();
        $resource->forceFill(['unavailable_quantity' => $unavailable])->save();
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
