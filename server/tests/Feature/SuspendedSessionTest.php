<?php

namespace Tests\Feature;

use App\Http\Middleware\LogOutSuspendedUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// An admin suspends someone who is already logged in: their next request logs them out.
class SuspendedSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_suspended_mid_session_is_logged_out_on_the_next_click(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $admin = User::factory()->create(['is_admin' => 1]);

        $this->actingAs($user)->get('/profile')->assertOk();

        $this->actingAs($admin)->patch("/admin/users/{$user->user_id}/status", ['status' => 'suspended']);

        $this->actingAs($user->fresh())->get('/profile')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => LogOutSuspendedUser::MESSAGE]);
        $this->assertGuest();
    }

    public function test_active_users_are_not_affected(): void
    {
        $this->actingAs(User::factory()->create(['status' => 'active']))->get('/profile')->assertOk();
        $this->assertAuthenticated();
    }

    public function test_guests_can_still_browse(): void
    {
        $this->get('/products')->assertOk();
    }
}
