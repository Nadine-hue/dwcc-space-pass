<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator;
use JsonException;

trait ParsesEquipmentSetPayload
{
    private function mergeEquipmentSetPayload(): void
    {
        if (! $this->has('set_instances_payload')) {
            return;
        }

        $payload = $this->input('set_instances_payload');
        if (! is_string($payload) || trim($payload) === '') {
            if (! $this->boolean('is_set')) return;
            if (! $this->exists('set_instances_expected_count') && is_array($this->input('set_instances'))) return;
            throw ValidationException::withMessages([
                'set_instances_payload' => 'The complete equipment set list was not received. No inventory changes were saved. Reload the form and try again.',
            ]);
        }
        if (! is_string($payload) || strlen($payload) > 2_000_000) {
            throw ValidationException::withMessages([
                'set_instances_payload' => 'The equipment set submission is too large. Reduce the number of sets or component details and try again.',
            ]);
        }

        try {
            $sets = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw ValidationException::withMessages([
                'set_instances_payload' => 'The equipment set submission was incomplete or invalid. No inventory changes were saved.',
            ]);
        }

        if (! is_array($sets) || ! array_is_list($sets)) {
            throw ValidationException::withMessages([
                'set_instances_payload' => 'The equipment set submission must contain a complete set list. No inventory changes were saved.',
            ]);
        }

        $expectedSets = $this->input('set_instances_expected_count');
        $expectedComponents = $this->input('set_components_expected_count');
        $actualComponents = collect($sets)->sum(fn ($set) => is_array($set) && is_array($set['components'] ?? null) ? count($set['components']) : 0);
        if (($expectedSets !== null && (! ctype_digit((string) $expectedSets) || (int) $expectedSets !== count($sets)))
            || ($expectedComponents !== null && (! ctype_digit((string) $expectedComponents) || (int) $expectedComponents !== $actualComponents))) {
            throw ValidationException::withMessages([
                'set_instances_payload' => 'The complete set or component list was not received. No inventory changes were saved.',
            ]);
        }

        $this->merge(['set_instances' => $sets]);
    }

    private function validateEquipmentSetShape(Validator $validator): void
    {
        if (! $this->boolean('is_set') || ! is_array($this->input('set_instances'))) {
            return;
        }

        $sets = $this->input('set_instances');
        if (! array_is_list($sets) || count($sets) > 500) {
            $validator->errors()->add('set_instances', 'Equipment sets must be a complete sequential list of at most 500 sets.');
            return;
        }

        $setIds = [];
        $componentIds = [];
        $internalIdentifiers = [];
        foreach ($sets as $setIndex => $set) {
            if (! is_array($set)) {
                $validator->errors()->add("set_instances.{$setIndex}", 'Each set must be a complete object.');
                continue;
            }
            if (filled($set['id'] ?? null)) $setIds[] = (string) $set['id'];
            $internal = mb_strtolower(trim((string) ($set['internal_identifier'] ?? '')));
            if ($internal !== '') $internalIdentifiers[] = $internal;
            $components = $set['components'] ?? null;
            if (! is_array($components) || ! array_is_list($components) || count($components) > 50) {
                $validator->errors()->add("set_instances.{$setIndex}.components", 'Each set must contain a sequential component list of at most 50 rows.');
                continue;
            }
            foreach ($components as $component) {
                if (is_array($component) && filled($component['id'] ?? null)) $componentIds[] = (string) $component['id'];
            }
        }

        if (count($setIds) !== count(array_unique($setIds))) $validator->errors()->add('set_instances', 'A saved set identity was submitted more than once.');
        if (count($componentIds) !== count(array_unique($componentIds))) $validator->errors()->add('set_instances', 'A saved component identity was submitted more than once.');
        if (count($internalIdentifiers) !== count(array_unique($internalIdentifiers))) $validator->errors()->add('set_instances', 'Internal identifiers must be unique within this equipment record.');
    }
}
