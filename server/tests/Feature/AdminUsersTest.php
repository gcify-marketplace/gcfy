<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => 1, 'first_name' => 'Platform', 'last_name' => 'Admin']);
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_regular_user_gets_403(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_sees_the_user_list(): void
    {
        User::factory()->create(['first_name' => 'Ana', 'last_name' => 'Reyes']);

        $this->actingAs($this->admin())
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('User accounts')
            ->assertSee('Ana Reyes');
    }

    public function test_admin_can_search_by_name(): void
    {
        User::factory()->create(['first_name' => 'Ana', 'last_name' => 'Reyes']);
        User::factory()->create(['first_name' => 'Ben', 'last_name' => 'Santos']);

        $this->actingAs($this->admin())
            ->get('/admin/users?q=Reyes')
            ->assertSee('Ana Reyes')
            ->assertDontSee('Ben Santos');
    }

    public function test_admin_can_filter_by_status(): void
    {
        User::factory()->create(['first_name' => 'Ana', 'last_name' => 'Reyes', 'status' => 'active']);
        User::factory()->create(['first_name' => 'Rico', 'last_name' => 'Tan', 'status' => 'suspended']);

        $this->actingAs($this->admin())
            ->get('/admin/users?status=suspended')
            ->assertSee('Rico Tan')
            ->assertDontSee('Ana Reyes');
    }

    public function test_admin_can_suspend_and_activate_a_user(): void
    {
        $admin = $this->admin();
        $student = User::factory()->create(['status' => 'active']);

        $this->actingAs($admin)
            ->from('/admin/users')
            ->patch("/admin/users/{$student->user_id}/status", ['status' => 'suspended'])
            ->assertRedirect('/admin/users')
            ->assertSessionHas('status');
        $this->assertSame('suspended', $student->fresh()->status);

        $this->actingAs($admin)
            ->patch("/admin/users/{$student->user_id}/status", ['status' => 'active']);
        $this->assertSame('active', $student->fresh()->status);
    }

    public function test_admin_can_approve_a_pending_vendor(): void
    {
        $vendor = User::factory()->create([
            'first_name' => 'Rizal', 'last_name' => 'Print', 'email' => 'rizal@gmail.com',
            'user_type' => 'vendor', 'status' => 'pending',
        ]);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/users?status=pending')
            ->assertSee('Rizal Print')
            ->assertSee('Approve');

        $this->actingAs($admin)
            ->from('/admin/users')
            ->patch("/admin/users/{$vendor->user_id}/status", ['status' => 'active'])
            ->assertSessionHas('status', 'Rizal Print was approved.');

        $this->assertSame('active', $vendor->fresh()->status);
    }

    public function test_admin_cannot_suspend_themselves_or_another_admin(): void
    {
        $admin = $this->admin();
        $otherAdmin = User::factory()->create(['is_admin' => 1]);

        $this->actingAs($admin)->patch("/admin/users/{$admin->user_id}/status", ['status' => 'suspended'])
            ->assertSessionHas('error');
        $this->actingAs($admin)->patch("/admin/users/{$otherAdmin->user_id}/status", ['status' => 'suspended'])
            ->assertSessionHas('error');

        $this->assertSame('active', $admin->fresh()->status);
        $this->assertSame('active', $otherAdmin->fresh()->status);
    }

    public function test_status_must_be_active_or_suspended(): void
    {
        $student = User::factory()->create(['status' => 'active']);

        $this->actingAs($this->admin())
            ->patch("/admin/users/{$student->user_id}/status", ['status' => 'deleted'])
            ->assertSessionHasErrors('status');
        $this->assertSame('active', $student->fresh()->status);
    }

    public function test_regular_user_cannot_change_status(): void
    {
        $student = User::factory()->create();
        $target = User::factory()->create(['status' => 'active']);

        $this->actingAs($student)
            ->patch("/admin/users/{$target->user_id}/status", ['status' => 'suspended'])
            ->assertForbidden();
        $this->assertSame('active', $target->fresh()->status);
    }

    public function test_suspended_user_cannot_log_in(): void
    {
        $user = User::factory()->create(['status' => 'suspended']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_verifying_email_activates_a_pending_user(): void
    {
        $user = User::factory()->unverified()->create(['status' => 'pending']);

        event(new Verified($user));

        $this->assertSame('active', $user->fresh()->status);
    }

    public function test_verifying_does_not_reactivate_a_suspended_user(): void
    {
        $user = User::factory()->unverified()->create(['status' => 'suspended']);

        event(new Verified($user));

        $this->assertSame('suspended', $user->fresh()->status);
    }
}
