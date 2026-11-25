<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Support\ProductPresenter;
use Illuminate\Validation\ValidationException;

// Cart logic in one place: carts (1 per user) and cart_items (junction carts <-> products).
// items() returns the same array shape the cart views used with MockCart.
class CartService
{
    /** The user's cart, created on first use (1:1 through carts.user_id UNIQUE). */
    public static function cartFor(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->user_id]);
    }

    /** Cart lines for the views (empty for guests). */
    public static function items(?User $user): array
    {
        if ($user === null) {
            return [];
        }

        $cart = Cart::where('user_id', $user->user_id)->first();

        if ($cart === null) {
            return [];
        }

        $lines = $cart->items()
            ->with(['product.store', 'product.images'])
            ->orderBy('cart_item_id')
            ->get();

        return $lines->map(fn (CartItem $line) => self::present($line))->values()->all();
    }

    public static function present(CartItem $line): array
    {
        $product = $line->product;
        $available = $product->status === 'active' && $product->stock_count > 0;
        $percent = PromotionService::activeDiscounts([$product->product_id])[$product->product_id] ?? null;

        return [
            'id' => $line->cart_item_id,
            'name' => $product->name,
            'variation' => null,                 // no variations in the core design
            'shop' => $product->store->store_name,
            'seller_id' => $product->store_id,   // the cart groups lines by store (one order per store)
            'product_id' => $product->product_id,
            'price' => PromotionService::price((float) $product->price, $percent), // promo price while a promotion runs
            'original_price' => (float) $product->price,
            'qty' => $line->quantity,
            'stock' => $product->stock_count,
            'availability' => $available ? 'available' : 'unavailable',
            'delivery' => false,                 // delivery is not in the core design (open decision)
            'image' => ProductPresenter::src($product->images->first()?->path),
            'url' => route('products.show', $product->product_id),
            'added' => $line->added_at?->getTimestamp() ?? $line->cart_item_id,
        ];
    }

    /**
     * Add a product (or more of it) to the user's cart.
     *
     * @throws ValidationException
     */
    public static function add(User $user, Product $product, int $quantity = 1): CartItem
    {
        $product->loadMissing('store');

        if ($product->store->owner_user_id === $user->user_id) {
            throw ValidationException::withMessages(['product_id' => 'You cannot buy your own listing.']);
        }

        if ($product->status !== 'active' || $product->stock_count < 1) {
            throw ValidationException::withMessages(['product_id' => 'This item is no longer available.']);
        }

        $cart = self::cartFor($user);
        $line = $cart->items()->firstOrNew(['product_id' => $product->product_id]);
        $newQuantity = ($line->exists ? $line->quantity : 0) + $quantity;

        $line->quantity = min($newQuantity, $product->stock_count); // never more than the stock
        $line->save();
        $cart->touch();

        return $line;
    }

    /** @throws ValidationException */
    public static function update(CartItem $line, int $quantity): CartItem
    {
        $stock = $line->product->stock_count;

        if ($quantity > $stock) {
            throw ValidationException::withMessages(['quantity' => "Only {$stock} left in stock."]);
        }

        $line->quantity = $quantity;
        $line->save();

        return $line;
    }

    /** Is this cart line in this user's cart? (stops users editing other people's carts) */
    public static function owns(User $user, CartItem $line): bool
    {
        return $line->cart()->where('user_id', $user->user_id)->exists();
    }
}
