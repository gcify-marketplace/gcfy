<?php

namespace Tests\Feature\Auth;

use App\Console\Commands\MailTest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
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

    public function test_registration_still_works_when_the_mail_server_fails(): void
    {
        Event::listen(Registered::class, fn () => throw new \RuntimeException('535 Username and Password not accepted'));

        $this->register()
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('status', 'verification-send-failed');

        $this->assertAuthenticated();
        $this->get('/verify-email')->assertOk()->assertSee("couldn't send the email", false);
    }

    public function test_resend_shows_a_message_when_the_mail_server_fails(): void
    {
        $user = User::factory()->unverified()->create();
        Notification::shouldReceive('send')->andThrow(new \RuntimeException('Connection could not be established'));

        $this->actingAs($user)->from('/verify-email')->post('/email/verification-notification')
            ->assertRedirect('/verify-email')->assertSessionHas('status', 'verification-send-failed');
    }

    public function test_mail_test_hints_explain_gmail_errors(): void
    {
        $this->assertStringContainsString('App Password', MailTest::hint('535-5.7.8 Username and Password not accepted'));
        $this->assertStringContainsString('port 587', MailTest::hint('Connection could not be established with host "smtp.gmail.com:587"'));
        $this->assertStringContainsString('empty', MailTest::hint('530 5.7.0 Authentication Required'));
    }

    public function test_the_done_page_sends_unverified_users_back(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get(route('verification.done'))->assertRedirect(route('verification.notice'));
    }
}
