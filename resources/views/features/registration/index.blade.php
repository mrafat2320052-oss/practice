{{-- Feature: Registration. Owns this form and its welcome panel. --}}
@extends('layouts.auth', ['feature' => 'registration'])

@section('title', 'Create an Account')
@section('card-class', '')

@section('form')
            <section class="mm-form-panel mm-register-panel" aria-labelledby="register-heading">
                <div class="mm-form-intro">
<span class="mm-form-badge"><?= mmIcon('user') ?>
</span>
<span class="mm-eyebrow">A LITTLE HELP STARTS HERE</span>
<h1 id="register-heading" tabindex="-1">A little help starts here.</h1>
<p>Create an account. Make room for what matters.</p>
</div>
<form class="auth-form" method="POST" action="{{ route('register.store') }}">
@csrf
                    <fieldset class="account-type-fieldset">
                        <legend>How will you use MiniMates?</legend>
                        <div class="account-type-options">
                            <label class="account-type-card">
                                <input type="radio" name="account_type" value="customer" @checked(old('account_type', 'customer') === 'customer')>
                                <span class="account-type-inner">
<span class="account-type-icon account-customer" aria-hidden="true">âŒ‚</span>
<span>
<strong>Customer</strong>
<small>Find help for your home</small>
</span>
<span class="radio-indicator">
</span>
</span>
                            </label>
                            <label class="account-type-card">
                                <input type="radio" name="account_type" value="provider" @checked(old('account_type') === 'provider')>
                                <span class="account-type-inner">
<span class="account-type-icon account-provider" aria-hidden="true">âœ¦</span>
<span>
<strong>Service Provider</strong>
<small>Share your skills with others</small>
</span>
<span class="radio-indicator">
</span>
</span>
                            </label>
                        </div>
                    </fieldset>
                    <div class="form-grid">
                        <label class="form-field form-field-wide" for="register-name">
                            <span>Full Name</span>
                            <span class="input-shell">
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
<circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
<path d="M5 20c.7-3.2 3.2-5 7-5s6.3 1.8 7 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
</svg>
<input id="register-name" value="{{ old('name') }}" type="text" name="name" placeholder="Your full name" autocomplete="name" required>
</span>
                        </label>
                        <label class="form-field" for="register-email">
                            <span>Email Address</span>
                            <span class="input-shell">
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
<rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/>
<path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
<input id="register-email" value="{{ old('email') }}" type="email" name="email" placeholder="you@example.com" autocomplete="email" required>
</span>
                        </label>
                        <label class="form-field" for="register-phone">
                            <span>Phone Number</span>
                            <span class="input-shell">
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
<path d="M7 3h10a1.5 1.5 0 0 1 1.5 1.5v15A1.5 1.5 0 0 1 17 21H7a1.5 1.5 0 0 1-1.5-1.5v-15A1.5 1.5 0 0 1 7 3Z" stroke="currentColor" stroke-width="1.7"/>
<path d="M10 17.5h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
</svg>
<input id="register-phone" value="{{ old('phone') }}" type="tel" name="phone" placeholder="+880 1XXX-XXXXXX" autocomplete="tel" required>
</span>
                        </label>
                        <label class="form-field" for="register-password">
                            <span>Password</span>
                            <span class="input-shell">
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
<rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.7"/>
<path d="M8 10V7a4 4 0 0 1 8 0v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
</svg>
<input id="register-password" type="password" name="password" placeholder="Create a password" autocomplete="new-password" minlength="8" required>
<button class="password-toggle" type="button" data-password-toggle="register-password" aria-controls="register-password" aria-pressed="false" aria-label="Show password">Show</button>
</span>
                        </label>
                        <label class="form-field" for="register-confirm">
                            <span>Confirm Password</span>
                            <span class="input-shell">
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
<rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.7"/>
<path d="M8 10V7a4 4 0 0 1 8 0v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
</svg>
<input id="register-confirm" type="password" name="password_confirmation" placeholder="Enter it again" autocomplete="new-password" minlength="8" required>
<button class="password-toggle" type="button" data-password-toggle="register-confirm" aria-controls="register-confirm" aria-pressed="false" aria-label="Show confirm password">Show</button>
</span>
                        </label>
                    </div>
                    <label class="checkbox-label terms-label">
<input type="checkbox" name="terms" @checked(old('terms')) required>
<span>I agree to the Terms and Conditions and Privacy Policy.</span>
</label>
                    <button class="button button-primary auth-submit" type="submit">
<span class="mm-submit-icon"><?= mmIcon('user') ?>
</span>Sign Up</button>
                </form>
                <p class="mm-switch">Already have an account? <a href="{{ route('login') }}" data-auth-view="login">Login</a>
</p>
            </section>
@endsection

@section('welcome')
                <div class="mm-welcome-copy mm-hello">
                    <span class="mm-welcome-emblem"><?= mmIcon('home') ?>
</span>
<span class="mm-welcome-line" aria-hidden="true">
</span>
                    <h2>More room<br>for living.</h2>
                    <p>A home to care for. A life to get back to. Find your starting point with MiniMates.</p>
                    <a class="mm-outline-button" href="{{ route('login') }}" data-auth-view="login">Login</a>
                </div>
@endsection
