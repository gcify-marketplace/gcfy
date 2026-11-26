<?php

namespace Tests\Feature;

use App\Models\PaymentMethod;
use App\Models\PayoutRequest;
use App\Models\StoreTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Seller Hub money: payment_methods (Store Settings), payout_requests (Payout page) and the admin payouts page.
class StoreMoneyTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private function addGcash(User $user, string $number = '09171234567'): array
    {
        return $this->actingAs($user)->postJson('/store/payment-methods', [
            'provider' => 'gcash', 'account_name' => 'Daniel N.', 'account_number' => $number,
        ])->assertCreated()->json();
    }

    private function giveBalance(int $storeId, float $amount): void
    {
        StoreTransaction::create(['store_id' => $storeId, 'type' => 'adjustment', 'description' => 'Test balance', 'amount' => $amount]);
    }

    public function test_settings_page_shows_real_store_and_zones(): void
    {
        $owner = $this->storeOwner(1);

        $this->actingAs($owner)->withSession(['mode' => 'seller'])->get('/seller/settings')
            ->assertOk()
            ->assertSee($owner->store->store_name)
            ->assertSee('Main · Library Lobby')
            ->assertDontSee('local-only demo');
    }

    public function test_seller_saves_store_name_and_meetup_zone(): void
    {
        $owner = $this->storeOwner(1);

        $this->actingAs($owner)->patchJson('/seller/settings', ['store_name' => 'Renamed Store', 'default_meetup_zone_id' => 3])
            ->assertOk()->assertJson(['message' => 'Settings saved.']);

        $this->assertDatabaseHas('stores', ['store_id' => 1, 'store_name' => 'Renamed Store', 'default_meetup_zone_id' => 3]);
        $this->actingAs($owner)->patchJson('/seller/settings', ['store_name' => 'X', 'default_meetup_zone_id' => 999])
            ->assertUnprocessable();
    }

    public function test_first_method_is_default_and_can_be_switched_and_removed(): void
    {
        $owner = $this->storeOwner(1);

        $first = $this->addGcash($owner);
        $this->assertTrue($first['method']['isDefault']);
        $this->assertSame('0917 •••• 4567', $first['method']['detail']);

        $second = $this->actingAs($owner)->postJson('/store/payment-methods', [
            'provider' => 'maya', 'account_name' => 'Daniel N.', 'account_number' => '0998 765 4321',
        ])->assertCreated()->json('method');
        $this->assertFalse($second['isDefault']);

        $this->actingAs($owner)->patchJson("/store/payment-methods/{$second['id']}/default")->assertOk();
        $this->assertSame(1, PaymentMethod::find($second['id'])->is_default);
        $this->assertSame(0, PaymentMethod::find($first['method']['id'])->is_default);

        // Removing the default promotes the remaining one.
        $this->actingAs($owner)->deleteJson("/store/payment-methods/{$second['id']}")->assertOk();
        $this->assertSame(1, PaymentMethod::find($first['method']['id'])->is_default);
    }

    public function test_wallet_number_is_validated(): void
    {
        $this->actingAs($this->storeOwner(1))->postJson('/store/payment-methods', [
            'provider' => 'gcash', 'account_name' => 'X', 'account_number' => '12345',
        ])->assertUnprocessable()->assertJsonValidationErrors('account_number');
    }

    public function test_user_cannot_touch_another_stores_method(): void
    {
        $method = $this->addGcash($this->storeOwner(1))['method'];

        $this->actingAs($this->storeOwner(2))->deleteJson("/store/payment-methods/{$method['id']}")->assertNotFound();
        $this->actingAs($this->storeOwner(2))->patchJson("/store/payment-methods/{$method['id']}/default")->assertNotFound();
        $this->assertDatabaseHas('payment_methods', ['payment_method_id' => $method['id']]);
    }

    public function test_user_without_a_store_gets_one_when_connecting_a_method(): void
    {
        $user = User::factory()->create();
        $this->addGcash($user);

        $this->assertNotNull($user->fresh()->store);
    }

    public function test_payout_request_checks_balance_and_holds_the_amount(): void
    {
        $owner = $this->storeOwner(1);
        $method = $this->addGcash($owner)['method'];
        $this->giveBalance(1, 500);
        $before = (float) StoreTransaction::where('store_id', 1)->sum('amount');

        $this->actingAs($owner)->postJson('/store/payouts', ['amount' => $before + 1, 'payment_method_id' => $method['id']])
            ->assertUnprocessable()->assertJsonValidationErrors('amount');
        $this->actingAs($owner)->postJson('/store/payouts', ['amount' => 50, 'payment_method_id' => $method['id']])
            ->assertUnprocessable()->assertJsonValidationErrors('amount'); // under the ₱100 minimum

        $this->actingAs($owner)->postJson('/store/payouts', ['amount' => 300, 'payment_method_id' => $method['id'], 'note' => 'thanks'])
            ->assertCreated()->assertJson(['available' => $before - 300]);

        // The held amount can't be requested twice.
        $this->actingAs($owner)->postJson('/store/payouts', ['amount' => $before - 299, 'payment_method_id' => $method['id']])
            ->assertUnprocessable();

        $this->actingAs($owner)->withSession(['mode' => 'seller'])->get('/seller/payout')->assertOk()->assertSee('Payout Request')->assertSee('GCash •••• 4567');
    }

    public function test_payout_needs_your_own_method(): void
    {
        $other = $this->addGcash($this->storeOwner(2))['method'];
        $this->giveBalance(1, 500);

        $this->actingAs($this->storeOwner(1))->postJson('/store/payouts', ['amount' => 200, 'payment_method_id' => $other['id']])
            ->assertUnprocessable()->assertJsonValidationErrors('payment_method_id');
    }

    public function test_admin_marks_payout_paid_and_ledger_gets_the_row(): void
    {
        $owner = $this->storeOwner(1);
        $method = $this->addGcash($owner)['method'];
        $this->giveBalance(1, 500);
        $this->actingAs($owner)->postJson('/store/payouts', ['amount' => 200, 'payment_method_id' => $method['id']])->assertCreated();
        $payout = PayoutRequest::firstOrFail();

        $this->actingAs($owner)->get('/admin/payouts')->assertForbidden();

        $admin = User::factory()->create(['is_admin' => 1]);
        $this->actingAs($admin)->get('/admin/payouts')->assertOk()->assertSee('PO-'.$payout->payout_id)->assertSee('09171234567');
        $this->actingAs($admin)->patch("/admin/payouts/{$payout->payout_id}", ['status' => 'paid'])->assertRedirect();

        $this->assertSame('paid', $payout->fresh()->status);
        $this->assertDatabaseHas('store_transactions', ['store_id' => 1, 'type' => 'payout', 'amount' => -200]);
        $this->assertDatabaseHas('notifications', ['user_id' => $owner->user_id, 'title' => 'Payout sent']);

        // Paid is final.
        $this->actingAs($admin)->patch("/admin/payouts/{$payout->payout_id}", ['status' => 'rejected'])->assertSessionHasErrors('status');
    }

    public function test_rejected_payout_frees_the_balance(): void
    {
        $owner = $this->storeOwner(1);
        $method = $this->addGcash($owner)['method'];
        $this->giveBalance(1, 500);
        $this->actingAs($owner)->postJson('/store/payouts', ['amount' => 200, 'payment_method_id' => $method['id']])->assertCreated();
        $payout = PayoutRequest::firstOrFail();

        $this->actingAs(User::factory()->create(['is_admin' => 1]))->patch("/admin/payouts/{$payout->payout_id}", ['status' => 'rejected']);

        $this->assertSame('rejected', $payout->fresh()->status);
        $this->assertDatabaseMissing('store_transactions', ['type' => 'payout']);

        // A method with payout history can't be deleted.
        $this->actingAs($owner)->deleteJson("/store/payment-methods/{$method['id']}")->assertUnprocessable();
    }
}
