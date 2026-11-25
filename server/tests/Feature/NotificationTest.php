<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\OrderStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Header bell: rows in the notifications table (NotificationService), saved read / dismiss actions.
class NotificationTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private function userWithInbox(array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        NotificationService::notify($user->user_id, 'order', 'Order ready for meet-up', 'EduStore Hub confirmed your order.', '/profile?tab=purchases');
        NotificationService::notify($user->user_id, 'message', 'New message from Gadget World', 'Pickup time?', '/profile?tab=messages');

        return $user;
    }

    public function test_guest_does_not_see_notifications_bell(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('aria-label="Notifications"', false);
        $response->assertDontSee('notification-panel', false);
        $response->assertDontSee('Mark all as read');
    }

    public function test_authenticated_user_sees_their_own_notifications(): void
    {
        $this->actingAs($this->userWithInbox());
        $other = User::factory()->create();
        NotificationService::notify($other->user_id, 'system', 'Someone else\'s secret', 'not yours');

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('aria-controls="notification-panel"', false);
        $response->assertSee(':aria-expanded="open"', false);
        $response->assertSee('Order ready for meet-up');
        $response->assertSee('New message from Gadget World');
        $response->assertSee('Mark all as read');
        $response->assertDontSee('Someone else');
    }

    public function test_notifications_are_direct_links_to_existing_pages(): void
    {
        $this->actingAs($this->userWithInbox());

        $response = $this->get('/');

        // @js hex-escapes the JSON quotes; the href values are bound via :href in Alpine.
        $response->assertSee('/profile?tab=purchases', false);
        $response->assertSee('/profile?tab=messages', false);
    }

    public function test_vendor_dashboard_bell_uses_shared_notifications_component(): void
    {
        $this->actingAs($this->userWithInbox(['email' => 'vendor@test.com']));

        $response = $this->get(route('vendor.dashboard'));

        $response->assertOk();
        $response->assertSee('aria-controls="notification-panel"', false);
        $response->assertSee('notificationsDropdown(', false);
        $response->assertSee('Order ready for meet-up');
        $response->assertDontSee('aria-label="Notifications"', false);
    }

    public function test_read_read_all_and_dismiss_are_saved_for_the_owner_only(): void
    {
        $owner = $this->userWithInbox();
        [$first, $second] = Notification::where('user_id', $owner->user_id)->orderBy('notification_id')->get()->all();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->postJson("/notifications/{$first->notification_id}/read")->assertNotFound();
        $this->actingAs($stranger)->deleteJson("/notifications/{$first->notification_id}")->assertNotFound();
        $this->assertSame(0, $first->fresh()->is_read);

        $this->actingAs($owner)->postJson("/notifications/{$first->notification_id}/read")->assertOk();
        $this->assertSame(1, $first->fresh()->is_read);

        $this->actingAs($owner)->postJson('/notifications/read-all')->assertOk();
        $this->assertSame(1, $second->fresh()->is_read);

        $this->actingAs($owner)->deleteJson("/notifications/{$first->notification_id}")->assertOk();
        $this->assertNull($first->fresh());
    }

    public function test_guests_cannot_use_the_actions(): void
    {
        $this->postJson('/notifications/read-all')->assertUnauthorized();
    }

    public function test_order_events_notify_the_other_side(): void
    {
        $buyer = User::factory()->create();
        $seller = $this->storeOwner(2);
        $order = Order::create(['order_number' => 'GC-TEST-0099', 'buyer_id' => $buyer->user_id, 'store_id' => 2, 'status' => 'to_pay', 'payment_mode' => 'gcash']);

        NotificationService::orderPlaced($order);
        $this->assertDatabaseHas('notifications', ['user_id' => $seller->user_id, 'title' => 'New order GC-TEST-0099']);

        OrderStatusService::change($seller, $order, 'pending_meetup');
        $this->assertDatabaseHas('notifications', ['user_id' => $buyer->user_id, 'title' => 'Order ready for meet-up']);

        // A buyer can cancel while To Pay -> the seller is told.
        $second = Order::create(['order_number' => 'GC-TEST-0100', 'buyer_id' => $buyer->user_id, 'store_id' => 2, 'status' => 'to_pay', 'payment_mode' => 'cash']);
        OrderStatusService::change($buyer, $second, 'cancelled');
        $this->assertDatabaseHas('notifications', ['user_id' => $seller->user_id, 'title' => 'Order cancelled']);
    }
}
