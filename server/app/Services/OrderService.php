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
//   - a promo code (voucher) applied in the cart is checked again and saved on one order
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
    /**
     * @param  int[]|null  $onlyCartItemIds  the lines selected in the cart (null = all lines); the others stay in the cart
     * @param  array{at?: \DateTimeInterface|null, notes?: string|null}  $meetup  preferred meet-up time + note (MeetupService)
     */
    public static function placeFromCart(User $buyer, string $payment, CampusSafeZone $zone, ?string $voucherCode = null, ?array $onlyCartItemIds = null, array $meetup = []): Collection
    {
        return DB::transaction(function () use ($buyer, $payment, $zone, $voucherCode, $onlyCartItemIds, $meetup) {
            $cart = Cart::where('user_id', $buyer->user_id)->first();
            $lines = $cart ? $cart->items()->when($onlyCartItemIds !== null, fn ($q) => $q->whereIn('cart_item_id', $onlyCartItemIds))->get() : collect();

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
                    'platform_fee_amount' => 0, // set when the order completes (FeeService: 10 free orders, then 5%)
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
                    if ($product->stock_count <= $product->low_stock_threshold) {
                        NotificationService::lowStock($product);
                    }
                }

                MeetupDetail::create([
                    'order_id' => $order->order_id,
                    'premise_type' => 'school_premise',
                    'safe_zone_id' => $zone->safe_zone_id,
                    'scheduled_at' => $meetup['at'] ?? null,
                    'notes' => isset($meetup['notes']) && $meetup['notes'] !== '' ? mb_substr($meetup['notes'], 0, 500) : null,
                ]);

                $orders->push($order->load('items'));
                NotificationService::orderPlaced($order);
            }

            // Promo code: checked again here (dates, usage limit, minimum) and saved on one order.
            if ($voucherCode !== null && $voucherCode !== '') {
                try {
                    VoucherService::redeem($buyer, $voucherCode, $orders);
                } catch (ValidationException $e) {
                    throw ValidationException::withMessages(['cart' => 'Promo code '.strtoupper($voucherCode).': '.$e->errors()['code'][0].' Remove it in your cart to continue.']);
                }
            }

            // Remove the ordered lines from the cart (unselected lines stay).
            $cart->items()->whereIn('cart_item_id', $lines->pluck('cart_item_id'))->delete();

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
