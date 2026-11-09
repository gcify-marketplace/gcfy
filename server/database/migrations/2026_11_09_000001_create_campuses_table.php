<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Lookup table: the Gordon College campuses (Main / Annex).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campuses', function (Blueprint $table) {
            $table->increments('campus_id');
            $table->string('name', 50)->unique(); // Main / Annex
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campuses');
    }
};
