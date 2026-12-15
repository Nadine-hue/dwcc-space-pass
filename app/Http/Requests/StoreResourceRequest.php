<?php

namespace App\Http\Requests;

use App\Policies\ResourcePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreResourceRequest extends FormRequest
{
    use Concerns\ParsesEquipmentSetPayload;
    use Concerns\NormalizesResourceOperatingTimes;

    protected function prepareForValidation(): void
    {
        $this->normalizeResourceOperatingTimes();
        if ($this->input('kind') === 'Equipment') {
            $this->mergeEquipmentSetPayload();
        }
        if ($this->input('kind') === 'Equipment') {
            $this->merge([
                'recording_method' => $this->input('recording_method') ?: 'quantity',
                'is_set' => $this->has('is_set') ? $this->boolean('is_set') : false,
                'borrow_mode' => $this->input('borrow_mode') ?: 'separate',
            ]);
        }
    }

    public function authorize(): bool
    {
        $kind = $this->input('kind');

        return $this->user() !== null && in_array($kind, ['Facility', 'Equipment', 'Service'], true)
            && $this->user()->can('create', [\App\Models\Resource::class, $kind]);
    }

    public function rules(): array
    {
        $kind = $this->input('kind');
        $officeId = app(ResourcePolicy::class)->managerOffice($this->user())?->id;

        return [
            'kind' => ['required', Rule::in(['Facility', 'Equipment', 'Service'])],
            'name' => [Rule::requiredIf(in_array($kind, ['Facility', 'Equipment', 'Service'], true)), 'nullable', 'string', 'max:255'],
            'code' => [
                $kind === 'Facility' ? 'required' : 'nullable',
                'string',
                'max:150',
                Rule::unique('resources', 'code'),
            ],
            'category' => ['nullable', 'string', 'max:150'],
            'recording_method' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', Rule::in(['per_item', 'quantity'])],
            'is_set' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'boolean'],
            'borrow_mode' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', Rule::in(['separate', 'facility_only'])],
            'serial_number' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'manufacturer_name' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'brand' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'model' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'accountable_person_name' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:255'],
            'date_purchased' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'date'],
            'date_deployed' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'date', 'after_or_equal:date_purchased'],
            'equipment_condition' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', Rule::in(['Good', 'Damaged', 'Lost', 'Missing', 'Unusable'])],
            'collection_id' => [Rule::excludeIf($kind !== 'Equipment'), Rule::requiredIf($kind === 'Equipment' && $this->filled('category_id')), 'nullable', 'integer',
                Rule::exists('collections', 'id')->where('office_id', $officeId)->where('active', true)],
            'category_id' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'integer',
                Rule::exists('categories', 'id')->where('collection_id', $this->input('collection_id'))->where('active', true)],
            'facility_resource_id' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'integer',
                Rule::exists('resources', 'id')->where('kind', 'Facility')->where('office_id', $officeId)->where('active', true)],
            'set_instances' => [Rule::excludeIf($kind !== 'Equipment'), Rule::requiredIf($kind === 'Equipment' && $this->boolean('is_set')), 'nullable', 'array', 'min:1'],
            'set_instances_payload' => [Rule::excludeIf($kind !== 'Equipment'), 'sometimes', 'nullable', 'string', 'max:2000000'],
            'set_instances_expected_count' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'integer', 'min:1', 'max:500'],
            'set_components_expected_count' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'integer', 'min:1', 'max:25000'],
            'set_instances.*.id' => [Rule::excludeIf($kind !== 'Equipment'), 'prohibited'],
            'set_instances.*.components.*.id' => [Rule::excludeIf($kind !== 'Equipment'), 'prohibited'],
            'set_instances.*.internal_identifier' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:100'],
            'set_instances.*.property_code' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.set_name' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.serial_number' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.manufacturer_name' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.brand' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.model' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.accountable_person_name' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:255'],
            'set_instances.*.date_purchased' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'date'],
            'set_instances.*.date_deployed' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'date', 'after_or_equal:set_instances.*.date_purchased'],
            'set_instances.*.condition' => [Rule::excludeIf($kind !== 'Equipment'), Rule::requiredIf($kind === 'Equipment' && $this->boolean('is_set')), 'nullable', Rule::in(['Good', 'Damaged', 'Lost', 'Missing', 'Unusable'])],
            'set_instances.*.components' => [Rule::excludeIf($kind !== 'Equipment'), Rule::requiredIf($kind === 'Equipment' && $this->boolean('is_set')), 'nullable', 'array', 'min:1'],
            'set_instances.*.components.*.component_type' => [Rule::excludeIf($kind !== 'Equipment'), 'required_with:set_instances', 'string', 'max:50'],
            'set_instances.*.components.*.property_code' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.components.*.serial_number' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.components.*.manufacturer_name' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.components.*.brand' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.components.*.model' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:150'],
            'set_instances.*.components.*.accountable_person_name' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'string', 'max:255'],
            'set_instances.*.components.*.date_purchased' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'date'],
            'set_instances.*.components.*.date_deployed' => [Rule::excludeIf($kind !== 'Equipment'), 'nullable', 'date'],
            'set_instances.*.components.*.condition' => [Rule::excludeIf($kind !== 'Equipment'), 'required_with:set_instances', Rule::in(['Good', 'Damaged', 'Lost', 'Missing', 'Unusable'])],
            'opening_time' => ['nullable', 'date_format:H:i'],
            'closing_time' => ['nullable', 'date_format:H:i', 'different:opening_time'],
            'capacity' => [Rule::requiredIf($kind === 'Facility'), 'nullable', 'integer', 'min:1', 'max:4294967295'],
            'total_quantity' => [Rule::excludeIf($kind !== 'Equipment'), Rule::requiredIf($kind === 'Equipment' && $this->input('recording_method') === 'quantity' && ! $this->boolean('is_set')), 'nullable', 'integer', 'min:1', 'max:4294967295'],
            'unavailable_quantity' => [Rule::excludeIf(fn () => $kind !== 'Equipment' || $this->input('recording_method') !== 'quantity' || $this->boolean('is_set')), 'required', 'integer', 'min:0', 'max:4294967295', 'lte:total_quantity'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('kind') !== 'Equipment') {
                $this->validateOperatingTimeOrder($validator, $this->input('kind') === 'Facility');

                return;
            }
            $this->validateEquipmentSetShape($validator);
            $this->validateOperatingTimeOrder($validator, false);
            if ($this->input('borrow_mode') === 'facility_only' && ! $this->filled('facility_resource_id')) {
                $validator->errors()->add('facility_resource_id', 'Facility-only equipment must be assigned to a facility.');
            }
            if ($this->boolean('is_set') && $this->input('recording_method') !== 'per_item') {
                $validator->errors()->add('recording_method', 'Identifiable equipment sets must be recorded per item.');
            }
            if (! $this->boolean('is_set') && $this->input('recording_method') === 'per_item'
                && blank($this->input('serial_number')) && blank($this->input('code'))) {
                $validator->errors()->add('serial_number', 'Enter at least one identifier: Manufacturer Serial Number or Property Identification Code.');
            }
        });
    }

    public function messages(): array
    {
        return ['code.unique' => 'Duplicate resource code/serial number already exists.'];
    }

    private function mergeJsonField(string $field): void
    {
        $value = $this->input($field);
        if (! is_string($value) || trim($value) === '') {
            return;
        }
        $decoded = json_decode($value, true);
        if (is_array($decoded)) {
            $this->merge([$field => $decoded]);
        }
    }
}
