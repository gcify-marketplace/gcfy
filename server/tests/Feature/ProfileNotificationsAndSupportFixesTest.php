<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\SupportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ProfileNotificationsAndSupportFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_archive_and_restore_work_and_exclude_archived_from_inbox(): void
    {
        $owner = User::factory()->create(['status' => 'active']);
        $other = User::factory()->create(['status' => 'active']);

        $notification = Notification::create([
            'user_id' => $owner->user_id,
            'type' => 'order',
            'title' => 'Order confirmed',
            'message' => 'Meet at the GC Atrium.',
            'link_url' => '/profile?tab=purchases',
            'is_read' => 0,
        ]);

        // Unarchived notification appears in inbox as unread.
        $inbox = NotificationService::inbox($owner);
        $this->assertCount(1, $inbox);
        $this->assertFalse($inbox[0]['read']);

        // Another user cannot archive, restore, or delete someone else's notification.
        $this->actingAs($other)
            ->postJson(route('notifications.archive', $notification))
            ->assertNotFound();
        $this->actingAs($other)
            ->postJson(route('notifications.restore', $notification))
            ->assertNotFound();
        $this->actingAs($other)
            ->deleteJson(route('notifications.destroy', $notification))
            ->assertNotFound();

        // Owner archives -> marked read & archived_at set, excluded from header bell inbox.
        $this->actingAs($owner)
            ->postJson(route('notifications.archive', $notification))
            ->assertOk()
            ->assertJson(['ok' => true]);

        $notification->refresh();
        $this->assertNotNull($notification->archived_at);
        $this->assertSame(1, (int) $notification->is_read);
        $this->assertCount(0, NotificationService::inbox($owner));

        // Owner restores -> archived_at cleared, back in inbox.
        $this->actingAs($owner)
            ->postJson(route('notifications.restore', $notification))
            ->assertOk()
            ->assertJson(['ok' => true]);

        $notification->refresh();
        $this->assertNull($notification->archived_at);
        $this->assertCount(1, NotificationService::inbox($owner));

        // Owner permanently deletes notification.
        $this->actingAs($owner)
            ->deleteJson(route('notifications.destroy', $notification))
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseMissing('notifications', ['notification_id' => $notification->notification_id]);
    }

    public function test_support_answer_persists_full_reply_and_contact_page_displays_it(): void
    {
        Mail::fake();

        $member = User::factory()->create(['status' => 'active']);
        $admin = User::factory()->create(['is_admin' => 1, 'status' => 'active']);

        $ticket = SupportTicket::create([
            'user_id' => $member->user_id,
            'name' => $member->name,
            'email' => $member->email,
            'sender_role' => 'student',
            'subject' => 'Missing order receipt',
            'message' => 'Could you help me find my receipt for order GC-2026-0001?',
            'status' => 'open',
        ]);

        $fullReply = str_repeat('Here are the complete instructions to retrieve your receipt from your Purchases tab. ', 4);
        SupportService::answer($ticket, $fullReply, $admin);

        $ticket->refresh();
        $this->assertSame('answered', $ticket->status);
        $this->assertSame($fullReply, $ticket->admin_reply);
        $this->assertNotNull($ticket->replied_at);

        // Bell notification links directly to ?ticket={id}.
        $this->assertDatabaseHas('notifications', [
            'user_id' => $member->user_id,
            'link_url' => '/support/contact?ticket='.$ticket->ticket_id,
        ]);

        // Contact page renders both the original message and the full saved reply.
        $this->actingAs($member)
            ->get(route('support.contact', ['ticket' => $ticket->ticket_id]))
            ->assertOk()
            ->assertSee('Could you help me find my receipt for order GC-2026-0001?')
            ->assertSee($fullReply)
            ->assertSee('GC Marketplace Support Reply');
    }

    public function test_banner_color_update_persists_and_profile_has_dedicated_banner_id(): void
    {
        $user = User::factory()->create(['status' => 'active']);

        $this->actingAs($user)
            ->postJson(route('profile.update-banner'), ['banner_color' => '#3b82f6'])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'banner_color' => '#3b82f6',
            ]);

        $this->assertDatabaseHas('user_preferences', [
            'user_id' => $user->user_id,
            'banner_color' => '#3b82f6',
        ]);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('id="profile-banner"', false)
            ->assertSee("document.getElementById('profile-banner')", false)
            ->assertSee("x-show=\"tab === 'notifications'\"", false);
    }
}
