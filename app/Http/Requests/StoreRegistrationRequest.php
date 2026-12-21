<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+() .-]+$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:190', Rule::unique('registrations', 'email')],
            'organization' => ['required', 'string', 'min:2', 'max:180'],
            'position' => ['required', 'string', 'min:2', 'max:120'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'This email address has already been registered.',
            'phone.regex' => 'Enter a valid phone number using digits, spaces, +, brackets, dots or hyphens.',
        ];
    }
}
