<?php

namespace App\Services;

use App\Models\Order;
use App\Models\StoreTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Order status flow (core design):  to_pay -> pending_meetup -> completed
//                                   to_pay or pending_meetup -> cancelled
// Who may do what:
//   - seller (store owner): to_pay -> pending_meetup (payment received / meet-up set), pending_meetup -> completed
//   - buyer: may cancel while the order is still to_pay
//   - admin: any allowed step (oversight)
// Side effects:
//   - completed: completed_at is set and a "sale" row is added to store_transactions (the ledger)
//   - cancelled: the stock goes back to the products
class OrderStatusService
{
    /** from => allowed next statuses */
    public const FLOW = [
        'to_pay' => ['pending_meetup', 'cancelled'],
        'pending_meetup' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public static function canChange(User $user, Order $order, string $to): bool
    {
        if (! in_array($to, self::FLOW[$order->status] ?? [], true)) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        $isSeller = $order->store->owner_user_id === $user->user_id;
        $isBuyer = $order->buyer_id === $user->user_id;

        return match ($to) {
            'pending_meetup', 'completed' => $isSeller,
            'cancelled' => $isSeller || ($isBuyer && $order->status === 'to_pay'),
            default => false,
        };
    }

    /** @throws ValidationException */
    public static function change(User $user, Order $order, string $to): Order
    {
        if (! self::canChange($user, $order, $to)) {
            throw ValidationException::withMessages([
                'status' => "This order can't go from ".str_replace('_', ' ', $order->status).' to '.str_replace('_', ' ', $to).'.',
            ]);
        }

        return DB::transaction(function () use ($user, $order, $to) {
            $order->status = $to;

            if ($to === 'completed') {
                $order->completed_at = now();
                $order->load('items');

                // Ledger: we never edit a balance, we add a row. Sale = positive.
                StoreTransaction::create([
                    'store_id' => $order->store_id,
                    'type' => 'sale',
                    'order_id' => $order->order_id,
                    'description' => "Sale {$order->order_number}",
                    'amount' => $order->total(),
                ]);
                // PLACEHOLDER: a negative "fee" row would go here once the platform fee % is decided.
            }

            if ($to === 'cancelled') {
                foreach ($order->items()->with('product')->get() as $item) {
                    $item->product->increment('stock_count', $item->quantity);
                }
            }

            $order->save();
            NotificationService::orderStatusChanged($order, $user);

            return $order;
        });
    }
}
