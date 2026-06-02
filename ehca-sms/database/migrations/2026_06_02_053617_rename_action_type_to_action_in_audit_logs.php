<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if action_type column exists and action doesn't
        if (Schema::hasColumn('audit_logs', 'action_type') && !Schema::hasColumn('audit_logs', 'action')) {
            DB::statement('ALTER TABLE audit_logs CHANGE COLUMN action_type action VARCHAR(100)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rename back if needed
        if (Schema::hasColumn('audit_logs', 'action') && !Schema::hasColumn('audit_logs', 'action_type')) {
            DB::statement('ALTER TABLE audit_logs CHANGE COLUMN action action_type VARCHAR(100)');
        }
    }
};
