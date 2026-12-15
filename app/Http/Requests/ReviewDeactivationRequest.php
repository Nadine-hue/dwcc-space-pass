<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ReviewDeactivationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->active && $this->user()->hasVerifiedEmail()
            && $this->user()->role?->code === 'system_administrator';
    }

    public function rules(): array
    {
        return [
            'review_notes' => ['required', 'string', 'min:8', 'max:2000'],
            'password' => ['required', 'string'],
        ];
    }
}
