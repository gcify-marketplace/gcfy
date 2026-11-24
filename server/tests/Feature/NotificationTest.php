<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_does_not_see_notifications_bell(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('aria-label="Notifications"', false);
        $response->assertDontSee('notification-panel', false);
        $response->assertDontSee('Mark all as read');
    }

    public function test_authenticated_user_sees_notification_panel_markup(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('aria-label="Notifications"', false);
        $response->assertSee('aria-controls="notification-panel"', false);
        $response->assertSee(':aria-expanded="open"', false);
        $response->assertSee('Order ready for meet-up');
        $response->assertSee('New message from Gadget World');
        $response->assertSee('Mark all as read');
        $response->assertSee('notification-panel', false);
    }

    public function test_notifications_are_direct_links_to_existing_pages(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/');

        $response->assertOk();
        // @js hex-escapes the JSON quotes; the href values are bound via :href in Alpine.
        $response->assertSee('/profile?tab=purchases', false);
        $response->assertSee('/profile?tab=messages', false);
        $response->assertSee('/profile?tab=notifications', false);
    }

    public function test_vendor_dashboard_bell_uses_shared_notifications_component(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'vendor@test.com']));

        $response = $this->get(route('vendor.dashboard'));

        $response->assertOk();
        $response->assertSee('aria-controls="notification-panel"', false);
        $response->assertSee('notificationsDropdown(', false);
        $response->assertSee('Order ready for meet-up');
        $response->assertDontSee('aria-label="Notifications"', false);
        $response->assertDontSee('href="'.route('profile.edit', ['tab' => 'notifications']).'"', false);
    }
}
