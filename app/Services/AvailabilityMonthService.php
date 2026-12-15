<?php

namespace App\Services;

use App\Models\Request as SpaceRequest;
use App\Models\Resource;
use App\Support\RequestStatus;
use App\Support\ReservationEditContext;
use App\Support\ReservationTimePolicy;
use Carbon\CarbonImmutable;

final class AvailabilityMonthService
{
    public function __construct(private readonly AvailabilityService $availability, private readonly ReservationTimePolicy $timePolicy) {}

    public function evaluate(string $month, string $mode, ?string $date, ?string $start, ?string $end, string $kind, ?Resource $facility, array $items, ?ReservationEditContext $editContext, bool $priority, ?Resource $service = null, array $additionalFacilities = []): array
    {
        $timezone = $this->timePolicy->timezone();
        $facilities = collect([$facility])->merge($additionalFacilities)->filter()->unique('id')->values()->all();
        $first = CarbonImmutable::createFromFormat('!Y-m', $month, $timezone);
        $opening = $this->timePolicy->opening();
        $closing = $this->timePolicy->closing();
        $days = [];
        for ($day = $first; $day->month === $first->month; $day = $day->addDay()) {
            $dayString = $day->toDateString();
            $dayStart = CarbonImmutable::parse($dayString.' '.$opening, $timezone);
            $dayEnd = CarbonImmutable::parse($dayString.' '.$closing, $timezone);
            $eligible = $dayEnd->greaterThan($dayStart)
                && $this->dayCanContainChoice($dayStart, $dayEnd, $mode, $start, $end, $kind, $facilities, $items, $editContext, $priority, $service);
            $days[] = ['date' => $dayString, 'available' => $eligible];
        }

        $slots = [];
        if ($date !== null && str_starts_with($date, $month.'-')) {
            $dayStart = CarbonImmutable::parse($date.' '.$opening, $timezone);
            $dayEnd = CarbonImmutable::parse($date.' '.$closing, $timezone);
            for ($at = $dayStart; $at->lessThanOrEqualTo($dayEnd); $at = $at->addMinutes(30)) {
                $available = $this->choiceAvailable($at, $dayEnd, $mode, $start, $end, $kind, $facilities, $items, $editContext, $priority, $service);
                $slots[] = ['time' => $at->format('H:i'), 'available' => $available];
            }
        }

        return ['month' => $month, 'days' => $days, 'slots' => $slots, 'suggestion_minutes' => 30];
    }

    private function dayCanContainChoice(CarbonImmutable $opening, CarbonImmutable $closing, string $mode, ?string $start, ?string $end, string $kind, array $facilities, array $items, ?ReservationEditContext $editContext, bool $priority, ?Resource $service): bool
    {
        if ($mode === 'end' && (! $start || strcmp($start, $closing->format('Y-m-d\\TH:i')) >= 0)) {
            return false;
        }
        if ($mode === 'start' && $end && strcmp($end, $opening->format('Y-m-d\\TH:i')) <= 0) {
            return false;
        }
        $boundaries = $this->boundaries($opening, $closing, $facilities, $items, $editContext, $service);
        if ($mode === 'start' && $end) {
            $endPoint = CarbonImmutable::parse($end, $this->timePolicy->timezone())->subMinute();
            if ($endPoint->greaterThan($opening) && $endPoint->lessThan($closing)) {
                $boundaries[] = $endPoint;
                usort($boundaries, fn ($a, $b) => $a <=> $b);
            }
        }
        for ($index = 0; $index < count($boundaries) - 1; $index++) {
            $left = $boundaries[$index];
            $right = $boundaries[$index + 1];
            if ($mode === 'end') {
                if ($this->intervalAvailable($start, $right->format('Y-m-d\\TH:i'), $kind, $facilities, $items, $editContext, $priority, $service)) {
                    return true;
                }
            } else {
                $candidateEnd = $end ?? $right->format('Y-m-d\\TH:i');
                if ($this->intervalAvailable($left->format('Y-m-d\\TH:i'), $candidateEnd, $kind, $facilities, $items, $editContext, $priority, $service)) {
                    return true;
                }
                // A fixed end can make the left boundary unavailable while a later
                // start inside this segment is valid, especially on the current day.
                if ($end && $right->diffInMinutes($left) > 1
                    && $this->intervalAvailable($right->subMinute()->format('Y-m-d\\TH:i'), $end, $kind, $facilities, $items, $editContext, $priority, $service)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function choiceAvailable(CarbonImmutable $at, CarbonImmutable $closing, string $mode, ?string $start, ?string $end, string $kind, array $facilities, array $items, ?ReservationEditContext $editContext, bool $priority, ?Resource $service): bool
    {
        $atValue = $at->format('Y-m-d\\TH:i');
        $from = $mode === 'end' ? $start : $atValue;
        $to = $mode === 'end' ? $atValue : ($end ?: $at->addMinutes(30)->format('Y-m-d\\TH:i'));
        if (! $from || ! $to || strcmp($from, $to) >= 0) {
            return false;
        }
        if ($mode === 'start' && ! $end && $at->addMinutes(30)->greaterThan($closing)) {
            return false;
        }

        return $this->intervalAvailable($from, $to, $kind, $facilities, $items, $editContext, $priority, $service);
    }

    private function intervalAvailable(?string $from, ?string $to, string $kind, array $facilities, array $items, ?ReservationEditContext $editContext, bool $priority, ?Resource $service): bool
    {
        if (! $from || ! $to || strcmp($from, $to) >= 0) {
            return false;
        }
        if ($this->timePolicy->errors($from, $to, $kind, $priority) !== []) {
            return false;
        }
        foreach ($facilities as $facility) {
            if (! $this->availability->facility($facility, $from, $to, $editContext)->available) {
                return false;
            }
        }
        if ($service && ! $this->availability->service($service, $from, $to, $editContext)->available) {
            return false;
        }
        foreach ($items as $id => $quantity) {
            $result = $this->availability->equipment((int) $id, $from, $to, $editContext);
            if (! $result->reservable || $result->available < $quantity) {
                return false;
            }
        }

        return true;
    }

    private function boundaries(CarbonImmutable $opening, CarbonImmutable $closing, array $facilities, array $items, ?ReservationEditContext $editContext, ?Resource $service): array
    {
        $points = [$opening, $closing];
        $nextMinute = CarbonImmutable::now($this->timePolicy->timezone())->addMinute()->startOfMinute();
        if ($nextMinute->greaterThan($opening) && $nextMinute->lessThan($closing)) {
            $points[] = $nextMinute;
        }
        $add = function ($rows) use (&$points, $opening, $closing): void {
            foreach ($rows as $row) {
                if ($row->starts_at && $row->starts_at->greaterThan($opening) && $row->starts_at->lessThan($closing)) {
                    $points[] = $row->starts_at;
                }
                if ($row->ends_at && $row->ends_at->greaterThan($opening) && $row->ends_at->lessThan($closing)) {
                    $points[] = $row->ends_at;
                }
            }
        };
        foreach ($facilities as $facility) {
            $add(SpaceRequest::query()->where(function ($query) use ($facility): void {
                $query->where('facility_resource_id', $facility->id)
                    ->orWhereExists(fn ($subquery) => $subquery->selectRaw('1')->from('request_facilities')
                        ->whereColumn('request_facilities.request_id', 'requests.id')
                        ->where('request_facilities.resource_id', $facility->id));
            })->whereIn('status', RequestStatus::FACILITY_BLOCKING)
                ->whereNotIn('id', $editContext?->requestIds() ?? [0])->where('starts_at', '<', $closing)->where('ends_at', '>', $opening)->get(['starts_at', 'ends_at']));
            $add($facility->unavailability()->where('active', true)->where('starts_at', '<', $closing)->where('ends_at', '>', $opening)->get(['starts_at', 'ends_at']));
            $add($facility->scheduleBlocks()->where('active', true)->where('starts_at', '<', $closing)->where('ends_at', '>', $opening)->get(['starts_at', 'ends_at']));
        }
        if ($service) {
            $add(SpaceRequest::query()->where('service_resource_id', $service->id)->whereIn('status', RequestStatus::BLOCKING)
                ->whereNotIn('id', $editContext?->requestIds() ?? [0])->where('starts_at', '<', $closing)->where('ends_at', '>', $opening)->get(['starts_at', 'ends_at']));
        }
        foreach (array_keys($items) as $id) {
            $resource = Resource::query()->find((int) $id);
            if (! $resource) {
                continue;
            }
            $add($resource->unavailability()->where('active', true)->where('starts_at', '<', $closing)->where('ends_at', '>', $opening)->get(['starts_at', 'ends_at']));
            foreach ($resource->requestItems()->with(['request.parent'])->get() as $item) {
                if (($item->fulfillment_status ?? 'Active') === 'Excluded') {
                    continue;
                }
                $effective = $item->request?->parent ?? $item->request;
                $reservesQuantity = $item->request?->parent_request_id !== null
                    ? RequestStatus::reservesLinkedEquipment($effective?->status)
                    : RequestStatus::reservesEquipment($effective?->status);
                if (! $effective || ! $reservesQuantity || in_array($effective->id, $editContext?->requestIds() ?? [], true)) {
                    continue;
                }
                if ($item->requested_quantity <= $item->released_quantity) {
                    continue;
                }
                $add([$effective]);
            }
        }
        usort($points, fn ($a, $b) => $a <=> $b);
        $unique = [];
        foreach ($points as $point) {
            if ($unique === [] || ! $point->equalTo($unique[array_key_last($unique)])) {
                $unique[] = CarbonImmutable::instance($point);
            }
        }

        return $unique;
    }
}
