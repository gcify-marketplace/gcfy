<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Lookup table: colleges (e.g. CCS = College of Computer Studies).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('colleges', function (Blueprint $table) {
            $table->increments('college_id');
            $table->string('code', 10)->unique();
            $table->string('name', 150);
            $table->string('description', 500)->nullable();
            $table->string('banner_path', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colleges');
    }
};
