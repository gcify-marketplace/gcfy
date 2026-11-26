<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\StoreTransaction;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Returns & Refunds (table order_returns, Part C).
 *   buyer:  asks within `return_window_days` (config/gcfy.php) of a COMPLETED order          -> requested
 *   seller: approves (buyer brings the item back at a meet-up) or rejects with a note          -> approved | rejected
 *   seller: marks it refunded once the item is back and the money is returned                  -> refunded
 *   admin:  may do any seller step (disputes), from /admin/returns
 * On refund (one transaction):
 *   - order_returns.refund_amount = the order total (snapshot), orders.status = 'refunded'
 *   - ledger rows: 'refund' = -total; if a platform fee was charged, 'fee_reversal' = +fee
 *   - the returned items go back into stock
 */
class ReturnService
{
    public const REASONS = [
        'Item not as described',
        'Damaged or defective item',
        'Wrong item received',
        'Missing parts or accessories',
        'Changed my mind',
        'Other',
    ];

    public const LABELS = [
        'requested' => 'Return requested',
        'approved' => 'Return approved',
        'rejected' => 'Return rejected',
        'refunded' => 'Refunded',
    ];

    public static function windowDays(): int
    {
        return max(0, (int) config('gcfy.return_window_days'));
    }

    /** Last day a return can be requested, or null when the order isn't completed. */
    public static function deadline(Order $order): ?CarbonInterface
    {
        return $order->completed_at?->copy()->addDays(self::windowDays());
    }

    public static function canRequest(User $user, Order $order): bool
    {
        return $order->buyer_id === $user->user_id
            && $order->status === 'completed'
            && $order->completed_at !== null
            && now()->lte(self::deadline($order))
            && ! $order->orderReturn()->exists();
    }

    /** Seller of the order, or an admin. */
    public static function canDecide(User $user, OrderReturn $return): bool
    {
        $return->loadMissing('order.store');

        return $user->isAdmin() || $return->order->store->owner_user_id === $user->user_id;
    }

    /** @throws ValidationException */
    public static function request(User $buyer, Order $order, string $reason, ?string $details): OrderReturn
    {
        if (! self::canRequest($buyer, $order)) {
            throw ValidationException::withMessages(['return' => $order->status !== 'completed'
                ? 'Only completed orders can be returned.'
                : 'Returns are accepted within '.self::windowDays().' days of completion, once per order.']);
        }
        if (! in_array($reason, self::REASONS, true)) {
            throw ValidationException::withMessages(['reason' => 'Choose a reason.']);
        }
        if ($reason === 'Other' && blank($details)) {
            throw ValidationException::withMessages(['details' => 'Tell the seller what went wrong.']);
        }

        $return = OrderReturn::create([
            'order_id' => $order->order_id,
            'reason' => $reason,
            'details' => $details ? mb_substr($details, 0, 500) : null,
            'status' => 'requested',
        ]);

        $order->loadMissing(['store.owner', 'buyer']);
        NotificationService::notify($order->store->owner_user_id, 'order', 'Return requested: '.$order->order_number,
            "{$order->buyer->name}: {$reason}. Approve or reject it in Orders.",
            $order->store->owner?->user_type === 'vendor' ? '/vendor/orders' : '/seller/orders');

        return $return;
    }

    /**
     * @param  string  $action  approve | reject | refund
     *
     * @throws ValidationException
     */
    public static function decide(User $user, OrderReturn $return, string $action, ?string $note = null): OrderReturn
    {
        if (! self::canDecide($user, $return)) {
            throw ValidationException::withMessages(['return' => 'Only the seller or an admin can decide on this return.']);
        }

        $allowed = ['approve' => 'requested', 'reject' => 'requested', 'refund' => 'approved'];
        if (! isset($allowed[$action]) || $return->status !== $allowed[$action]) {
            throw ValidationException::withMessages(['return' => "This return is already {$return->status}."]);
        }
        if ($action === 'reject' && blank($note)) {
            throw ValidationException::withMessages(['seller_note' => 'Give the buyer a reason for rejecting.']);
        }

        return DB::transaction(function () use ($user, $return, $action, $note) {
            $order = $return->order()->with(['items.product', 'voucherRedemption', 'store', 'buyer'])->lockForUpdate()->first();

            $return->status = ['approve' => 'approved', 'reject' => 'rejected', 'refund' => 'refunded'][$action];
            if ($note !== null && $note !== '') {
                $return->seller_note = mb_substr($note, 0, 255);
            }
            $return->resolved_by = $user->user_id;
            $return->resolved_at = now();

            if ($action === 'refund') {
                $total = $order->total();
                $return->refund_amount = $total;

                StoreTransaction::create([
                    'store_id' => $order->store_id, 'type' => 'refund', 'order_id' => $order->order_id,
                    'description' => "Refund {$order->order_number}", 'amount' => -$total,
                ]);
                $fee = (float) $order->platform_fee_amount;
                if ($fee > 0) {
                    StoreTransaction::create([
                        'store_id' => $order->store_id, 'type' => 'fee_reversal', 'order_id' => $order->order_id,
                        'description' => "Platform fee returned {$order->order_number}", 'amount' => $fee,
                    ]);
                }
                foreach ($order->items as $item) {
                    $item->product?->increment('stock_count', $item->quantity);
                }
                $order->status = 'refunded';
                $order->save();
            }

            $return->save();

            $messages = [
                'approve' => ['Return approved', "{$order->store->store_name} approved your return for {$order->order_number}. Bring the item to the meet-up spot."],
                'reject' => ['Return rejected', "{$order->store->store_name}: ".($return->seller_note ?? 'return not accepted').'. Contact support if you disagree.'],
                'refund' => ['Refund completed', '₱'.number_format((float) $return->refund_amount, 2)." for {$order->order_number} was refunded."],
            ][$action];
            if ($order->buyer_id !== $user->user_id) {
                NotificationService::notify($order->buyer_id, 'order', $messages[0], $messages[1], '/profile?tab=purchases');
            }

            return $return;
        });
    }

    /** Small array for the order cards / rows. */
    public static function present(?OrderReturn $return): ?array
    {
        if ($return === null) {
            return null;
        }

        return [
            'id' => $return->return_id,
            'status' => $return->status,
            'label' => self::LABELS[$return->status] ?? $return->status,
            'reason' => $return->reason,
            'details' => $return->details,
            'seller_note' => $return->seller_note,
            'refund_amount' => (float) $return->refund_amount,
            'requested' => $return->requested_at?->format('M j, Y'),
        ];
    }
}
