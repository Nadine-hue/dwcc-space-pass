<?php

namespace App\Support;

use App\Models\User;
use App\Policies\ResourcePolicy;

final class RoleNavigation
{
    /** Compact primary navigation used by Joana's shared application shell. */
    public static function primaryFor(User $user): array
    {
        return match ($user->role?->code) {
            'student' => self::items(['dashboard', 'management', 'reports'], ['management' => 'Requests']),
            'adviser', 'dean' => self::items(['dashboard', 'management', 'approval-queue', 'request-history', 'reports'], ['management' => 'My Requests']),
            'vpa' => self::items(['dashboard', 'approval-queue', 'request-history', 'reports', 'audit-logs']),
            'system_administrator' => self::items(['dashboard', 'management', 'system-reports']),
            'comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds' => self::items([
                'dashboard', 'management', 'approval-queue', 'request-history', 'reports',
            ]),
            default => self::items(['dashboard']),
        };
    }

    public static function for(User $user): array
    {
        $keys = match ($user->role?->code) {
            'student' => self::items(['calendar', 'reservation-request', 'my-requests', 'notifications', 'appeal', 'reports']),
            'adviser' => self::items(['calendar', 'reservation-request', 'my-requests', 'approval-queue', 'request-history', 'appeal', 'notifications', 'reports']),
            'dean' => self::items(['calendar', 'reservation-request', 'my-requests', 'approval-queue', 'request-history', 'appeal', 'notifications', 'reports']),
            'vpa' => self::items(['calendar', 'approval-queue', 'request-history', 'appeal', 'notifications', 'reports', 'audit-logs']),
            'system_administrator' => self::items(['calendar', 'user-management', 'department-management', 'office-management', 'resource-overview', 'system-reports', 'request-monitoring', 'equipment-returns-inspection', 'deactivation-requests']),
            'comlab', 'isso' => self::items(['facility-management', 'equipment-management', 'approval-queue', 'request-history', 'appeal', 'schedule', 'notifications', 'reports']),
            'properties_personnel', 'gs_supervisor' => self::items(['equipment-management', 'approval-queue', 'request-history', 'appeal', 'schedule', 'equipment-incidents', 'notifications', 'reports']),
            'isso_lights_sounds' => self::items(['equipment-management', 'service-management', 'approval-queue', 'request-history', 'appeal', 'schedule', 'equipment-incidents', 'notifications', 'reports']),
            default => [],
        };

        $managerOffice = app(ResourcePolicy::class)->managerOffice($user);
        if ($managerOffice === null) {
            $keys = array_values(array_filter($keys, fn (array $item): bool => $item['key'] !== 'schedule'));
        } else {
            if (! in_array('equipment-management', array_column($keys, 'key'), true)) {
                array_splice($keys, 0, 0, self::items(['equipment-management']));
            }
            if (! in_array('equipment-returns-inspection', array_column($keys, 'key'), true)) {
                $keys[] = self::items(['equipment-returns-inspection'])[0];
            }
        }

        return $keys;
    }

    public static function allows(User $user, string $key): bool
    {
        return in_array($key, array_column(self::for($user), 'key'), true);
    }

    /** Return the registered route used by a visible navigation item. */
    public static function destinationFor(User $user, string $key): ?string
    {
        return match ($key) {
            'dashboard' => 'dashboard',
            'management' => match ($user->role?->code) {
                'system_administrator' => 'admin.management.index',
                'student', 'adviser', 'dean' => 'requests.index',
                'comlab', 'isso' => 'resources.index',
                default => 'resources.index',
            },
            'calendar' => 'calendar',
            'reservation-request' => 'requests.reservations.create',
            'my-requests' => 'requests.index',
            'notifications' => 'notifications.index',
            'appeal' => 'appeals.index',
            'reports' => 'reports.index',
            'system-reports' => 'admin.reports.system',
            'approval-queue', 'request-monitoring' => 'approvals.index',
            'request-history' => 'approvals.history',
            'facility-management', 'equipment-management', 'service-management', 'resource-overview' => 'resources.index',
            'schedule' => 'schedule',
            'equipment-returns-inspection', 'equipment-incidents' => 'equipment-accountability.index',
            'user-management', 'department-management', 'office-management' => 'admin.management.index',
            'deactivation-requests' => 'admin.deactivation-requests.index',
            'audit-logs' => 'admin.audit.index',
            default => null,
        };
    }

    /** Route parameters paired with destinationFor() for resource sections. */
    public static function parametersFor(User $user, string $key): array
    {
        return match ($key) {
            'management' => match ($user->role?->code) {
                'comlab', 'isso' => ['kind' => 'Facility'],
                'system_administrator', 'student', 'adviser', 'dean' => [],
                default => ['kind' => 'Equipment'],
            },
            'facility-management' => ['kind' => 'Facility'],
            'equipment-management' => ['kind' => 'Equipment'],
            'service-management' => ['kind' => 'Service'],
            'equipment-incidents' => ['view' => 'incidents'],
            default => [],
        };
    }

    /** Keep active styling consistent with the compact role navigation. */
    public static function isActiveFor(User $user, string $key, ?string $routeName, array $query = []): bool
    {
        $routeIs = static fn (string ...$patterns): bool => $routeName !== null && collect($patterns)->contains(
            fn (string $pattern): bool => str_ends_with($pattern, '.*')
                ? str_starts_with($routeName, substr($pattern, 0, -1))
                : $routeName === $pattern,
        );

        return match ($key) {
            'dashboard' => $routeIs('dashboard') && ! array_key_exists('module', $query),
            'management' => match ($user->role?->code) {
                'system_administrator' => $routeIs('admin.management.index', 'admin.users.*', 'admin.departments.*', 'admin.offices.*', 'admin.deactivation-requests.*'),
                'student', 'adviser', 'dean' => $routeIs('requests.*', 'appeals.*'),
                default => $routeIs('resources.*', 'equipment-accountability.*', 'schedule', 'appeals.*'),
            },
            'approval-queue', 'request-monitoring' => $routeIs('approvals.index', 'approvals.show'),
            'request-history' => $routeIs('approvals.history'),
            'reports' => $routeIs('reports.*'),
            'system-reports' => $routeIs('admin.reports.*'),
            'audit-logs' => $routeIs('admin.audit.*'),
            default => false,
        };
    }

    private static function items(array $keys, array $overrides = []): array
    {
        $labels = [
            'dashboard' => 'Dashboard',
            'calendar' => 'Calendar',
            'reservation-request' => 'New Request',
            'my-requests' => 'My Requests',
            'notifications' => 'Notifications',
            'appeal' => 'Appeals',
            'reports' => 'Reports',
            'approval-queue' => 'Approval Queue',
            'request-monitoring' => 'Request Monitoring',
            'request-history' => 'Request History',
            'facility-requests' => 'FACI Requests',
            'facility-management' => 'Facility Management',
            'equipment-management' => 'Equipment Management',
            'service-management' => 'Technical Service Management',
            'equipment-requests' => 'Equipment Requests',
            'schedule' => 'Schedule',
            'equipment-inventory' => 'Inventory',
            'equipment-returns-inspection' => 'Returns & Inspection',
            'equipment-incidents' => 'Equipment Incidents',
            'user-management' => 'User Management',
            'management' => 'Management',
            'deactivation-requests' => 'Deactivation Requests',
            'department-management' => 'School Management',
            'office-management' => 'Office Management',
            'resource-overview' => 'Resource Overview',
            'system-reports' => 'System Reports',
            'audit-logs' => 'Audit Logs',
        ];

        return array_map(fn (string $key): array => ['key' => $key, 'label' => $overrides[$key] ?? $labels[$key]], $keys);
    }
}
