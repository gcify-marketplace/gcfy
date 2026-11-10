<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        return view('cart.index', [
            'cartItems' => CartService::items($request->user()),
            'freeShippingThreshold' => 500, // PLACEHOLDER: delivery/shipping is not in the core design yet
        ]);
    }

    /** POST /cart/items  { product_id, quantity? } */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,product_id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'], // quantity of at least 1 (app rule)
        ]);

        $line = CartService::add($request->user(), Product::findOrFail($data['product_id']), $data['quantity'] ?? 1);
        $line->load(['product.store', 'product.images']);

        return $this->respond($request, ['item' => CartService::present($line)], 'Added to cart.');
    }

    /** PATCH /cart/items/{cartItem}  { quantity } */
    public function update(Request $request, CartItem $cartItem): JsonResponse|RedirectResponse
    {
        abort_unless(CartService::owns($request->user(), $cartItem), 403);

        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);

        CartService::update($cartItem, $data['quantity']);

        return $this->respond($request, ['quantity' => $cartItem->quantity], 'Cart updated.');
    }

    /** DELETE /cart/items/{cartItem} */
    public function destroy(Request $request, CartItem $cartItem): JsonResponse|RedirectResponse
    {
        abort_unless(CartService::owns($request->user(), $cartItem), 403);

        $cartItem->delete();

        return $this->respond($request, ['removed' => true], 'Removed from cart.');
    }

    /** JSON for the page's JavaScript, or a normal redirect for plain forms. */
    private function respond(Request $request, array $json, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json($json + ['message' => $message]);
        }

        return back()->with('status', $message);
    }
}
