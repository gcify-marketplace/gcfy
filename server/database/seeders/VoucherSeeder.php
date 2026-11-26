<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\Voucher;
use Illuminate\Database\Seeder;

// Promo codes (vouchers) for the cart's "Discount code" box and the Vendor Hub "Promotions" page.
//   GCFY10     platform-wide (store_id NULL): 10% off the cart, the code the cart placeholder shows
//   GCMARKET20 store 7 (vendor@test.com's "GC MarketPlace"): 20% off from ₱300, first 50 uses
class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        Voucher::updateOrCreate(['code' => 'GCFY10'], [
            'store_id' => null,
            'title' => '10% off for GC students',
            'discount_type' => 'percent',
            'discount_value' => 10,
            'min_purchase' => 0,
            'usage_limit' => null,
            'starts_at' => now()->subMonth(),
            'ends_at' => null,
        ]);

        if (Store::whereKey(7)->exists()) {
            Voucher::updateOrCreate(['code' => 'GCMARKET20'], [
                'store_id' => 7,
                'title' => '20% OFF Storewide',
                'discount_type' => 'percent',
                'discount_value' => 20,
                'min_purchase' => 300,
                'usage_limit' => 50,
                'starts_at' => now()->subWeek(),
                'ends_at' => now()->addMonth(),
            ]);
        }
    }
}
