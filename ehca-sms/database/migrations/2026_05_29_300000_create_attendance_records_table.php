<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')
                ->constrained('students')
                ->cascadeOnDelete();
            $table->foreignUuid('class_arm_id')
                ->constrained('class_arms')
                ->cascadeOnDelete();
            $table->foreignUuid('academic_session_id')
                ->constrained('academic_sessions')
                ->cascadeOnDelete();
            $table->foreignUuid('term_id')
                ->constrained('terms')
                ->cascadeOnDelete();
            $table->date('date');
            $table->enum('status', ['Present', 'Absent', 'Late', 'Excused']);
            $table->foreignUuid('recorded_by')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'date'], 'ar_unique_student_date');
            $table->index(['class_arm_id', 'date'], 'ar_idx_class_arm_date');
            $table->index(['student_id', 'term_id'], 'ar_idx_student_term');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
