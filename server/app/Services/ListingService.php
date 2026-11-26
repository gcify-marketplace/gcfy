<?php

namespace App\Services;

use App\Models\CampusSafeZone;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Store;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * Create / edit / mark sold / archive a listing (the "Customize Products" modal).
 *
 * The modal uses display words; the products table uses the codes from the core design:
 *   condition "Brand New" -> item_condition 'brand_new', location "GC Main Campus" -> a safe zone, ...
 * Not stored yet (not in the 18-table design): additional tags (Part B: product_tags),
 * accepted payment methods (team decision), a custom meet-up address (team decision).
 */
class ListingService
{
    /** Modal condition => products.item_condition (brand_new | like_new | annotated_good | heavily_used). */
    public const CONDITIONS = [
        'Brand New' => 'brand_new',
        'Like New' => 'like_new',
        'Used Once' => 'like_new',
        'Good' => 'annotated_good',
        'Fair' => 'heavily_used',
    ];

    /** Modal location => campus whose first active safe zone becomes products.meetup_zone_id (null = off campus). */
    public const LOCATIONS = [
        'GC Main Campus' => 1,
        'GC Annex Campus' => 2,
        'Olongapo City' => null,
        'custom' => null,
    ];

    /** A seller is a user who owns a store. Vendors also get a vendor_profiles row so /vendor/{id} works immediately. */
    public static function storeFor(User $user): Store
    {
        $store = DB::transaction(function () use ($user) {
            $store = Store::firstOrCreate(
                ['owner_user_id' => $user->user_id],
                [
                    'store_name' => trim($user->first_name.' '.$user->last_name) ?: $user->email,
                    'status' => 'active',
                ]
            );

            if ($user->user_type === 'vendor') {
                VendorProfile::firstOrCreate(
                    ['store_id' => $store->store_id],
                    [
                        'company_name' => $store->store_name,
                        'business_address' => 'Gordon College Campus',
                    ]
                );
            }

            return $store;
        });

        $user->unsetRelation('store');

        return $store;
    }

    /**
     * @param  array  $data  validated modal fields
     * @param  UploadedFile[]  $newImages
     * @param  string[]  $keptImages  existing image paths to keep (edit)
     */
    public static function save(User $user, array $data, array $newImages, array $keptImages = [], ?Product $product = null): Product
    {
        return DB::transaction(function () use ($user, $data, $newImages, $keptImages, $product) {
            $category = Category::where('name', $data['category'])->firstOrFail();
            $campusId = self::LOCATIONS[$data['location']] ?? null;
            $zoneId = $campusId ? CampusSafeZone::where('campus_id', $campusId)->where('is_active', 1)->orderBy('safe_zone_id')->value('safe_zone_id') : null;

            $fields = [
                'category_id' => $category->category_id,
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'],
                'stock_count' => (int) $data['stock'],
                'item_condition' => self::CONDITIONS[$data['condition']],
                'course_code_tag' => $data['mainTag'],
                'meetup_zone_id' => $zoneId,
                'campus_availability' => $campusId === 2 ? 'annex' : 'main',
                'product_type' => $category->kind === 'service' ? 'service' : 'physical',
            ];

            if ($product === null) {
                $product = Product::create($fields + ['store_id' => self::storeFor($user)->store_id, 'status' => 'active']);
            } else {
                $product->update($fields);
                // Removed photos: delete their rows (kept ones stay with their order).
                // Pages may show a path as "storage/x.jpg" or "/storage/x.jpg": both mean the same stored file.
                $kept = array_merge(array_map(fn ($path) => ltrim($path, '/'), $keptImages), array_map(fn ($path) => '/'.ltrim($path, '/'), $keptImages));
                ProductImage::where('product_id', $product->product_id)->whereNotIn('path', $kept)->delete();
            }

            $order = (int) $product->images()->max('sort_order');
            foreach ($newImages as $file) {
                $stored = $file->store('listings', 'public'); // storage/app/public/listings/...
                $product->images()->create(['path' => 'storage/'.$stored, 'is_primary' => 0, 'sort_order' => ++$order]);
            }

            // Exactly one primary image: the first one.
            $first = ProductImage::where('product_id', $product->product_id)->orderBy('sort_order')->orderBy('image_id')->value('image_id');
            ProductImage::where('product_id', $product->product_id)->update(['is_primary' => 0]);
            ProductImage::where('image_id', $first)->update(['is_primary' => 1]);

            return $product->fresh('images');
        });
    }

    public static function owns(User $user, Product $product): bool
    {
        return $product->store?->owner_user_id === $user->user_id;
    }
}
