<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use App\Services\VoucherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

// POST /buy-now/{product}: "Buy Now" on a product / store page.
// Puts the item in the cart (keeps the quantity if it is already there) and opens checkout with ONLY
// that line selected, so other cart items are not ordered by accident.
class BuyNowController extends Controller
{
    public function __invoke(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:999']]);
        $user = $request->user();

        try {
            $existing = CartService::cartFor($user)->items()->where('product_id', $product->product_id)->first();
            $line = $existing ?? CartService::add($user, $product, (int) ($data['quantity'] ?? 1));
            if ($existing && $product->status === 'active' && $product->stock_count < 1) {
                throw ValidationException::withMessages(['product_id' => 'This item is no longer available.']);
            }
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        // A promo code from an earlier cart visit may not fit this single item; checkout re-checks it.
        $request->session()->forget(VoucherService::SESSION_KEY);

        return redirect()->route('checkout.index', ['items' => $line->cart_item_id]);
    }
}
