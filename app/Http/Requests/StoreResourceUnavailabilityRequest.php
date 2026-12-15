<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreResourceUnavailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $resource = $this->route('resource');
        return $this->user() !== null && $resource && $this->user()->can('manageUnavailability', $resource);
    }

    public function rules(): array
    {
        $resource = $this->route('resource');
        return [
            'quantity' => [$resource?->kind === 'Facility' ? 'nullable' : 'required', 'integer', 'min:1'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'reason' => ['required', 'string', 'max:500'],
        ];
    }
}
