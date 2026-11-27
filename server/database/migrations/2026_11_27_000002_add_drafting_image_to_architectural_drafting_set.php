<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const IMAGE_PATH = '/images/productList/product-card/drafting.webp';

    public function up(): void
    {
        if (! Schema::hasTable('products') || ! Schema::hasTable('product_images')) {
            return;
        }

        $productId = DB::table('products')
            ->where('product_id', 12)
            ->orWhere('name', 'Architectural Drafting Set')
            ->value('product_id');

        if ($productId === null) {
            return;
        }

        $hasPrimary = DB::table('product_images')
            ->where('product_id', $productId)
            ->where('is_primary', 1)
            ->exists();

        if (! $hasPrimary) {
            DB::table('product_images')->insert([
                'product_id' => $productId,
                'path' => self::IMAGE_PATH,
                'is_primary' => 1,
                'sort_order' => 0,
            ]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('products') || ! Schema::hasTable('product_images')) {
            return;
        }

        $productId = DB::table('products')
            ->where('product_id', 12)
            ->orWhere('name', 'Architectural Drafting Set')
            ->value('product_id');

        if ($productId === null) {
            return;
        }

        DB::table('product_images')
            ->where('product_id', $productId)
            ->where('path', self::IMAGE_PATH)
            ->delete();
    }
};
