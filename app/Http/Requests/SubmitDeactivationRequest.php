<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SubmitDeactivationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->active && $this->user()->hasVerifiedEmail()
            && $this->user()->role?->code !== 'system_administrator';
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'min:8', 'max:2000'],
            'proof' => ['required', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:2048'],
        ];
    }
}
