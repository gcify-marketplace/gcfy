<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use App\Models\UserBlock;
use App\Models\UserPreference;
use App\Models\WishlistItem;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Account lifecycle: pending -> active -> (suspended by an admin) -> closed by the owner.
 * Every FK is ON DELETE RESTRICT, so an account with history (orders, a store, reviews, chats...)
 * cannot be deleted without breaking those records. "Delete account" therefore:
 *   - refuses while the user still has open orders (as buyer or seller)
 *   - deletes the account if it has no history (only cart / wishlist / bells / settings rows)
 *   - otherwise closes it: users.status = 'closed', listings archived, login refused; records stay
 */
class AccountService
{
    public const CLOSED_MESSAGE = 'This account was closed. Contact the GCfy admin to reopen it.';

    /** @throws ValidationException while the user still has open orders (as buyer or seller) */
    public static function assertCanClose(User $user): void
    {
        $storeId = $user->store?->store_id;
        $open = Order::whereIn('status', ['to_pay', 'pending_meetup'])
            ->where(fn ($q) => $q->where('buyer_id', $user->user_id)->when($storeId, fn ($w) => $w->orWhere('store_id', $storeId)))
            ->count();
        if ($open > 0) {
            throw ValidationException::withMessages(['password' => "You still have {$open} open ".($open === 1 ? 'order' : 'orders').'. Finish or cancel them first.'])
                ->errorBag('userDeletion');
        }
    }

    /** @return string 'deleted' | 'closed' */
    public static function close(User $user): string
    {
        self::assertCanClose($user);
        $storeId = $user->store?->store_id;

        try {
            DB::transaction(function () use ($user) {
                $cart = Cart::where('user_id', $user->user_id)->first();
                $cart?->items()->delete();
                $cart?->delete();
                WishlistItem::where('user_id', $user->user_id)->delete();
                Notification::where('user_id', $user->user_id)->delete();
                UserPreference::where('user_id', $user->user_id)->delete();
                UserBlock::where('blocker_id', $user->user_id)->orWhere('blocked_id', $user->user_id)->delete();
                $user->delete(); // fails (RESTRICT) when orders, a store, reviews, messages... point to the user
            });

            return 'deleted';
        } catch (QueryException) {
            // Has history: keep the records, close the account instead.
            DB::transaction(function () use ($user, $storeId) {
                if ($storeId) {
                    DB::table('products')->where('store_id', $storeId)->where('status', 'active')->update(['status' => 'archived']);
                }
                $user->forceFill(['status' => 'closed'])->save();
            });

            return 'closed';
        }
    }
}
