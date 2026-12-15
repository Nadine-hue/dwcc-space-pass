<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function __construct(private readonly ResourcePolicy $resources) {}

    public function create(User $user): bool
    {
        return $this->resources->managerOffice($user) !== null;
    }

    public function update(User $user, Category $category): bool
    {
        return $category->collection !== null
            && (int) $category->collection->office_id === (int) $this->resources->managerOffice($user)?->id;
    }

    public function delete(User $user, Category $category): bool
    {
        return $this->update($user, $category);
    }
}
