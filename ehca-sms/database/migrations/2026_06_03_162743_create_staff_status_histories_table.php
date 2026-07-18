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
            $table->foreignUuid('staff_profile_id')->constrained('staff_profiles')->onDelete('cascade');
            $table->string('old_status');
            $table->string('new_status');
            $table->text('reason')->nullable();
            $table->foreignUuid('changed_by')->constrained('users')->onDelete('cascade');
            $table->date('effective_date');
            $table->timestamps();

            $table->index(['staff_profile_id', 'created_at']);
            $table->index('effective_date');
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
