<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Listings. Each product belongs to one store and one category.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->increments('product_id');
            $table->unsignedInteger('store_id');
            $table->unsignedInteger('category_id');
            $table->string('name', 200);
            $table->string('description', 500)->nullable();
            $table->decimal('price', 10, 2);
            $table->string('product_type', 20)->default('physical'); // physical | digital | service
            $table->integer('stock_count')->default(0);
            $table->integer('low_stock_threshold')->default(5);
            $table->string('trade_mode', 20)->default('sale'); // sale | rent | donation
            $table->string('item_condition', 20)->nullable(); // brand_new | like_new | annotated_good | heavily_used
            $table->string('course_code_tag', 50)->nullable(); // e.g. CCS102
            $table->string('campus_availability', 20)->default('main'); // main | annex | both
            $table->unsignedInteger('meetup_zone_id')->nullable();
            $table->decimal('security_deposit_amount', 10, 2)->default(0);
            $table->string('status', 20)->default('active'); // draft | active | reserved | sold | archived
            $table->timestamp('posted_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();

            $table->foreign('store_id', 'fk_products_store')
                ->references('store_id')->on('stores')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('category_id', 'fk_products_category')
                ->references('category_id')->on('categories')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('meetup_zone_id', 'fk_products_zone')
                ->references('safe_zone_id')->on('campus_safe_zones')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
