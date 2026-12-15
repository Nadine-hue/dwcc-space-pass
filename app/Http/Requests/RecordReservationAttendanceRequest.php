<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class RecordReservationAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->active && $this->user()->hasVerifiedEmail();
    }

    public function rules(): array
    {
        return [
            'password' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'min:8', 'max:1000'],
        ];
    }
}
