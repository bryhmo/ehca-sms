<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_status_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained('students')->onDelete('cascade');
            $table->string('old_status', 50);
            $table->string('new_status', 50);
            $table->text('reason')->nullable();
            $table->foreignUuid('changed_by')->constrained('users')->onDelete('restrict');
            $table->date('effective_date');
            $table->timestamps();

            $table->index('student_id');
            $table->index(['student_id', 'effective_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_status_history');
    }
};
