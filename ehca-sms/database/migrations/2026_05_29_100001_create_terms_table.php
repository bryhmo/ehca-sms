<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('terms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('academic_session_id')
                ->constrained('academic_sessions')
                ->cascadeOnDelete();
            $table->enum('name', ['First Term', 'Second Term', 'Third Term']);
            $table->date('opening_date');
            $table->date('closing_date');
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->unique(['academic_session_id', 'name']);
        });

        // Enforce closing_date >= opening_date at the database level (MySQL only).
        // Application-level validation in StoreTermRequest is the primary guard.
        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                'ALTER TABLE `terms` ADD CONSTRAINT `chk_terms_closing_gte_opening`'
                . ' CHECK (`closing_date` >= `opening_date`)'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terms');
    }
};
