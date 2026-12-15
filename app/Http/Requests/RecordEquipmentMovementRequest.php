<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecordEquipmentMovementRequest extends FormRequest
{
    public function attributes(): array
    {
        return [
            'condition_rows.*' => 'inspection condition',
            'row_usability.*' => 'damage usability selection',
            'row_notes.*' => 'incident remarks',
            'counts.good' => 'good quantity',
            'counts.damaged' => 'damaged quantity',
            'counts.lost' => 'missing/lost quantity',
            'damage_groups.*.usable' => 'usable damaged quantity',
            'damage_groups.*.unusable' => 'unusable damaged quantity',
            'damage_groups.*.notes' => 'damage remarks',
            'inspection_rows.*.conditions' => 'condition selection for each unit',
            'inspection_sets.*.components.*.conditions' => 'condition selection for each component',
        ];
    }

    public function authorize(): bool
    {
        return $this->user()?->active && $this->user()->hasVerifiedEmail();
    }

    public function rules(): array
    {
        $release = $this->routeIs('equipment-accountability.release');

        return [
            'quantity' => ['sometimes', 'integer', 'min:1'],
            'counts' => ['sometimes', 'array:good,damaged,lost'],
            'counts.*' => ['nullable', 'integer', 'between:0,1000000'],
            'damage_groups' => ['sometimes', 'array', 'max:30'],
            'damage_groups.*' => ['array:usable,unusable,notes'],
            'damage_groups.*.usable' => ['nullable', 'integer', 'between:0,1000000'],
            'damage_groups.*.unusable' => ['nullable', 'integer', 'between:0,1000000'],
            'damage_groups.*.notes' => ['nullable', 'string', 'max:5000'],
            'loss_notes' => ['nullable', 'string', 'max:5000'],
            'inspection_rows' => ['sometimes', 'array', 'max:5000'],
            'inspection_rows.*' => ['array:conditions,notes,usability'],
            'inspection_rows.*.conditions' => ['sometimes', 'array', 'list', 'size:1'],
            'inspection_rows.*.conditions.*' => [Rule::in(['Good', 'Damaged', 'Lost'])],
            'inspection_rows.*.notes' => ['nullable', 'string', 'max:5000'],
            'inspection_rows.*.usability' => ['nullable', Rule::in(['usable', 'unusable'])],
            'inspection_sets' => ['sometimes', 'array', 'max:5000'],
            'inspection_sets.*' => ['array:whole_loss,notes,components'],
            'inspection_sets.*.whole_loss' => ['sometimes', 'accepted'],
            'inspection_sets.*.notes' => ['nullable', 'string', 'max:5000'],
            'inspection_sets.*.components' => ['sometimes', 'array', 'max:5000'],
            'inspection_sets.*.components.*' => ['array:conditions,notes,usability'],
            'inspection_sets.*.components.*.conditions' => ['sometimes', 'array', 'list', 'size:1'],
            'inspection_sets.*.components.*.conditions.*' => [Rule::in(['Good', 'Damaged', 'Lost'])],
            'inspection_sets.*.components.*.notes' => ['nullable', 'string', 'max:5000'],
            'inspection_sets.*.components.*.usability' => ['nullable', Rule::in(['usable', 'unusable'])],
            'damage_usable' => ['sometimes', 'boolean'],
            'optimistic_version' => ['required', 'integer', 'min:0'],
            'idempotency_key' => ['required', 'uuid'],
            'password' => ['required', 'string'],
            'early_return_confirmation' => ['sometimes', 'accepted'],
            'early_return_notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'recipient' => [$release ? 'required' : 'nullable', 'string', 'max:255'],
            'condition' => [$release ? 'nullable' : 'sometimes', Rule::in(['Good', 'Damaged', 'Lost'])],
            'before_condition' => [$release ? 'nullable' : 'prohibited', Rule::in(['Good', 'Damaged', 'Lost'])],
            'before_notes' => [$release ? 'nullable' : 'prohibited', 'string', 'max:5000'],
            'notes' => [Rule::requiredIf(! $release && \in_array($this->input('condition'), ['Damaged', 'Lost'], true)), 'nullable', 'string', 'max:5000', ...(! $release && \in_array($this->input('condition'), ['Damaged', 'Lost'], true) ? ['min:8'] : [])],
            'asset_ids' => ['sometimes', 'array'],
            'asset_ids.*' => ['integer', 'distinct', 'min:1'],
            'set_instance_ids' => ['sometimes', 'array'],
            'set_instance_ids.*' => ['integer', 'distinct', 'min:1'],
            'asset_identifiers' => ['sometimes', 'array'],
            'asset_identifiers.*' => ['string', 'distinct', 'max:255'],
            'component_conditions' => ['sometimes', 'array'],
            'component_conditions.*' => [Rule::in(['Good', 'Damaged', 'Lost', 'Missing', 'Unusable'])],
            'component_notes' => ['sometimes', 'array'],
            'component_notes.*' => ['nullable', 'string', 'max:5000'],
            'condition_rows' => ['sometimes', 'array', 'max:5000'],
            'condition_rows.*' => [Rule::in(['Good', 'Damaged', 'Lost'])],
            'row_notes' => ['sometimes', 'array'],
            'row_notes.*' => ['nullable', 'string', 'max:5000'],
            'row_usability' => ['sometimes', 'array'],
            'row_usability.*' => ['nullable', Rule::in(['usable', 'unusable'])],
        ];
    }
}
