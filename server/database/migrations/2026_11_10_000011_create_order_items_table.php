<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Junction table: orders <-> products (M:N).
// unit_price is a snapshot of the agreed price, so old orders stay correct if products.price changes.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->increments('order_item_id');
            $table->unsignedInteger('order_id');
            $table->unsignedInteger('product_id');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('security_deposit_amount', 10, 2)->default(0); // rentals

            $table->foreign('order_id', 'fk_oi_order')
                ->references('order_id')->on('orders')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('product_id', 'fk_oi_product')
                ->references('product_id')->on('products')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
