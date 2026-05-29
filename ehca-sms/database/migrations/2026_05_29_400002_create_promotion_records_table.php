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
        Schema::create('promotion_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')
                ->constrained('students')
                ->cascadeOnDelete();
            $table->foreignUuid('academic_session_id')
                ->constrained('academic_sessions')
                ->cascadeOnDelete();
            $table->foreignUuid('from_class_arm_id')
                ->constrained('class_arms')
                ->cascadeOnDelete();
            $table->foreignUuid('to_class_arm_id')
                ->nullable()
                ->constrained('class_arms')
                ->nullOnDelete();
            $table->enum('outcome', ['Promoted', 'Repeated', 'Graduated']);
            $table->enum('recommended_outcome', ['Promoted', 'Repeated', 'Graduated']);
            $table->text('override_reason')->nullable();
            $table->foreignUuid('approved_by')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->boolean('fee_balance_acknowledged')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion_records');
    }
};
