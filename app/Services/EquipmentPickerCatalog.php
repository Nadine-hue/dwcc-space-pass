<?php

namespace App\Services;

use App\Models\Resource;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;

final class EquipmentPickerCatalog
{
    public function groups(ResourceManagementService $inventory): Collection
    {
        return $this->activeEquipment()
            ->get()
            ->groupBy(fn (Resource $resource): string => self::groupKey($resource))
            ->map(function (EloquentCollection $resources) use ($inventory): Resource {
                $group = $resources->first();
                $availableByResource = $resources->mapWithKeys(fn (Resource $resource): array => [
                    (int) $resource->id => (int) $inventory->inventoryFor($resource)['available'],
                ]);
                $group->setAttribute('group_resource_ids', $resources->pluck('id')->map(fn ($id): int => (int) $id)->all());
                $group->setAttribute('available_quantity', (int) $availableByResource->sum());
                $group->setAttribute('search_description', $resources->pluck('description')->filter()
                    ->map(fn ($description): string => trim($description))->unique()->implode(' '));

                return $group;
            })
            ->sortBy(fn (Resource $resource): string => mb_strtolower($resource->name).'|'.mb_strtolower($resource->office?->name ?? ''))
            ->values();
    }

    public function members(int $representativeId): EloquentCollection
    {
        $representative = $this->activeEquipment()->whereKey($representativeId)->first();
        if (! $representative) {
            return new EloquentCollection;
        }

        $query = $this->activeEquipment()
            ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower(trim($representative->name))])
            ->where('office_id', $representative->office_id);
        foreach (['collection_id', 'category_id', 'facility_resource_id', 'borrow_mode', 'is_set'] as $column) {
            $representative->{$column} === null
                ? $query->whereNull($column)
                : $query->where($column, $representative->{$column});
        }

        return $query->get();
    }

    public static function groupKey(Resource $resource): string
    {
        return json_encode([
            mb_strtolower(trim($resource->name)),
            $resource->collection_id,
            $resource->category_id,
            $resource->office_id,
            $resource->facility_resource_id,
            $resource->borrow_mode,
            (bool) $resource->is_set,
        ], JSON_THROW_ON_ERROR);
    }

    private function activeEquipment()
    {
        return Resource::query()
            ->with(['office', 'collection', 'equipmentCategory', 'facilityResource.office'])
            ->where('kind', 'Equipment')
            ->where('active', true)
            ->whereHas('office', fn ($query) => $query->where('active', true))
            ->orderBy('id');
    }
}
