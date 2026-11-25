<?php

namespace App\Services;

use App\Models\CampusSafeZone;
use App\Models\Cart;
use App\Models\MeetupDetail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Checkout: turns the buyer's cart into orders, following the core design.
//   - one order per store (a cart with two stores becomes two orders)
//   - order_items.unit_price = the product's price right now (snapshot), after a running promotion
//   - products.stock_count goes down by the quantity bought
//   - one meetup_details row per order (the chosen safe zone)
//   - the cart is emptied
// Everything runs in ONE database transaction: if any step fails, nothing is saved.
class OrderService
{
    /**
     * orders.payment_mode values (team decision 2026-11-25): cash at the meet-up, or GCash sent to the
     * store's GCash account. GC Marketplace never holds the money; the seller confirms it was paid.
     */
    public const PAYMENT_MODES = ['cash' => 'Cash', 'gcash' => 'GCash'];

    /**
     * @return Collection<int, Order> the new orders
     *
     * @throws ValidationException
     */
    public static function placeFromCart(User $buyer, string $payment, CampusSafeZone $zone): Collection
    {
        return DB::transaction(function () use ($buyer, $payment, $zone) {
            $cart = Cart::where('user_id', $buyer->user_id)->first();
            $lines = $cart ? $cart->items()->get() : collect();

            if ($lines->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            // Lock the products so two buyers can't take the last item at the same time.
            $products = Product::whereIn('product_id', $lines->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('product_id');

            foreach ($lines as $line) {
                $product = $products[$line->product_id];

                if ($product->store->owner_user_id === $buyer->user_id) {
                    throw ValidationException::withMessages(['cart' => "You cannot buy your own listing ({$product->name})."]);
                }

                if ($product->status !== 'active' || $product->stock_count < $line->quantity) {
                    throw ValidationException::withMessages(['cart' => "Not enough stock for {$product->name}. Please update your cart."]);
                }
            }

            // Running seller promotions (promotions + promotion_products): best % per product.
            $discounts = PromotionService::activeDiscounts($products->keys()->all());

            $orders = collect();

            // One order per store.
            foreach ($lines->groupBy(fn ($line) => $products[$line->product_id]->store_id) as $storeId => $storeLines) {
                $order = Order::create([
                    'order_number' => self::nextOrderNumber(),
                    'buyer_id' => $buyer->user_id,
                    'store_id' => $storeId,
                    'status' => 'to_pay',
                    'payment_mode' => array_key_exists($payment, self::PAYMENT_MODES) ? $payment : 'cash',
                    'platform_fee_amount' => 0, // PLACEHOLDER: fee % undecided (after the 10-order trial)
                ]);

                foreach ($storeLines as $line) {
                    $product = $products[$line->product_id];

                    OrderItem::create([
                        'order_id' => $order->order_id,
                        'product_id' => $product->product_id,
                        'quantity' => $line->quantity,
                        // snapshot of the agreed price (promo price while a promotion runs)
                        'unit_price' => PromotionService::price((float) $product->price, $discounts[$product->product_id] ?? null),
                    ]);

                    $product->decrement('stock_count', $line->quantity);
                }

                MeetupDetail::create([
                    'order_id' => $order->order_id,
                    'premise_type' => 'school_premise',
                    'safe_zone_id' => $zone->safe_zone_id,
                ]);

                $orders->push($order->load('items'));
                NotificationService::orderPlaced($order);
            }

            // Empty the cart.
            $cart->items()->delete();

            return $orders;
        });
    }

    /** Tracking code like GC-2026-1110-0007 (date + running number). */
    private static function nextOrderNumber(): string
    {
        $next = (Order::max('order_id') ?? 0) + 1;

        do {
            $number = sprintf('GC-%s-%04d', now()->format('Y-md'), $next++);
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
