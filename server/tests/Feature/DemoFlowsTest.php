<?php

namespace Tests\Feature;

use App\Models\CampusSafeZone;
use App\Models\CartItem;
use App\Models\Department;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Flows checked before demo day (2026-11-26): Buy Now, profile settings, checkout summary edits, owner buttons.
class DemoFlowsTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->buyer = User::factory()->create(['first_name' => 'Bea', 'last_name' => 'Buyer', 'phone' => '09171234567', 'campus_id' => 1]);
    }

    private function checkoutPost(array $extra = []): TestResponse
    {
        return $this->actingAs($this->buyer)->post('/checkout', $extra + [
            'payment_mode' => 'cash', 'meetup_location' => CampusSafeZone::find(1)->name,
        ]);
    }

    // ------------------------------------------------------------------ Buy Now

    public function test_buy_now_adds_the_item_and_opens_checkout_with_only_that_item(): void
    {
        CartService::add($this->buyer, Product::find(3), 1); // something else already in the cart

        $response = $this->actingAs($this->buyer)->post('/buy-now/2');
        $line = CartItem::where('product_id', 2)->firstOrFail();
        $response->assertRedirect(route('checkout.index', ['items' => $line->cart_item_id]));

        $this->actingAs($this->buyer)->get(route('checkout.index', ['items' => $line->cart_item_id]))
            ->assertOk()->assertViewHas('order', fn ($order) => array_column($order['items'], 'id') === [$line->cart_item_id]);

        // Placing the order buys only the Buy Now item; the other line stays in the cart.
        $this->checkoutPost()->assertRedirect(route('checkout.index'));
        $order = Order::where('buyer_id', $this->buyer->user_id)->firstOrFail();
        $this->assertSame([2], $order->items->pluck('product_id')->map(fn ($id) => (int) $id)->all());
        $this->assertDatabaseHas('cart_items', ['product_id' => 3]);
    }

    public function test_buy_now_keeps_an_existing_cart_quantity_and_refuses_own_listing(): void
    {
        CartService::add($this->buyer, Product::find(2), 2);
        $this->actingAs($this->buyer)->post('/buy-now/2')->assertRedirect();
        $this->assertSame(2, CartItem::where('product_id', 2)->value('quantity'));

        $owner = Product::find(2)->store->owner;
        $this->actingAs($owner)->from('/products/2')->post('/buy-now/2')
            ->assertRedirect('/products/2')->assertSessionHas('error', 'You cannot buy your own listing.');

        $this->app['auth']->forgetGuards();
        $this->post('/buy-now/2')->assertRedirect(route('login'));
    }

    public function test_product_page_buy_now_is_a_real_form(): void
    {
        $this->actingAs($this->buyer)->get('/products/2')->assertOk()
            ->assertSee('action="'.route('buy-now', 2).'"', false)
            ->assertDontSee('local-only demo');
    }

    // ------------------------------------------------------------------ checkout summary edits

    public function test_checkout_quantity_and_remove_reach_the_order(): void
    {
        $a = CartService::add($this->buyer, Product::find(2), 1);
        $b = CartService::add($this->buyer, Product::find(3), 1);

        $this->actingAs($this->buyer)->get('/checkout?items='.$a->cart_item_id.','.$b->cart_item_id)->assertOk();
        // Buyer raised product 2 to 3 and removed product 3 in the summary.
        $this->checkoutPost(['lines' => [$a->cart_item_id => 3]])->assertRedirect(route('checkout.index'));

        $order = Order::where('buyer_id', $this->buyer->user_id)->with('items')->firstOrFail();
        $this->assertCount(1, $order->items);
        $this->assertSame(3, (int) $order->items->first()->quantity);
        $this->assertDatabaseHas('cart_items', ['cart_item_id' => $b->cart_item_id]);
    }

    public function test_checkout_refuses_more_than_the_stock(): void
    {
        $a = CartService::add($this->buyer, Product::find(2), 1);
        $stock = Product::find(2)->stock_count;

        $this->checkoutPost(['lines' => [$a->cart_item_id => $stock + 5]])
            ->assertRedirect(route('checkout.index'))->assertSessionHas('status', "Only {$stock} left in stock.");
        $this->assertSame(0, Order::count());
    }

    // ------------------------------------------------------------------ profile settings

    public function test_profile_settings_save_and_show_on_the_public_profile(): void
    {
        $dept = Department::firstOrFail();

        $this->actingAs($this->buyer)->patch('/profile', [
            'first_name' => 'Beatrice', 'last_name' => 'Buyer', 'username' => 'bea_b', 'phone' => '0917 555 0000',
            'department_id' => $dept->department_id, 'year_level' => 3, 'campus_id' => 2,
            'student_id_number' => '202310999', 'bio' => 'I sell notes.',
        ])->assertRedirect('/profile?tab=settings')->assertSessionHasNoErrors();

        $user = $this->buyer->fresh();
        $this->assertSame(['Beatrice', 'bea_b', '0917 555 0000', $dept->department_id, 3, 2, '202310999', 'I sell notes.'],
            [$user->first_name, $user->username, $user->phone, (int) $user->department_id, (int) $user->year_level, (int) $user->campus_id, $user->student_id_number, $user->bio]);

        $this->actingAs($user)->get('/profile')->assertOk()
            ->assertSee('value="bea_b"', false)->assertSee('I sell notes.');

        // The public seller profile shows the bio and program once the user has a store.
        $store = Store::create(['owner_user_id' => $user->user_id, 'store_name' => 'Bea Shop']);
        $this->get('/u/'.$store->store_id)->assertOk()->assertSee('I sell notes.')->assertSee($dept->name);
    }

    public function test_profile_settings_validation_and_admin_fields_cannot_be_set(): void
    {
        $other = User::factory()->create(['username' => 'taken']);

        $this->actingAs($this->buyer)->from('/profile')->patch('/profile', [
            'first_name' => 'Bea', 'last_name' => 'Buyer', 'username' => 'taken', 'year_level' => 9, 'phone' => 'abc',
        ])->assertSessionHasErrors(['username', 'year_level', 'phone']);

        $this->actingAs($this->buyer)->patch('/profile', ['first_name' => 'Bea', 'last_name' => 'Buyer', 'is_admin' => 1, 'status' => 'active', 'user_type' => 'vendor']);
        $fresh = $this->buyer->fresh();
        $this->assertSame(0, (int) $fresh->is_admin);
        $this->assertSame('student', $fresh->user_type);
        $this->assertNotSame($other->user_id, $fresh->user_id);
    }

    public function test_change_password_from_settings(): void
    {
        $this->actingAs($this->buyer)->put('/password', [
            'current_password' => 'password', 'password' => 'NewPass123!', 'password_confirmation' => 'NewPass123!', '_return' => '/profile?tab=settings',
        ])->assertRedirect('/profile?tab=settings')->assertSessionHas('status', 'password-updated');

        $this->assertTrue(Hash::check('NewPass123!', $this->buyer->fresh()->password));
    }

    public function test_settings_tab_has_working_forms(): void
    {
        $this->actingAs($this->buyer)->get('/profile')->assertOk()
            ->assertSee('action="'.route('profile.update').'"', false)
            ->assertSee('action="'.route('password.update').'"', false)
            ->assertSee('action="'.route('profile.destroy').'"', false)
            ->assertDontSee('name="birthday"', false)
            ->assertDontSee('TODO(manual)');
    }

    // ------------------------------------------------------------------ owner buttons on the product page

    public function test_owner_mark_sold_and_delete_are_real_forms(): void
    {
        $owner = Product::find(2)->store->owner;
        $this->actingAs($owner)->withSession(['mode' => 'seller'])->get('/products/2')->assertOk()
            ->assertSee('id="listing-mark-sold"', false)->assertSee('id="listing-archive"', false)
            ->assertDontSee('local-only demo');
    }

    public function test_landing_has_no_visible_todo_text(): void
    {
        $this->get('/')->assertOk()->assertDontSee('TODO: image')->assertDontSee('[School building alt]');
    }
}
