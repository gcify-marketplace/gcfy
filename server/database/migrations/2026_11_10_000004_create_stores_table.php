<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// A seller is a user who owns a store. owner_user_id is UNIQUE, so stores are 1:1 with users.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->increments('store_id');
            $table->unsignedInteger('owner_user_id')->unique();
            $table->string('store_name', 150);
            $table->string('description', 500)->nullable();
            $table->unsignedInteger('default_meetup_zone_id')->nullable(); // Lucid "Meet Up Location"
            $table->string('status', 20)->default('active'); // active | paused | suspended
            // Same as the draft: created_at / updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent();

            $table->foreign('owner_user_id', 'fk_stores_owner')
                ->references('user_id')->on('users')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('default_meetup_zone_id', 'fk_stores_zone')
                ->references('safe_zone_id')->on('campus_safe_zones')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
