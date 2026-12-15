<?php

namespace App\Services;

use App\Models\EquipmentIncident;
use App\Models\EquipmentMovement;
use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Support\AvailabilityConflict;
use App\Support\AvailabilityResult;
use App\Support\EquipmentAccountabilityStatus;
use App\Support\EquipmentAvailabilityResult;
use App\Support\RequestStatus;
use App\Support\ReservationEditContext;
use App\Support\ReservationInterval;
use Illuminate\Support\Collection;
use InvalidArgumentException;

final class AvailabilityService
{
    public function __construct(private readonly ResourceManagementService $inventory) {}

    public function facility(int|Resource $resource, mixed $startsAt, mixed $endsAt, ?ReservationEditContext $editContext = null): AvailabilityResult
    {
        $resource = Resource::query()->when(\DB::transactionLevel() > 0, fn ($query) => $query->lockForUpdate())->find($resource instanceof Resource ? $resource->id : $resource);
        $conflicts = [];
        if (! $resource) {
            return new AvailabilityResult(false, [new AvailabilityConflict('RESOURCE_NOT_FOUND', 'The selected facility is not available.')]);
        }
        if ($resource->kind !== 'Facility') {
            $conflicts[] = new AvailabilityConflict('WRONG_RESOURCE_KIND', 'The selected resource is not a facility.');
        }
        if (! $resource->active) {
            $conflicts[] = new AvailabilityConflict('RESOURCE_INACTIVE', 'The selected facility is inactive.');
        }
        try {
            $candidate = ReservationInterval::from($startsAt, $endsAt);
        } catch (InvalidArgumentException) {
            return new AvailabilityResult(false, [new AvailabilityConflict('INVALID_INTERVAL', 'Enter a valid start and end time.')]);
        }
        if ($resource->kind !== 'Facility') {
            return new AvailabilityResult(false, $conflicts);
        }

        $requests = SpaceRequest::query()->from(\DB::raw('requests FORCE INDEX (requests_status_starts_at_ends_at_index)'))
            ->where(function ($query) use ($resource): void {
                $query->where('facility_resource_id', $resource->id)
                    ->orWhereExists(fn ($subquery) => $subquery->selectRaw('1')
                        ->from('request_facilities')
                        ->whereColumn('request_facilities.request_id', 'requests.id')
                        ->where('request_facilities.resource_id', $resource->id));
            })->whereIn('status', RequestStatus::FACILITY_BLOCKING)
            ->when(\DB::transactionLevel() > 0, fn ($query) => $query->lockForUpdate())->get(['id', 'starts_at', 'ends_at']);
        $excludedIds = $editContext?->requestIds() ?? [];
        foreach ($requests as $request) {
            if (in_array($request->id, $excludedIds, true)) {
                continue;
            }
            if ($request->starts_at === null || $request->ends_at === null) {
                $conflicts[] = new AvailabilityConflict('FACILITY_ALLOCATION_INTERVAL_INVALID', 'An existing facility reservation has an invalid interval.');

                continue;
            }
            try {
                $existing = ReservationInterval::from($request->starts_at, $request->ends_at);
            } catch (InvalidArgumentException) {
                $conflicts[] = new AvailabilityConflict('FACILITY_ALLOCATION_INTERVAL_INVALID', 'An existing facility reservation has an invalid interval.');

                continue;
            }
            if ($candidate->overlaps($existing)) {
                $conflicts[] = new AvailabilityConflict('FACILITY_REQUEST_CONFLICT', 'The facility is already reserved for the selected period.');
            }
        }
        foreach ($resource->unavailability()->where('active', true)->when(\DB::transactionLevel() > 0, fn ($query) => $query->lockForUpdate())->get(['starts_at', 'ends_at']) as $block) {
            try {
                $existing = ReservationInterval::from($block->starts_at, $block->ends_at);
            } catch (InvalidArgumentException) {
                $conflicts[] = new AvailabilityConflict('FACILITY_RESTRICTION_INTERVAL_INVALID', 'A facility restriction has an invalid interval.');

                continue;
            }
            if ($candidate->overlaps($existing)) {
                $conflicts[] = new AvailabilityConflict('FACILITY_RESTRICTION_CONFLICT', 'The facility is unavailable for part of the selected period.');
            }
        }
        foreach ($resource->scheduleBlocks()->where('active', true)->when(\DB::transactionLevel() > 0, fn ($query) => $query->lockForUpdate())->get(['starts_at', 'ends_at']) as $block) {
            try {
                $existing = ReservationInterval::from($block->starts_at, $block->ends_at);
            } catch (InvalidArgumentException) {
                $conflicts[] = new AvailabilityConflict('FACILITY_BOOKING_INTERVAL_INVALID', 'An institutional facility booking has an invalid interval.');

                continue;
            }
            if ($candidate->overlaps($existing)) {
                $conflicts[] = new AvailabilityConflict('FACILITY_BOOKING_CONFLICT', 'The facility has an institutional booking for part of the selected period.');
            }
        }

        return new AvailabilityResult($conflicts === [], $conflicts);
    }

    public function service(int|Resource $resource, mixed $startsAt, mixed $endsAt, ?ReservationEditContext $editContext = null): AvailabilityResult
    {
        $resource = Resource::query()->when(\DB::transactionLevel() > 0, fn ($query) => $query->lockForUpdate())
            ->find($resource instanceof Resource ? $resource->id : $resource);
        $resource?->loadMissing('office');
        if (! $resource || $resource->kind !== 'Service' || ! $resource->active || ! $resource->office?->active) {
            return new AvailabilityResult(false, [new AvailabilityConflict('SERVICE_NOT_AVAILABLE', 'The selected technical service is unavailable.')]);
        }

        try {
            $candidate = ReservationInterval::from($startsAt, $endsAt);
        } catch (InvalidArgumentException) {
            return new AvailabilityResult(false, [new AvailabilityConflict('INVALID_INTERVAL', 'Enter a valid start and end time.')]);
        }

        $conflicts = [];
        $requests = SpaceRequest::query()->where('service_resource_id', $resource->id)
            ->whereIn('status', RequestStatus::BLOCKING)
            ->when(\DB::transactionLevel() > 0, fn ($query) => $query->lockForUpdate())
            ->get(['id', 'starts_at', 'ends_at']);
        $excludedIds = $editContext?->requestIds() ?? [];
        foreach ($requests as $request) {
            if (in_array((int) $request->id, $excludedIds, true)) {
                continue;
            }
            if (! $request->starts_at || ! $request->ends_at) {
                $conflicts[] = new AvailabilityConflict('SERVICE_INTERVAL_INVALID', 'An existing service request has an invalid interval.');

                continue;
            }
            try {
                $existing = ReservationInterval::from($request->starts_at, $request->ends_at);
            } catch (InvalidArgumentException) {
                $conflicts[] = new AvailabilityConflict('SERVICE_INTERVAL_INVALID', 'An existing service request has an invalid interval.');

                continue;
            }
            if ($candidate->overlaps($existing)) {
                $conflicts[] = new AvailabilityConflict('SERVICE_REQUEST_CONFLICT', 'The technical service is already assigned for the selected period.');
            }
        }

        return new AvailabilityResult($conflicts === [], $conflicts);
    }

    public function equipment(int|Resource $resource, mixed $startsAt, mixed $endsAt, ?ReservationEditContext $editContext = null, array $excludedRequestIds = [], bool $allowFacilityRestricted = false): EquipmentAvailabilityResult
    {
        $resource = Resource::query()->when(\DB::transactionLevel() > 0, fn ($query) => $query->lockForUpdate())->find($resource instanceof Resource ? $resource->id : $resource);
        if (! $resource) {
            return new EquipmentAvailabilityResult(0, 0, 0, 0, 0, 0, 0, 0, false, [new AvailabilityConflict('RESOURCE_NOT_FOUND', 'The selected equipment is not available.')]);
        }
        $conflicts = [];
        try {
            $candidate = ReservationInterval::from($startsAt, $endsAt);
        } catch (InvalidArgumentException) {
            return new EquipmentAvailabilityResult((int) $resource->total_quantity, (int) $resource->unavailable_quantity, 0, 0, 0, 0, 0, 0, false, [new AvailabilityConflict('INVALID_INTERVAL', 'Enter a valid start and end time.')]);
        }
        if ($resource->kind !== 'Equipment') {
            $conflicts[] = new AvailabilityConflict('WRONG_RESOURCE_KIND', 'The selected resource is not equipment.');
        }
        if (! $resource->active) {
            $conflicts[] = new AvailabilityConflict('RESOURCE_INACTIVE', 'The selected equipment is inactive.');
        }
        if ($resource->kind === 'Equipment' && $resource->borrow_mode === 'facility_only' && ! $allowFacilityRestricted) {
            $conflicts[] = new AvailabilityConflict('FACILITY_ONLY_EQUIPMENT', 'Facility-only equipment may be reserved only through its assigned facility.');
        }
        $borrowed = 0;
        $expiredUnissuedHolds = 0;
        $temporary = [];
        $reserved = [];
        $items = $resource->requestItems()->when(\DB::transactionLevel() > 0, fn ($query) => $query->lockForUpdate())->get();
        $this->attachCurrentRequests($items);
        $excludedRequestIds = array_values(array_unique(array_map('intval', array_merge($editContext?->requestIds() ?? [], $excludedRequestIds))));
        foreach ($items as $item) {
            $request = $item->request;
            if (! $request || ! $this->validItem($item, $resource->id, $conflicts)) {
                continue;
            }
            if (($item->fulfillment_status ?? 'Active') === 'Excluded') {
                continue;
            }
            if ($request->type === 'Facility') {
                $conflicts[] = new AvailabilityConflict('PARENT_OWNS_EQUIPMENT', 'Equipment allocations must be owned by the linked equipment request.');

                continue;
            }
            if ($request->parent_request_id !== null && (! $request->parent || $request->parent->type !== 'Facility' || $request->parent->parent_request_id !== null)) {
                $conflicts[] = new AvailabilityConflict('INVALID_LINKED_REQUEST', 'A linked equipment request has an invalid parent relationship.');

                continue;
            }
            $effective = $request->parent ?? $request;
            if (in_array((int) $request->id, $excludedRequestIds, true) || in_array((int) $effective->id, $excludedRequestIds, true)) {
                continue;
            }
            $reservesQuantity = $request->parent_request_id !== null
                ? RequestStatus::reservesLinkedEquipment($effective->status)
                : RequestStatus::reservesEquipment($effective->status);
            $expiredUnissuedHold = false;
            if ($effective->type === 'Equipment') {
                $borrowed += EquipmentAccountabilityStatus::physicalOutstanding($item);
                $requestedQuantity = (int) $item->requested_quantity;
                $hasAllocation = (int) $item->released_quantity > 0 || $item->movements->contains('type', 'release');
                if ($hasAllocation) {
                    $reservedQuantity = $reservesQuantity
                        ? max(0, $requestedQuantity - (int) $item->released_quantity)
                        : 0;
                } else {
                    $movements = $item->movements->unique(fn ($movement) => filled($movement->idempotency_key)
                        ? $movement->actor_id.':'.$movement->idempotency_key : 'movement:'.$movement->id);
                    $returned = min($requestedQuantity, max((int) $item->returned_quantity, (int) $movements->where('type', 'return')->sum('quantity')));
                    $lost = min($requestedQuantity - $returned, max((int) $item->lost_quantity, (int) $movements->where('type', 'loss')->sum('quantity')));
                    $neverCollected = min($requestedQuantity - $returned - $lost, (int) $movements->where('type', 'never_collected')->sum('quantity'));
                    $unreleased = max(0, $requestedQuantity - $returned - $lost - $neverCollected);
                    $reservedQuantity = $reservesQuantity ? $unreleased : 0;
                }
                // When the reservation interval ends, keep the unresolved hold
                // without recording that the equipment was physically borrowed.
                if ($reservesQuantity && $effective->ends_at?->lte(now())) {
                    $expiredUnissuedHolds += $reservedQuantity;

                    continue;
                }
            } else {
                $hasAllocation = (int) $item->released_quantity > 0 || $item->movements->contains('type', 'release');
                $recoveredCount = (int) $item->movements()->unitRecoveries()->sum('quantity');
                $returnCount = (int) $item->returned_quantity;
                $lostCount = (int) $item->lost_quantity;
                if ($hasAllocation) {
                    $borrowed += max(0, (int) $item->released_quantity - $returnCount - $lostCount + $recoveredCount);
                    $reservedQuantity = $reservesQuantity
                        ? max(0, (int) $item->requested_quantity - (int) $item->released_quantity)
                        : 0;
                } else {
                    $returnCount += $item->movements->whereIn('type', ['return', 'never_collected'])->sum('quantity');
                    $lostCount = max(0, $lostCount + $item->movements->where('type', 'loss')->sum('quantity') - $recoveredCount);
                    $unreleased = max(0, (int) $item->requested_quantity - $returnCount - $lostCount);
                    $reservedQuantity = $reservesQuantity ? $unreleased : 0;
                    if ($reservesQuantity && $effective->ends_at?->lte(now())) {
                        $expiredUnissuedHolds += $reservedQuantity;
                        $expiredUnissuedHold = true;
                    }
                }
            }
            if ($reservedQuantity === 0 && (! $reservesQuantity || ($effective->starts_at !== null && $effective->ends_at !== null))) {
                continue;
            }
            if ($effective->starts_at === null || $effective->ends_at === null) {
                $conflicts[] = new AvailabilityConflict('ALLOCATION_INTERVAL_MISSING', 'An equipment allocation is missing its reservation interval.');

                continue;
            }
            try {
                $interval = ReservationInterval::from($effective->starts_at, $effective->ends_at);
            } catch (InvalidArgumentException) {
                $conflicts[] = new AvailabilityConflict('ALLOCATION_INTERVAL_INVALID', 'An equipment allocation has an invalid reservation interval.');

                continue;
            }
            $intersection = $candidate->intersection($interval);
            if ($intersection && ! $expiredUnissuedHold) {
                $reserved[] = ['interval' => $intersection, 'quantity' => $reservedQuantity];
            }
        }
        foreach ($resource->unavailability()->where('active', true)->when(\DB::transactionLevel() > 0, fn ($query) => $query->lockForUpdate())->get(['starts_at', 'ends_at', 'quantity']) as $block) {
            try {
                $interval = ReservationInterval::from($block->starts_at, $block->ends_at);
            } catch (InvalidArgumentException) {
                $conflicts[] = new AvailabilityConflict('UNAVAILABILITY_INTERVAL_INVALID', 'An equipment restriction has an invalid interval.');

                continue;
            }
            if ($intersection = $candidate->intersection($interval)) {
                $temporary[] = ['interval' => $intersection, 'quantity' => (int) $block->quantity];
            }
        }
        $temporaryPeak = $this->peak($temporary);
        $reservedPeak = $this->peak($reserved);
        $combinedPeak = $this->peak(array_merge($temporary, $reserved));
        $recorded = $this->inventory->inventoryFor($resource);
        if ($recorded['integrity_conflict']) {
            $conflicts[] = new AvailabilityConflict('ALLOCATION_INTEGRITY_CONFLICT', 'Conflicting equipment allocation records require reconciliation.');
        }
        $available = max(0, (int) $resource->total_quantity - (int) $resource->unavailable_quantity
            - $borrowed - $expiredUnissuedHolds - $combinedPeak);
        $reservable = $resource->kind === 'Equipment' && $resource->active && $conflicts === [];
        if (! $reservable) {
            $available = 0;
        }

        return new EquipmentAvailabilityResult((int) $resource->total_quantity, (int) $resource->unavailable_quantity, $borrowed, $temporaryPeak, $reservedPeak, $combinedPeak, (int) $recorded['available'], $available, $reservable, $conflicts);
    }

    private function attachCurrentRequests(Collection $items): void
    {
        $ids = $items->pluck('request_id')->filter()->map(fn ($id) => (int) $id)->unique()->sort()->values();
        if ($ids->isEmpty()) {
            return;
        }
        // Resource locks serialize allocation writers. Lock current equipment-reserving
        // requests, but do not lock other actors' nonblocking drafts: a second
        // submitter may hold its own draft row while waiting for this resource.
        $blockingQuery = SpaceRequest::query()->from(\DB::raw('requests FORCE INDEX (requests_status_starts_at_ends_at_index)'))->whereIn('id', $ids)
            ->where(function ($query): void {
                $query->whereIn('status', RequestStatus::EQUIPMENT_RESERVING)
                    ->orWhere(fn ($linked) => $linked->where('status', 'Awaiting Requester Decision')->whereNotNull('parent_request_id'));
            })->orderBy('id');
        if (\DB::transactionLevel() > 0) {
            $blockingQuery->lockForUpdate();
        }
        $blocking = $blockingQuery->get()->keyBy('id');
        $otherIds = $ids->diff($blocking->keys())->values();
        $requests = $otherIds->isEmpty() ? collect() : SpaceRequest::query()->whereIn('id', $otherIds)->orderBy('id')->get()->keyBy('id');
        $requests = $blocking->union($requests);
        $parentIds = $requests->pluck('parent_request_id')->filter()->map(fn ($id) => (int) $id)->unique()->sort()->values();
        $parents = collect();
        if ($parentIds->isNotEmpty()) {
            $blockingParentsQuery = SpaceRequest::query()->from(\DB::raw('requests FORCE INDEX (requests_status_starts_at_ends_at_index)'))->whereIn('id', $parentIds)
                ->whereIn('status', RequestStatus::FACILITY_BLOCKING)->orderBy('id');
            if (\DB::transactionLevel() > 0) {
                $blockingParentsQuery->lockForUpdate();
            }
            $blockingParents = $blockingParentsQuery->get()->keyBy('id');
            $otherParentIds = $parentIds->diff($blockingParents->keys())->values();
            $parents = $otherParentIds->isEmpty() ? collect() : SpaceRequest::query()->whereIn('id', $otherParentIds)->orderBy('id')->get()->keyBy('id');
            $parents = $blockingParents->union($parents);
        }
        foreach ($items as $item) {
            $request = $requests->get((int) $item->request_id);
            if ($request) {
                $request->setRelation('parent', $parents->get((int) $request->parent_request_id));
            }
            $item->setRelation('request', $request);
        }
    }

    private function validItem(object $item, int $resourceId, array &$conflicts): bool
    {
        $requested = (int) $item->requested_quantity;
        $released = (int) $item->released_quantity;
        $returned = (int) $item->returned_quantity;
        $lost = (int) $item->lost_quantity;
        if ($requested < 1 || $released < 0 || $released > $requested || $returned < 0 || $lost < 0 || $returned + $lost > $released) {
            $conflicts[] = new AvailabilityConflict('MOVEMENT_INTEGRITY_CONFLICT', 'Equipment movement quantities are inconsistent.');

            return false;
        }
        $movementQuery = EquipmentMovement::query()->where('request_item_id', $item->id)->orderBy('id');
        $incidentQuery = EquipmentIncident::query()->where('request_item_id', $item->id)->orderBy('id');
        if (\DB::transactionLevel() > 0) {
            $movementQuery->lockForUpdate();
            $incidentQuery->lockForUpdate();
        }
        $movements = $movementQuery->get();
        $movementIds = $movements->pluck('id')->all();
        $movementById = $movements->keyBy('id');
        foreach ($movements as $movement) {
            if ((int) $movement->resource_id !== $resourceId || (int) $movement->request_item_id !== (int) $item->id || (int) $movement->quantity < 1) {
                $conflicts[] = new AvailabilityConflict('MOVEMENT_OWNERSHIP_CONFLICT', 'An equipment movement does not belong to the authoritative allocation.');
            }
        }
        foreach ($incidentQuery->get() as $incident) {
            $movement = $incident->movement_id ? $movementById->get((int) $incident->movement_id) : null;
            if ((int) $incident->request_item_id !== (int) $item->id || (int) $incident->resource_id !== $resourceId || (int) $incident->request_id !== (int) $item->request_id || ($incident->movement_id !== null && ! $movement)) {
                $conflicts[] = new AvailabilityConflict('INCIDENT_OWNERSHIP_CONFLICT', 'An equipment incident does not belong to the authoritative allocation.');
            }
        }

        return true;
    }

    private function peak(array $obligations): int
    {
        $events = [];
        foreach ($obligations as $obligation) {
            $events[] = ['at' => $obligation['interval']->startsAt, 'delta' => (int) $obligation['quantity'], 'order' => 1];
            $events[] = ['at' => $obligation['interval']->endsAt, 'delta' => -(int) $obligation['quantity'], 'order' => 0];
        }
        usort($events, fn ($a, $b) => $a['at']->equalTo($b['at']) ? $a['order'] <=> $b['order'] : ($a['at']->lessThan($b['at']) ? -1 : 1));
        $current = 0;
        $peak = 0;
        foreach ($events as $event) {
            $current += $event['delta'];
            $peak = max($peak, $current);
        }

        return $peak;
    }
}
