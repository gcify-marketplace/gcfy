<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use App\Services\VoucherService;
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
            'voucher' => VoucherService::sessionQuote($request), // promo code applied earlier (session)
            'suggestions' => self::suggestions($request),
        ]);
    }

    /**
     * POST /cart/voucher  { code, cart_item_ids? }  Checks a promo code against the selected lines and
     * keeps it in the session for checkout (where it is checked again and saved on the order).
     */
    public function applyVoucher(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30'],
            'cart_item_ids' => ['nullable', 'array'],
            'cart_item_ids.*' => ['integer'],
        ]);

        $lines = VoucherService::cartLines($request->user(), $data['cart_item_ids'] ?? null);
        $quote = VoucherService::present(VoucherService::quote($request->user(), $data['code'], $lines));
        $request->session()->put(VoucherService::SESSION_KEY, $quote['code']);

        return response()->json([
            'message' => "Code applied: {$quote['title']}.",
            'voucher' => $quote,
        ]);
    }

    /** DELETE /cart/voucher */
    public function removeVoucher(Request $request): JsonResponse
    {
        $request->session()->forget(VoucherService::SESSION_KEY);

        return response()->json(['message' => 'Promo code removed.']);
    }

    /** "You May Also Like": 4 active, in-stock listings that are not in the cart and not the user's own. */
    private static function suggestions(Request $request): array
    {
        $user = $request->user();
        $inCart = collect(CartService::items($user))->pluck('product_id');

        return Product::with('images')
            ->where('status', 'active')->where('stock_count', '>', 0)
            ->whereNotIn('product_id', $inCart)
            ->when($user, fn ($q) => $q->whereDoesntHave('store', fn ($s) => $s->where('owner_user_id', $user->user_id)))
            ->inRandomOrder()->limit(4)->get()
            ->map(fn (Product $p) => [
                'id' => $p->product_id,
                'name' => $p->name,
                'price' => (float) $p->price,
                'image' => '/'.ltrim((string) ($p->images->firstWhere('is_primary', 1)?->path ?? $p->images->first()?->path), '/'),
                'cta' => $user ? 'add' : 'view',
            ])->all();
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
