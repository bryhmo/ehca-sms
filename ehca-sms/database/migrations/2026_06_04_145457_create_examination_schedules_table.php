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
        Schema::create('examination_schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('examination_id');
            $table->uuid('subject_id');
            $table->uuid('class_arm_id');
            $table->dateTime('scheduled_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->integer('duration_minutes');
            $table->string('venue', 200)->nullable();
            $table->text('instructions')->nullable();
            $table->timestamps();

            $table->foreign('examination_id')->references('id')->on('examinations')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('class_arm_id')->references('id')->on('class_arms')->onDelete('cascade');

            $table->unique(['examination_id', 'subject_id', 'class_arm_id'], 'exam_schedule_unique');
            $table->index(['examination_id', 'class_arm_id']);
            $table->index('scheduled_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('examination_schedules');
    }
};
