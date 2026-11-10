<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Junction table: carts <-> products (M:N), with the quantity of each product in the cart.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->increments('cart_item_id');
            $table->unsignedInteger('cart_id');
            $table->unsignedInteger('product_id');
            $table->integer('quantity')->default(1); // at least 1 (checked by the app)
            $table->timestamp('added_at')->nullable()->useCurrent();

            $table->foreign('cart_id', 'fk_ci_cart')
                ->references('cart_id')->on('carts')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('product_id', 'fk_ci_product')
                ->references('product_id')->on('products')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
