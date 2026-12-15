<?php

namespace App\Support;

use Carbon\CarbonImmutable;

final class ReservationTimePolicy
{
    public function errors(mixed $startsAt, mixed $endsAt, string $kind, bool $institutionalPriority = false): array
    {
        $now = CarbonImmutable::now($this->timezone());
        $errors = [];
        $start = $this->parse($startsAt);
        $end = $this->parse($endsAt);
        if ($startsAt !== null && $startsAt !== '' && ! $start) $errors['starts_at'] = 'Enter a valid reservation start date and time.';
        if ($endsAt !== null && $endsAt !== '' && ! $end) $errors['ends_at'] = 'Enter a valid reservation end date and time.';
        if ($start && $start->lessThan($now)) $errors['starts_at'] = 'Reservation start date and time cannot be in the past.';
        if ($start && ! $this->withinHours($start)) $errors['starts_at'] = 'Reservations must be scheduled within school operating hours.';
        if ($end && ! $this->withinHours($end)) $errors['ends_at'] = 'Reservations must be scheduled within school operating hours.';
        if ($start && $end && $end->lessThanOrEqualTo($start)) $errors['ends_at'] = 'End date and time must be after the start date and time.';
        // Facility and combined requests retain the approved four-business-day
        // notice rule. Standalone equipment may be booked the same day; the
        // past-time and operating-hours checks above still apply.
        if ($kind === 'Facility' && $start && ! $institutionalPriority) {
            $minimum = app(BusinessDayClock::class)->after($now, 4)->startOfDay();
            if ($start->startOfDay()->lessThan($minimum)) {
                $errors['starts_at'] = 'Requests must be submitted at least four business days in advance.';
            }
        }
        return $errors;
    }

    public function timezone(): string
    {
        return (string) config('reservations.timezone', config('app.timezone', 'Asia/Manila'));
    }

    public function opening(): string { return (string) config('reservations.operating_hours.opening', '07:00'); }
    public function closing(): string { return (string) config('reservations.operating_hours.closing', '17:00'); }

    private function withinHours(CarbonImmutable $time): bool
    {
        $opening = CarbonImmutable::parse($time->toDateString().' '.$this->opening(), $this->timezone());
        $closing = CarbonImmutable::parse($time->toDateString().' '.$this->closing(), $this->timezone());
        return $time->betweenIncluded($opening, $closing);
    }

    private function parse(mixed $value): ?CarbonImmutable
    {
        if ($value === null || $value === '') return null;
        try { return CarbonImmutable::parse($value, $this->timezone())->setTimezone($this->timezone()); } catch (\Throwable) { return null; }
    }
}
