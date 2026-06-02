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
        // Alter the enum to add 'Suspended'
        DB::statement("ALTER TABLE students MODIFY COLUMN status ENUM('Active', 'Suspended', 'Graduated', 'Transferred', 'Withdrawn') NOT NULL DEFAULT 'Active'");
        
        // Also update student_status_history table
        DB::statement("ALTER TABLE student_status_history MODIFY COLUMN old_status ENUM('Active', 'Suspended', 'Graduated', 'Transferred', 'Withdrawn') NOT NULL");
        DB::statement("ALTER TABLE student_status_history MODIFY COLUMN new_status ENUM('Active', 'Suspended', 'Graduated', 'Transferred', 'Withdrawn') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'Suspended' from enum
        DB::statement("ALTER TABLE students MODIFY COLUMN status ENUM('Active', 'Graduated', 'Transferred', 'Withdrawn') NOT NULL DEFAULT 'Active'");
        
        // Also revert student_status_history table
        DB::statement("ALTER TABLE student_status_history MODIFY COLUMN old_status ENUM('Active', 'Graduated', 'Transferred', 'Withdrawn') NOT NULL");
        DB::statement("ALTER TABLE student_status_history MODIFY COLUMN new_status ENUM('Active', 'Graduated', 'Transferred', 'Withdrawn') NOT NULL");
    }
};
