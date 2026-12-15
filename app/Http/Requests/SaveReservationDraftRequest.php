<?php

namespace App\Http\Requests;

use App\Models\Request as SpaceRequest;
use App\Services\EquipmentPickerCatalog;
use App\Support\ReservationTimePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveReservationDraftRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (['start', 'end'] as $prefix) {
            if ($this->exists($prefix.'_date') || $this->exists($prefix.'_time')) {
                $date = $this->input($prefix.'_date');
                $time = $this->input($prefix.'_time');
                $field = $prefix === 'start' ? 'starts_at' : 'ends_at';
                $this->merge([$field => filled($date) && filled($time) ? $date.'T'.$time : null]);
            }
        }

        $items = $this->input('items');
        if (is_array($items)) {
            $this->merge(['items' => array_map(
                fn ($quantity) => $quantity === '' || $quantity === null ? 0 : $quantity,
                $items,
            )]);
        }
        $groups = $this->input('equipment_groups');
        if (is_array($groups)) {
            $this->merge(['equipment_groups' => array_map(
                fn ($quantity) => $quantity === '' || $quantity === null ? 0 : $quantity,
                $groups,
            )]);
        }
    }

    public function authorize(): bool
    {
        return $this->user()?->can('create', [SpaceRequest::class, 'Facility']) ?? false;
    }

    public function rules(): array
    {
        return self::rulesFor($this);
    }

    public static function rulesFor(HttpRequest $request): array
    {
        $requiresEquipmentPurpose = $request->input('intent') === 'submit'
            && (in_array($request->input('request_type'), ['equipment_only', 'both'], true)
                || collect($request->input('items', []))->contains(fn ($quantity) => is_numeric($quantity) && (int) $quantity >= 1)
                || collect($request->input('equipment_groups', []))->contains(fn ($quantity) => is_numeric($quantity) && (int) $quantity >= 1));

        return [
            'reservation_form' => ['required', 'in:1'],
            'intent' => ['nullable', Rule::in(['draft', 'submit'])],
            'facility_resource_ids' => ['sometimes', 'array', 'max:20'],
            'facility_resource_ids.*' => [
                'required', 'integer', 'distinct',
                Rule::exists('resources', 'id')->where('kind', 'Facility')->where('active', true),
            ],
            'request_type' => ['nullable', 'required_if:intent,submit', Rule::in(['facility_only', 'equipment_only', 'both'])],
            'classification' => ['nullable', Rule::in(['Academic', 'NonAcademic'])],
            'title' => ['nullable', 'string', 'max:255'],
            'purpose' => [Rule::requiredIf($requiresEquipmentPurpose),
                'nullable', 'string', 'max:10000'],
            'hide_event_details' => ['sometimes', 'boolean'],
            'starts_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'items_present' => ['sometimes', 'in:1'],
            'items' => ['sometimes', 'array', 'max:50'],
            'items.*' => ['integer', 'min:0'],
            'equipment_groups' => ['sometimes', 'array', 'max:50'],
            'equipment_groups.*' => ['integer', 'min:0'],
            'policy_acknowledgements' => ['sometimes', 'array', 'max:5'],
            'policy_acknowledgements.*' => [
                'required', 'string', 'distinct',
                Rule::in(['advance_planning', 'letter_of_intent', 'equipment_custody', 'accountability', 'return_reminder']),
            ],
            'optimistic_version' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('intent') !== 'submit') {
                return;
            }

            $facilityResourceIds = $this->input('facility_resource_ids', []);
            $hasFacilities = is_array($facilityResourceIds) && $facilityResourceIds !== [];
            $hasEquipment = collect($this->input('items', []))->contains(
                fn ($quantity) => is_numeric($quantity) && (int) $quantity >= 1,
            ) || collect($this->input('equipment_groups', []))->contains(
                fn ($quantity) => is_numeric($quantity) && (int) $quantity >= 1,
            );
            $equipmentGroups = $this->input('equipment_groups', []);
            $selectedEquipmentIds = collect($this->input('items', []))
                ->filter(fn ($quantity) => is_numeric($quantity) && (int) $quantity > 0)->keys()->map(fn ($id) => (int) $id);
            if (is_array($equipmentGroups)) {
                foreach (array_keys($equipmentGroups) as $representativeId) {
                    $members = app(EquipmentPickerCatalog::class)->members((int) $representativeId);
                    if ($members->isEmpty() || (int) $members->first()->id !== (int) $representativeId) {
                        $validator->errors()->add('equipment_groups', 'A selected equipment type is no longer available.');
                        break;
                    }
                    if ((int) ($equipmentGroups[$representativeId] ?? 0) > 0) {
                        $selectedEquipmentIds = $selectedEquipmentIds->merge($members->modelKeys());
                    }
                }
            }
            $kind = $hasFacilities ? 'Facility' : 'Equipment';
            $requestType = $this->input('request_type');
            $restricted = \App\Models\Resource::query()->whereIn('id', $selectedEquipmentIds->unique())
                ->where('borrow_mode', 'facility_only')->get(['id', 'facility_resource_id']);
            foreach ($restricted as $resource) {
                if ($requestType !== 'both' || ! $hasFacilities
                    || ! in_array((int) $resource->facility_resource_id, array_map('intval', $facilityResourceIds), true)) {
                    $validator->errors()->add('equipment_groups', 'Restricted equipment may be selected only with its assigned facility.');
                    break;
                }
            }

            if (! $hasFacilities && ! $hasEquipment) {
                $validator->errors()->add('reservation', 'Select at least one facility or equipment item.');
            }
            if (in_array($requestType, ['facility_only', 'equipment_only', 'both'], true)) {
                $matchesSelection = match ($requestType) {
                    'facility_only' => $hasFacilities && ! $hasEquipment,
                    'equipment_only' => ! $hasFacilities && $hasEquipment,
                    'both' => $hasFacilities && $hasEquipment,
                };
                if (! $matchesSelection) {
                    $validator->errors()->add('request_type', 'Make resource selections that match the chosen request type.');
                }
            }
            if ($hasFacilities && ! in_array($this->input('classification'), ['Academic', 'NonAcademic'], true)) {
                $validator->errors()->add('classification', 'Select an activity classification.');
            }
            foreach (app(ReservationTimePolicy::class)->errors(
                $this->input('starts_at'),
                $this->input('ends_at'),
                $kind,
            ) as $field => $message) {
                $validator->errors()->add($field, $message);
            }
        });
    }
}
