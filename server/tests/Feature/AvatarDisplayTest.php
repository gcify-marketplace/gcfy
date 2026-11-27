<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreImage;
use App\Models\User;
use App\Models\VendorProfile;
use App\Services\ChatService;
use App\Support\Avatar;
use App\Support\ProductPresenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Profile pictures shown next to names: product cards, product page, chats, reviews, header (App\Support\Avatar).
class AvatarDisplayTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    private function studentStoreWithPhoto(string $photo = 'avatars/seller.jpg'): Store
    {
        $owner = User::factory()->create(['user_type' => 'student', 'first_name' => 'Jo', 'last_name' => 'Cruz']);
        $owner->forceFill(['profile_photo_path' => $photo])->save();

        $store = Store::create(['owner_user_id' => $owner->user_id, 'store_name' => 'Jo Notes', 'status' => 'active']);
        Product::create(['store_id' => $store->store_id, 'category_id' => 1, 'name' => 'Avatar Test Notebook', 'price' => 50, 'stock_count' => 3, 'status' => 'active']);

        return $store;
    }

    public function test_avatar_urls_for_people_and_stores(): void
    {
        $this->assertNull(Avatar::user(null));
        $this->assertSame(asset('storage/avatars/a.jpg'), Avatar::user(User::factory()->make(['profile_photo_path' => 'avatars/a.jpg'])));
        $this->assertSame('https://lh3.googleusercontent.com/x', Avatar::user(User::factory()->make(['profile_photo_path' => 'https://lh3.googleusercontent.com/x'])));

        // Student store -> the owner's photo.
        $store = $this->studentStoreWithPhoto();
        $this->assertSame(asset('storage/avatars/seller.jpg'), Avatar::store($store));

        // Partner vendor with a logo -> the logo, not the owner's photo.
        VendorProfile::create(['store_id' => $store->store_id, 'company_name' => 'Jo Co', 'business_address' => 'Olongapo City']);
        StoreImage::create(['store_id' => $store->store_id, 'image_type' => 'logo', 'path' => 'storage/stores/logo.png', 'sort_order' => 0]);
        $this->assertSame(asset('storage/stores/logo.png'), Avatar::store($store->fresh()));

        $this->assertSame('AB', Avatar::initials('Ana Bautista'));
        $this->assertSame('M', Avatar::initials('Mia'));
    }

    public function test_product_cards_and_product_page_show_the_seller_photo(): void
    {
        $store = $this->studentStoreWithPhoto();
        $url = asset('storage/avatars/seller.jpg');

        $product = ProductPresenter::product(ProductPresenter::query()->where('store_id', $store->store_id)->first());
        $this->assertSame($url, $product['seller_avatar']);

        $this->get('/products?q=Avatar+Test')->assertOk()->assertSee('seller_avatar', false)->assertSee('seller.jpg', false); // listing data is escaped JSON
        $this->get('/products/'.$product['id'])->assertOk()->assertSee($url, false);
    }

    public function test_sellers_without_a_photo_fall_back_to_initials(): void
    {
        $owner = User::factory()->create(['first_name' => 'Lia', 'last_name' => 'Ong']);
        $store = Store::create(['owner_user_id' => $owner->user_id, 'store_name' => 'Lia Shop', 'status' => 'active']);

        $this->assertNull(Avatar::store($store));
        $this->blade('<x-ui.avatar :src="null" name="Lia Shop" />')->assertSee('LS')->assertDontSee('<img', false);
    }

    public function test_chat_rows_carry_the_other_sides_picture(): void
    {
        $store = $this->studentStoreWithPhoto();
        $buyer = User::factory()->create();
        $buyer->forceFill(['profile_photo_path' => 'avatars/buyer.jpg'])->save();
        $conversation = Conversation::create(['buyer_id' => $buyer->user_id, 'store_id' => $store->store_id]);

        // The buyer sees the store's picture; the store owner sees the buyer's.
        $this->assertSame(asset('storage/avatars/seller.jpg'), ChatService::row($conversation, $buyer)['avatar']);
        $this->assertSame(asset('storage/avatars/buyer.jpg'), ChatService::row($conversation, $store->owner)['avatar']);
    }

    public function test_the_header_shows_your_own_photo(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['profile_photo_path' => 'avatars/me.jpg'])->save();

        $this->actingAs($user)->get('/products')->assertOk()->assertSee(asset('storage/avatars/me.jpg'), false);
    }
}
