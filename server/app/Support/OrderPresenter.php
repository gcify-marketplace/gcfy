<?php

namespace App\Support;

use App\Models\CampusSafeZone;
use App\Models\Order;
use App\Models\User;
use App\Services\MeetupService;
use App\Services\OrderService;
use App\Services\OrderStatusService;
use App\Services\ReturnService;
use Illuminate\Database\Eloquent\Builder;

/**
 * Turns orders from the database into the arrays the frontend pages already use
 * (profile "My Purchases" cards and the seller "Order Management" table),
 * so the views keep their markup and only the data changes.
 */
class OrderPresenter
{
    public const WITH = ['store.paymentMethods', 'buyer', 'items.product.images', 'meetup.safeZone', 'voucherRedemption.voucher', 'orderReturn'];

    /** Database status => the buyer page's filter keys (to-pay | to-ship | completed | cancelled). */
    public const BUYER_STATUS = [
        'to_pay' => 'to-pay',
        'pending_meetup' => 'to-ship',
        'completed' => 'completed',
        'cancelled' => 'cancelled',
        'refunded' => 'returns',
    ];

    /** Database status => the seller page's labels (Pending | Processing | Completed | Cancelled). */
    public const SELLER_STATUS = [
        'to_pay' => 'Pending',
        'pending_meetup' => 'Processing',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'refunded' => 'Refunded',
    ];

    /** Shown on the buyer cards. */
    public const BUYER_LABEL = [
        'to_pay' => 'To Pay',
        'pending_meetup' => 'To Meet Up',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'refunded' => 'Refunded',
    ];

    public static function paymentLabel(Order $order): string
    {
        return OrderService::PAYMENT_MODES[$order->payment_mode] ?? 'Cash';
    }

    /** @return array{name: string, number: string}|null */
    public static function gcashAccount(Order $order): ?array
    {
        if ($order->payment_mode !== 'gcash' || $order->status !== 'to_pay') {
            return null;
        }

        $method = $order->store->paymentMethods
            ->where('provider', 'gcash')
            ->sortByDesc('is_default')
            ->first();

        return $method ? ['name' => $method->account_name, 'number' => $method->account_number] : null;
    }

    public static function forBuyer(User $buyer): Builder
    {
        return Order::with(self::WITH)->where('buyer_id', $buyer->user_id)->orderByDesc('order_id');
    }

    public static function forStore(int $storeId): Builder
    {
        return Order::with(self::WITH)->where('store_id', $storeId)->orderByDesc('order_id');
    }

    /** One "My Purchases" card per order (an order = one store, possibly several products). */
    public static function buyerCard(Order $order, User $viewer): array
    {
        $first = $order->items->first();
        $product = $first?->product;
        $more = $order->items->count() - 1;
        $image = $product?->images->firstWhere('is_primary', 1)?->path ?? $product?->images->first()?->path;

        return [
            'order_id' => $order->order_id,
            'order_number' => $order->order_number,
            'product_id' => $product?->product_id,
            'store_id' => $order->store_id,
            'title' => ($product?->name ?? 'Item').($more > 0 ? " + {$more} more" : ''),
            'variation' => 'Default', // product variations are not in the design yet
            'qty' => (int) $order->items->sum('quantity'),
            'seller' => $order->store->store_name,
            'status' => self::BUYER_STATUS[$order->status] ?? $order->status,
            'status_label' => self::BUYER_LABEL[$order->status] ?? $order->status,
            'total' => $order->total(),
            'discount' => $order->discount(),
            'voucher' => $order->voucherRedemption?->voucher?->code,
            'image' => $image,
            'meetup' => $order->meetup?->safeZone?->name,
            'payment' => self::paymentLabel($order),
            // Where to send a GCash payment: the store's default GCash account (only while To Pay).
            'gcash' => self::gcashAccount($order),
            'placed' => $order->placed_at?->format('M j, Y'),
            'can_cancel' => OrderStatusService::canChange($viewer, $order, 'cancelled'),
            // "Order received": the buyer confirms the hand-off (pending_meetup -> completed).
            'can_receive' => OrderStatusService::canChange($viewer, $order, 'completed'),
        ] + self::shared($order, $viewer) + [
            'can_return' => ReturnService::canRequest($viewer, $order),
            'return_deadline' => $order->status === 'completed' ? ReturnService::deadline($order)?->format('M j') : null,
            // Returns tab: requested / approved / rejected returns stay visible there too.
            'has_return' => $order->orderReturn !== null,
        ];
    }

    /** One row of the seller "Order Management" table. */
    public static function sellerRow(Order $order, User $viewer): array
    {
        $names = $order->items->map(fn ($item) => $item->product?->name)->filter()->values();

        return [
            'id' => $order->order_number,
            'order_id' => $order->order_id,
            'buyer_id' => $order->buyer_id,
            'customer' => $order->buyer?->name ?? 'Deleted user',
            'product' => $names->first().($names->count() > 1 ? ' + '.($names->count() - 1).' more' : ''),
            'payment' => self::paymentLabel($order),
            'fee' => (float) $order->platform_fee_amount,
            'status' => self::SELLER_STATUS[$order->status] ?? $order->status,
            'date' => $order->placed_at?->format('M j, Y'),
            'total' => $order->total(),
            'discount' => $order->discount(),
            'voucher' => $order->voucherRedemption?->voucher?->code,
            'meetup' => $order->meetup?->safeZone?->name,
            // Which buttons to show (same rules as the PATCH /orders/{order}/status route).
            'can' => collect(['pending_meetup', 'completed', 'cancelled'])
                ->mapWithKeys(fn ($to) => [$to => OrderStatusService::canChange($viewer, $order, $to)])->all(),
        ] + self::shared($order, $viewer);
    }

    /**
     * Keys both order pages use: meet-up time / note, reschedule right, return request and the timeline.
     */
    public static function shared(Order $order, User $viewer): array
    {
        $meetup = $order->meetup;

        return [
            'meetup_when' => MeetupService::label($meetup?->scheduled_at),
            'meetup_date' => $meetup?->scheduled_at?->format('Y-m-d'),
            'meetup_time' => $meetup?->scheduled_at?->format('H:i'),
            'meetup_notes' => $meetup?->notes,
            'can_reschedule' => MeetupService::canReschedule($viewer, $order),
            'return' => ReturnService::present($order->orderReturn),
            'timeline' => self::timeline($order),
        ];
    }

    /** Order tracking steps: [label, date or null, done]. */
    public static function timeline(Order $order): array
    {
        $return = $order->orderReturn;
        $fmt = fn ($t) => $t?->format('M j, g:i A');
        $steps = [
            ['label' => 'Order placed', 'at' => $fmt($order->placed_at), 'done' => true],
        ];

        if ($order->status === 'cancelled') {
            $steps[] = ['label' => 'Cancelled', 'at' => null, 'done' => true];

            return $steps;
        }

        $steps[] = ['label' => 'Seller confirmed the meet-up', 'at' => null, 'done' => in_array($order->status, ['pending_meetup', 'completed', 'refunded'], true)];
        $steps[] = ['label' => 'Meet-up'.($order->meetup?->scheduled_at ? ' '.MeetupService::label($order->meetup->scheduled_at) : ''), 'at' => $order->meetup?->safeZone?->name, 'done' => in_array($order->status, ['completed', 'refunded'], true)];
        $steps[] = ['label' => 'Completed', 'at' => $fmt($order->completed_at), 'done' => in_array($order->status, ['completed', 'refunded'], true)];

        if ($return) {
            $steps[] = ['label' => 'Return requested: '.$return->reason, 'at' => $fmt($return->requested_at), 'done' => true];
            if ($return->status !== 'requested') {
                $steps[] = ['label' => ReturnService::LABELS[$return->status], 'at' => $fmt($return->resolved_at), 'done' => true];
            }
        }

        return $steps;
    }

    /** Options for the reschedule / return forms on both order pages. */
    public static function forms(): array
    {
        return once(fn () => [
            'reasons' => ReturnService::REASONS,
            'slots' => MeetupService::slots(),
            'spots' => CampusSafeZone::where('is_active', 1)->orderBy('safe_zone_id')->pluck('name')->all(),
            'days' => (int) config('gcfy.meetup_days_ahead'),
            'window' => ReturnService::windowDays(),
        ]);
    }
}
