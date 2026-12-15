<?php

namespace App\Support;

use App\Models\Request as SpaceRequest;

final class RequestDisplayClassification
{
    public static function label(SpaceRequest $request): string
    {
        if ($request->type === 'Equipment' && $request->parent_id !== null) {
            $parent = $request->relationLoaded('parent')
                ? $request->getRelation('parent')
                : $request->parent()->first();

            if ($parent?->type === 'Facility' && self::hasLinkedEquipment($parent)) {
                return 'Facility with Equipment';
            }
        }

        return match ($request->type) {
            'Facility' => self::hasLinkedEquipment($request) ? 'Facility with Equipment' : 'Facility Only',
            'Equipment' => 'Equipment Only',
            'Service' => 'Service',
            default => $request->type,
        };
    }

    private static function hasLinkedEquipment(SpaceRequest $request): bool
    {
        $child = $request->relationLoaded('linkedChild')
            ? $request->getRelation('linkedChild')
            : $request->linkedChild()->with('items')->first();

        if ($child === null) {
            return false;
        }

        return $child->relationLoaded('items')
            ? $child->getRelation('items')->isNotEmpty()
            : $child->items()->exists();
    }
}
