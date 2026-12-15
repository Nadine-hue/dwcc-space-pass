<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class NotifyReservationAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->active && $this->user()->hasVerifiedEmail();
    }

    public function rules(): array
    {
        return [
            'notes' => ['required', 'string', 'min:8', 'max:1000'],
        ];
    }
}
