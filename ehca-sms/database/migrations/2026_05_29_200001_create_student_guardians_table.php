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
        Schema::create('student_guardians', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')
                ->constrained('students')
                ->cascadeOnDelete();
            $table->string('father_name', 255);
            $table->string('father_occupation', 255)->nullable();
            $table->string('mother_name', 255);
            $table->string('mother_occupation', 255)->nullable();
            $table->string('guardian_name', 255)->nullable();
            $table->string('guardian_phone', 20)->nullable();
            $table->string('parent_phone', 20);
            $table->string('parent_email', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_guardians');
    }
};
