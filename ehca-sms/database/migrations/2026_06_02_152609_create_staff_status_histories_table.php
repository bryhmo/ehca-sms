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
        Schema::create('staff_status_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('staff_profile_id')->constrained('staff_profiles')->cascadeOnDelete();
            $table->enum('old_status', ['Active', 'On Leave', 'Suspended', 'Retired', 'Resigned'])->nullable();
            $table->enum('new_status', ['Active', 'On Leave', 'Suspended', 'Retired', 'Resigned']);
            $table->text('reason')->nullable();
            $table->date('effective_date');
            $table->foreignUuid('changed_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_status_histories');
    }
};
