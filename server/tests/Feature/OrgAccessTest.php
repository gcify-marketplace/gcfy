<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrgAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_redirected(): void
    {
        $this->put('/organizations/cthm')->assertRedirect(route('login'));
        $this->post('/organizations/cthm/events')->assertRedirect(route('login'));
    }

    public function test_buyer_forbidden(): void
    {
        $user = User::factory()->create(['email' => 'buyer@test.com']);
        $this->actingAs($user)->put('/organizations/cthm')->assertForbidden();
        $this->actingAs($user)->post('/organizations/cthm/events')->assertForbidden();
    }

    public function test_vendor_forbidden(): void
    {
        $user = User::factory()->create(['email' => 'vendor@test.com']);
        $this->actingAs($user)->put('/organizations/cthm')->assertForbidden();
        $this->actingAs($user)->post('/organizations/cthm/events')->assertForbidden();
    }

    public function test_admin_allowed(): void
    {
        $user = User::factory()->create(['email' => 'admin@test.com']);
        $this->actingAs($user)->put('/organizations/cthm')->assertRedirect();
        $this->actingAs($user)->post('/organizations/cthm/events')->assertRedirect();
    }

    public function test_developer_allowed(): void
    {
        $user = User::factory()->create(['email' => 'developer@test.com']);
        $this->actingAs($user)->put('/organizations/cthm')->assertRedirect();
        $this->actingAs($user)->post('/organizations/cthm/events')->assertRedirect();
    }
}
