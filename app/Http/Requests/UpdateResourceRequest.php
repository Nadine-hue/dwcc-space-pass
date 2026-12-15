<?php

namespace App\Http\Requests;

use App\Policies\ResourcePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateResourceRequest extends FormRequest
{
    use Concerns\ParsesEquipmentSetPayload;
    use Concerns\NormalizesResourceOperatingTimes;

    protected function prepareForValidation(): void
    {
        $this->normalizeResourceOperatingTimes();
        $resource = $this->route('resource');
        if ($resource?->kind === 'Equipment') {
            $this->mergeEquipmentSetPayload();
            $this->merge([
                'recording_method' => $this->input('recording_method') ?: ($resource->recording_method ?: 'quantity'),
                'is_set' => $this->has('is_set') ? $this->boolean('is_set') : (bool) $resource->is_set,
                'borrow_mode' => $this->input('borrow_mode') ?: ($resource->borrow_mode ?: 'separate'),
            ]);
        }
    }

    public function authorize(): bool
    {
        $resource = $this->route('resource');

        return $this->user() !== null && $resource && $this->user()->can('update', $resource);
    }

    public function rules(): array
    {
        $resource = $this->route('resource');
        $officeId = app(ResourcePolicy::class)->managerOffice($this->user())?->id;

        return [
            'name' => [Rule::requiredIf(in_array($resource?->kind, ['Facility', 'Equipment', 'Service'], true)), 'nullable', 'string', 'max:255'],
            'code' => [
                $resource?->kind === 'Facility' ? 'required' : 'nullable',
                'string',
                'max:150',
                Rule::unique('resources', 'code')->ignore($resource?->getKey()),
            ],
            'category' => ['nullable', 'string', 'max:150'],
            'recording_method' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', Rule::in(['per_item', 'quantity'])],
            'is_set' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'boolean'],
            'borrow_mode' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', Rule::in(['separate', 'facility_only'])],
            'serial_number' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'manufacturer_name' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'brand' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'model' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'accountable_person_name' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:255'],
            'date_purchased' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'date'],
            'date_deployed' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'date', 'after_or_equal:date_purchased'],
            'equipment_condition' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', Rule::in(['Good', 'Damaged', 'Lost', 'Missing', 'Unusable'])],
            'set_instances' => [Rule::excludeIf($resource?->kind !== 'Equipment'), Rule::requiredIf($resource?->kind === 'Equipment' && $this->boolean('is_set')), 'nullable', 'array', 'min:1'],
            'set_instances_payload' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'sometimes', 'nullable', 'string', 'max:2000000'],
            'set_instances_expected_count' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'integer', 'min:1', 'max:500'],
            'set_components_expected_count' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'integer', 'min:1', 'max:25000'],
            'set_instances.*.id' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'integer', 'distinct'],
            'set_instances.*.internal_identifier' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:100'],
            'set_instances.*.property_code' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.set_name' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.serial_number' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.manufacturer_name' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.brand' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.model' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.accountable_person_name' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:255'],
            'set_instances.*.date_purchased' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'date'],
            'set_instances.*.date_deployed' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'date', 'after_or_equal:set_instances.*.date_purchased'],
            'set_instances.*.condition' => [Rule::excludeIf($resource?->kind !== 'Equipment'), Rule::requiredIf($resource?->kind === 'Equipment' && $this->boolean('is_set')), 'nullable', Rule::in(['Good', 'Damaged', 'Lost', 'Missing', 'Unusable'])],
            'set_instances.*.components' => [Rule::excludeIf($resource?->kind !== 'Equipment'), Rule::requiredIf($resource?->kind === 'Equipment' && $this->boolean('is_set')), 'nullable', 'array', 'min:1'],
            'set_instances.*.components.*.id' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'integer', 'distinct'],
            'set_instances.*.components.*.component_type' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'required_with:set_instances', 'string', 'max:50'],
            'set_instances.*.components.*.property_code' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.components.*.serial_number' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.components.*.manufacturer_name' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.components.*.brand' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.components.*.model' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.components.*.accountable_person_name' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'string', 'max:255'],
            'set_instances.*.components.*.date_purchased' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'date'],
            'set_instances.*.components.*.date_deployed' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'date'],
            'set_instances.*.components.*.condition' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'required_with:set_instances', Rule::in(['Good', 'Damaged', 'Lost', 'Missing', 'Unusable'])],
            'collection_id' => [Rule::excludeIf($resource?->kind !== 'Equipment'), Rule::requiredIf($resource?->kind === 'Equipment' && $this->filled('category_id')), 'nullable', 'integer',
                Rule::exists('collections', 'id')->where('office_id', $officeId)->where('active', true)],
            'category_id' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'integer',
                Rule::exists('categories', 'id')->where('collection_id', $this->input('collection_id'))->where('active', true)],
            'facility_resource_id' => [Rule::excludeIf($resource?->kind !== 'Equipment'), 'nullable', 'integer',
                Rule::exists('resources', 'id')->where('kind', 'Facility')->where('office_id', $officeId)->where('active', true)],
            'opening_time' => ['nullable', 'date_format:H:i'],
            'closing_time' => ['nullable', 'date_format:H:i', 'different:opening_time'],
            'capacity' => [Rule::requiredIf($resource?->kind === 'Facility'), 'nullable', 'integer', 'min:1', 'max:4294967295'],
            'total_quantity' => [Rule::excludeIf($resource?->kind !== 'Equipment'), Rule::requiredIf($resource?->kind === 'Equipment' && $this->input('recording_method') === 'quantity' && ! $this->boolean('is_set')), 'nullable', 'integer', 'min:1', 'max:4294967295'],
            'unavailable_quantity' => [Rule::excludeIf(fn () => $resource?->kind !== 'Equipment' || $this->input('recording_method') !== 'quantity' || $this->boolean('is_set')), 'required', 'integer', 'min:0', 'max:4294967295', 'lte:total_quantity'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $resource = $this->route('resource');
        if (! $resource) {
            return;
        }

        $validator->after(function (Validator $validator) use ($resource): void {
            $this->validateOperatingTimeOrder($validator, $resource->kind === 'Facility');
            if ($resource->kind !== 'Equipment') {
                return;
            }
            $this->validateEquipmentSetShape($validator);
            if ($resource?->kind === 'Equipment' && $this->input('borrow_mode') === 'facility_only' && ! $this->filled('facility_resource_id')) {
                $validator->errors()->add('facility_resource_id', 'Facility-only equipment must be assigned to a facility.');
            }
            if ($resource?->kind === 'Equipment' && $this->boolean('is_set') && $this->input('recording_method') !== 'per_item') {
                $validator->errors()->add('recording_method', 'Identifiable equipment sets must be recorded per item.');
            }
            if ($resource?->kind === 'Equipment' && ! $this->boolean('is_set') && $this->input('recording_method') === 'per_item'
                && blank($this->input('serial_number')) && blank($this->input('code'))) {
                $validator->errors()->add('serial_number', 'Enter at least one identifier: Manufacturer Serial Number or Property Identification Code.');
            }
            $facilityResourceId = $this->input('facility_resource_id');
            if ($facilityResourceId !== null && (string) $facilityResourceId === (string) $resource->getKey()) {
                $validator->errors()->add('facility_resource_id', 'A resource cannot be assigned to itself as its facility.');
            }
        });
    }

    public function messages(): array
    {
        return ['code.unique' => 'Duplicate resource code/serial number already exists.'];
    }
}
