<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// One order per store: a cart with items from two stores becomes two orders.
// Totals are not stored; they are SUM(quantity * unit_price) over order_items (3NF).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('order_id');
            $table->string('order_number', 40)->unique(); // tracking code e.g. GC-2026-1110-0001
            $table->unsignedInteger('buyer_id');
            $table->unsignedInteger('store_id');
            $table->string('status', 20)->default('to_pay'); // to_pay | pending_meetup | completed | cancelled
            $table->string('payment_mode', 20)->default('f2f'); // f2f | online  (PLACEHOLDER: real money vs recorded status is undecided)
            $table->decimal('platform_fee_amount', 10, 2)->default(0); // PLACEHOLDER: fee % undecided, stays 0.00
            $table->timestamp('placed_at')->nullable()->useCurrent();
            $table->timestamp('completed_at')->nullable();

            $table->foreign('buyer_id', 'fk_orders_buyer')
                ->references('user_id')->on('users')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('store_id', 'fk_orders_store')
                ->references('store_id')->on('stores')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
