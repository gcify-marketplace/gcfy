<?php

namespace App\Http\Controllers;

use App\Support\Mock\MockProducts;
use App\Support\Mock\MockSellers;
use App\Support\ViewerState;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index', [
            'products' => MockProducts::all(),
        ]);
    }

    public function show(Request $request, $id)
    {
        $product = MockProducts::find((int) $id);

        // Vendor-directory products (ids 101+) are rendered by a minimal detail page.
        if ($product === null) {
            $vendorProduct = collect(\App\Support\Mock\MockVendors::products())->firstWhere('id', (int) $id);

            if ($vendorProduct !== null) {
                $vendor = collect(\App\Support\Mock\MockVendors::all())->firstWhere('id', $vendorProduct['vendor_id']);

                return view('products.vendor-show', [
                    'product' => $vendorProduct,
                    'vendor' => $vendor,
                ]);
            }

            abort(404);
        }

        $seller = MockSellers::find($product['seller_id']);
        $related = MockProducts::related((int) $id);
        $viewerState = ViewerState::resolve($request, $product['seller_id']);

        return view('products.show', [
            'product' => $product,
            'seller' => $seller,
            'related' => $related,
            'viewerState' => $viewerState,
        ]);
    }
}
