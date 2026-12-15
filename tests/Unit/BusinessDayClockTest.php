<?php

namespace Tests\Unit;

use App\Support\BusinessDayClock;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

final class BusinessDayClockTest extends TestCase
{
    public function test_deadline_adds_weekdays_and_skips_weekends(): void
    {
        $clock = new BusinessDayClock();
        $friday = CarbonImmutable::parse('2025-01-03 09:30:00');

        $this->assertSame('2025-01-06 09:30:00', $clock->after($friday, 1)->format('Y-m-d H:i:s'));
        $this->assertSame('2025-01-10 09:30:00', $clock->after($friday, 5)->format('Y-m-d H:i:s'));
    }

    public function test_elapsed_check_includes_the_deadline_instant(): void
    {
        $clock = new BusinessDayClock();
        $submitted = CarbonImmutable::parse('2025-01-03 09:30:00');
        $deadline = CarbonImmutable::parse('2025-01-08 09:30:00');

        $this->assertFalse($clock->hasElapsed($submitted, 3, $deadline->subSecond()));
        $this->assertTrue($clock->hasElapsed($submitted, 3, $deadline));
    }
}
