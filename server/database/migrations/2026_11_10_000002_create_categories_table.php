<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Product categories. parent_id points to another category (self-reference) for subcategories.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->increments('category_id');
            $table->unsignedInteger('parent_id')->nullable();
            $table->string('name', 100)->unique();
            $table->string('kind', 20); // merchandise | digital | essential | service

            $table->foreign('parent_id', 'fk_categories_parent')
                ->references('category_id')->on('categories')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
