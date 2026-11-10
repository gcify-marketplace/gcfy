<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Where and when the buyer meets the seller. order_id is both the PK and the FK (1:1 with orders).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meetup_details', function (Blueprint $table) {
            $table->unsignedInteger('order_id')->primary();
            $table->string('premise_type', 20)->default('school_premise'); // school_premise | outside_school
            $table->unsignedInteger('safe_zone_id')->nullable();
            $table->string('street_name', 150)->nullable();
            $table->string('building_name', 100)->nullable();
            $table->string('floor_number', 30)->nullable();
            $table->string('room_number', 30)->nullable();
            $table->integer('off_campus_ack')->default(0); // buyer accepts no GCIFY safety guarantee
            $table->timestamp('scheduled_at')->nullable();
            $table->string('notes', 500)->nullable(); // "Additional Description"

            $table->foreign('order_id', 'fk_md_order')
                ->references('order_id')->on('orders')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('safe_zone_id', 'fk_md_zone')
                ->references('safe_zone_id')->on('campus_safe_zones')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meetup_details');
    }
};
