<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            DepartmentSeeder::class,  // Add departments first
            SuperAdminSeeder::class,
            ClassArmSeeder::class,
            SubjectSeeder::class,
            GradeBandSeeder::class,
            SystemSettingsSeeder::class,
        ]);
    }
}
