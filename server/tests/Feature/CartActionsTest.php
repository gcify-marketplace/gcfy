<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Add / change / remove cart lines through the real endpoints (carts + cart_items).
class CartActionsTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    public function test_buyer_can_add_a_product_and_it_is_saved(): void
    {
        $buyer = User::factory()->create();

        $this->actingAs($buyer)->postJson('/cart/items', ['product_id' => 1])
            ->assertOk()
            ->assertJsonPath('item.name', 'Buds 2 Pro TWS Bluetooth 5.4')
            ->assertJsonPath('item.qty', 1);

        $this->assertDatabaseHas('carts', ['user_id' => $buyer->user_id]);
        $this->assertDatabaseHas('cart_items', ['product_id' => 1, 'quantity' => 1]);
    }

    public function test_adding_the_same_product_again_increases_the_quantity(): void
    {
        $buyer = User::factory()->create();

        $this->actingAs($buyer)->postJson('/cart/items', ['product_id' => 2]);
        $this->actingAs($buyer)->postJson('/cart/items', ['product_id' => 2, 'quantity' => 2])
            ->assertJsonPath('item.qty', 3);

        $this->assertSame(1, CartItem::count());
    }

    public function test_guest_must_log_in_first(): void
    {
        $this->postJson('/cart/items', ['product_id' => 1])->assertUnauthorized();
        $this->assertSame(0, CartItem::count());
    }

    public function test_owner_cannot_add_their_own_listing(): void
    {
        $owner = $this->storeOwner(1); // owns store 1 -> product 1

        $this->actingAs($owner)->postJson('/cart/items', ['product_id' => 1])
            ->assertStatus(422)
            ->assertJsonValidationErrors('product_id');
    }

    public function test_sold_out_product_cannot_be_added(): void
    {
        $this->actingAs(User::factory()->create())->postJson('/cart/items', ['product_id' => 12]) // stock 0
            ->assertStatus(422);
    }

    public function test_quantity_can_change_but_not_above_stock(): void
    {
        $buyer = User::factory()->create();
        Product::find(3)->update(['stock_count' => 4]);
        $line = CartService::add($buyer, Product::find(3));

        $this->actingAs($buyer)->patchJson("/cart/items/{$line->cart_item_id}", ['quantity' => 3])->assertOk();
        $this->assertSame(3, $line->fresh()->quantity);

        $this->actingAs($buyer)->patchJson("/cart/items/{$line->cart_item_id}", ['quantity' => 9])
            ->assertStatus(422)
            ->assertJsonValidationErrors('quantity');
        $this->assertSame(3, $line->fresh()->quantity);
    }

    public function test_buyer_can_remove_a_line(): void
    {
        $buyer = User::factory()->create();
        $line = CartService::add($buyer, Product::find(4));

        $this->actingAs($buyer)->deleteJson("/cart/items/{$line->cart_item_id}")->assertOk();

        $this->assertNull($line->fresh());
    }

    public function test_nobody_can_change_someone_elses_cart(): void
    {
        $line = CartService::add(User::factory()->create(), Product::find(4));
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->patchJson("/cart/items/{$line->cart_item_id}", ['quantity' => 2])->assertForbidden();
        $this->actingAs($stranger)->deleteJson("/cart/items/{$line->cart_item_id}")->assertForbidden();

        $this->assertSame(1, $line->fresh()->quantity);
    }

    public function test_mini_cart_in_the_navbar_shows_the_real_cart(): void
    {
        $buyer = User::factory()->create();
        CartService::add($buyer, Product::find(7));

        $this->actingAs($buyer)->get('/products')->assertSee('White Laboratory Gown');
    }
}
