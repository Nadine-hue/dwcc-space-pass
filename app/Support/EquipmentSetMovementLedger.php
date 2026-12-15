<?php

namespace App\Support;

use App\Models\EquipmentMovement;
use App\Models\EquipmentSetInstance;
use App\Models\Resource;

/** Reconstructs set custody from append-only movement history. */
final class EquipmentSetMovementLedger
{
    /** @return array<int, true> set IDs with an unresolved physical release */
    public static function outstandingSetIds(Resource $resource): array
    {
        $sets = EquipmentSetInstance::query()->where('resource_id', $resource->id)->get(['id', 'serial_number']);
        $serialIds = $sets->filter(fn ($set) => filled($set->serial_number))
            ->mapWithKeys(fn ($set) => [mb_strtolower(trim($set->serial_number)) => (int) $set->id])->all();
        $outstanding = [];

        EquipmentMovement::query()->where('resource_id', $resource->id)
            ->whereIn('type', ['release', 'return', 'loss', 'recovery', 'never_collected'])
            ->orderBy('id')->get(['type', 'remarks'])->each(function ($movement) use (&$outstanding, $serialIds): void {
                $details = json_decode((string) $movement->remarks, true) ?: [];
                $ids = array_map('intval', $details['set_instance_ids'] ?? []);
                foreach ($details['inspection_keys'] ?? [] as $key) {
                    if (preg_match('/^set-([1-9][0-9]*)$/', (string) $key, $match)) {
                        $ids[] = (int) $match[1];
                    }
                }
                foreach ($details['asset_identifiers'] ?? [] as $label) {
                    $setId = $serialIds[mb_strtolower(trim((string) $label))] ?? null;
                    if ($setId) {
                        $ids[] = $setId;
                    }
                }

                $type = $details['movement_type'] ?? $movement->type;
                foreach (array_unique($ids) as $id) {
                    if ($type === 'release') {
                        $outstanding[$id] = true;
                    } elseif (in_array($type, ['return', 'loss', 'recovery', 'never_collected'], true)) {
                        unset($outstanding[$id]);
                    }
                }
            });

        return $outstanding;
    }
}
