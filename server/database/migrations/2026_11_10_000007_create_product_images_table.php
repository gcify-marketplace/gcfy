<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// One product has many images (kept in its own table for 1NF).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->increments('image_id');
            $table->unsignedInteger('product_id');
            $table->string('path', 255);
            $table->integer('is_primary')->default(0); // 1 = thumbnail
            $table->integer('sort_order')->default(0);

            $table->foreign('product_id', 'fk_pi_product')
                ->references('product_id')->on('products')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
