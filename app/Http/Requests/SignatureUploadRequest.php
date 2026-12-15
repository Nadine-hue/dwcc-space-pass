<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;

class SignatureUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return self::canRegister($this->user());
    }

    public static function canRegister(?User $user): bool
    {
        return (bool) $user?->active && in_array($user?->role?->code, [
            'student', 'adviser', 'dean', 'vpa', 'comlab', 'isso',
            'properties_personnel', 'gs_supervisor', 'isso_lights_sounds',
        ], true);
    }

    public function rules(): array
    {
        return [
            'signature' => ['required', 'file', 'max:2048'],
            'current_password' => ['required', 'current_password'],
            'consent' => ['required', 'accepted'],
        ];
    }
}
