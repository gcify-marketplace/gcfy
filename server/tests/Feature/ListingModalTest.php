<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_no_management_controls(): void
    {
        $response = $this->get('/products/1');

        $response->assertOk();
        $response->assertDontSee('Edit listing');
        $response->assertDontSee('Mark as sold');
        $response->assertDontSee('open-listing-modal');
    }

    public function test_non_owner_buyer_sees_no_management_controls(): void
    {
        User::factory()->create(['user_id' => 1]);
        $buyer = User::factory()->create(['user_id' => 2]);

        $response = $this->actingAs($buyer)->get('/products/1');

        $response->assertOk();
        $response->assertDontSee('Edit listing');
        $response->assertDontSee('open-listing-modal');
    }

    public function test_owner_in_seller_mode_sees_controls_and_modal(): void
    {
        $owner = User::factory()->create(['user_id' => 1]);

        $response = $this->actingAs($owner)
            ->withSession(['mode' => 'seller'])
            ->get('/products/1');

        $response->assertOk();
        $response->assertSee('Edit listing');
        $response->assertSee('Mark as sold');
        $response->assertSee('open-listing-modal');
        $response->assertSee('id="listing-modal-title"', false);
        $response->assertSee('Upload Images');
        $response->assertSee('Meet-up location (noted)');
        $response->assertSee('id="listing-location-custom"', false);
        $response->assertSee('x-bind:src="mapEmbedUrl()"', false);
    }

    public function test_seller_mode_non_owner_sees_no_management_controls(): void
    {
        $nonOwner = User::factory()->create(['user_id' => 999]);

        $response = $this->actingAs($nonOwner)
            ->withSession(['mode' => 'seller'])
            ->get('/products/2');

        $response->assertOk();
        $response->assertDontSee('Edit listing');
        $response->assertDontSee('open-listing-modal');
    }

    public function test_local_seller_override_exposes_hardcoded_listing_one(): void
    {
        $this->app['env'] = 'local';
        $nonOwner = User::factory()->create(['user_id' => 999]);

        $response = $this->actingAs($nonOwner)->get('/products/1?as=seller');

        $response->assertOk();
        $response->assertSee('Edit listing');
        $response->assertSee('open-listing-modal');
        $response->assertSee('id="listing-modal-title"', false);
    }

    public function test_local_seller_override_does_not_expose_other_products(): void
    {
        $this->app['env'] = 'local';
        $nonOwner = User::factory()->create(['user_id' => 999]);

        $response = $this->actingAs($nonOwner)->get('/products/2?as=seller');

        $response->assertOk();
        $response->assertDontSee('Edit listing');
        $response->assertDontSee('open-listing-modal');
    }

    public function test_non_seller_roles_do_not_get_management_controls(): void
    {
        $this->app['env'] = 'local';
        $user = User::factory()->create(['user_id' => 999]);

        foreach (['vendor', 'admin', 'developer', 'buyer'] as $role) {
            $response = $this->actingAs($user)->get('/products/1?as='.$role);

            $response->assertOk();
            $response->assertDontSee('open-listing-modal');
        }
    }

    public function test_profile_hides_create_listing_in_buyer_mode(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/profile');

        $response->assertOk();
        $response->assertDontSee('Create Listing');
        $response->assertDontSee('open-listing-modal');
    }

    public function test_profile_shows_create_listing_in_seller_mode(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->withSession(['mode' => 'seller'])
            ->get('/profile');

        $response->assertOk();
        $response->assertSee('Create Listing');
        $response->assertSee('open-listing-modal');
    }
}
