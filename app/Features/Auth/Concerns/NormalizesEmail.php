<?php

/* Feature: Shared identity validation. Keep email normalization consistent across both public forms. */

namespace App\Features\Auth\Concerns;

trait NormalizesEmail
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => strtolower(trim($this->input('email')))]);
        }
    }
}
