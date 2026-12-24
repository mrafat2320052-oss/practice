<?php

/* Feature: Registration validation. Enforce this form's input rules before its controller runs. */

namespace App\Features\Registration;

use App\Features\Auth\Concerns\NormalizesEmail;
use App\Rules\PasswordBytes;
use App\Rules\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrationRequest extends FormRequest
{
    use NormalizesEmail;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100', 'not_regex:/[\x00-\x1F\x7F]/'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')],
            'phone' => ['bail', 'required', 'string', 'max:20', new PhoneNumber],
            'password' => ['bail', 'required', 'string', 'min:8', 'max:72', 'confirmed', new PasswordBytes],
            'account_type' => ['required', Rule::in(['customer', 'provider'])], 'terms' => ['accepted'],
        ];
    }
}
