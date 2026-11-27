<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\UserPreference;

/**
 * The header bell (table notifications, was app/Support/Mock/MockNotifications.php).
 * Rows are added when something happens to an order or a review; the bell reads the newest ones.
 */
class NotificationService
{
    public const LIMIT = 15;

    public static function notify(int $userId, string $type, string $title, string $message, ?string $link = null): void
    {
        // Vendor Hub > User Settings: "Order updates" switch (user_preferences.notify_orders, default on).
        if ($type === 'order' && UserPreference::where('user_id', $userId)->where('notify_orders', 0)->exists()) {
            return;
        }

        Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => mb_substr($title, 0, 150),
            'message' => mb_substr($message, 0, 255),
            'link_url' => $link,
        ]);
    }

    /** The bell's items for one user, newest first (excludes archived rows). */
    public static function inbox(User $user): array
    {
        return $user->gcfyNotifications()
            ->whereNull('archived_at')
            ->orderByDesc('notification_id')
            ->limit(self::LIMIT)
            ->get()
            ->map(fn (Notification $n) => [
                'id' => $n->notification_id,
                'type' => $n->type,
                'title' => $n->title,
                'message' => $n->message,
                'href' => $n->link_url ?: '#',
                'time' => self::ago($n->created_at),
                'read' => (int) $n->is_read === 1,
            ])
            ->all();
    }

    // ---- events ----

    public static function orderPlaced(Order $order): void
    {
        $order->loadMissing(['store', 'buyer']);

        self::notify($order->store->owner_user_id, 'order', 'New order '.$order->order_number,
            $order->buyer->name.' placed an order ('.OrderService::PAYMENT_MODES[$order->payment_mode].').',
            $order->store->owner?->user_type === 'vendor' ? '/vendor/orders' : '/seller/orders');
    }

    /**
     * Stock fell to the product's low_stock_threshold or below (after a sale).
     * Only when the owner keeps "Low stock alerts" on (user_preferences.notify_low_stock, default on).
     */
    public static function lowStock(Product $product): void
    {
        $product->loadMissing('store.owner');
        $owner = $product->store?->owner;
        if ($owner === null || UserPreference::where('user_id', $owner->user_id)->where('notify_low_stock', 0)->exists()) {
            return;
        }

        $left = $product->stock_count;
        self::notify($owner->user_id, 'system', $left > 0 ? 'Low stock: '.$product->name : 'Sold out: '.$product->name,
            $left > 0 ? "Only {$left} left. Restock it in Inventory." : 'No stock left. Restock it in Inventory to keep selling.',
            $owner->user_type === 'vendor' ? '/vendor/inventory' : '/seller/inventory');
    }

    public static function orderStatusChanged(Order $order, User $by): void
    {
        $order->loadMissing(['store', 'buyer']);
        $number = $order->order_number;
        $sellerId = $order->store->owner_user_id;

        [$recipient, $title, $message, $link] = match ($order->status) {
            'pending_meetup' => [$order->buyer_id, 'Order ready for meet-up', "{$order->store->store_name} confirmed {$number}. Meet at the agreed spot.", '/profile?tab=purchases'],
            'completed' => [$order->buyer_id, 'Order completed', "{$number} is complete. You can now leave a review.", '/profile?tab=purchases'],
            'cancelled' => $by->user_id === $order->buyer_id
                ? [$sellerId, 'Order cancelled', "{$order->buyer->name} cancelled {$number}.", '/seller/orders']
                : [$order->buyer_id, 'Order cancelled', "{$order->store->store_name} cancelled {$number}.", '/profile?tab=purchases'],
            default => [null, '', '', null],
        };

        // Nobody needs a bell for their own action (e.g. an admin acting as the seller).
        if ($recipient !== null && $recipient !== $by->user_id) {
            self::notify($recipient, 'order', $title, $message, $link);
        }
    }

    public static function reviewPosted(Review $review): void
    {
        $review->loadMissing(['store', 'product']);

        self::notify($review->store->owner_user_id, 'review', 'New '.$review->rating.'-star review',
            'Someone reviewed '.$review->product?->name.'.', '/seller/reviews');
    }

    /** "10m", "2h", "3d", "1w" like the design. */
    private static function ago($time): string
    {
        if ($time === null) {
            return '';
        }

        $minutes = (int) $time->diffInMinutes(now());

        return match (true) {
            $minutes < 1 => 'now',
            $minutes < 60 => $minutes.'m',
            $minutes < 1440 => intdiv($minutes, 60).'h',
            $minutes < 10080 => intdiv($minutes, 1440).'d',
            default => intdiv($minutes, 10080).'w',
        };
    }
}
