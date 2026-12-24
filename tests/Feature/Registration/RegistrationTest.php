<?php

/* Feature: Registration regression tests. Exercise permitted workflows and reject invalid input. */

namespace Tests\Feature\Registration;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_errors_preserve_safe_fields_but_never_passwords(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Remember Me', 'email' => 'remember@example.test', 'phone' => 'invalid',
            'account_type' => 'provider', 'terms' => 'on', 'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);
        $response->assertRedirect('/register')->assertSessionHasErrors('phone')
            ->assertSessionHasInput('name', 'Remember Me')->assertSessionMissing('_old_input.password');
        $this->get('/register')->assertOk()->assertSee('value="Remember Me"', false)
            ->assertSee('value="remember@example.test"', false)->assertDontSee('secret-password');
    }

    public function test_registration_rejects_phone_numbers_outside_the_shared_digit_limit(): void
    {
        $this->post('/register', [
            'name' => 'Test Customer', 'email' => 'valid@example.test', 'phone' => '1234567890123456',
            'account_type' => 'customer', 'password' => 'safe-password',
            'password_confirmation' => 'safe-password', 'terms' => 'on',
        ])->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('users', 0);
    }

    private function validInput(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Test Member', 'email' => 'MEMBER@example.test', 'phone' => '01712345678',
            'account_type' => 'customer', 'password' => 'secret-password',
            'password_confirmation' => 'secret-password', 'terms' => 'on',
        ], $overrides);
    }

    public function test_registration_renders_only_its_form_and_feature_assets(): void
    {
        $this->get(route('register'))->assertOk()->assertViewIs('features.registration.index')
            ->assertSee('id="register-name"', false)->assertSee('name="_token"', false)
            ->assertSee('features/registration/registration.css')->assertSee('features/registration/registration.js')
            ->assertDontSee('features/login/login.css')->assertDontSee('features/login/login.js')
            ->assertDontSee('id="login-email"', false);
    }

    #[DataProvider('accountTypes')]
    public function test_customer_and_provider_can_register_with_hashed_passwords(string $accountType): void
    {
        $this->post(route('register.store'), $this->validInput(['account_type' => $accountType]))
            ->assertRedirect(route('login'))->assertSessionHas('registered', true);
        $user = User::where('email', 'member@example.test')->firstOrFail();
        $this->assertSame($accountType, $user->account_type);
        $this->assertTrue(Hash::check('secret-password', $user->password));
        $this->assertDatabaseMissing('users', ['password' => 'secret-password']);
        $this->assertGuest();
        $this->get(route('login'))->assertSee('Account created successfully. You can now log in.');
    }

    public static function accountTypes(): array
    {
        return [['customer'], ['provider']];
    }

    public function test_duplicate_email_is_rejected_after_normalization(): void
    {
        User::factory()->create(['email' => 'member@example.test']);
        $this->post(route('register.store'), $this->validInput(['email' => '  MEMBER@example.test  ']))
            ->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    #[DataProvider('invalidInput')]
    public function test_invalid_registration_is_rejected(array $overrides, string $field): void
    {
        $this->post(route('register.store'), $this->validInput($overrides))->assertSessionHasErrors($field);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public static function invalidInput(): array
    {
        return [
            'short name' => [['name' => 'A'], 'name'],
            'control character in name' => [['name' => "Test\x01Member"], 'name'],
            'invalid email' => [['email' => 'invalid'], 'email'],
            'invalid phone' => [['phone' => 'letters'], 'phone'],
            'short password' => [['password' => 'short', 'password_confirmation' => 'short'], 'password'],
            'unconfirmed password' => [['password_confirmation' => 'different-password'], 'password'],
            'bcrypt byte limit' => [['password' => str_repeat("\u{00E9}", 37), 'password_confirmation' => str_repeat("\u{00E9}", 37)], 'password'],
            'terms not accepted' => [['terms' => null], 'terms'],
            'administrator' => [['account_type' => 'admin'], 'account_type'],
            'unknown role' => [['account_type' => 'unknown'], 'account_type'],
        ];
    }

    public function test_missing_registration_fields_are_rejected(): void
    {
        $this->post(route('register.store'), [])->assertSessionHasErrors(['name', 'email', 'phone', 'password', 'account_type', 'terms']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_throttle_is_preserved(): void
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->post(route('register.store'), [])->assertSessionHasErrors('email');
        }
        $this->post(route('register.store'), [])->assertStatus(429);
    }
}
