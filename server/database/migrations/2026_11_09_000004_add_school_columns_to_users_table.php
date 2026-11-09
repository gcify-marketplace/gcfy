<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Adds the rest of the core-draft users columns. This runs after campuses and departments
// exist, so the foreign keys have parent tables to point to (parent-first order).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 60)->nullable()->unique();
            $table->string('student_id_number', 50)->nullable()->unique();
            $table->string('phone', 30)->nullable();          // contact for meet-ups
            $table->string('user_type', 20)->default('student'); // student | vendor | faculty
            $table->integer('year_level')->nullable();
            $table->string('bio', 500)->nullable();
            $table->string('profile_photo_path', 255)->nullable();
            $table->unsignedInteger('campus_id')->nullable();
            $table->unsignedInteger('department_id')->nullable();
            $table->integer('is_admin')->default(0);            // 1 = platform admin
            $table->string('status', 20)->default('pending');   // pending | active | suspended

            $table->foreign('campus_id', 'fk_users_campus')
                ->references('campus_id')->on('campuses')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('department_id', 'fk_users_department')
                ->references('department_id')->on('departments')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('fk_users_campus');
            $table->dropForeign('fk_users_department');
            $table->dropColumn([
                'username', 'student_id_number', 'phone', 'user_type', 'year_level', 'bio',
                'profile_photo_path', 'campus_id', 'department_id', 'is_admin', 'status',
            ]);
        });
    }
};
