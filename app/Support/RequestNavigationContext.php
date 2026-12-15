<?php

namespace App\Support;

use App\Models\User;

final class RequestNavigationContext
{
    public const REQUESTS = 'requests';
    public const APPROVALS = 'approvals';
    public const HISTORY = 'history';

    public static function resolve(User $user, mixed $value, ?string $fallback = null): ?string
    {
        $context = in_array($value, [self::REQUESTS, self::APPROVALS, self::HISTORY], true)
            ? $value
            : $fallback;

        if ($context === self::APPROVALS
            && (RoleNavigation::allows($user, 'approval-queue') || RoleNavigation::allows($user, 'request-monitoring'))) {
            return self::APPROVALS;
        }

        if ($context === self::HISTORY && RoleNavigation::allows($user, 'request-history')) {
            return self::HISTORY;
        }

        if ($context === self::REQUESTS && RoleNavigation::allows($user, 'my-requests')) {
            return self::REQUESTS;
        }

        return null;
    }
}
