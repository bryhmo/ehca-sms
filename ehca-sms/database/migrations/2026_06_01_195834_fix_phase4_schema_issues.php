<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Phase 4 Schema Corrections:
     * 1. Make student_guardians fields nullable (except guardian_name and guardian_phone which are required)
     * 2. Make students.student_id_number nullable (auto-generated, optional)
     * 3. Make more students fields nullable to match business logic
     * 
     * Note: audit_logs.action_type rename handled in separate migration
     */
    public function up(): void
    {
        // Fix student_guardians table
        Schema::table('student_guardians', function (Blueprint $table) {
            // Make father and mother names nullable - not all students have both parents
            $table->string('father_name', 255)->nullable()->change();
            $table->string('mother_name', 255)->nullable()->change();
            
            // Make guardian fields required (these are the primary contact)
            $table->string('guardian_name', 255)->nullable(false)->change();
            $table->string('guardian_phone', 20)->nullable(false)->change();
            
            // Make parent contact optional
            $table->string('parent_phone', 20)->nullable()->change();
            $table->string('parent_email', 255)->nullable()->change();
        });

        // Fix students table
        Schema::table('students', function (Blueprint $table) {
            // Drop the unique constraint first, then recreate with nullable
            $table->dropUnique('students_student_id_number_unique');
            $table->string('student_id_number', 20)->nullable()->change();
            $table->unique('student_id_number', 'students_student_id_number_unique');
            
            // Make more fields nullable to match real-world scenarios
            $table->string('nationality', 100)->nullable()->change();
            $table->string('state_of_origin', 100)->nullable()->change();
            $table->string('lga', 100)->nullable()->change();
            $table->string('religion', 100)->nullable()->change();
            $table->text('home_address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse student_guardians changes
        Schema::table('student_guardians', function (Blueprint $table) {
            $table->string('father_name', 255)->nullable(false)->change();
            $table->string('mother_name', 255)->nullable(false)->change();
            $table->string('guardian_name', 255)->nullable()->change();
            $table->string('guardian_phone', 20)->nullable()->change();
            $table->string('parent_phone', 20)->nullable(false)->change();
            $table->string('parent_email', 255)->nullable(false)->change();
        });

        // Reverse students changes
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique('students_student_id_number_unique');
            $table->string('student_id_number', 20)->nullable(false)->change();
            $table->unique('student_id_number', 'students_student_id_number_unique');
            $table->string('nationality', 100)->nullable(false)->change();
            $table->string('state_of_origin', 100)->nullable(false)->change();
            $table->string('lga', 100)->nullable(false)->change();
            $table->string('religion', 100)->nullable(false)->change();
            $table->text('home_address')->nullable(false)->change();
        });
    }
};
