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
        Schema::table('employment_histories', function (Blueprint $table) {
            $table->string('employment_type', 50)->after('position')->default('Full Time');
            $table->string('employment_grade', 50)->nullable()->after('employment_type');
            $table->string('salary_grade', 50)->nullable()->after('employment_grade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employment_histories', function (Blueprint $table) {
            $table->dropColumn(['employment_type', 'employment_grade', 'salary_grade']);
        });
    }
};
