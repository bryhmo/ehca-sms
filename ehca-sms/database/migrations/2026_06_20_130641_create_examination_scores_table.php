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
        Schema::create('examination_scores', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('student_id');
            $table->uuid('subject_id');
            $table->uuid('examination_id');
            $table->uuid('class_arm_id');
            
            // Assessment component scores
            $table->decimal('assignment_score', 5, 2)->default(0);
            $table->decimal('class_test_score', 5, 2)->default(0);
            $table->decimal('project_score', 5, 2)->default(0);
            $table->decimal('midterm_score', 5, 2)->default(0);
            $table->decimal('examination_score', 5, 2)->default(0);
            
            // Computed fields
            $table->decimal('total_score', 5, 2)->default(0);
            $table->string('grade', 2)->nullable();
            $table->string('remark', 50)->nullable();
            
            // Workflow status
            $table->string('status', 20)->default('draft'); // draft, submitted, approved
            $table->uuid('entered_by')->nullable();
            $table->uuid('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            
            // Additional metadata
            $table->text('teacher_comment')->nullable();
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('examination_id')->references('id')->on('examinations')->onDelete('cascade');
            $table->foreign('class_arm_id')->references('id')->on('class_arms')->onDelete('cascade');
            $table->foreign('entered_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            
            // Unique constraint - one score per student per subject per examination
            $table->unique(['student_id', 'subject_id', 'examination_id'], 'student_subject_exam_unique');
            
            // Indexes
            $table->index(['examination_id', 'class_arm_id']);
            $table->index(['examination_id', 'subject_id']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('examination_scores');
    }
};
