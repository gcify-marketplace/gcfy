<?php

namespace App\Http\Controllers;

use App\Services\PromotionService;
use App\Services\ReviewService;
use App\Support\ProductPresenter;
use App\Support\ViewerState;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Marketplace grid: every listing that isn't archived or a draft.
     * Same as: SELECT ... FROM products INNER JOIN stores ... WHERE status NOT IN ('archived','draft')
     */
    public function index(Request $request)
    {
        // ?vendor={store_id}: "View vendor other products" on a vendor page shows only that store.
        $storeId = (int) $request->query('vendor');

        $products = ProductPresenter::query()
            ->whereNotIn('status', ['archived', 'draft'])
            ->when($storeId > 0, fn ($q) => $q->where('store_id', $storeId))
            ->orderByDesc('posted_at')
            ->get();

        return view('products.index', [
            'products' => ProductPresenter::products($products),
        ]);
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
