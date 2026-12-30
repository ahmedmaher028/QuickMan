<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_forgot_password_and_reset_password_pages(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Forgot password');

        $this->get(route('password.reset', ['token' => 'test-token', 'email' => 'customer@quickman.test']))
            ->assertOk()
            ->assertSee('Reset password')
            ->assertSee('customer@quickman.test');
    }

    public function test_registering_sends_verification_email_and_redirects_to_notice(): void
    {
        Notification::fake();

        $this->post(route('register.store'), [
            'name' => 'New Customer',
            'email' => 'new.customer@quickman.test',
            'phone' => '01012345678',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('verification.notice'));

        $user = User::query()->where('email', 'new.customer@quickman.test')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertNull($user->email_verified_at);
        $this->assertSame(UserRole::Customer, $user->role);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_unverified_customer_is_redirected_to_verification_notice_before_checkout(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('checkout.index'))
            ->assertRedirect(route('verification.notice'));

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Verify your email')
            ->assertSee('Resend verification email');
    }

    public function test_verified_customer_is_redirected_away_from_verification_notice(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertRedirect(route('home'));
    }

    public function test_customer_can_verify_email_with_signed_link(): void
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)
            ->get($url)
            ->assertRedirect(route('home'))
            ->assertSessionHas('success');

        $this->assertNotNull($user->fresh()->email_verified_at);

        $this->actingAs($user)
            ->get(route('verification.verify', ['id' => $user->id, 'hash' => 'invalid-hash']))
            ->assertForbidden();
    }

    public function test_verification_link_is_rejected_for_another_user(): void
    {
        $user = User::factory()->unverified()->create();
        $other = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $other->id,
            'hash' => sha1($other->email),
        ]);

        $this->actingAs($user)
            ->get($url)
            ->assertForbidden();

        $this->assertNull($user->fresh()->email_verified_at);
        $this->assertNull($other->fresh()->email_verified_at);
    }

    public function test_unverified_customer_can_resend_verification_email(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->from(route('verification.notice'))
            ->post(route('verification.send'))
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('success');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_verified_customer_does_not_receive_another_verification_email(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect(route('home'));

        Notification::assertNotSentTo($user, VerifyEmail::class);
    }

    public function test_customer_can_request_password_reset_link_and_reset_password(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'reset.me@quickman.test',
        ]);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('success');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token): bool {
            $token = $notification->token;

            return true;
        });

        $this->assertNotEmpty($token);

        $this->post(route('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('new-password123', $user->fresh()->password));
    }

    public function test_password_reset_rejects_invalid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'invalid.token@quickman.test',
        ]);
        $originalHash = $user->password;

        $this->from(route('password.reset', ['token' => 'bad-token', 'email' => $user->email]))
            ->post(route('password.store'), [
                'token' => 'bad-token',
                'email' => $user->email,
                'password' => 'new-password123',
                'password_confirmation' => 'new-password123',
            ])
            ->assertSessionHasErrors('email');

        $this->assertSame($originalHash, $user->fresh()->password);
    }

    public function test_forgot_password_reports_unknown_email(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'nobody@quickman.test'])
            ->assertSessionHasErrors('email');

        Notification::assertNothingSent();
    }
}
