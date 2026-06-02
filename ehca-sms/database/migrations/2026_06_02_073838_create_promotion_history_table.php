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
        Schema::create('promotion_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignUuid('from_class_arm_id')->constrained('class_arms')->cascadeOnDelete();
            $table->foreignUuid('to_class_arm_id')->constrained('class_arms')->cascadeOnDelete();
            $table->foreignUuid('academic_session_id')->constrained('academic_sessions')->cascadeOnDelete();
            $table->enum('promotion_status', ['Promoted', 'Repeated', 'Graduated'])->default('Promoted');
            $table->foreignUuid('promoted_by')->constrained('users')->cascadeOnDelete();
            $table->date('promotion_date');
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'academic_session_id']);
            $table->index('promotion_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion_history');
    }
};
