<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Mock\MockVendors;
use App\Support\ProductPresenter;
use App\Support\ViewerState;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Marketplace grid: every listing that isn't archived or a draft.
     * Same as: SELECT ... FROM products INNER JOIN stores ... WHERE status NOT IN ('archived','draft')
     */
    public function index()
    {
        $products = Product::with(ProductPresenter::WITH)
            ->whereNotIn('status', ['archived', 'draft'])
            ->orderByDesc('posted_at')
            ->get();

        return view('products.index', [
            'products' => ProductPresenter::products($products),
        ]);
    }

    public function show(Request $request, $id)
    {
        $product = Product::with(ProductPresenter::WITH)->find((int) $id);

        // Vendor-directory products (ids 101+) still come from the vendor mock data.
        // TODO(backend): move them into the products table with the vendor directory.
        if ($product === null) {
            $vendorProduct = collect(MockVendors::products())->firstWhere('id', (int) $id);

            if ($vendorProduct !== null) {
                $vendor = collect(MockVendors::all())->firstWhere('id', $vendorProduct['vendor_id']);

                return view('products.vendor-show', [
                    'product' => $vendorProduct,
                    'vendor' => $vendor,
                ]);
            }

            abort(404);
        }

        // Related = other listings in the same category.
        $related = Product::with(ProductPresenter::WITH)
            ->where('category_id', $product->category_id)
            ->where('product_id', '!=', $product->product_id)
            ->whereNotIn('status', ['archived', 'draft'])
            ->get();

        $presented = ProductPresenter::product($product);

        return view('products.show', [
            'product' => $presented,
            'seller' => ProductPresenter::seller($product->store),
            'related' => ProductPresenter::products($related),
            'viewerState' => ViewerState::resolve($request, (int) $presented['seller_id']),
        ]);
    }
}
