<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ResolveConditionLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->active && $this->user()->hasVerifiedEmail();
    }

    public function rules(): array
    {
        return [
            'resolution_notes' => ['required', 'string', 'min:8', 'max:5000'],
            'password' => ['required', 'string'],
        ];
    }
}
