<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Services\PromotionService;

/**
 * The live parts of the landing page (was app/Support/Mock/MockLanding.php).
 * Copy and picture tiles stay in config/landing.php.
 */
class LandingPresenter
{
    /** Vendor type name => vendor-icon key (components/landing/vendor-icon: print, alteration, repair, tailoring, binding). */
    private const TYPE_ICON = [
        'Printing' => 'print',
        'Digital Products and Services' => 'print',
        'Electronics and Computer Parts' => 'repair',
        '2nd Hand Items' => 'tailoring',
        'School-Partnered Vendors' => 'binding',
        'School Books' => 'binding',
    ];

    /** Partner vendors for the "vendor showcase" carousel (name, type, icon category, initials). */
    public static function vendors(int $limit = 6): array
    {
        return VendorPresenter::vendors()->limit($limit)->get()->map(function ($store) {
            $type = $store->vendorProfile?->vendorType?->name ?? 'Partner Vendor';
            $words = explode(' ', $store->store_name);

            return [
                'id' => $store->store_id,
                'name' => $store->store_name,
                'type' => $type,
                'category' => self::TYPE_ICON[$type] ?? 'binding',
                'avatar' => Avatar::store($store),
                'initials' => mb_strtoupper(mb_substr($words[0], 0, 1).(isset($words[1]) ? mb_substr($words[1], 0, 1) : '')),
            ];
        })->all();
    }

    /** Icon key => label, only for the icons the vendors above actually use. */
    public static function vendorCategories(array $vendors): array
    {
        $used = array_unique(array_column($vendors, 'category'));

        return array_intersect_key(config('landing.vendor_categories'), array_flip($used));
    }

    /**
     * Flash deals = products in a promotion that is running now (promotions + promotion_products).
     * price = the product price minus the promotion's discount; secs = time left until ends_at.
     */
    public static function flashDeals(int $limit = 4): array
    {
        $now = now();

        $promotions = Promotion::query()
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
            ->where('ends_at', '>', $now)
            ->with(['store', 'products' => fn ($q) => $q->where('status', 'active')->where('stock_count', '>', 0)->with('images')])
            ->orderBy('ends_at')
            ->get();

        $dealsByProduct = [];
        foreach ($promotions as $promotion) {
            $percent = (float) $promotion->discount_percent;
            foreach ($promotion->products as $product) {
                /** @var Product $product */
                $pid = (int) $product->product_id;
                if (isset($dealsByProduct[$pid]) && $dealsByProduct[$pid]['discount'] >= $percent) {
                    continue;
                }

                $original = (float) $product->price;
                $dealsByProduct[$pid] = [
                    'slug' => (string) $pid,
                    'url' => route('products.show', $pid),
                    'title' => $product->name,
                    'discount' => (int) round($percent),
                    'price' => PromotionService::price($original, $percent),
                    'original_price' => $original,
                    'seller' => $promotion->store->store_name,
                    'secs' => max(0, (int) $now->diffInSeconds($promotion->ends_at)),
                    'image' => ltrim((string) ($product->images->firstWhere('is_primary', 1)?->path ?? $product->images->first()?->path), '/'),
                ];
            }
        }

        return array_slice(array_values($dealsByProduct), 0, $limit);
    }

    /** Counted from the database (labels from the original design). */
    public static function stats(): array
    {
        return [
            ['value' => number_format(Product::whereNotIn('status', ['archived', 'draft'])->count()), 'label' => 'Product Listing'],
            ['value' => number_format(User::where('status', 'active')->whereNotNull('email_verified_at')->count()), 'label' => 'Student Active User'],
            ['value' => number_format(Category::count()), 'label' => 'Product Category'],
        ];
    }

    /** Latest meet-up order numbers for the ticker ("#GC-2026-1101-0001"). */
    public static function meetups(int $limit = 5): array
    {
        return Order::whereIn('status', ['pending_meetup', 'completed'])
            ->orderByDesc('order_id')
            ->limit($limit)
            ->pluck('order_number')
            ->map(fn ($number) => '#'.$number)
            ->all();
    }
}
