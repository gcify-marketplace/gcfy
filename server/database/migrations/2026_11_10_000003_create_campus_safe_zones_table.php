<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Safe meet-up spots on each campus.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campus_safe_zones', function (Blueprint $table) {
            $table->increments('safe_zone_id');
            $table->unsignedInteger('campus_id');
            $table->string('name', 120);
            $table->integer('is_active')->default(1);

            $table->foreign('campus_id', 'fk_zone_campus')
                ->references('campus_id')->on('campuses')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campus_safe_zones');
    }
};
