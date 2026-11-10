<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorInventoryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_vendor_inventory_page(): void
    {
        $this->get('/vendor/inventory')->assertRedirect(route('login'));
    }

    public function test_verified_users_can_see_the_vendor_inventory_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/vendor/inventory');

        $response->assertOk();
        $response->assertSee('Inventory Management');
        $response->assertSee('Bulk Update Stock');
        $response->assertSee('Total Inventory Value');
        $response->assertSee('Low Stock Alert');
        $response->assertSee('Stock Levels per Product');
        $response->assertSee('Quick Adjust');
        $response->assertSee('Download template');
        $response->assertSee('STOCK_RULE', false);
        $response->assertSee('MUG-CER-001');
        $response->assertSee('Aisle 3, Shelf B');
    }
}
