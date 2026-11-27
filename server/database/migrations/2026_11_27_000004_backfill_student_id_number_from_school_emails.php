<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'student_id_number')) {
            return;
        }

        $taken = DB::table('users')
            ->whereNotNull('student_id_number')
            ->where('student_id_number', '!=', '')
            ->pluck('student_id_number')
            ->flip()
            ->all();

        $candidates = DB::table('users')
            ->select('user_id', 'email')
            ->where(function ($q) {
                $q->whereNull('student_id_number')->orWhere('student_id_number', '');
            })
            ->where('email', 'like', '%@gordoncollege.edu.ph')
            ->orderBy('user_id')
            ->get();

        foreach ($candidates as $row) {
            $studentId = User::extractStudentIdFromEmail((string) $row->email);
            if ($studentId === null || isset($taken[$studentId])) {
                continue;
            }

            DB::table('users')
                ->where('user_id', $row->user_id)
                ->update(['student_id_number' => $studentId]);

            $taken[$studentId] = true;
        }
    }

    public function down(): void
    {
        // Non-destructive data backfill; nothing to roll back.
    }
};
