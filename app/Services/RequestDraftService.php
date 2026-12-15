<?php

namespace App\Services;

use App\Models\AuditEvent;
use App\Models\Request as SpaceRequest;
use App\Models\RequestEvent;
use App\Models\RequestItem;
use App\Models\Resource;
use App\Models\User;
use App\Support\ReservationEditContext;
use App\Support\ReservationTimePolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class RequestDraftService
{
    public function __construct(
        private readonly AvailabilityService $availability,
        private readonly ReservationLockCoordinator $locks,
        private readonly ResourceManagementService $inventory,
        private readonly EquipmentPickerCatalog $equipmentCatalog,
    ) {}

    public function createFacility(User $actor, array $data): SpaceRequest
    {
        return DB::transaction(fn () => $this->persistFacility($this->currentRequester($actor), null, $data));
    }

    public function createEquipment(User $actor, array $data): SpaceRequest
    {
        return DB::transaction(fn () => $this->persistEquipment($this->currentRequester($actor), null, $data));
    }

    public function createReservation(User $actor, array $data): SpaceRequest
    {
        return DB::transaction(fn () => $this->persistReservation($this->currentRequester($actor), null, $data));
    }

    public function createService(User $actor, array $data): SpaceRequest
    {
        return DB::transaction(fn () => $this->persistService($this->currentRequester($actor), null, $data));
    }

    public function update(User $actor, SpaceRequest $request, array $data): SpaceRequest
    {
        abort_unless($actor->can('update', $request), 403);

        return DB::transaction(function () use ($actor, $request, $data) {
            $locked = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            $currentActor = $this->currentRequester($actor);
            abort_unless($currentActor->can('update', $locked), 403);
            if (! isset($data['optimistic_version']) || (int) $data['optimistic_version'] !== (int) $locked->optimistic_version) {
                $this->invalid('request', 'This draft changed in another tab. Reload it before saving.');
            }
            $previousStatus = $locked->status;
            if ($previousStatus !== 'Draft') {
                if ($locked->items()->where(fn ($q) => $q->where('released_quantity', '>', 0)
                    ->orWhere('returned_quantity', '>', 0)->orWhere('lost_quantity', '>', 0))->exists()
                    || $locked->linkedChild()->whereHas('items', fn ($q) => $q->where('released_quantity', '>', 0)
                        ->orWhere('returned_quantity', '>', 0)->orWhere('lost_quantity', '>', 0))->exists()) {
                    $this->invalid('request', 'This request has issued equipment and needs administrator review before editing.');
                }
                $locked->revision_number++;
                $locked->workflow_round++;
            }
            // Approval and submission lock the canonical parent, requester,
            // linked child, then resources in this order.
            if ($locked->type === 'Facility') {
                $locked->linkedChild()->lockForUpdate()->first();
            }
            $locked->optimistic_version++;
            $result = ($data['reservation_form'] ?? null) === '1'
                ? $this->persistReservation($currentActor, $locked, $data)
                : match ($locked->type) {
                    'Facility' => $this->persistFacility($currentActor, $locked, $data),
                    'Service' => $this->persistService($currentActor, $locked, $data),
                    default => $this->persistEquipment($currentActor, $locked, $data),
                };
            if ($previousStatus !== 'Draft') {
                $result->forceFill(['status' => 'Draft', 'submitted_at' => null])->save();
                if ($child = $result->linkedChild()->first()) {
                    $child->forceFill(['status' => 'Draft', 'submitted_at' => null,
                        'revision_number' => $result->revision_number, 'workflow_round' => $result->workflow_round,
                        'optimistic_version' => $child->optimistic_version + 1])->save();
                }
                RequestEvent::create(['request_id' => $result->id, 'actor_id' => $currentActor->id,
                    'event_type' => 'request.revision_started', 'from_status' => $previousStatus,
                    'to_status' => 'Draft', 'details' => ['revision_number' => $result->revision_number,
                        'workflow_round' => $result->workflow_round], 'occurred_at' => now()]);
                AuditEvent::create(['actor_id' => $currentActor->id, 'actor_role_snapshot' => $currentActor->role?->code,
                    'actor_department_snapshot' => $currentActor->department?->code, 'action' => 'request.revision_started',
                    'auditable_type' => SpaceRequest::class, 'auditable_id' => $result->id, 'outcome' => 'success',
                    'details' => ['previous_status' => $previousStatus, 'revision_number' => $result->revision_number,
                        'workflow_round' => $result->workflow_round], 'correlation_id' => (string) Str::uuid(),
                    'occurred_at' => now()]);
            }

            return $result->fresh();
        });
    }

    public function deleteDraft(User $actor, SpaceRequest $request): void
    {
        abort_unless($actor->can('delete', $request), 403);

        DB::transaction(function () use ($actor, $request): void {
            $parent = SpaceRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();
            $currentActor = User::query()->with(['role', 'department'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
            abort_unless($currentActor->active && $currentActor->hasVerifiedEmail(), 403);
            abort_unless($currentActor->can('delete', $parent), 403);
            $child = SpaceRequest::query()->where('parent_request_id', $parent->id)->lockForUpdate()->first();
            if ($child && ($child->status !== 'Draft' || $child->type !== 'Equipment' || (int) $child->requester_id !== (int) $currentActor->id)) {
                $this->invalid('request', 'This draft has protected linked-request history and cannot be deleted.');
            }
            if ($child && $parent->type !== 'Facility') {
                $this->invalid('request', 'This draft has an invalid linked-request relationship and cannot be deleted.');
            }
            if ($parent->type === 'Facility' && DB::table('request_items')->where('request_id', $parent->id)->exists()) {
                $this->invalid('request', 'Facility equipment allocations require reconciliation before deletion.');
            }

            $ids = array_values(array_filter([$parent->id, $child?->id]));
            foreach (['approval_actions', 'request_approvals', 'appeals', 'notifications', 'idempotency_keys', 'equipment_incidents'] as $table) {
                if (DB::table($table)->whereIn('request_id', $ids)->exists()) {
                    $this->invalid('request', 'This draft has protected operational history and cannot be deleted.');
                }
            }
            if (DB::table('request_events')->whereIn('request_id', $ids)
                ->whereNotIn('event_type', ['document.uploaded', 'document.replaced'])->exists()) {
                $this->invalid('request', 'This draft has protected operational history and cannot be deleted.');
            }
            if (DB::table('request_items')->whereIn('request_id', $ids)
                ->where(fn ($query) => $query->where('released_quantity', '>', 0)->orWhere('returned_quantity', '>', 0)->orWhere('lost_quantity', '>', 0))
                ->exists()) {
                $this->invalid('request', 'This draft has equipment movement history and cannot be deleted.');
            }
            if (DB::table('equipment_movements')->whereIn('request_item_id', DB::table('request_items')->whereIn('request_id', $ids)->select('id'))->exists()) {
                $this->invalid('request', 'This draft has equipment movement history and cannot be deleted.');
            }

            $documentIds = DB::table('request_documents')->whereIn('request_id', $ids)->pluck('id');
            $versionIds = DB::table('document_versions')->whereIn('document_id', $documentIds)->pluck('id');
            if (DB::table('approval_action_documents')->whereIn('document_version_id', $versionIds)->exists()) {
                $this->invalid('request', 'This draft has protected signed-document history.');
            }
            $attachments = DB::table('attachments')->whereIn('document_version_id', $versionIds)->get(['id', 'disk', 'path']);
            if (DB::table('signature_versions')->whereIn('attachment_id', $attachments->pluck('id'))->exists()) {
                $this->invalid('request', 'This draft has protected signature history.');
            }
            DB::table('request_documents')->whereIn('id', $documentIds)->update(['current_version_id' => null]);
            DB::table('attachments')->whereIn('document_version_id', $versionIds)->delete();
            DB::table('document_versions')->whereIn('id', $versionIds)->delete();
            DB::table('request_documents')->whereIn('id', $documentIds)->delete();
            DB::table('request_events')->whereIn('request_id', $ids)->delete();
            DB::table('request_items')->whereIn('request_id', $ids)->delete();
            $parent->facilities()->detach();
            $child?->delete();
            $parent->delete();

            DB::afterCommit(function () use ($attachments): void {
                foreach ($attachments as $attachment) {
                    if ($attachment->disk === 'local' && str_starts_with($attachment->path, 'request-documents/')) {
                        Storage::disk('local')->delete($attachment->path);
                    }
                }
            });

            AuditEvent::create([
                'actor_id' => $currentActor->id,
                'actor_role_snapshot' => $currentActor->role?->code,
                'actor_department_snapshot' => $currentActor->department?->code,
                'action' => 'request_draft.deleted',
                'auditable_type' => SpaceRequest::class,
                'auditable_id' => $parent->id,
                'outcome' => 'success',
                'details' => ['reference' => $parent->public_reference, 'type' => $parent->type, 'linked_equipment_deleted' => $child !== null],
                'correlation_id' => (string) Str::uuid(),
                'occurred_at' => now(),
            ]);
        });
    }

    private function persistFacility(User $actor, ?SpaceRequest $request, array $data): SpaceRequest
    {
        $this->validateTimes($data, 'Facility');
        $checkAvailability = ($data['intent'] ?? null) !== 'draft';
        $equipmentProvided = array_key_exists('equipment_items', $data) || array_key_exists('items', $data)
            || array_key_exists('equipment_groups', $data) || array_key_exists('items_present', $data);
        $equipment = $equipmentProvided
            ? $this->equipmentItems($actor, $request, $data, $checkAvailability)
            : $this->existingLinkedItems($request);
        $facilityIds = $this->facilityIds($data);
        $ids = array_merge($facilityIds, array_keys($equipment));
        $resources = $this->locks->lockResources($ids);
        $facilities = collect($facilityIds)->map(fn (int $id) => $resources->get($id));
        if ($facilities->contains(fn ($facility) => ! $facility || $facility->kind !== 'Facility' || ! $facility->active || ! $facility->office?->active)) {
            $this->invalid('facility_resource_id', 'Every selected facility must be active and assigned to an active office.');
        }
        foreach ($equipment as $id => $quantity) {
            $resource = $resources->get($id);
            if (! $resource || $resource->kind !== 'Equipment' || ! $resource->active) {
                $this->invalid('equipment_items', 'Every selected equipment resource must be active equipment.');
            }
            if ($quantity < 1) {
                $this->invalid('equipment_items', 'Equipment quantities must be positive.');
            }
        }
        $primaryFacilityId = $facilityIds[0] ?? 0;
        $request ??= new SpaceRequest(['public_reference' => 'SP-'.strtoupper(Str::random(12)), 'type' => 'Facility', 'status' => 'Draft', 'applied_on' => now()->toDateString()]);
        $this->fillIdentity($request, $actor);
        $request->fill($this->commonData($data, $request) + ['type' => 'Facility', 'facility_resource_id' => $primaryFacilityId ?: null]);
        $request->save();
        $request->facilities()->sync($facilityIds);
        $this->validateFacilities($actor, $request, $facilities, $checkAvailability);
        $this->persistLinkedEquipment($actor, $request, $equipment, $checkAvailability, $facilityIds);

        return $request->fresh(['facilityResource', 'facilities.office', 'linkedChild.items.resource']);
    }

    private function persistReservation(User $actor, ?SpaceRequest $request, array $data): SpaceRequest
    {
        $hasFacilities = $this->facilityIds($data) !== [];
        if ($request && $hasFacilities && $request->type === 'Equipment') {
            $request->items()->delete();
        } elseif ($request && ! $hasFacilities && $request->type === 'Facility') {
            $this->persistLinkedEquipment($actor, $request, [], ($data['intent'] ?? null) !== 'draft');
            $request->facilities()->sync([]);
        }

        return $hasFacilities
            ? $this->persistFacility($actor, $request, $data)
            : $this->persistEquipment($actor, $request, $data);
    }

    private function persistEquipment(User $actor, ?SpaceRequest $request, array $data): SpaceRequest
    {
        $this->validateTimes($data, 'Equipment');
        $itemsProvided = array_key_exists('items', $data) || array_key_exists('equipment_groups', $data)
            || array_key_exists('items_present', $data);
        $items = $itemsProvided
            ? $this->equipmentItems($actor, $request, $data, ($data['intent'] ?? null) !== 'draft')
            : $this->existingItems($request);
        $resources = $this->locks->lockResources(array_keys($items));
        foreach ($items as $id => $quantity) {
            $resource = $resources->get($id);
            if (! $resource || $resource->kind !== 'Equipment' || ! $resource->active) {
                $this->invalid('items', 'Every selected resource must be active equipment.');
            }
            if ($resource->borrow_mode === 'facility_only') {
                $this->invalid('items', 'Facility-only equipment must be reserved through its assigned facility.');
            }
            if ($quantity < 1) {
                $this->invalid('items', 'Equipment quantities must be positive.');
            }
        }
        $request ??= new SpaceRequest(['public_reference' => 'SP-'.strtoupper(Str::random(12)), 'type' => 'Equipment', 'status' => 'Draft', 'applied_on' => now()->toDateString()]);
        $this->fillIdentity($request, $actor);
        $data['classification'] ??= 'NonAcademic';
        $request->fill($this->commonData($data, $request) + ['type' => 'Equipment', 'facility_resource_id' => null]);
        $request->save();
        $this->syncItems($request, $items);
        $this->validateEquipment($actor, $request, $resources, $items, ($data['intent'] ?? null) !== 'draft');

        return $request->fresh(['items.resource']);
    }

    private function persistService(User $actor, ?SpaceRequest $request, array $data): SpaceRequest
    {
        $this->validateTimes($data, 'Service');
        $resourceId = (int) ($data['service_resource_id'] ?? 0);
        $resources = $this->locks->lockResources(array_filter([$resourceId]));
        $service = $resources->get($resourceId);
        if ($resourceId > 0 && ! $service) {
            $this->invalid('service_resource_id', 'Select an active Lights/Sounds technical service.');
        }
        if ($service) {
            $service->loadMissing('office.managerRole');
            if ($service->kind !== 'Service' || ! $service->active
                || ! $service->office?->active
                || $service->office->code !== 'LIGHTS_SOUNDS'
                || $service->office->managerRole?->code !== 'isso_lights_sounds') {
                $this->invalid('service_resource_id', 'Select an active Lights/Sounds technical service.');
            }
        }

        $request ??= new SpaceRequest(['public_reference' => 'SP-'.strtoupper(Str::random(12)), 'type' => 'Service', 'status' => 'Draft', 'applied_on' => now()->toDateString()]);
        $this->fillIdentity($request, $actor);
        $request->fill($this->commonData($data, $request) + [
            'type' => 'Service',
            'facility_resource_id' => null,
            'service_resource_id' => $service?->id,
        ]);
        $request->save();
        $request->items()->delete();
        $this->validateService($actor, $request, $service);

        return $request->fresh(['serviceResource.office']);
    }

    private function persistLinkedEquipment(User $actor, SpaceRequest $parent, array $items, bool $checkAvailability = true, array $facilityIds = []): void
    {
        $child = $parent->linkedChild()->lockForUpdate()->first();
        if ($items === []) {
            if ($child) {
                $child->items()->delete();
                if (! $child->documents()->exists() && ! $child->events()->exists()
                    && ! $child->approvals()->exists() && ! $child->approvalActions()->exists()) {
                    $child->delete();
                }
            }

            return;
        }
        $child ??= new SpaceRequest(['public_reference' => 'SP-'.strtoupper(Str::random(12)), 'type' => 'Equipment', 'status' => 'Draft', 'applied_on' => now()->toDateString(), 'parent_request_id' => $parent->id]);
        $this->fillIdentity($child, $actor);
        $child->fill(['type' => 'Equipment', 'parent_request_id' => $parent->id, 'title' => $parent->title, 'purpose' => $parent->purpose, 'location' => $parent->location, 'starts_at' => $parent->starts_at, 'ends_at' => $parent->ends_at, 'status' => 'Draft']);
        $child->save();
        $this->syncItems($child, $items);
        $this->validateEquipment($actor, $child, Resource::query()->whereIn('id', array_keys($items))->get()->keyBy('id'), $items, $checkAvailability, $facilityIds);
    }

    private function facilityIds(array $data): array
    {
        if (array_key_exists('facility_resource_ids', $data)) {
            return array_values(array_unique(array_filter(array_map('intval', $data['facility_resource_ids'] ?? []))));
        }
        $primary = (int) ($data['facility_resource_id'] ?? 0);
        $additional = array_map('intval', $data['additional_facility_resource_ids'] ?? []);

        return array_values(array_unique(array_filter(array_merge([$primary], $additional))));
    }

    private function validateFacilities(User $actor, SpaceRequest $request, $facilities, bool $checkAvailability = true): void
    {
        if (! $checkAvailability || $facilities->isEmpty() || ! $request->starts_at || ! $request->ends_at) {
            return;
        }
        $context = ReservationEditContext::authorize($actor, $request);
        foreach ($facilities as $facility) {
            $result = $this->availability->facility($facility, $request->starts_at, $request->ends_at, $context);
            if (! $result->available) {
                $this->invalid('facility_resource_id', $result->conflicts[0]->message);
            }
        }
    }

    private function validateEquipment(User $actor, SpaceRequest $request, $resources, array $items, bool $checkAvailability = true, array $facilityIds = []): void
    {
        foreach ($items as $id => $quantity) {
            $resource = $resources instanceof Collection ? $resources->get($id) : $resources->get($id);
            $allowFacilityRestricted = $resource && $resource->borrow_mode === 'facility_only'
                && in_array((int) $resource->facility_resource_id, array_map('intval', $facilityIds), true);
            if ($resource && $resource->borrow_mode === 'facility_only' && ! $allowFacilityRestricted) {
                $this->invalid('items', 'Facility-only equipment must be requested with its assigned facility.');
            }
        }
        if (! $checkAvailability || ! $request->starts_at || ! $request->ends_at || $items === []) {
            return;
        }
        $context = $request->parent_request_id ? ReservationEditContext::authorize($actor, $request->parent) : ReservationEditContext::authorize($actor, $request);
        foreach ($items as $id => $quantity) {
            $resource = $resources->get($id);
            $allowFacilityRestricted = $resource && $resource->borrow_mode === 'facility_only'
                && in_array((int) $resource->facility_resource_id, array_map('intval', $facilityIds), true);
            $result = $this->availability->equipment($resource, $request->starts_at, $request->ends_at, $context, [], $allowFacilityRestricted);
            if (! $result->reservable || $quantity > $result->available) {
                $this->invalid('items', $result->conflicts[0]->message ?? 'The requested quantity is not available for the selected period.');
            }
        }
    }

    private function validateService(User $actor, SpaceRequest $request, ?Resource $service): void
    {
        if (! $service || ! $request->starts_at || ! $request->ends_at) {
            return;
        }
        $context = ReservationEditContext::authorize($actor, $request);
        $result = $this->availability->service($service, $request->starts_at, $request->ends_at, $context);
        if (! $result->available) {
            $this->invalid('service_resource_id', $result->conflicts[0]->message);
        }
    }

    private function syncItems(SpaceRequest $request, array $items): void
    {
        $request->items()->delete();
        foreach ($items as $resourceId => $quantity) {
            $request->items()->create(['resource_id' => $resourceId, 'requested_quantity' => $quantity]);
        }
    }

    private function existingLinkedItems(?SpaceRequest $request): array
    {
        if (! $request?->exists) {
            return [];
        }
        $child = $request->linkedChild()->with('items')->first();

        return $child?->items->mapWithKeys(fn (RequestItem $item) => [(int) $item->resource_id => (int) $item->requested_quantity])->all() ?? [];
    }

    private function existingItems(?SpaceRequest $request): array
    {
        if (! $request?->exists) {
            return [];
        }

        return $request->items()->get()->mapWithKeys(fn (RequestItem $item) => [(int) $item->resource_id => (int) $item->requested_quantity])->all();
    }

    private function items(array $items): array
    {
        $result = [];
        foreach ($items as $key => $item) {
            $id = is_array($item) ? (int) ($item['resource_id'] ?? 0) : (int) $key;
            $quantity = is_array($item) ? (int) ($item['quantity'] ?? 0) : (int) $item;
            if ($quantity < 0) {
                $this->invalid('items', 'Equipment quantities cannot be negative.');
            }
            if ($quantity === 0) {
                continue;
            }
            $result[$id] = ($result[$id] ?? 0) + $quantity;
        }
        unset($result[0]);

        return $result;
    }

    private function equipmentItems(User $actor, ?SpaceRequest $request, array $data, bool $checkAvailability): array
    {
        $items = $this->items($data['equipment_items'] ?? $data['items'] ?? []);
        $groups = $data['equipment_groups'] ?? [];
        if (! is_array($groups) || $groups === []) {
            return $items;
        }

        $context = null;
        $facilityIds = $this->facilityIds($data);
        if ($checkAvailability && $request && filled($data['starts_at'] ?? null) && filled($data['ends_at'] ?? null)) {
            $context = ReservationEditContext::authorize($actor, $request);
        }

        foreach ($groups as $representativeId => $quantity) {
            $representativeId = (int) $representativeId;
            $quantity = (int) $quantity;
            if ($quantity < 0) {
                $this->invalid('equipment_groups', 'Equipment quantities cannot be negative.');
            }
            if ($quantity === 0) {
                continue;
            }

            $members = $this->equipmentCatalog->members($representativeId);
            if ($members->isEmpty() || (int) $members->first()->id !== $representativeId) {
                $this->invalid('equipment_groups', 'A selected equipment group is no longer available.');
            }

            $capacities = $members->mapWithKeys(function (Resource $resource) use ($checkAvailability, $context, $data): array {
                if ($checkAvailability && filled($data['starts_at'] ?? null) && filled($data['ends_at'] ?? null)) {
                    $available = $this->availability->equipment(
                        $resource,
                        $data['starts_at'],
                        $data['ends_at'],
                        $context,
                        [],
                        $resource->borrow_mode === 'facility_only'
                            && in_array((int) $resource->facility_resource_id, array_map('intval', $facilityIds), true),
                    )->available;
                } else {
                    $available = $this->inventory->inventoryFor($resource)['available'];
                }

                return [(int) $resource->id => (int) $available];
            });

            if ($quantity > $capacities->sum()) {
                $this->invalid('equipment_groups', 'The requested quantity exceeds the selected equipment group availability.');
            }

            $remaining = $quantity;
            foreach ($capacities as $resourceId => $available) {
                $allocated = min($remaining, $available);
                if ($allocated > 0) {
                    $items[$resourceId] = ($items[$resourceId] ?? 0) + $allocated;
                    $remaining -= $allocated;
                }
                if ($remaining === 0) {
                    break;
                }
            }
        }

        return $items;
    }

    private function commonData(array $data, ?SpaceRequest $request = null): array
    {
        return ['title' => $data['title'] ?? null, 'purpose' => $data['purpose'] ?? $request?->purpose,
            // Location is no longer collected by request forms. Keep legacy values when an existing request is saved or revised.
            'location' => array_key_exists('location', $data) ? $data['location'] : $request?->location,
            'classification' => $data['classification'] ?? null, 'hide_event_details' => (bool) ($data['hide_event_details'] ?? false), 'starts_at' => $this->time($data['starts_at'] ?? null), 'ends_at' => $this->time($data['ends_at'] ?? null)];
    }

    private function fillIdentity(SpaceRequest $request, User $actor): void
    {
        $request->requester_id = $actor->id;
        $request->department_id = $actor->department_id;
        $request->requester_name_snapshot = $actor->name;
        $request->requester_role_snapshot = $actor->role?->code ?? '';
        $request->department_snapshot = $actor->department?->name ?? '';
    }

    private function currentRequester(User $actor): User
    {
        $current = User::query()->with(['role', 'department'])->whereKey($actor->id)->lockForUpdate()->firstOrFail();
        abort_unless($current->active && $current->hasVerifiedEmail()
            && in_array($current->role?->code, ['student', 'adviser', 'dean'], true)
            && $current->department_id !== null, 403);

        return $current;
    }

    private function time(mixed $value): ?CarbonImmutable
    {
        return $value ? CarbonImmutable::parse($value, config('app.timezone')) : null;
    }

    private function validateTimes(array $data, string $kind): void
    {
        if (($data['intent'] ?? null) === 'draft') {
            return;
        }
        $errors = app(ReservationTimePolicy::class)->errors($data['starts_at'] ?? null, $data['ends_at'] ?? null, $kind);
        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function invalid(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
