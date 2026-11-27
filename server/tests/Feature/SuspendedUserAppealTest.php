<?php

namespace Tests\Feature;

use App\Http\Middleware\LogOutSuspendedUser;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuspendedUserAppealTest extends TestCase
{
    use RefreshDatabase;

    public function test_suspended_user_login_shows_error_and_contact_support_appeal_link(): void
    {
        $user = User::factory()->create([
            'email' => '202310777@gordoncollege.edu.ph',
            'status' => 'suspended',
        ]);

        $response = $this->from('/login')->followingRedirects()->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $expectedUrl = route('support.contact', [
            'subject' => 'Account Suspension Appeal',
            'email' => $user->email,
        ]);

        $response->assertOk()
            ->assertSee(LogOutSuspendedUser::MESSAGE)
            ->assertSee('Contact Support / Submit Appeal')
            ->assertSee('href="'.e($expectedUrl).'"', false);
    }

    public function test_suspended_user_cannot_access_authenticated_routes_and_gets_appeal_link(): void
    {
        $user = User::factory()->create([
            'email' => '202310888@gordoncollege.edu.ph',
            'status' => 'suspended',
        ]);

        $response = $this->actingAs($user)->followingRedirects()->get('/profile');

        $this->assertGuest();
        $expectedUrl = route('support.contact', [
            'subject' => 'Account Suspension Appeal',
            'email' => $user->email,
        ]);

        $response->assertOk()
            ->assertSee(LogOutSuspendedUser::MESSAGE)
            ->assertSee('Contact Support / Submit Appeal')
            ->assertSee('href="'.e($expectedUrl).'"', false);
    }

    public function test_suspended_google_oauth_login_shows_appeal_link(): void
    {
        $this->app['env'] = 'local';
        config(['services.google.client_id' => '', 'services.google.client_secret' => '']);

        $user = User::factory()->create([
            'email' => '202310666@gordoncollege.edu.ph',
            'status' => 'suspended',
        ]);

        $response = $this->withSession(['_token' => 'test-token'])
            ->followingRedirects()
            ->post(route('auth.google.dev-complete'), [
                '_token' => 'test-token',
                'email' => $user->email,
            ]);

        $this->assertGuest();
        $response->assertOk()
            ->assertSee(LogOutSuspendedUser::MESSAGE)
            ->assertSee('Contact Support / Submit Appeal');
    }

    public function test_logged_out_suspended_user_can_submit_appeal_linked_to_their_account(): void
    {
        $suspended = User::factory()->create([
            'first_name' => 'Ana',
            'last_name' => 'Reyes',
            'email' => '202310555@gordoncollege.edu.ph',
            'user_type' => 'student',
            'status' => 'suspended',
        ]);

        // Pre-filled GET /support/contact page.
        $this->get(route('support.contact', [
            'subject' => 'Account Suspension Appeal',
            'email' => $suspended->email,
        ]))
            ->assertOk()
            ->assertSee('value="'.$suspended->email.'"', false)
            ->assertSee('<option value="Account Suspension Appeal" selected>', false)
            ->assertSee('Suspended or unable to sign in?');

        // Guest POST /support/contact attaches suspended user's user_id.
        $this->post(route('support.contact.send'), [
            'name' => 'Ana Reyes',
            'email' => strtoupper($suspended->email),
            'role' => 'Buyer',
            'subject' => 'Account Suspension Appeal',
            'message' => 'Please review my account suspension.',
        ])->assertRedirect()->assertSessionHas('success');

        $ticket = SupportTicket::latest('ticket_id')->firstOrFail();
        $this->assertSame($suspended->user_id, $ticket->user_id);
        $this->assertSame('student', $ticket->sender_role);
        $this->assertSame('Account Suspension Appeal', $ticket->subject);

        // Non-suspended guest submission remains unlinked (user_id = null).
        $active = User::factory()->create(['email' => 'active@gordoncollege.edu.ph', 'status' => 'active']);
        $this->post(route('support.contact.send'), [
            'name' => 'Guest Visitor',
            'email' => $active->email,
            'subject' => 'General Inquiry',
            'message' => 'Just asking a question.',
        ])->assertRedirect()->assertSessionHas('success');

        $guestTicket = SupportTicket::latest('ticket_id')->firstOrFail();
        $this->assertNull($guestTicket->user_id);
        $this->assertSame('guest', $guestTicket->sender_role);
    }
}
