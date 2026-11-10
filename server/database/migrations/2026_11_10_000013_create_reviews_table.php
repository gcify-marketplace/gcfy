<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// A buyer's rating of an order (rating 1 to 5 and one review per order are checked by the app).
// store_id could be found through the order, but it is kept so store ratings need only one JOIN.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->increments('review_id');
            $table->unsignedInteger('order_id');
            $table->unsignedInteger('reviewer_id');
            $table->unsignedInteger('store_id');
            $table->unsignedInteger('product_id')->nullable();
            $table->integer('rating');
            $table->string('comment', 500)->nullable();
            $table->string('seller_reply', 500)->nullable(); // Lucid "Review to Review"
            $table->timestamp('seller_replied_at')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->foreign('order_id', 'fk_reviews_order')
                ->references('order_id')->on('orders')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('reviewer_id', 'fk_reviews_reviewer')
                ->references('user_id')->on('users')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('store_id', 'fk_reviews_store')
                ->references('store_id')->on('stores')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('product_id', 'fk_reviews_product')
                ->references('product_id')->on('products')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
