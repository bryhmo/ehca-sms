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
        Schema::table('staff_profiles', function (Blueprint $table) {
            // Personal Information
            $table->string('first_name', 100)->after('staff_id_number');
            $table->string('middle_name', 100)->nullable()->after('first_name');
            $table->string('last_name', 100)->after('middle_name');
            $table->enum('gender', ['Male', 'Female'])->after('last_name');
            $table->date('date_of_birth')->nullable()->after('gender');
            $table->text('address')->nullable()->after('phone_number');
            $table->string('state_of_origin', 100)->nullable()->after('address');
            $table->string('nationality', 100)->default('Nigerian')->after('state_of_origin');
            $table->string('passport_photo')->nullable()->after('nationality');
            
            // Employment Information
            $table->string('designation', 150)->after('department');
            $table->enum('employment_status', ['Active', 'On Leave', 'Suspended', 'Retired', 'Resigned'])
                ->default('Active')
                ->after('employment_date');
            $table->enum('staff_type', ['Teaching', 'Non-Teaching', 'Administrative'])
                ->default('Teaching')
                ->after('employment_status');
            
            // Change department to foreign key
            $table->foreignUuid('department_id')->nullable()->after('staff_type')->constrained('departments')->nullOnDelete();
            
            // Remove old department string column
            $table->dropColumn('department');
            
            // Rename qualification to qualifications for clarity
            $table->renameColumn('qualification', 'highest_qualification');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_profiles', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn([
                'first_name',
                'middle_name',
                'last_name',
                'gender',
                'date_of_birth',
                'address',
                'state_of_origin',
                'nationality',
                'passport_photo',
                'designation',
                'employment_status',
                'staff_type',
                'department_id',
            ]);
            
            $table->string('department', 100)->after('employment_date');
            $table->renameColumn('highest_qualification', 'qualification');
        });
    }
};
