<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class RegisterStudentRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    protected function prepareForValidation(): void { $this->merge(['email' => strtolower(trim((string) $this->email))]); }
    public function rules(): array { return ['name'=>['required','string','max:255'], 'email'=>['required','email','max:255','ends_with:@dwcc.edu.ph','unique:users,email'], 'department_id'=>['required','integer',Rule::exists('departments','id')->where('active',true)], 'password'=>['required','confirmed',Password::min(8)->mixedCase()->numbers()]]; }
}
