<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateResourceUnavailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $block = $this->route('unavailability');
        return $this->user() !== null && $block && $this->user()->can('manageUnavailability', $block->resource);
    }
    public function rules(): array
    {
        $block = $this->route('unavailability');
        return ['quantity' => [$block?->resource?->kind === 'Facility' ? 'nullable' : 'required', 'integer', 'min:1'], 'starts_at' => ['required', 'date'], 'ends_at' => ['required', 'date', 'after:starts_at'], 'reason' => ['required', 'string', 'max:500']];
    }
}
