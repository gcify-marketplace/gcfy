<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\SeedsCatalog;
use Tests\TestCase;

// Create / edit / mark sold / archive a listing (the "Customize Products" modal + owner buttons).
class ListingTest extends TestCase
{
    use RefreshDatabase, SeedsCatalog;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function form(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Scientific Calculator fx-991',
            'description' => 'Used for one semester, complete with cover.',
            'price' => '650',
            'stock' => '1',
            'category' => 'Tech Items',
            'location' => 'GC Main Campus',
            'condition' => 'Like New',
            'mainTag' => 'MATH101',
            'images' => [UploadedFile::fake()->image('calc.jpg', 600, 600)],
        ], $overrides);
    }

    private function sendForm(User $user, string $url, array $data)
    {
        return $this->actingAs($user)->post($url, $data, ['Accept' => 'application/json']);
    }

    public function test_first_listing_opens_a_store_and_saves_the_product_with_its_photo(): void
    {
        $student = User::factory()->create(['first_name' => 'Ana', 'last_name' => 'Reyes']);

        $response = $this->sendForm($student, '/listings', $this->form())->assertCreated();

        $store = Store::where('owner_user_id', $student->user_id)->firstOrFail();
        $this->assertSame('Ana Reyes', $store->store_name);

        $product = Product::where('store_id', $store->store_id)->firstOrFail();
        $this->assertSame('like_new', $product->item_condition);
        $this->assertSame('MATH101', $product->course_code_tag);
        $this->assertSame(1, $product->meetupZone->campus_id);
        $this->assertSame('active', $product->status);
        $response->assertJson(['redirect' => route('products.show', $product->product_id)]);

        $image = $product->images()->firstOrFail();
        $this->assertSame(1, $image->is_primary);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $image->path));

        // It shows up in the marketplace.
        $this->get('/products/'.$product->product_id)->assertOk()->assertSee('Scientific Calculator fx-991');
    }

    public function test_validation_errors_come_back_as_json_for_the_modal(): void
    {
        $student = User::factory()->create();

        $this->sendForm($student, '/listings', $this->form(['name' => '', 'price' => '0', 'images' => []]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'price', 'images']);

        $this->assertSame(0, Store::where('owner_user_id', $student->user_id)->count());
    }

    public function test_non_image_files_are_rejected(): void
    {
        $this->sendForm(User::factory()->create(), '/listings', $this->form(['images' => [UploadedFile::fake()->create('virus.exe', 10)]]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['images.0']);
    }

    public function test_pending_or_suspended_accounts_cannot_post(): void
    {
        $pendingVendor = User::factory()->create(['user_type' => 'vendor', 'status' => 'pending']);

        $this->sendForm($pendingVendor, '/listings', $this->form())->assertForbidden();
    }

    public function test_owner_edits_keeps_one_photo_and_adds_another(): void
    {
        $owner = User::find(Product::find(1)->store->owner_user_id);
        $keep = Product::find(1)->images()->first()->path;

        $this->sendForm($owner, '/listings/1', $this->form([
            'name' => 'Renamed listing',
            'price' => '999.50',
            'condition' => 'Fair',
            'keep_images' => [$keep],
            'images' => [UploadedFile::fake()->image('new.png')],
        ]))->assertOk();

        $product = Product::find(1);
        $this->assertSame('Renamed listing', $product->name);
        $this->assertEquals(999.50, (float) $product->price);
        $this->assertSame('heavily_used', $product->item_condition);
        $this->assertSame(2, $product->images()->count());
        $this->assertSame($keep, $product->images()->where('is_primary', 1)->value('path'));
    }

    public function test_someone_else_cannot_edit_or_archive_the_listing(): void
    {
        $stranger = User::factory()->create();

        $this->sendForm($stranger, '/listings/1', $this->form())->assertForbidden();
        $this->actingAs($stranger)->patch('/listings/1/status', ['status' => 'archived'])->assertForbidden();
        $this->assertSame('active', Product::find(1)->status);
    }

    public function test_owner_marks_sold_then_deletes_which_archives_and_hides_it(): void
    {
        $owner = User::find(Product::find(1)->store->owner_user_id);
        $name = Product::find(1)->name;

        $this->actingAs($owner)->from('/products/1')->patch('/listings/1/status', ['status' => 'sold'])->assertRedirect('/products/1');
        $this->assertSame('sold', Product::find(1)->status);

        $this->actingAs($owner)->patch('/listings/1/status', ['status' => 'archived'])
            ->assertRedirect(route('profile.show', 1));
        $this->assertSame('archived', Product::find(1)->status);
        $this->assertNotNull(Product::find(1), 'the row is kept (orders point to it)');

        $this->get('/u/'.Product::find(1)->store_id)->assertViewHas('listings', fn ($listings) => ! collect($listings)->pluck('name')->contains($name));
    }

    public function test_the_product_page_gives_the_owner_the_real_edit_data(): void
    {
        $owner = User::find(Product::find(1)->store->owner_user_id);

        $this->actingAs($owner)->withSession(['mode' => 'seller'])->get('/products/1')
            ->assertOk()
            ->assertSee('Edit listing')
            ->assertSee(route('listings.status', 1), false);
    }
}
