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
        Schema::create('book_borrowings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('library_card_id')
                ->constrained('library_cards')
                ->cascadeOnDelete();
            $table->foreignUuid('book_id')
                ->constrained('library_books')
                ->cascadeOnDelete();
            $table->date('borrow_date');
            $table->date('expected_return_date');
            $table->date('actual_return_date')->nullable();
            $table->boolean('is_returned')->default(false);
            $table->decimal('fine_amount', 8, 2)->default(0.00);
            $table->foreignUuid('recorded_by')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->index(['is_returned', 'expected_return_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_borrowings');
    }
};
