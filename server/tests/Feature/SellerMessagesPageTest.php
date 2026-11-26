<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerMessagesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_seller_messages_page(): void
    {
        $this->get('/seller/messages')->assertRedirect(route('login'));
    }

    public function test_seller_mode_users_can_see_the_seller_messages_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withSession(['mode' => 'seller'])
            ->get('/seller/messages');

        $response->assertOk();
        $response->assertSee('Messages');
        $response->assertSee('Talk to buyers and answer questions about your listings.');
        $response->assertSee('Total Conversations');
        $response->assertSee('Unread Count');
        $response->assertSee('Search messages...');
        // Real conversations (ChatService); this user's store has none yet. ChatTest covers real threads.
        $response->assertDontSee('Maria Santos');
        $response->assertSee('Showing 0 of 0 conversations');
        $response->assertSee('Clear filters');
        $response->assertSee('showSubject: false', false);
        $response->assertSee("inputId: 'seller-thread-input'", false);
        $response->assertSee('open-block-buyer-confirmed', false);
        $response->assertDontSee('showSubject: true', false);
    }
}
