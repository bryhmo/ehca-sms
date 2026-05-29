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
        Schema::create('class_arm_subjects', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('class_arm_id')
                ->constrained('class_arms')
                ->cascadeOnDelete();
            $table->foreignUuid('subject_id')
                ->constrained('subjects')
                ->cascadeOnDelete();
            $table->foreignUuid('academic_session_id')
                ->constrained('academic_sessions')
                ->cascadeOnDelete();
            $table->foreignUuid('term_id')
                ->constrained('terms')
                ->cascadeOnDelete();
            $table->foreignUuid('teacher_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();

            $table->unique(
                ['class_arm_id', 'subject_id', 'academic_session_id', 'term_id'],
                'cas_unique_assignment'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_arm_subjects');
    }
};
