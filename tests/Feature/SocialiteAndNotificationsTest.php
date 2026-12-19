<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use App\Notifications\PelangganCreatedNotification;
use App\Notifications\WelcomeUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class SocialiteAndNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_login_redirects_to_google(): void
    {
        Socialite::fake('google');

        $this->get(route('redirect.google'))
            ->assertRedirect('https://socialite.fake/google/authorize');
    }

    public function test_google_callback_creates_account_and_authenticates_user(): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'name' => 'Google User',
            'email' => 'google@example.test',
        ]));

        $this->get(route('google.callback'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('last_login');

        $user = User::where('email', 'google@example.test')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('Google User', $user->name);
        $this->assertSame('Pelanggan', $user->role);
    }

    public function test_google_callback_reuses_existing_email_account(): void
    {
        $user = User::factory()->create([
            'email' => 'existing@example.test',
            'role' => 'Admin',
        ]);
        Socialite::fake('google', SocialiteUser::fake([
            'email' => 'existing@example.test',
        ]));

        $this->get(route('google.callback'))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_sends_a_welcome_notification_with_a_working_reset_link(): void
    {
        Notification::fake();

        $this->post(route('auth.register'), [
            'name' => 'New Customer',
            'email' => 'new-customer@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('auth'));

        $user = User::where('email', 'new-customer@example.test')->firstOrFail();
        Notification::assertSentTo($user, WelcomeUser::class, fn (WelcomeUser $notification, array $channels): bool => $channels === ['mail']);
        $notification = Notification::sent($user, WelcomeUser::class)->first();

        $this->assertInstanceOf(WelcomeUser::class, $notification);
        $resetUrl = parse_url($notification->resetUrl);
        parse_str($resetUrl['query'] ?? '', $query);
        $token = basename($resetUrl['path']);

        $this->assertSame($user->email, $query['email']);
        $this->assertTrue(Password::tokenExists($user, $token));

        $this->get($notification->resetUrl)->assertOk()->assertSee('Reset Password');

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])->assertRedirect(route('auth'));

        $this->assertTrue(Hash::check('new-password123', $user->fresh()->password));
    }

    public function test_reset_password_rejects_an_invalid_token(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_creating_a_pelanggan_notifies_the_authenticated_admin(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)->post(route('admin.pelanggan.store'), [
            'nama' => 'Pelanggan Baru',
            'no_hp' => '081234567890',
            'alamat' => 'Bandung',
        ])->assertRedirect(route('admin.pelanggan.index'));

        $pelanggan = Pelanggan::where('nama', 'Pelanggan Baru')->firstOrFail();
        Notification::assertSentTo($admin, PelangganCreatedNotification::class, function (PelangganCreatedNotification $notification, array $channels) use ($pelanggan): bool {
            return $channels === ['mail'] && $notification->pelanggan->is($pelanggan);
        });
    }
}
