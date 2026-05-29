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
        Schema::create('students', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('admission_number', 20)->unique();
            $table->string('student_id_number', 20)->unique();
            $table->string('full_name', 255);
            $table->enum('gender', ['Male', 'Female']);
            $table->date('date_of_birth');
            $table->string('nationality', 100);
            $table->string('state_of_origin', 100);
            $table->string('lga', 100);
            $table->string('religion', 100);
            $table->text('home_address');
            $table->string('passport_photo', 255)->nullable();
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->nullable();
            $table->enum('genotype', ['AA', 'AS', 'SS', 'AC', 'SC'])->nullable();
            $table->text('allergies')->nullable();
            $table->text('medical_conditions')->nullable();
            $table->string('previous_school', 255)->nullable();
            $table->string('last_class_completed', 100)->nullable();
            $table->string('transfer_certificate', 255)->nullable();
            $table->enum('status', ['Active', 'Graduated', 'Transferred', 'Withdrawn'])->default('Active');
            $table->timestamps();

            // full_name index for search performance
            // Note: admission_number and student_id_number already have unique indexes
            // from ->unique() above — no additional plain index needed
            $table->index('full_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
