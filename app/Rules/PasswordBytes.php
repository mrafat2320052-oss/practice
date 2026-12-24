<?php

/*
 * Feature: Shared password validation.
 * How it works: Rejects null characters and passwords over bcrypt's 72-byte limit; hashing is handled separately.
 */

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Shared password policy: bcrypt operates on bytes, so character limits alone are insufficient. */
class PasswordBytes implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && (strlen($value) > 72 || str_contains($value, "\0"))) {
            $fail('Password must be at most 72 bytes without null characters.');
        }
    }
}
