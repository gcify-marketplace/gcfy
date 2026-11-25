<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\VendorType;
use App\Services\ListingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Partner vendors (stores with a vendor_profiles row) for /vendors, /vendor/{id} and /vendors/products,
 * in the array shapes the views had with the old MockVendors. Ratings and review counts are
 * derived from the reviews table, never stored.
 */
class VendorPresenter
{
    public static function vendors(): Builder
    {
        return Store::query()
            ->whereHas('vendorProfile')
            ->where('status', 'active')
            ->whereHas('owner', fn ($q) => $q->where('status', 'active'))
            ->with(['vendorProfile.vendorType', 'storeImages', 'contacts', 'defaultMeetupZone', 'owner', 'products' => fn ($q) => $q->whereNotIn('status', ['archived', 'draft'])->with('category')])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderBy('store_id');
    }

    /** One vendor card / profile (vendor/show.blade.php reads every key). */
    public static function vendor(Store $store, bool $withProducts = false): array
    {
        $profile = $store->vendorProfile;
        $images = $store->storeImages;
        $logo = $images->firstWhere('image_type', 'logo')?->path;
        $email = $store->contacts->firstWhere('contact_type', 'email');
        $zone = $store->defaultMeetupZone;

        $vendor = [
            'id' => $store->store_id,
            'name' => $store->store_name,
            'category' => $profile?->vendorType?->name ?? 'Partner Vendor',
            'tags' => self::tags($store),
            // The chat dock is still a frontend mock keyed by name; this keeps the button working.
            'chatKey' => strtolower(strtok((string) $store->owner?->first_name, ' ') ?: 'samantha'),
            'rating' => round((float) ($store->reviews_avg_rating ?? 0), 1),
            'review_count' => (int) ($store->reviews_count ?? 0),
            'banner_image' => $images->firstWhere('image_type', 'banner')?->path ?? 'images/productList/productListBanner.jpg',
            'logo' => $logo ?? 'images/placeholder.svg',
            'description' => $store->description,
            'meetup_location' => $zone?->name ?? 'Arranged with the vendor',
            'meetup_address' => $profile?->business_address ?? '',
            'map_url' => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode((string) ($profile?->business_address ?? 'Gordon College')),
            'showcase_images' => $images->where('image_type', 'showcase')->pluck('path')->values()->all(),
            // One card per phone row (store_contacts.label = the person's name); the first also shows the email.
            'contacts' => $store->contacts->where('contact_type', 'phone')->values()
                ->map(fn ($contact, $i) => array_filter([
                    'role' => $i === 0 ? 'Primary Seller' : 'Secondary Seller',
                    'name' => $contact->label ?? $store->owner?->name,
                    'location' => $profile?->business_address,
                    'phone' => $contact->value,
                    'email' => $i === 0 ? $email?->value : null,
                ]))->all(),
        ];

        if ($withProducts) {
            $products = ProductPresenter::query()
                ->where('store_id', $store->store_id)
                ->whereNotIn('status', ['archived', 'draft'])
                ->orderBy('product_id')
                ->get();

            $vendor['products'] = collect(ProductPresenter::products($products))
                ->map(fn (array $p) => $p + ['sold' => (int) $p['qty_sold'], 'reviews' => (int) $p['rating_qty'], 'url' => route('products.show', $p['id'])])
                ->all();
        }

        return $vendor;
    }

    /** @return array<int, array> keyed by store_id (the views look vendors up by id) */
    public static function all(): array
    {
        return self::vendors()->get()->mapWithKeys(fn (Store $s) => [$s->store_id => self::vendor($s)])->all();
    }

    /** Every vendor product for /vendors/products (same keys as the old MockVendors::products()). */
    public static function products(): array
    {
        $storeIds = self::vendors()->pluck('store_id');

        $products = ProductPresenter::query()
            ->whereIn('store_id', $storeIds)
            ->whereNotIn('status', ['archived', 'draft'])
            ->orderBy('product_id')
            ->get();

        return $products->map(function (Product $product) {
            $p = ProductPresenter::product($product);

            return [
                'id' => $p['id'],
                'vendor_id' => $product->store_id,
                'name' => $p['name'],
                'description' => $p['description'],
                'tag' => $product->course_code_tag ?: $p['category'],
                'category' => $p['category'],
                'condition' => $product->product_type === 'service' ? null : $p['condition'],
                'image' => $p['image'] ?: '/images/placeholder.svg',
                'rating' => $p['rating'],
                'created' => $p['date'],
                'reviews' => (int) $p['rating_qty'],
                'status' => self::stockStatus($product),
                'price' => $p['price'],
                'location' => $p['location'],
            ];
        })->all();
    }

    /** "Live Stocks" / "Sold Out", the labels the vendor product cards use. */
    public static function stockStatus(Product $product): string
    {
        return $product->status === 'sold' || $product->stock_count <= 0 ? 'Sold Out' : 'Live Stocks';
    }

    /** Store shown as "your store" in the developer ?as=vendor preview: the vendor@test.com demo store. */
    public static function demoVendorId(): ?int
    {
        return User::firstWhere('email', 'vendor@test.com')?->ownedVendorId()
            ?? self::vendors()->value('store_id');
    }

    /** Filter options for the directory and the vendor products page. */
    public static function options(): array
    {
        $usedTypeIds = Store::whereHas('vendorProfile')->with('vendorProfile')->get()
            ->pluck('vendorProfile.vendor_type_id')->filter()->unique();

        return [
            'categoryOptions' => collect(['All'])->merge(
                VendorType::whereIn('vendor_type_id', $usedTypeIds)->orderBy('name')->pluck('name')
            )->all(),
            'tagOptions' => array_merge(['All Items'], array_keys(config('marketplace.directory_tags'))),
            'vendorCategories' => config('marketplace.vendor_category_tiles'),
            'productCategories' => collect(['All Products'])->merge(
                Category::orderBy('category_id')->pluck('name')
            )->all(),
            'conditions' => array_keys(ListingService::CONDITIONS),
            'locations' => array_values(array_filter(array_keys(ListingService::LOCATIONS), fn ($l) => $l !== 'custom')),
        ];
    }

    /** Directory chips (config marketplace.directory_tags) from the vendor's own products. */
    private static function tags(Store $store): array
    {
        /** @var Collection<int, Product> $products */
        $products = $store->products;
        $labels = $products->pluck('course_code_tag')->merge($products->pluck('category.name'))->filter()->unique();

        return collect(config('marketplace.directory_tags'))
            ->filter(fn (array $matches) => $labels->intersect($matches)->isNotEmpty())
            ->keys()
            ->values()
            ->all();
    }
}
