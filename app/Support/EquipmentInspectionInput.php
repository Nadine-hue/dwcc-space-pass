<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/** Convert validated form controls into independently auditable movement groups. */
final class EquipmentInspectionInput
{
    public static function groups(array $input, string $mode, Collection $eligible): array
    {
        if (count(array_intersect(['counts', 'inspection_rows', 'inspection_sets', 'condition_rows', 'condition'], array_keys($input))) !== 1) {
            self::invalid('Submit one inspection method and at least one outcome.');
        }

        $groups = match ($mode) {
            'quantity' => self::quantities($input),
            'individual' => self::individual($input['inspection_rows'] ?? [], $eligible),
            'set' => self::sets($input['inspection_sets'] ?? [], $eligible),
        };

        if ($groups === []) self::invalid('Select at least one inspection outcome.');
        return $groups;
    }

    private static function quantities(array $input): array
    {
        if (! empty($input['asset_ids']) || ! empty($input['asset_identifiers']) || ! empty($input['set_instance_ids'])) {
            self::invalid('Quantity-based equipment does not accept physical identifiers.');
        }
        // Older clients may still send a pooled single-outcome or unit-row payload.
        if (isset($input['condition'])) {
            return [[
                'condition' => $input['condition'], 'quantity' => (int) ($input['quantity'] ?? 1),
                'notes' => $input['notes'] ?? null,
                'damage_usable' => match ($input['damage_usable'] ?? null) {
                    '1', 1, true => true, '0', 0, false => false, default => null,
                },
            ]];
        }
        if (isset($input['condition_rows'])) {
            $groups = [];
            foreach ($input['condition_rows'] as $key => $condition) {
                if (! preg_match('/^unit-[1-9][0-9]*$/D', $key)) self::invalid('Quantity-based equipment does not accept physical identifiers.');
                $groups[] = self::outcome($condition, 1, $input['row_notes'][$key] ?? $input['notes'] ?? '', $input['row_usability'][$key] ?? null);
            }
            return $groups;
        }

        $counts = $input['counts'] ?? [];
        $groups = [];
        if (($counts['good'] ?? 0) > 0) $groups[] = self::outcome('Good', (int) $counts['good'], $input['notes'] ?? '');
        if (($counts['lost'] ?? 0) > 0) $groups[] = self::outcome('Lost', (int) $counts['lost'], $input['loss_notes'] ?? '');
        $damaged = 0;
        foreach ($input['damage_groups'] ?? [] as $group) {
            $usable = (int) ($group['usable'] ?? 0);
            $unusable = (int) ($group['unusable'] ?? 0);
            $damaged += $usable + $unusable;
            if ($usable > 0) $groups[] = self::outcome('Damaged', $usable, $group['notes'] ?? '', 'usable');
            if ($unusable > 0) $groups[] = self::outcome('Damaged', $unusable, $group['notes'] ?? '', 'unusable');
        }
        if ($damaged !== (int) ($counts['damaged'] ?? 0)) self::invalid('Usable and unusable quantities must add up to the damaged quantity.');
        return $groups;
    }

    private static function individual(array $rows, Collection $eligible): array
    {
        $groups = [];
        foreach ($rows as $key => $row) {
            $condition = self::selectedCondition($row);
            if ($condition === null) continue;
            if (! $eligible->has($key)) self::invalid('An identified unit is not eligible for inspection on this request.');
            $groups[] = self::outcome($condition, 1, $row['notes'] ?? '', $row['usability'] ?? null)
                + ['inspection_keys' => [$key]];
        }
        return $groups;
    }

    private static function sets(array $sets, Collection $eligible): array
    {
        $groups = [];
        foreach ($sets as $key => $row) {
            $selected = collect($row['components'] ?? [])->filter(fn ($component) => ! empty($component['conditions']));
            $wholeLoss = ! empty($row['whole_loss']);
            if ($selected->isEmpty() && ! $wholeLoss) continue;
            if (! $eligible->has($key)) self::invalid('A physical set is not eligible for inspection on this request.');
            if ($wholeLoss) {
                if ($selected->isNotEmpty()) self::invalid('Do not combine an entire set loss with component outcomes.');
                $groups[] = self::outcome('Lost', 1, $row['notes'] ?? '') + ['inspection_keys' => [$key]];
                continue;
            }
            $components = $eligible[$key]['components']->modelKeys();
            if (array_diff($components, $selected->keys()->all()) || array_diff($selected->keys()->all(), $components)) {
                self::invalid('Inspect every component of each returned set, marking missing components explicitly.');
            }
            $conditions = $notes = [];
            foreach ($selected as $id => $component) {
                $condition = self::selectedCondition($component);
                $outcome = self::outcome($condition, 1, $component['notes'] ?? '', $component['usability'] ?? null);
                $conditions[$id] = $condition === 'Damaged' && ! $outcome['damage_usable'] ? 'Unusable' : $condition;
                $notes[$id] = $outcome['notes'];
            }
            $parentCondition = collect($conditions)->every(fn ($condition) => $condition === 'Good') ? 'Good' : 'Damaged';
            $groups[] = [
                'condition' => $parentCondition, 'quantity' => 1, 'damage_usable' => true,
                'inspection_keys' => [$key], 'component_conditions' => $conditions, 'component_notes' => $notes,
                'notes' => mb_substr(implode(' | ', array_filter($notes)), 0, 5000),
            ];
        }
        return $groups;
    }

    private static function selectedCondition(array $row): ?string
    {
        $conditions = $row['conditions'] ?? [];
        if (count($conditions) > 1) self::invalid('Choose only one condition per physical unit or component.');
        return $conditions[0] ?? null;
    }

    private static function outcome(string $condition, int $quantity, string $notes, ?string $usability = null): array
    {
        $notes = trim($notes);
        if ($condition !== 'Good' && mb_strlen($notes) < 8) self::invalid('Enter remarks for damaged or missing equipment.');
        if ($condition === 'Damaged' && ! in_array($usability, ['usable', 'unusable'], true)) self::invalid('Select usable or unusable for damaged equipment.');

        return ['condition' => $condition, 'quantity' => $quantity, 'notes' => $notes, 'damage_usable' => $usability === 'usable'];
    }

    private static function invalid(string $message): never
    {
        throw ValidationException::withMessages(['inspection' => $message]);
    }
}
