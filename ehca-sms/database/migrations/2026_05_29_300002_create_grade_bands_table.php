<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('grade_bands', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedTinyInteger('min_score');
            $table->unsignedTinyInteger('max_score');
            $table->string('grade', 2);
            $table->string('label', 30);
            $table->string('remark', 50);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Add CHECK constraints after table creation (MySQL only).
        // Application-level validation in UpdateGradingSystemRequest is the primary guard.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE grade_bands ADD CONSTRAINT chk_grade_bands_order CHECK (min_score <= max_score)');
            DB::statement('ALTER TABLE grade_bands ADD CONSTRAINT chk_grade_bands_range CHECK (min_score >= 0 AND max_score <= 100)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_bands');
    }
};
