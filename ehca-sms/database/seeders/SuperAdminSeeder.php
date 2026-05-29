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

        // Create staff profile for the super admin
        StaffProfile::firstOrCreate(
            ['user_id' => $admin->id],
            [
                'staff_id_number'  => 'EHCA-STF-0001',
                'qualification'    => 'System Administrator',
                'employment_date'  => today(),
                'department'       => 'Administration',
                'phone_number'     => '+2348000000000',
            ]
        );

        $this->command->info('Super Administrator seeded successfully.');
    }
}
