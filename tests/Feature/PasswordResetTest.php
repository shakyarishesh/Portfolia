<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_reset_password_via_emailed_link(): void
    {
        Notification::fake();
        $user = User::factory()->create(['is_admin' => false]);

        $this->get('/admin/login')->assertSee('Forgot password?');
        $this->get('/admin/forgot-password')->assertOk();
        $this->post('/admin/forgot-password', ['email' => $user->email])->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use (&$token) {
            $token = $n->token;

            return true;
        });

        $this->get('/admin/reset-password/'.$token.'?email='.urlencode($user->email))->assertOk();
        $this->post('/admin/reset-password', ['token' => $token, 'email' => $user->email, 'password' => 'new-secret-1', 'password_confirmation' => 'new-secret-1'])
            ->assertRedirect('/admin/login');

        $this->assertTrue(Hash::check('new-secret-1', $user->fresh()->password));
    }

    public function test_super_admin_cannot_use_forgot_password(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['is_admin' => true]);

        // Same generic reply as a real account, but nothing is sent.
        $this->post('/admin/forgot-password', ['email' => $admin->email])->assertSessionHas('status');
        Notification::assertNothingSent();

        // Even a valid token can't be used to reset an admin's password.
        $token = Password::broker()->createToken($admin);
        $this->post('/admin/reset-password', ['token' => $token, 'email' => $admin->email, 'password' => 'new-secret-1', 'password_confirmation' => 'new-secret-1'])
            ->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('password', $admin->fresh()->password));
    }

    public function test_unknown_email_gets_the_same_reply(): void
    {
        Notification::fake();
        $this->post('/admin/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status')->assertSessionHasNoErrors();
        Notification::assertNothingSent();
    }
}
