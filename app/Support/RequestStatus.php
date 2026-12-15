<?php

namespace App\Support;

use Carbon\CarbonImmutable;

final class RequestStatus
{
    public const ALL = ['Draft', 'Submitted', 'Pending Approval', 'Awaiting Requester Decision', 'Approved', 'Returned for Revision', 'Rejected', 'Appeal Pending', 'Cancelled', 'Revoked', 'Expired', 'Completed'];

    // Service conflict statuses remain unchanged while DEF-009 is unresolved.
    public const BLOCKING = ['Approved'];

    public const FACILITY_BLOCKING = ['Submitted', 'Pending Approval', 'Awaiting Requester Decision', 'Approved'];

    public const EQUIPMENT_RESERVING = ['Submitted', 'Pending Approval', 'Approved'];

    public const LINKED_EQUIPMENT_RESERVING = ['Submitted', 'Pending Approval', 'Awaiting Requester Decision', 'Approved'];

    public const CALENDAR_VISIBLE = ['Submitted', 'Pending Approval', 'Awaiting Requester Decision', 'Approved', 'Completed'];

    public const CALENDAR_TEMPORARY = ['Submitted', 'Pending Approval'];

    // Completed remains visible in All schedule states but is not selected by Confirmed.
    public const CALENDAR_CONFIRMED = ['Approved'];

    public static function blocking(?string $status): bool
    {
        return in_array($status, self::BLOCKING, true);
    }

    public static function blocksFacility(?string $status): bool
    {
        return in_array($status, self::FACILITY_BLOCKING, true);
    }

    public static function reservesEquipment(?string $status): bool
    {
        return in_array($status, self::EQUIPMENT_RESERVING, true);
    }

    public static function reservesLinkedEquipment(?string $status): bool
    {
        return in_array($status, self::LINKED_EQUIPMENT_RESERVING, true);
    }

    public static function eligibleForAutomaticExpiration(?string $status, mixed $endsAt, ?CarbonImmutable $now = null): bool
    {
        if (! in_array($status, ['Submitted', 'Pending Approval'], true) || $endsAt === null) {
            return false;
        }

        return CarbonImmutable::instance($endsAt instanceof \DateTimeInterface ? $endsAt : CarbonImmutable::parse($endsAt, config('app.timezone')))
            ->setTimezone(config('app.timezone'))
            ->lessThanOrEqualTo($now ?? CarbonImmutable::now(config('app.timezone')));
    }
}
