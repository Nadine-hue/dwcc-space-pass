<?php

namespace App\Http\Requests;

use App\Models\Request as SpaceRequest;
use App\Services\EquipmentPickerCatalog;
use App\Support\ReservationTimePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateRequestDraftRequest extends FormRequest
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
            $this->merge(['items' => array_map(fn ($quantity) => $quantity === '' || $quantity === null ? 0 : $quantity, $items)]);
        }
        $groups = $this->input('equipment_groups');
        if (is_array($groups)) {
            $this->merge(['equipment_groups' => array_map(fn ($quantity) => $quantity === '' || $quantity === null ? 0 : $quantity, $groups)]);
        }
    }

    public function authorize(): bool
    {
        $request = $this->route('request');
        if ($this->user() === null || ! $request instanceof SpaceRequest) {
            return false;
        }

        return $this->user()->can('update', $request);
    }

    public function rules(): array
    {
        if ($this->input('reservation_form') === '1') {
            return SaveReservationDraftRequest::rulesFor($this)
                + ['optimistic_version' => ['required', 'integer', 'min:0']];
        }

        $rules = $this->route('request')?->type === 'Facility'
            ? (new SaveFacilityDraftRequest)->rules()
            : ($this->route('request')?->type === 'Service'
                ? (new SaveServiceDraftRequest)->rules()
                : SaveEquipmentDraftRequest::rulesFor($this));

        return $rules + ['optimistic_version' => ['required', 'integer', 'min:0']];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('reservation_form') === '1') {
                if ($this->input('intent') === 'submit') {
                    $facilityResourceIds = $this->input('facility_resource_ids', []);
                    $hasFacilities = is_array($facilityResourceIds) && $facilityResourceIds !== [];
                    $hasEquipment = collect($this->input('items', []))->contains(
                        fn ($quantity) => is_numeric($quantity) && (int) $quantity >= 1,
                    ) || collect($this->input('equipment_groups', []))->contains(
                        fn ($quantity) => is_numeric($quantity) && (int) $quantity >= 1,
                    );
                    $equipmentGroups = $this->input('equipment_groups', []);
                    if (is_array($equipmentGroups)) {
                        foreach (array_keys($equipmentGroups) as $representativeId) {
                            $members = app(EquipmentPickerCatalog::class)->members((int) $representativeId);
                            if ($members->isEmpty() || (int) $members->first()->id !== (int) $representativeId) {
                                $validator->errors()->add('equipment_groups', 'A selected equipment type is no longer available.');
                                break;
                            }
                        }
                    }
                    $requestType = $this->input('request_type');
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
                    $kind = $hasFacilities ? 'Facility' : 'Equipment';
                    foreach (app(ReservationTimePolicy::class)->errors(
                        $this->input('starts_at'), $this->input('ends_at'), $kind,
                    ) as $field => $message) {
                        $validator->errors()->add($field, $message);
                    }
                }

                return;
            }
            if ($this->input('intent') === 'submit' && $this->route('request')?->status === 'Pending Approval') {
                return;
            }
            $kind = in_array($this->route('request')?->type, ['Facility', 'Service'], true)
                ? $this->route('request')->type : 'Equipment';
            foreach (app(ReservationTimePolicy::class)->errors($this->input('starts_at'), $this->input('ends_at'), $kind) as $field => $message) {
                $validator->errors()->add($field, $message);
            }
            $additional = $this->input('additional_facility_resource_ids', []);
            if (is_array($additional) && $this->input('facility_resource_id') !== null
                && in_array((string) $this->input('facility_resource_id'), array_map('strval', $additional), true)) {
                $validator->errors()->add('additional_facility_resource_ids',
                    'The primary facility cannot also be selected as an additional facility.');
            }
        });
    }
}
