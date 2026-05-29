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
        Schema::create('library_books', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 200);
            $table->string('author', 100);
            $table->string('isbn', 20)->unique()->nullable();
            $table->string('category', 50);
            $table->tinyInteger('total_quantity')->unsigned()->default(0);
            $table->tinyInteger('available_quantity')->unsigned()->default(0);
            $table->timestamps();
        });

        // Add CHECK constraints after table creation (MySQL only).
        // Application-level validation in StoreBorrowingRequest is the primary guard.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE library_books ADD CONSTRAINT chk_available_quantity_non_negative CHECK (available_quantity >= 0)');
            DB::statement('ALTER TABLE library_books ADD CONSTRAINT chk_available_lte_total CHECK (available_quantity <= total_quantity)');
            DB::statement('ALTER TABLE library_books ADD CONSTRAINT chk_total_quantity_non_negative CHECK (total_quantity >= 0)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('library_books');
    }
};
