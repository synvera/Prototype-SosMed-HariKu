<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthAndOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_login_and_register_screens(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Username atau Email')
            ->assertSee('Langkah 2 dari 3');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Create Your Account')
            ->assertSee('Langkah 3 dari 3')
            ->assertSee('Username')
            ->assertSee('Email')
            ->assertSee('Password')
            ->assertDontSee('Nama Lengkap')
            ->assertDontSee('Konfirmasi Password');
    }

    public function test_register_form_shows_gmail_email_shortcut(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('gmail-suggestion', false)
            ->assertSee('@gmail.com');
    }

    public function test_user_can_register_and_is_redirected_to_onboarding(): void
    {
        $response = $this->post('/register', [
            'username' => 'Kahfi_Dev',
            'email' => 'kahfi.new@hariku.test',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('onboarding.show'));
        $this->assertAuthenticated();

        $user = User::where('email', 'kahfi.new@hariku.test')->first();
        $this->assertNotNull($user);
        $this->assertEquals('kahfi_dev', $user->username);
        $this->assertFalse($user->is_onboarded);
        $this->assertNotEquals('secret123', $user->password);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_duplicate_username_and_email_are_rejected(): void
    {
        User::factory()->create([
            'username' => 'kahfi',
            'email' => 'kahfi@hariku.test',
        ]);

        $response = $this->post('/register', [
            'username' => 'kahfi',
            'email' => 'kahfi@hariku.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertSessionHasErrors(['username', 'email']);
        $this->assertGuest();
    }

    public function test_user_can_login_with_username_or_email_and_rejects_wrong_password(): void
    {
        $user = User::factory()->create([
            'username' => 'kahfi',
            'email' => 'kahfi@hariku.test',
            'password' => Hash::make('secret123'),
            'is_onboarded' => true,
        ]);

        // Password salah ditolak
        $wrongResponse = $this->post('/login', [
            'login' => 'kahfi',
            'password' => 'salahpassword',
        ]);
        $wrongResponse->assertSessionHasErrors(['login']);
        $this->assertGuest();

        // Login dengan username berhasil
        $usernameResponse = $this->post('/login', [
            'login' => 'kahfi',
            'password' => 'secret123',
        ]);
        $usernameResponse->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        // Logout
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        // Login dengan email berhasil
        $emailResponse = $this->post('/login', [
            'login' => 'kahfi@hariku.test',
            'password' => 'secret123',
        ]);
        $emailResponse->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rate_limiting_blocks_after_five_failed_attempts(): void
    {
        User::factory()->create([
            'username' => 'kahfi',
            'password' => Hash::make('secret123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'login' => 'kahfi',
                'password' => 'wrong-pass',
            ]);
        }

        $lockedResponse = $this->post('/login', [
            'login' => 'kahfi',
            'password' => 'secret123',
        ]);

        $lockedResponse->assertSessionHasErrors(['login']);
        $this->assertGuest();
    }

    public function test_onboarding_flow_blocks_home_until_completed_and_does_not_repeat(): void
    {
        $user = User::factory()->create(['is_onboarded' => false]);

        // User belum onboarding mencoba akses /home -> diarahkan ke /onboarding
        $this->actingAs($user)
            ->get('/home')
            ->assertRedirect(route('onboarding.show'));

        // Menyelesaikan onboarding
        $this->actingAs($user)
            ->post('/onboarding', ['accept_terms' => '1'])
            ->assertRedirect(route('home'));

        $this->assertTrue($user->fresh()->is_onboarded);

        // Mengakses /onboarding lagi setelah selesai -> diarahkan ke /home
        $this->actingAs($user->fresh())
            ->get('/onboarding')
            ->assertRedirect(route('home'));
    }

    public function test_onboarding_cannot_be_completed_without_accepting_guidelines(): void
    {
        $user = User::factory()->create(['is_onboarded' => false]);

        $this->actingAs($user)
            ->post('/onboarding')
            ->assertSessionHasErrors('accept_terms');

        $this->assertFalse($user->fresh()->is_onboarded);
    }

    public function test_guest_cannot_access_protected_routes(): void
    {
        $this->get('/home')->assertRedirect(route('login'));
        $this->get('/onboarding')->assertRedirect(route('login'));
    }

    public function test_password_reset_flow_works_properly(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'kahfi@hariku.test',
            'password' => Hash::make('oldpassword'),
        ]);

        $this->post('/forgot-password', ['email' => 'kahfi@hariku.test'])
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use (&$token) {
            $token = $notification->token;

            return true;
        });

        $this->assertNotNull($token);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => 'kahfi@hariku.test',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }
}
