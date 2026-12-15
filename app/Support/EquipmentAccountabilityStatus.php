<?php

namespace App\Support;

use App\Models\Request as SpaceRequest;
use App\Models\RequestItem;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

final class EquipmentAccountabilityStatus
{
    public const EARLY_RELEASE_MINUTES = 30;

    public const FILTERS = [
        'awaiting' => 'Pending Return',
        'partial' => 'Partial Return',
        'overdue' => 'Overdue',
        'completed' => 'Completed',
        'incident' => 'With Incident',
    ];

    public static function for(RequestItem $item, SpaceRequest $request): array
    {
        return $request->type === 'Equipment' && $request->parent_request_id === null
            ? self::standalone($item, $request)
            : self::linked($item, $request);
    }

    /** Physical custody survives request status changes, including revocation. */
    public static function physicalOutstanding(RequestItem $item): int
    {
        if ($item->fulfillment_status === 'Excluded') {
            return 0;
        }

        $requested = max(0, (int) $item->requested_quantity);
        $movements = $item->movements->unique(fn ($movement) => filled($movement->idempotency_key)
            ? $movement->actor_id.':'.$movement->idempotency_key : 'movement:'.$movement->id);
        $released = min($requested, max((int) $item->released_quantity,
            (int) $movements->where('type', 'release')->sum('quantity')));
        $returned = min($released, max((int) $item->returned_quantity,
            (int) $movements->where('type', 'return')->sum('quantity')));
        $lost = min(max(0, $released - $returned), max((int) $item->lost_quantity,
            (int) $movements->where('type', 'loss')->sum('quantity')));

        return max(0, $released - $returned - $lost);
    }

    private static function standalone(RequestItem $item, SpaceRequest $request): array
    {
        $requested = (int) $item->requested_quantity;
        $approved = in_array($request->status, ['Approved', 'Completed'], true)
            && $item->fulfillment_status !== 'Excluded' ? $requested : 0;
        $movements = $item->movements->unique(fn ($movement) => filled($movement->idempotency_key)
            ? $movement->actor_id.':'.$movement->idempotency_key : 'movement:'.$movement->id);
        $returns = $movements->where('type', 'return');
        // Historical counters mirror movements where both exist; they are not additional outcomes.
        $released = min($approved, max((int) $item->released_quantity, $movements->where('type', 'release')->sum('quantity')));
        $returned = min($approved, max((int) $item->returned_quantity, $returns->sum('quantity')));
        $damaged = min($returned, $returns->where('item_condition', 'Damaged')->sum('quantity'));
        $good = min($returned - $damaged, $returns->where('item_condition', 'Good')->sum('quantity'));
        $lost = min($approved - $returned, max((int) $item->lost_quantity, $movements->where('type', 'loss')->sum('quantity')));
        $notCollected = min($approved - $returned - $lost, $movements->where('type', 'never_collected')->sum('quantity'));
        $accounted = $returned + $lost + $notCollected;
        $noShow = $request->attendance_status === 'No Show';
        $outstanding = $noShow ? 0 : $approved - $accounted;
        // A return or documented loss settles existing release evidence first. It
        // cannot establish collection of the other units in the reservation.
        $confirmedOutstanding = min($outstanding, max(0, $released - $returned - $lost));
        $unconfirmedOutstanding = $outstanding - $confirmedOutstanding;
        // Historically released items must still pass the existing custody/identity checks.
        $inspectable = $released > 0 ? $confirmedOutstanding : $outstanding;
        $unresolvedIncidents = self::unresolvedIncidents($item);
        $hasIncident = $unresolvedIncidents->isNotEmpty();
        $pastEnd = $request->ends_at?->lt(now()) ?? false;
        $overdue = $pastEnd && $outstanding > 0;

        $label = match (true) {
            $approved === 0 || $noShow => null,
            $outstanding === 0 => $hasIncident ? 'With Incident' : 'Completed',
            $overdue => 'Overdue',
            $returned > 0 => 'Partial Return',
            default => 'Pending Return',
        };
        $tone = match ($label) {
            'Overdue' => 'danger',
            'Partial Return', 'With Incident' => 'warning',
            'Completed' => 'success',
            default => 'neutral',
        };

        return compact('label', 'tone', 'requested', 'approved', 'released', 'returned', 'good', 'damaged',
            'lost', 'notCollected', 'accounted', 'outstanding', 'confirmedOutstanding', 'unconfirmedOutstanding', 'inspectable',
            'hasIncident', 'unresolvedIncidents', 'overdue');
    }

    public static function unresolvedIncidents(RequestItem $item): Collection
    {
        return $item->incidents->whereNull('resolved_at')->whereIn('type', ['Damaged', 'Lost']);
    }

    /** Keep the existing facility-linked semantics and inspection behavior. */
    public static function linked(RequestItem $item, SpaceRequest $request): array
    {
        $requested = (int) $item->requested_quantity;
        $released = (int) $item->released_quantity;
        $returned = (int) $item->returned_quantity;
        $lost = (int) $item->lost_quantity;
        $notCollected = (int) $item->movements->where('type', 'never_collected')->sum('quantity');
        $hasHistoricalAllocation = $released > 0 || $item->movements->contains('type', 'release');
        $returnOnly = ! $hasHistoricalAllocation;
        if (! $hasHistoricalAllocation) {
            // Return-only records do not fabricate allocation or custody. Their
            // accounting balance is derived from approved quantity and the
            // recorded return/loss movements.
            $released = $requested;
            $returned = (int) $item->movements->where('type', 'return')->sum('quantity');
            $lost = (int) $item->movements->where('type', 'loss')->sum('quantity');
        }
        $damaged = (int) $item->incidents->where('type', 'Damaged')->sum('quantity');
        $good = max(0, $returned - $damaged);
        $remaining = max(0, $requested - $released);
        $accounted = $returned + $lost;
        $outstanding = max(0, $released - $accounted - $notCollected);
        $hasIncident = $damaged > 0 || $lost > 0 || $item->incidents->isNotEmpty();
        $overdue = $outstanding > 0 && $request->ends_at?->isPast();

        $label = match (true) {
            $overdue => 'Overdue',
            $returnOnly && $outstanding > 0 && $accounted > 0 => 'Partially Returned',
            $returnOnly && $outstanding > 0 => 'Awaiting Return',
            $released === 0 => 'Awaiting Return',
            $outstanding > 0 && $accounted > 0 => 'Partially Returned',
            $outstanding > 0 => 'Allocated',
            $remaining > 0 && $request->ends_at?->isPast() => 'Overdue',
            $remaining > 0 => 'Awaiting Return',
            $hasIncident => 'Closed with Incident',
            default => 'Returned',
        };

        return compact('label', 'requested', 'released', 'returned', 'good', 'damaged', 'lost', 'notCollected', 'remaining', 'outstanding', 'hasIncident', 'overdue');
    }

    public static function releaseWindow(SpaceRequest $request): array
    {
        $timezone = config('app.timezone');
        $now = CarbonImmutable::now($timezone);
        $startsAt = $request->starts_at?->toImmutable()->setTimezone($timezone);
        $endsAt = $request->ends_at?->toImmutable()->setTimezone($timezone);
        $earliest = $startsAt?->subMinutes(self::EARLY_RELEASE_MINUTES);
        $eligible = $earliest && $endsAt && $now->greaterThanOrEqualTo($earliest) && $now->lessThan($endsAt);
        $reason = null;

        if (! $startsAt || ! $endsAt) {
            $reason = 'The approved reservation and return schedule is incomplete.';
        } elseif ($now->lessThan($earliest)) {
            $reason = 'Allocation opens '.$earliest->format('M j, Y g:i A').' (30 minutes before reservation starts).';
        } elseif ($now->greaterThanOrEqualTo($endsAt)) {
            $reason = 'Release is closed because the approved return deadline has passed.';
        }

        return compact('now', 'earliest', 'endsAt', 'eligible', 'reason');
    }
}
