<?php

namespace App\Policies;

use App\Models\Resource;
use App\Models\ScheduleBlock;
use App\Models\User;

class ScheduleBlockPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->active;
    }

    public function create(User $user, ?Resource $resource = null): bool
    {
        if (! $user->active || ! in_array($user->role?->code, ['comlab', 'isso'], true)) {
            return false;
        }

        $office = app(ResourcePolicy::class)->managerOffice($user);
        if (! $office) {
            return false;
        }

        return $resource === null || ($resource->kind === 'Facility'
            && $resource->active
            && (int) $resource->office_id === (int) $office->id
            && (int) $resource->office?->manager_role_id === (int) $user->role_id);
    }

    public function view(User $user, ScheduleBlock $block): bool
    {
        return $this->viewAny($user);
    }
}
