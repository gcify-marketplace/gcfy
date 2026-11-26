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
//   - buyer: may cancel while the order is still to_pay; may confirm "Order received" (pending_meetup -> completed)
//   - admin: any allowed step (oversight)
// Side effects:
//   - completed: completed_at is set, a "sale" row is added to store_transactions (the ledger), and after the
//     store's free trial a negative "fee" row + orders.platform_fee_amount (FeeService)
//   - refunded: only through ReturnService (Returns & Refunds), never from this route
//   - cancelled: the stock goes back to the products
class OrderStatusService
{
    /** from => allowed next statuses */
    public const FLOW = [
        'to_pay' => ['pending_meetup', 'cancelled'],
        'pending_meetup' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
        'refunded' => [],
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
            'pending_meetup' => $isSeller,
            // The hand-off happened: either side may confirm it.
            'completed' => $isSeller || $isBuyer,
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

                // Platform fee (FeeService): 0 during the store's first completed orders, then a % of the total.
                $fee = FeeService::forOrder($order);
                $order->platform_fee_amount = $fee;
                if ($fee > 0) {
                    StoreTransaction::create([
                        'store_id' => $order->store_id,
                        'type' => 'fee',
                        'order_id' => $order->order_id,
                        'description' => 'Platform fee '.FeeService::percentLabel()." {$order->order_number}",
                        'amount' => -$fee,
                    ]);
                }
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
