<?php

namespace App\Services;

use App\Models\Order;

/**
 * Platform fee (config/gcfy.php): a store's first `fee_free_orders` completed orders are free,
 * then `platform_fee_percent` % of each completed order's total.
 */
class FeeService
{
    public static function percent(): float
    {
        return max(0.0, (float) config('gcfy.platform_fee_percent'));
    }

    /** "5%" (no trailing zeros). */
    public static function percentLabel(): string
    {
        return rtrim(rtrim(number_format(self::percent(), 2), '0'), '.').'%';
    }

    public static function freeOrders(): int
    {
        return max(0, (int) config('gcfy.fee_free_orders'));
    }

    /** Completed orders of a store so far (the trial counter). */
    public static function completedCount(int $storeId, ?int $exceptOrderId = null): int
    {
        return Order::where('store_id', $storeId)
            ->whereIn('status', ['completed', 'refunded'])
            ->when($exceptOrderId, fn ($q) => $q->where('order_id', '!=', $exceptOrderId))
            ->count();
    }

    /** Fee for an order that is being completed now (0 while the store is in its free trial). */
    public static function forOrder(Order $order): float
    {
        if (self::completedCount($order->store_id, $order->order_id) < self::freeOrders()) {
            return 0.0;
        }

        return round($order->total() * self::percent() / 100, 2);
    }

    /** For the seller dashboards: trial progress. */
    public static function trial(int $storeId): array
    {
        $done = self::completedCount($storeId);
        $free = self::freeOrders();

        return [
            'percent' => self::percent(),
            'free_orders' => $free,
            'used' => min($done, $free),
            'left' => max(0, $free - $done),
            'active' => $done < $free,
        ];
    }
}
