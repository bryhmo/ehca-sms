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
        Schema::create('student_transfer_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignUuid('old_class_arm_id')->nullable()->constrained('class_arms')->nullOnDelete();
            $table->foreignUuid('new_class_arm_id')->constrained('class_arms')->cascadeOnDelete();
            $table->foreignUuid('old_session_id')->nullable()->constrained('academic_sessions')->nullOnDelete();
            $table->foreignUuid('new_session_id')->constrained('academic_sessions')->cascadeOnDelete();
            $table->text('transfer_reason')->nullable();
            $table->foreignUuid('transferred_by')->constrained('users')->cascadeOnDelete();
            $table->date('transfer_date');
            $table->timestamps();

            $table->index(['student_id', 'transfer_date']);
            $table->index('new_session_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_transfer_history');
    }
};
