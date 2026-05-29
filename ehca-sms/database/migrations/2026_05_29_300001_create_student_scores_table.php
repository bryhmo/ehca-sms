<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Note: total_score is stored (not a DB generated column) to maintain
     * MySQL 5.7 compatibility and allow application-level calculation.
     */
    public function up(): void
    {
        Schema::create('student_scores', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')
                ->constrained('students')
                ->cascadeOnDelete();
            $table->foreignUuid('class_arm_subject_id')
                ->constrained('class_arm_subjects')
                ->cascadeOnDelete();
            $table->foreignUuid('academic_session_id')
                ->constrained('academic_sessions')
                ->cascadeOnDelete();
            $table->foreignUuid('term_id')
                ->constrained('terms')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('assignment')->default(0);    // 0–10
            $table->unsignedTinyInteger('class_test')->default(0);    // 0–10
            $table->unsignedTinyInteger('project')->default(0);       // 0–10
            $table->unsignedTinyInteger('mid_term_test')->default(0); // 0–10
            $table->unsignedTinyInteger('examination')->default(0);   // 0–60
            $table->unsignedTinyInteger('total_score')->default(0);   // stored, computed at application level
            $table->string('grade', 2)->nullable();
            $table->unsignedSmallInteger('position')->nullable();
            $table->text('teacher_remarks')->nullable();
            $table->foreignUuid('submitted_by')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->foreignUuid('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['student_id', 'class_arm_subject_id', 'term_id'],
                'ss_unique_student_subject_term'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_scores');
    }
};
