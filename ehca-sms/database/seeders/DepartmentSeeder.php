<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Administration',
                'code' => 'ADMIN',
                'description' => 'Administrative and general management',
                'is_active' => true,
            ],
            [
                'name' => 'Academics',
                'code' => 'ACAD',
                'description' => 'Academic and teaching staff',
                'is_active' => true,
            ],
            [
                'name' => 'Finance',
                'code' => 'FIN',
                'description' => 'Finance and accounting department',
                'is_active' => true,
            ],
            [
                'name' => 'ICT',
                'code' => 'ICT',
                'description' => 'Information and Communication Technology',
                'is_active' => true,
            ],
            [
                'name' => 'Library',
                'code' => 'LIB',
                'description' => 'Library services',
                'is_active' => true,
            ],
            [
                'name' => 'Transport',
                'code' => 'TRANS',
                'description' => 'Transportation services',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate(
                ['code' => $department['code']],
                $department
            );
        }

        $this->command->info('Departments seeded successfully.');
    }
}
