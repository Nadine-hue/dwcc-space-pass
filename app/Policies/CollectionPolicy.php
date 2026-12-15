<?php

namespace App\Policies;

use App\Models\Collection;
use App\Models\User;

class CollectionPolicy
{
    public function __construct(private readonly ResourcePolicy $resources) {}

    public function viewAny(User $user): bool
    {
        return $this->resources->managerOffice($user) !== null;
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Collection $collection): bool
    {
        return (int) $collection->office_id === (int) $this->resources->managerOffice($user)?->id;
    }

    public function delete(User $user, Collection $collection): bool
    {
        return $this->update($user, $collection);
    }
}
