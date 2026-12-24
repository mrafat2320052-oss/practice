<?php

/*
 * Feature: Shared phone validation.
 * How it works: Applies the same allowed characters and 7-to-15 digit limit during signup and profile changes.
 */

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Shared identity policy: registration and profile updates accept the same phone format. */
class PhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! preg_match('/^\+?[0-9][0-9 ()-]*$/D', $value)) {
            $fail('Enter a phone number using digits, spaces, parentheses or hyphens.');

            return;
        }

        $digits = strlen(preg_replace('/\D/', '', $value));
        if ($digits < 7 || $digits > 15) {
            $fail('Phone number must contain 7 to 15 digits.');
        }
    }
}
