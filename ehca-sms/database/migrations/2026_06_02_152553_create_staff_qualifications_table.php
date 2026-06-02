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
        Schema::create('staff_qualifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('staff_profile_id')->constrained('staff_profiles')->cascadeOnDelete();
            $table->string('qualification_name', 200);
            $table->string('institution', 200);
            $table->year('year_obtained');
            $table->string('grade', 50)->nullable();
            $table->string('certificate_file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_qualifications');
    }
};
