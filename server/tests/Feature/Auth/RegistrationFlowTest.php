<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

// Register -> "verify your email" page -> click the link -> "email verified" page.
class RegistrationFlowTest extends TestCase
{
    use RefreshDatabase;

    private function register(array $overrides = [])
    {
        return $this->post('/register', array_merge([
            'first_name' => 'Ana',
            'last_name' => 'Reyes',
            'user_type' => 'student',
            'email' => 'ana.new@gordoncollege.edu.ph',
            'password' => 'password',
            'password_confirmation' => 'password',
        ], $overrides));
    }

    private function linkFor(User $user): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->user_id, 'hash' => sha1($user->email),
        ]);
    }

    public function test_registering_sends_the_verification_email_and_shows_the_verify_page(): void
    {
        Notification::fake();

        $this->register()->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'ana.new@gordoncollege.edu.ph')->firstOrFail();
        $this->assertSame('pending', $user->status);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);

        $this->get('/verify-email')->assertOk()->assertSee('Verify your email')->assertSee('ana.new@gordoncollege.edu.ph');
    }

    public function test_the_email_has_gcfy_wording_and_the_signed_link(): void
    {
        $user = User::factory()->unverified()->create(['first_name' => 'Ana']);

        $mail = (new VerifyEmail)->toMail($user);

        $this->assertSame('Verify your GCfy email address', $mail->subject);
        $this->assertSame('Hi Ana!', $mail->greeting);
        $this->assertStringContainsString('/verify-email/'.$user->user_id.'/', $mail->actionUrl);
        $this->assertStringContainsString('signature=', $mail->actionUrl);
    }

    public function test_unverified_user_cannot_buy_and_is_sent_to_the_verify_page(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/checkout')->assertRedirect(route('verification.notice'));
    }

    public function test_logging_in_unverified_goes_to_the_verify_page(): void
    {
        $user = User::factory()->unverified()->create(['status' => 'pending']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('verification.notice', absolute: false));
    }

    public function test_link_opened_while_logged_out_works_after_logging_in(): void
    {
        $user = User::factory()->unverified()->create(['status' => 'pending']);
        $link = $this->linkFor($user);

        $this->get($link)->assertRedirect('/login');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect($link);

        $this->get($link)->assertRedirect(route('verification.done'));
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_clicking_the_link_activates_a_student_and_shows_the_success_page(): void
    {
        $user = User::factory()->unverified()->create(['status' => 'pending', 'user_type' => 'student']);

        $this->actingAs($user)->get($this->linkFor($user))->assertRedirect(route('verification.done'));

        $this->assertSame('active', $user->fresh()->status);
        $this->get(route('verification.done'))->assertOk()->assertSee('Email verified')->assertSee('Your account is now active');
    }

    public function test_a_verified_vendor_is_told_to_wait_for_admin_approval(): void
    {
        $vendor = User::factory()->unverified()->create(['status' => 'pending', 'user_type' => 'vendor']);

        $this->actingAs($vendor)->get($this->linkFor($vendor));

        $this->assertSame('pending', $vendor->fresh()->status);
        $this->get(route('verification.done'))->assertOk()->assertSee('needs to approve');
    }

    public function test_an_expired_link_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();
        $expired = URL::temporarySignedRoute('verification.verify', now()->subMinute(), [
            'id' => $user->user_id, 'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)->get($expired)->assertForbidden();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_resend_sends_a_new_link(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->from('/verify-email')->post('/email/verification-notification')
            ->assertRedirect('/verify-email')->assertSessionHas('status', 'verification-link-sent');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_the_done_page_sends_unverified_users_back(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get(route('verification.done'))->assertRedirect(route('verification.notice'));
    }
}
