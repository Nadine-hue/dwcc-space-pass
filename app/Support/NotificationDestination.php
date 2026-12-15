<?php

namespace App\Support;

use App\Models\Notification;
use App\Models\Resource;
use App\Models\User;

final class NotificationDestination
{
    public static function relativeRoute(string $name, mixed $parameters = []): string
    {
        return route($name, $parameters, false);
    }

    public static function for(Notification $notification, User $user, ?Resource $resource = null): ?string
    {
        $request = $notification->request;
        if ($request === null) {
            return null;
        }

        if ($notification->type === 'requester_decision'
            && (int) $request->requester_id === (int) $user->id
            && $notification->requesterDecisionCycle?->status === 'Awaiting') {
            return self::relativeRoute('requester-decisions.show', $request);
        }

        $action = data_get($notification->data, 'action');
        if ($action === 'resource') {
            $resource ??= Resource::query()->find(data_get($notification->data, 'resource_id'));
            if ($resource !== null && $user->can('view', $resource)) {
                return self::relativeRoute('resources.show', $resource);
            }
        }

        if (! $user->can('view', $request)) {
            return null;
        }

        if ($notification->type === 'reviewer_reminder') {
            return self::relativeRoute('approvals.index');
        }

        $routeName = match ($action) {
            'approval' => 'approvals.show',
            'appeal' => 'appeals.show',
            default => 'requests.show',
        };

        return self::relativeRoute($routeName, $request);
    }
}
