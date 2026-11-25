<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

// Running promotions = the landing page's "Flash Deals" (was MockLanding::flashDeals()).
// They end a few hours after seeding, like the timers in the design; re-seed to get them back.
class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        // [store_id, name, discount %, minutes left, product ids]
        $promotions = [
            [4, 'Textbook week', 30, 2 * 60 + 14, [4]],
            [5, 'Power up for finals', 25, 5 * 60 + 40, [9]],
            [3, 'Uniform fitting days', 20, 11 * 60 + 5, [3]],
            [2, 'Exam-ready calculators', 15, 52, [10]],
        ];

        foreach ($promotions as [$storeId, $name, $discount, $minutes, $productIds]) {
            $promotion = Promotion::create([
                'store_id' => $storeId,
                'name' => $name,
                'discount_percent' => $discount,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addMinutes($minutes),
            ]);
            $promotion->products()->attach($productIds);
        }
    }
}
