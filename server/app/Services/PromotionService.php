<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Store;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Seller "Promotions": % off a group of the store's products for a period
 * (promotions + promotion_products). The status is never stored, it is computed from the dates:
 *   Scheduled = starts_at in the future, Active = running now, Expired = ends_at passed.
 * "Deactivate" ends the promotion now (ends_at = now()).
 *
 * The discount is applied when a buyer checks out (OrderService uses price()), so the
 * order_items.unit_price snapshot is the promo price.
 */
class PromotionService
{
    /** Promotion form "Applicable products" value for every product of the store. */
    public const ALL = 'All Categories';

    /** Products the promotion applies to: all active products of the store, or one category of them. */
    public static function productsFor(Store $store, string $scope): Collection
    {
        return Product::where('store_id', $store->store_id)
            ->where('status', 'active')
            ->when($scope !== self::ALL, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('name', $scope)))
            ->get();
    }

    /** Categories the store actually sells in (for the form's dropdown). */
    public static function scopes(?Store $store): array
    {
        if ($store === null) {
            return [self::ALL];
        }

        $names = Category::whereIn('category_id', Product::where('store_id', $store->store_id)->select('category_id'))
            ->orderBy('name')->pluck('name')->all();

        return array_merge([self::ALL], $names);
    }

    /** @param  array{name:string, description:?string, discount:float|int|string, products:string, starts_on:string, ends_on:string}  $data */
    public static function save(Store $store, array $data, ?Promotion $promotion = null): Promotion
    {
        return DB::transaction(function () use ($store, $data, $promotion) {
            $products = self::productsFor($store, $data['products']);
            if ($products->isEmpty()) {
                throw ValidationException::withMessages(['products' => 'You have no active listings in that category yet.']);
            }

            $fields = [
                'store_id' => $store->store_id,
                'name' => trim($data['name']),
                'description' => isset($data['description']) && trim((string) $data['description']) !== '' ? trim($data['description']) : null,
                'discount_percent' => round((float) $data['discount'], 2),
                'starts_at' => CarbonImmutable::parse($data['starts_on'])->startOfDay(),
                'ends_at' => CarbonImmutable::parse($data['ends_on'])->endOfDay(),
            ];

            $promotion ??= new Promotion;
            $promotion->fill($fields)->save();
            $promotion->products()->sync($products->pluck('product_id')->all());

            return $promotion;
        });
    }

    public static function deactivate(Promotion $promotion): void
    {
        $promotion->forceFill(['ends_at' => now()])->save();
    }

    public static function status(Promotion $p, ?CarbonImmutable $now = null): string
    {
        $now ??= CarbonImmutable::now();

        if ($p->ends_at !== null && $p->ends_at->lte($now)) {
            return 'Expired';
        }

        return $p->starts_at !== null && $p->starts_at->gt($now) ? 'Scheduled' : 'Active';
    }

    /** Rows for seller/promotions.blade.php (same keys as the old dummy array, plus the form values). */
    public static function rows(?Store $store): array
    {
        if ($store === null) {
            return [];
        }

        $allIds = self::productsFor($store, self::ALL)->pluck('product_id')->sort()->values()->all();

        return $store->promotions()->with('products.category')->orderByDesc('promotion_id')->get()
            ->map(function (Promotion $p) use ($allIds) {
                $categories = $p->products->pluck('category.name')->unique()->values();
                $ids = $p->products->pluck('product_id')->sort()->values()->all();
                $scope = $ids === $allIds || $categories->count() !== 1 ? self::ALL : $categories->first();

                return [
                    'id' => $p->promotion_id,
                    'name' => $p->name,
                    'description' => (string) $p->description,
                    'status' => self::status($p),
                    'discount' => rtrim(rtrim(number_format((float) $p->discount_percent, 2), '0'), '.').' % Off',
                    'products' => $scope === self::ALL
                        ? ($p->products->count() === count($allIds) ? 'All Categories' : $p->products->count().' products')
                        : $scope,
                    'duration' => self::duration($p),
                    // Values the edit form loads.
                    'form' => [
                        'name' => $p->name,
                        'description' => (string) $p->description,
                        'discount' => (float) $p->discount_percent,
                        'products' => $scope,
                        'starts_on' => $p->starts_at?->format('Y-m-d') ?? '',
                        'ends_on' => $p->ends_at?->format('Y-m-d') ?? '',
                    ],
                ];
            })->all();
    }

    /** "Nov 9 - Dec 21 2026" (same format as the frontend dummy data). */
    public static function duration(Promotion $p): string
    {
        if ($p->starts_at === null || $p->ends_at === null) {
            return 'Ongoing';
        }

        return $p->starts_at->format('M j').' - '.$p->ends_at->format('M j Y');
    }

    public static function stats(array $rows): array
    {
        $statuses = array_count_values(array_column($rows, 'status'));

        return [
            'total' => count($rows),
            'active' => $statuses['Active'] ?? 0,
            'scheduled' => $statuses['Scheduled'] ?? 0,
            'expired' => $statuses['Expired'] ?? 0,
        ];
    }

    /** Best running promotion % for each product id: [product_id => percent]. */
    public static function activeDiscounts(array $productIds): array
    {
        if ($productIds === []) {
            return [];
        }

        $now = now();

        return DB::table('promotion_products AS pp')
            ->join('promotions AS p', 'p.promotion_id', '=', 'pp.promotion_id')
            ->whereIn('pp.product_id', $productIds)
            ->where(fn ($q) => $q->whereNull('p.starts_at')->orWhere('p.starts_at', '<=', $now))
            ->where(fn ($q) => $q->whereNull('p.ends_at')->orWhere('p.ends_at', '>', $now))
            ->groupBy('pp.product_id')
            ->select('pp.product_id', DB::raw('MAX(p.discount_percent) AS percent'))
            ->pluck('percent', 'product_id')
            ->map(fn ($v) => (float) $v)
            ->all();
    }

    /** Price after the best running promotion (2 decimals). */
    public static function price(float $price, ?float $percent): float
    {
        return $percent ? round($price * (1 - $percent / 100), 2) : $price;
    }
}
