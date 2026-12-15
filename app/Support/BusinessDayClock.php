<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use DateTimeInterface;

final class BusinessDayClock
{
    public function after(DateTimeInterface $date, int $businessDays): CarbonImmutable
    {
        $result = CarbonImmutable::instance($date);
        $added = 0;

        while ($added < $businessDays) {
            $result = $result->addDay();
            if ($result->isWeekday()) $added++;
        }

        return $result;
    }

    public function hasElapsed(DateTimeInterface $date, int $businessDays, ?CarbonImmutable $now = null): bool
    {
        return ($now ?? CarbonImmutable::now(config('app.timezone')))
            ->greaterThanOrEqualTo($this->after($date, $businessDays));
    }
}
