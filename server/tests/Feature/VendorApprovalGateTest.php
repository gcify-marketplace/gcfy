<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorApprovalGateTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_vendor_sees_the_waiting_page(): void
    {
        $vendor = User::factory()->create(['user_type' => 'vendor', 'status' => 'pending', 'first_name' => 'Rizal']);

        $this->actingAs($vendor)->get('/vendor/dashboard')
            ->assertForbidden()
            ->assertSee('waiting for approval');
    }

    public function test_approved_vendor_can_open_the_vendor_hub(): void
    {
        $vendor = User::factory()->create(['user_type' => 'vendor', 'status' => 'active']);

        $this->actingAs($vendor)->get('/vendor/dashboard')->assertOk();
    }

    public function test_after_admin_approval_the_vendor_gets_in(): void
    {
        $vendor = User::factory()->create(['user_type' => 'vendor', 'status' => 'pending']);
        $admin = User::factory()->create(['is_admin' => 1]);

        $this->actingAs($vendor)->get('/vendor/orders')->assertForbidden();

        $this->actingAs($admin)->patch("/admin/users/{$vendor->user_id}/status", ['status' => 'active']);

        $this->actingAs($vendor->fresh())->get('/vendor/orders')->assertOk();
    }
}
