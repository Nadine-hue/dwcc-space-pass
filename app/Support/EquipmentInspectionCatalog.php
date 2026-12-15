<?php

namespace App\Support;

use App\Models\EquipmentPropertyCode;
use App\Models\EquipmentIncident;
use App\Models\RequestItem;
use Illuminate\Support\Collection;

/** Physical options come only from the inventory and this item's movement history. */
final class EquipmentInspectionCatalog
{
    public function __construct(private readonly RequestItem $item) {}

    public function choices(bool $includeInactive = false): Collection
    {
        $resource = $this->item->resource;
        if ($resource->is_set) {
            return $resource->setInstances->filter(fn ($set) => $includeInactive || $set->active)
                ->mapWithKeys(fn ($set) => ['set-'.$set->id => [
                    'label' => implode(' · ', array_filter([$set->set_name, $set->serial_number, $set->propertyCode?->code])),
                    'components' => $set->components,
                    'id' => $set->id,
                    'serial' => $set->serial_number,
                ]])->toBase();
        }
        if ($resource->recording_method === 'quantity'
            || ($resource->recording_method === null && $resource->total_quantity > 1 && $resource->serials->isEmpty())) {
            return collect();
        }

        $serials = $resource->serials->filter(fn ($serial) => $includeInactive || $serial->active)
            ->mapWithKeys(fn ($serial) => ['serial-'.$serial->id => ['label' => $serial->serial_number, 'id' => $serial->id]])->toBase();
        $codes = EquipmentPropertyCode::query()->where('resource_id', $resource->id)->whereNull('component_id')
            ->whereNull('set_instance_id')->when(! $includeInactive, fn ($query) => $query->where('active', true))->get()
            ->mapWithKeys(fn ($code) => ['code-'.$code->id => ['label' => $code->code, 'id' => $code->id]]);

        // In a one-unit record, its serial number and resource property code
        // identify the same physical unit, not two separate return choices.
        if ($resource->total_quantity === 1 && $resource->serials->isNotEmpty() && $codes->isNotEmpty()) {
            if ($serials->count() !== 1) return $serials;
            return $serials->map(function ($choice) use ($codes) {
                $code = $codes->first();
                return $choice + ['alias_id' => $code['id'], 'alias_label' => $code['label']];
            });
        }

        return $serials->union($codes);
    }

    public function mode(Collection $choices): string
    {
        return match (true) {
            (bool) $this->item->resource->is_set => 'set',
            $this->item->resource->recording_method === 'quantity' => 'quantity',
            $this->item->resource->recording_method === 'per_item' || $choices->isNotEmpty() => 'individual',
            $this->item->resource->serials->isNotEmpty() => 'individual',
            default => 'quantity',
        };
    }

    public function movementKeys(array $remarks, Collection $choices): array
    {
        if (isset($remarks['inspection_keys'])) return $remarks['inspection_keys'];

        return $choices->filter(function ($choice, $key) use ($remarks) {
            if (str_starts_with($key, 'set-')) {
                return in_array($choice['id'], $remarks['set_instance_ids'] ?? [])
                    || in_array($choice['serial'], $remarks['asset_identifiers'] ?? [], true);
            }
            return in_array($choice['id'], $remarks['asset_ids'] ?? [])
                || in_array($choice['label'], $remarks['asset_identifiers'] ?? [], true)
                || in_array($choice['alias_id'] ?? null, $remarks['asset_ids'] ?? [], true)
                || in_array($choice['alias_label'] ?? null, $remarks['asset_identifiers'] ?? [], true);
        })->keys()->all();
    }

    public function eligible(Collection $choices, bool $neverCollected = false): Collection
    {
        $released = $accounted = [];
        $movements = $this->item->movements;
        foreach ($movements as $movement) {
            $keys = $this->movementKeys(json_decode($movement->remarks ?? '', true) ?: [], $choices);
            if ($movement->type === 'release') $released = array_merge($released, $keys);
            if (in_array($movement->type, ['return', 'loss', 'never_collected'], true)) $accounted = array_merge($accounted, $keys);
        }
        $eligible = $choices->except($accounted);
        if ($neverCollected) return $eligible->except($released);

        return $movements->contains('type', 'release') ? $eligible->only($released) : $eligible;
    }

    public function recovery(EquipmentIncident $incident): array
    {
        $choices = $this->choices();
        $original = json_decode($incident->movement?->remarks ?? '', true) ?: [];
        $component = null;
        if (preg_match('/^Component ([1-9][0-9]*): (?:Lost|Missing)\b/', $incident->details ?? '', $match)
            && in_array($original['component_conditions'][$match[1]] ?? null, ['Lost', 'Missing'], true)) {
            $component = $choices->pluck('components')->filter()->collapse()->firstWhere('id', (int) $match[1]);
            return ['mode' => 'component', 'component' => $component, 'choices' => collect()];
        }
        $recovered = $this->item->movements->where('recovery_incident_id', $incident->id)->flatMap(
            fn ($movement) => $this->movementKeys(json_decode($movement->remarks ?? '', true) ?: [], $choices)
        );
        return [
            'mode' => $this->mode($choices), 'component' => null,
            'choices' => $choices->only($this->movementKeys($original, $choices))->except($recovered->all()),
        ];
    }
}
