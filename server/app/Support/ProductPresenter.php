<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;

// Turns database rows into the exact arrays the existing Blade views already read
// (the same keys the old MockProducts / MockSellers arrays had, see docs/data-contract.md).
// This lets us switch to real data without changing the frontend's views.
class ProductPresenter
{
    /** item_condition code (core draft) -> label shown in the UI. */
    public const CONDITION_LABELS = [
        'brand_new' => 'New',
        'like_new' => 'Like new',
        'annotated_good' => 'Good',
        'heavily_used' => 'Heavily used',
    ];

    /**
     * Relationships every presented product needs, loaded in one go (avoids one query per product).
     */
    public const WITH = ['store.owner.department.college', 'store.vendorProfile.vendorType', 'store.storeImages', 'category', 'images', 'meetupZone'];

    /** Products query with relationships and the derived stats (rating, review count, sold). */
    public static function query(): Builder
    {
        return Product::query()
            ->with(self::WITH)
            ->with(['store' => fn ($q) => $q->withCount('reviews')])
            ->withStats();
    }

    /** "storage/a.jpg" -> "/storage/a.jpg" (works in src="..." and in asset()); "" stays "". */
    public static function src(?string $path): string
    {
        return $path === null || $path === '' || preg_match('#^(https?:)?//#', $path) ? (string) $path : '/'.ltrim($path, '/');
    }

    public static function product(Product $product): array
    {
        $store = $product->store;
        // Root-relative paths ("/storage/...", "/images/..."): uploads are saved as "storage/...", which would
        // otherwise resolve against the current page URL (e.g. /vendor/storage/...).
        $images = $product->images->pluck('path')->map(fn ($path) => self::src($path))->all();
        $primary = self::src($product->images->firstWhere('is_primary', 1)?->path) ?: ($images[0] ?? '');

        // Derived from reviews and completed orders (3NF: never stored). Loaded by query()->withStats().
        $ratingCount = (int) ($product->reviews_count ?? 0);
        $rating = round((float) ($product->reviews_avg_rating ?? 0), 1);
        $sold = (int) ($product->sold_qty ?? 0);

        return [
            'id' => $product->product_id,
            'title' => $product->name,
            'name' => $product->name,
            'description' => $product->description,
            'tag' => $product->category?->name,
            'category' => $product->category?->name,
            'rating' => $rating,
            'rating_qty' => $ratingCount.' Ratings',
            'price' => (float) $product->price,
            'availability' => $product->stock_count > 0 ? 'In Stock' : 'Sold',
            'qty_sold' => $sold.' Sold',
            'posted_date' => $product->posted_at?->format('F j, Y'),
            'date' => $product->posted_at?->toDateString(),
            'image' => $primary,
            'images' => $images,
            'thumbnails' => $images,
            'seller' => $store?->store_name,
            // Store picture next to the seller name: vendor logo, else the owner's profile photo (App\Support\Avatar).
            'seller_avatar' => Avatar::store($store),
            // seller_id = the owner's user_id, so ViewerState can tell owner vs buyer.
            'seller_id' => $store?->owner_user_id,
            'store_id' => $product->store_id,
            'seller_title' => $store ? self::sellerTitle($store) : null,
            'seller_reviews' => (int) ($store?->reviews_count ?? 0),
            'condition' => self::CONDITION_LABELS[$product->item_condition] ?? null,
            'condition_code' => $product->item_condition,
            'status' => $product->status,
            'created_at' => $product->posted_at?->toDateString(),
            'stock' => $product->stock_count,
            // For the edit modal: main tag (products.course_code_tag) and the meet-up campus.
            'mainTag' => $product->course_code_tag,
            'location' => match ($product->meetupZone?->campus_id) {
                1 => 'GC Main Campus',
                2 => 'GC Annex Campus',
                default => 'Olongapo City',
            },
        ];
    }

    /** @param  iterable<Product>  $products */
    public static function products(iterable $products): array
    {
        $list = [];
        foreach ($products as $product) {
            $list[] = self::product($product);
        }

        return $list;
    }

    /**
     * Seller card / public seller profile. "id" is the store_id: that's what the
     * seller links (/u/{id}, /vendor/{id}) were built around in the mockup.
     */
    public static function seller(Store $store): array
    {
        $owner = $store->owner;

        return [
            'id' => $store->store_id,
            'name' => $store->store_name,
            'title' => self::sellerTitle($store),
            'reviews' => (int) ($store->reviews_count ?? $store->reviews()->count()),
            'age' => null,
            // From Profile > Settings (users.department_id / year_level): "BS Information Technology (BSIT) · Year 3"
            'program' => $store->vendorProfile ? null : (trim(($owner?->department?->name ?? '').($owner?->year_level ? ' · Year '.$owner->year_level : ''), ' ·') ?: null),
            'status' => $owner?->user_type === 'vendor' ? 'Partner Vendor' : 'Verified Student',
            // The owner's own biography (Profile > Settings), falling back to the store description.
            'bio' => $owner?->bio ?: $store->description,
            'banner_color' => $owner?->banner_color,
            'avatar' => $owner?->profile_photo_path,
            'avatar_url' => Avatar::store($store),
        ];
    }

    /** College for students, vendor type for partner vendors. */
    private static function sellerTitle(Store $store): ?string
    {
        if ($store->vendorProfile) {
            return $store->vendorProfile->vendorType?->name ?? 'Partner Vendor';
        }

        return $store->owner?->department?->college?->name ?? $store->owner?->department?->name;
    }
}
