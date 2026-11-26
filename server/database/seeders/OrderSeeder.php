<?php

namespace Database\Seeders;

use App\Models\MeetupDetail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\StoreTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;

// Sample orders covering every status (like the core draft's 5 sample orders), plus reviews
// and ledger rows, so ratings, "sold" counts and the reports have real data.
// Runs after CatalogSeeder (it needs users, stores and products).
class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $buyer = fn (string $email) => User::where('email', $email)->firstOrFail();

        // [order_number, buyer email, store_id, status, [[product_id, qty], ...], review rating or null, review comment]
        $orders = [
            ['GC-2026-1101-0001', 'ana.reyes@gordoncollege.edu.ph', 1, 'completed', [[1, 1]], 5, 'Works great, met at the library lobby on time.'],
            ['GC-2026-1102-0002', 'ben.santos@gordoncollege.edu.ph', 2, 'completed', [[2, 2], [5, 1]], 4, 'Good notebooks, the pencils are nice too.'],
            ['GC-2026-1103-0003', 'dan.lim@gordoncollege.edu.ph', 3, 'completed', [[3, 1]], 4, 'Blazer fits well.'],
            ['GC-2026-1105-0004', 'ana.reyes@gordoncollege.edu.ph', 4, 'pending_meetup', [[8, 1]], null, null],
            ['GC-2026-1107-0005', 'dan.lim@gordoncollege.edu.ph', 5, 'to_pay', [[6, 1]], null, null],
            ['GC-2026-1108-0006', 'ben.santos@gordoncollege.edu.ph', 5, 'cancelled', [[9, 1]], null, null],
        ];

        foreach ($orders as [$number, $email, $storeId, $status, $lines, $rating, $comment]) {
            $order = Order::create([
                'order_number' => $number,
                'buyer_id' => $buyer($email)->user_id,
                'store_id' => $storeId,
                'status' => $status,
                'payment_mode' => 'cash',
                'completed_at' => $status === 'completed' ? now() : null,
            ]);

            foreach ($lines as [$productId, $qty]) {
                // unit_price = the agreed price at the time of the order (snapshot).
                OrderItem::create([
                    'order_id' => $order->order_id,
                    'product_id' => $productId,
                    'quantity' => $qty,
                    'unit_price' => Product::findOrFail($productId)->price,
                ]);
            }

            MeetupDetail::create(['order_id' => $order->order_id, 'safe_zone_id' => 1]);

            if ($status === 'completed') {
                $order->load('items');
                StoreTransaction::create([
                    'store_id' => $storeId,
                    'type' => 'sale',
                    'order_id' => $order->order_id,
                    'description' => "Sale {$number}",
                    'amount' => $order->total(),
                ]);
            }

            if ($rating !== null) {
                Review::create([
                    'order_id' => $order->order_id,
                    'reviewer_id' => $order->buyer_id,
                    'store_id' => $storeId,
                    'product_id' => $lines[0][0],
                    'rating' => $rating,
                    'comment' => $comment,
                ]);
            }
        }
    }
}
