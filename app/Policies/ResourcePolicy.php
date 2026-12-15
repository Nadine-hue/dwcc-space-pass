<?php

namespace App\Policies;

use App\Models\Office;
use App\Models\Resource;
use App\Models\User;

class ResourcePolicy
{
    private const FACILITY_ROLES = ['comlab', 'isso'];

    private const EQUIPMENT_ROLES = ['comlab', 'isso', 'properties_personnel', 'gs_supervisor', 'isso_lights_sounds'];

    private const SERVICE_ROLES = ['isso_lights_sounds'];

    public function viewAny(User $user): bool
    {
        return $user->role?->code === 'system_administrator' || $this->managerOffice($user) !== null;
    }

    public function view(User $user, Resource $resource): bool
    {
        return $user->role?->code === 'system_administrator' || $this->owns($user, $resource);
    }

    public function create(User $user, string $kind = 'Equipment'): bool
    {
        return $this->canManageKind($user, $kind);
    }

    public function update(User $user, Resource $resource): bool
    {
        return $this->owns($user, $resource);
    }

    public function toggle(User $user, Resource $resource): bool
    {
        return $this->owns($user, $resource);
    }

    public function manageUnavailability(User $user, Resource $resource): bool
    {
        return $this->owns($user, $resource);
    }

    public function owns(User $user, Resource $resource): bool
    {
        return $resource->office_id !== null && $resource->office_id === $this->managerOffice($user)?->id
            && $this->canManageKind($user, $resource->kind);
    }

    public function canManageKind(User $user, string $kind): bool
    {
        $role = $user->role?->code;
        $allowedRoles = match ($kind) {
            'Facility' => self::FACILITY_ROLES,
            'Equipment' => self::EQUIPMENT_ROLES,
            'Service' => self::SERVICE_ROLES,
            default => [],
        };

        return in_array($role, $allowedRoles, true) && $this->managerOffice($user) !== null;
    }

    public function managerOffice(User $user): ?Office
    {
        return $user->office_id && $user->role_id
            ? $user->office()->where('active', true)->where('manager_role_id', $user->role_id)->first()
            : null;
    }
}
