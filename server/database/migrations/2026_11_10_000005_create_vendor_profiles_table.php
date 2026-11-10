<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Extra details for partner-vendor stores. store_id is both the PK and the FK (1:1 with stores).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_profiles', function (Blueprint $table) {
            $table->unsignedInteger('store_id')->primary();
            $table->string('company_name', 150);
            $table->string('business_address', 255);
            $table->unsignedInteger('vendor_type_id')->nullable(); // "Company Type"

            $table->foreign('store_id', 'fk_vp_store')
                ->references('store_id')->on('stores')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('vendor_type_id', 'fk_vp_type')
                ->references('vendor_type_id')->on('vendor_types')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_profiles');
    }
};
