<?php

namespace App\Http\Controllers;

use App\Services\PromotionService;
use App\Services\ReviewService;
use App\Support\ProductPresenter;
use App\Support\ViewerState;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /** Legacy/landing URL slugs mapped to the canonical category names used on /products. */
    private const CATEGORY_ALIASES = [
        'uniforms' => 'School Uniform',
        'uniform' => 'School Uniform',
        'school uniform' => 'School Uniform',
        'electronics' => 'Tech Items',
        'tech' => 'Tech Items',
        'tech items' => 'Tech Items',
        'books' => 'School Books',
        'book' => 'School Books',
        'school books' => 'School Books',
        'supplies' => 'School Supplies',
        'school supplies' => 'School Supplies',
        'digital services' => 'Digital Services',
        'services' => 'Digital Services',
    ];

    /**
     * Marketplace grid: every listing that isn't archived or a draft.
     * Same as: SELECT ... FROM products INNER JOIN stores ... WHERE status NOT IN ('archived','draft')
     */
    public function index(Request $request)
    {
        // ?vendor={store_id}: "View vendor other products" on a vendor page shows only that store.
        $storeId = (int) $request->query('vendor');
        // ?q= header search: name, description, course code, category, store or tag (LIKE, case-insensitive collation).
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 50);
        // ?category= is normalized here and applied in Alpine so the category buttons can switch without reloading.

        $products = ProductPresenter::query()
            ->whereNotIn('status', ['archived', 'draft'])
            ->when($storeId > 0, fn ($q) => $q->where('store_id', $storeId))
            ->when($search !== '', function ($q) use ($search) {
                $like = '%'.addcslashes(mb_substr($search, 0, 50), '%_\\').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('course_code_tag', 'like', $like)
                    ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like))
                    ->orWhereHas('store', fn ($st) => $st->where('store_name', 'like', $like))
                    ->orWhereHas('tags', fn ($t) => $t->where('name', 'like', $like)));
            })
            ->orderByDesc('posted_at')
            ->get();

        $presented = ProductPresenter::products($products);
        $discounts = PromotionService::activeDiscounts($products->pluck('product_id')->all());
        foreach ($presented as &$item) {
            $percent = $discounts[$item['id']] ?? null;
            if ($percent) {
                $item['original_price'] = $item['price'];
                $item['price'] = PromotionService::price((float) $item['price'], $percent);
                $item['discount_percent'] = $percent;
            }
        }
        unset($item);

        $selectedCategory = $this->resolveCategory((string) $request->query('category', ''), $presented);

        return view('products.index', [
            'products' => $presented,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    /**
     * Map legacy slugs or case variants to a known category name; fall back to 'All' for unknown values.
     *
     * @param  array<int, array<string, mixed>>  $products
     */
    private function resolveCategory(string $raw, array $products): string
    {
        $trimmed = trim($raw);
        if ($trimmed === '' || strtolower($trimmed) === 'all') {
            return 'All';
        }

        $lower = strtolower($trimmed);
        if (isset(self::CATEGORY_ALIASES[$lower])) {
            return self::CATEGORY_ALIASES[$lower];
        }

        foreach ($products as $product) {
            $tag = (string) ($product['tag'] ?? '');
            if ($tag !== '' && strtolower($tag) === $lower) {
                return $tag;
            }
        }

        return 'All';
    }

    public function show(Request $request, $id)
    {
        $product = ProductPresenter::query()->find((int) $id);

        if ($product === null) {
            abort(404);
        }

        // Related = other listings in the same category.
        $related = ProductPresenter::query()
            ->where('category_id', $product->category_id)
            ->where('product_id', '!=', $product->product_id)
            ->whereNotIn('status', ['archived', 'draft'])
            ->get();

        $presented = ProductPresenter::product($product);

        // A running seller promotion lowers the price the buyer pays at checkout (PromotionService).
        $percent = PromotionService::activeDiscounts([$product->product_id])[$product->product_id] ?? null;
        if ($percent) {
            $presented['original_price'] = $presented['price'];
            $presented['price'] = PromotionService::price($presented['price'], $percent);
            $presented['discount_percent'] = $percent;
        }

        return view('products.show', [
            'product' => $presented,
            'seller' => ProductPresenter::seller($product->store),
            'related' => ProductPresenter::products($related),
            'viewerState' => ViewerState::resolve($request, (int) $presented['seller_id']),
            // Reviews and Ratings section (ReviewService: one review per completed order)
            'reviewSummary' => ReviewService::summary($product),
            'reviewList' => ReviewService::list($product),
            'reviewEligibility' => $request->user() ? ReviewService::eligibility($request->user(), $product) : 'guest',
        ]);
    }
}
