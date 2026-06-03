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
        Schema::table('staff_qualifications', function (Blueprint $table) {
            $table->string('qualification_type', 100)->after('staff_profile_id');
            $table->string('course_of_study', 200)->nullable()->after('institution');
            $table->string('certificate_number', 100)->nullable()->after('grade');
            $table->text('remarks')->nullable()->after('certificate_file');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_qualifications', function (Blueprint $table) {
            $table->dropColumn(['qualification_type', 'course_of_study', 'certificate_number', 'remarks']);
        });
    }
};
