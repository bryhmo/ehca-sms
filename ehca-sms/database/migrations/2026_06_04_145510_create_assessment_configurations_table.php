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
        Schema::create('assessment_configurations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('subject_id');
            $table->uuid('academic_session_id');
            $table->uuid('term_id');
            $table->tinyInteger('assignment_weight')->default(10);
            $table->tinyInteger('class_test_weight')->default(10);
            $table->tinyInteger('project_weight')->default(10);
            $table->tinyInteger('mid_term_weight')->default(10);
            $table->tinyInteger('examination_weight')->default(60);
            $table->uuid('configured_by');
            $table->timestamps();

            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('academic_session_id')->references('id')->on('academic_sessions')->onDelete('cascade');
            $table->foreign('term_id')->references('id')->on('terms')->onDelete('cascade');
            $table->foreign('configured_by')->references('id')->on('users')->onDelete('cascade');

            $table->unique(['subject_id', 'academic_session_id', 'term_id'], 'assessment_config_unique');
            $table->index(['academic_session_id', 'term_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_configurations');
    }
};
