<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use App\Models\WishlistItem;

/**
 * Wishlist hearts (table wishlist_items, junction users <-> products). Was browser localStorage.
 */
class WishlistService
{
    /** @return int[] product ids this user saved */
    public static function ids(?User $user): array
    {
        if ($user === null) {
            return [];
        }

        return WishlistItem::where('user_id', $user->user_id)->pluck('product_id')->map(fn ($id) => (int) $id)->all();
    }

    /** Save or un-save; returns true when the product is now saved. */
    public static function toggle(User $user, Product $product): bool
    {
        $row = WishlistItem::where('user_id', $user->user_id)->where('product_id', $product->product_id)->first();

        if ($row) {
            WishlistItem::where('user_id', $user->user_id)->where('product_id', $product->product_id)->delete();

            return false;
        }

        WishlistItem::create(['user_id' => $user->user_id, 'product_id' => $product->product_id]);

        return true;
    }
}
