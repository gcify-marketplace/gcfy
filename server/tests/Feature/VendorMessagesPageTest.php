<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorMessagesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_vendor_messages_page(): void
    {
        $this->get('/vendor/messages')->assertRedirect(route('login'));
    }

    public function test_verified_users_can_see_the_vendor_messages_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/vendor/messages');

        $response->assertOk();
        $response->assertSee('Message Center');
        $response->assertSee('Communicate with buyers and customer support.');
        $response->assertSee('Total Conversations');
        $response->assertSee('Unread Count');
        $response->assertSee('Search messages...');
        $response->assertSee('David Miller');
        $response->assertSee('Emma Watson');
        $response->assertSee('Question about mug sizing');
        $response->assertSee('Custom order request');
        $response->assertSee('Showing 1–2 of 2 conversations');
        $response->assertSee('showSubject: true', false);
        $response->assertSee("inputId: 'vendor-thread-input'", false);
        $response->assertSee('open-block-buyer-confirmed', false);
        $response->assertDontSee('showSubject: false', false);
    }
}
