<?php

namespace App\Services;

use App\Models\Resource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

final class ReservationLockCoordinator
{
    public function lockResources(array|Collection $resourceIds): Collection
    {
        if (DB::transactionLevel() < 1) {
            throw new \LogicException('Resource locks require an active transaction.');
        }
        $ids = collect($resourceIds)->map(fn ($id) => (int) ($id instanceof Resource ? $id->id : $id))->filter()->unique()->sort()->values();
        if ($ids->isEmpty()) {
            return collect();
        }
        $locked = Resource::query()->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        if ($locked->count() !== $ids->count()) {
            abort(404);
        }
        return $locked;
    }
}
