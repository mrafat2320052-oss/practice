<?php

/*
 * Feature: Authentication / Password hashing.
 * How it works: Enables Laravel's hashed cast on User.password; plaintext goes through Hash::make before storage.
 */

namespace App\Features\Auth\Concerns;

/** Central password hashing for registration and profile changes. */
trait HashesPasswords
{
    protected function casts(): array
    {
        // Laravel's hashed cast calls Hash::make() when plaintext is assigned to User::password.
        // Existing valid hashes are retained, so factory hashes are not hashed a second time.
        return ['password' => 'hashed'];
    }
}
