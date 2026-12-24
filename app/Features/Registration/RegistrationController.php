<?php

/* Feature: Registration. Create validated customer/provider accounts using User's shared password cast. */

namespace App\Features\Registration;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class RegistrationController
{
    public function index(): View
    {
        return view('features.registration.index');
    }

    public function register(RegistrationRequest $request): RedirectResponse
    {
        // Registration: FormRequest validation runs first; the unique index also prevents racing inserts.
        try {
            // Password hashing: User uses Auth/Concerns/HashesPasswords before saving this value.
            User::create($request->safe()->except(['terms', 'password_confirmation']));
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages(['email' => 'Email already registered.']);
        }

        return redirect()->route('login')->with('registered', true);
    }
}
