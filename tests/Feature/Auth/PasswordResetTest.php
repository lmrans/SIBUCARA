<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\PasswordChangedNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertOk();
    }

    public function test_halaman_lupa_password_menampilkan_petunjuk_log_saat_mailer_log(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');
        config()->set('mail.default', 'log');

        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('storage/logs/laravel.log');
    }

    public function test_halaman_lupa_password_tidak_menampilkan_petunjuk_log_saat_mailer_smtp(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');
        config()->set('mail.default', 'smtp');

        $this->get('/forgot-password')
            ->assertOk()
            ->assertDontSee('storage/logs/laravel.log');
    }

    public function test_halaman_lupa_password_menyembunyikan_petunjuk_log_di_produksi(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');
        config()->set('mail.default', 'log');

        $this->get('/forgot-password')
            ->assertOk()
            ->assertDontSee('storage/logs/laravel.log');
    }

    public function test_validasi_reset_link_menolak_email_kosong(): void
    {
        Notification::fake();

        $this->post('/forgot-password', ['email' => ''])
            ->assertSessionHasErrors('email');

        Notification::assertNothingSent();
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_permintaan_reset_password_berulang_tidak_mengirim_email_lagi(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHasErrors('email');

        Notification::assertSentTimes(ResetPassword::class, 1);
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response->assertOk();

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));

        Notification::assertSentTo($user, PasswordChangedNotification::class);
    }

    public function test_password_tidak_berubah_dengan_token_invalid(): void
    {
        Notification::fake();

        $user = User::factory()->create();
        $passwordAwal = $user->password;

        $this->post('/reset-password', [
            'token' => 'token-invalid',
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasErrors('email');

        $this->assertSame($passwordAwal, $user->fresh()->password);

        Notification::assertNotSentTo($user, PasswordChangedNotification::class);
    }
}
