<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorMyStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_approving_vendor_creates_store_and_vendor_profile(): void
    {
        $admin = User::factory()->create([
            'is_admin' => 1,
            'status' => 'active',
        ]);

        $vendor = User::factory()->create([
            'first_name' => 'Campus',
            'last_name' => 'Prints',
            'user_type' => 'vendor',
            'status' => 'pending',
        ]);

        $this->assertNull($vendor->ownedVendorId());

        $this->actingAs($admin)
            ->patch(route('admin.users.status', $vendor), ['status' => 'active'])
            ->assertRedirect();

        $vendor->refresh();
        $storeId = $vendor->ownedVendorId();

        $this->assertNotNull($storeId);
        $this->assertDatabaseHas('stores', [
            'store_id' => $storeId,
            'owner_user_id' => $vendor->user_id,
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('vendor_profiles', [
            'store_id' => $storeId,
            'company_name' => 'Campus Prints',
        ]);

        $this->actingAs($vendor)
            ->get(route('vendor.show', $storeId))
            ->assertOk();
    }

    public function test_approved_vendor_without_store_visiting_my_store_creates_and_opens_own_storefront(): void
    {
        $vendor = User::factory()->create([
            'first_name' => 'GCFY',
            'last_name' => 'Bookshop',
            'user_type' => 'vendor',
            'status' => 'active',
        ]);

        // Navbar should link to /vendor/my-store (never hardcoded /vendor/1) before a store exists.
        $this->actingAs($vendor)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('vendor.my-store'), false)
            ->assertDontSee(route('vendor.show', 1), false);

        $response = $this->actingAs($vendor)->get(route('vendor.my-store'));

        $vendor->refresh();
        $storeId = $vendor->ownedVendorId();
        $this->assertNotNull($storeId);

        $response->assertRedirect(route('vendor.show', $storeId));

        $this->actingAs($vendor)
            ->get(route('vendor.show', $storeId))
            ->assertOk();
    }

    public function test_vendor_visiting_profile_without_store_redirects_to_my_store(): void
    {
        $vendor = User::factory()->create([
            'user_type' => 'vendor',
            'status' => 'active',
        ]);

        $this->actingAs($vendor)
            ->get(route('profile.edit'))
            ->assertRedirect(route('vendor.my-store'));
    }
}
