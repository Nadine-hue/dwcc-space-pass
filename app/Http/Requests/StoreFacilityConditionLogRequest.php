<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreFacilityConditionLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->active && $this->user()->hasVerifiedEmail();
    }

    public function rules(): array
    {
        return [
            'resource_id' => ['required', 'integer', Rule::exists('resources', 'id')->where('kind', 'Facility')->where('active', true)],
            'phase' => ['required', Rule::in(['before', 'after'])],
            'condition' => ['required', Rule::in(['Good', 'Damaged', 'Lost'])],
            'notes' => [Rule::requiredIf(in_array($this->input('condition'), ['Damaged', 'Lost'], true)),
                'nullable', 'string', 'max:5000',
                ...(in_array($this->input('condition'), ['Damaged', 'Lost'], true) ? ['min:8'] : [])],
            'password' => ['required', 'string'],
        ];
    }
}
