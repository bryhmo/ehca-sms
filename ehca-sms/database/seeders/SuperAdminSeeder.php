<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update the super administrator user
        $admin = User::firstOrCreate(
            ['email' => 'admin@ehca.edu.ng'],
            [
                'name'               => 'System Administrator',
                'password'           => Hash::make('Admin@1234'),
                'role'               => UserRole::SuperAdministrator,
                'is_active'          => true,
                'failed_login_count' => 0,
                'locked_at'          => null,
            ]
        );

        // Assign Spatie role
        if (! $admin->hasRole('super_administrator')) {
            $admin->assignRole('super_administrator');
        }

        // Get Administration department
        $adminDept = \App\Models\Department::where('code', 'ADMIN')->first();

        // Create staff profile for the super admin
        StaffProfile::firstOrCreate(
            ['user_id' => $admin->id],
            [
                'staff_id_number'       => 'EHCA-STF-0001',
                'first_name'            => 'System',
                'middle_name'           => null,
                'last_name'             => 'Administrator',
                'gender'                => \App\Enums\Gender::Male,
                'date_of_birth'         => null,
                'phone_number'          => '+2348000000000',
                'address'               => null,
                'state_of_origin'       => null,
                'nationality'           => 'Nigerian',
                'passport_photo'        => null,
                'employment_date'       => today(),
                'designation'           => 'System Administrator',
                'department_id'         => $adminDept?->id,
                'employment_status'     => \App\Enums\EmploymentStatus::Active,
                'staff_type'            => \App\Enums\StaffType::Administrative,
                'highest_qualification' => 'System Administrator',
            ]
        );

        $this->command->info('Super Administrator seeded successfully.');
    }
}
