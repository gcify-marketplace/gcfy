<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Seller ledger. We never edit a balance; we add a row. sale is positive, fee and payout are negative.
// A store's balance = SUM(amount).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_transactions', function (Blueprint $table) {
            $table->increments('transaction_id');
            $table->unsignedInteger('store_id');
            $table->string('type', 20); // sale | fee | payout | adjustment
            $table->unsignedInteger('order_id')->nullable();
            $table->string('description', 255);
            $table->decimal('amount', 10, 2); // signed
            $table->timestamp('transacted_at')->nullable()->useCurrent();

            $table->foreign('store_id', 'fk_st_store')
                ->references('store_id')->on('stores')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('order_id', 'fk_st_order')
                ->references('order_id')->on('orders')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_transactions');
    }
};
