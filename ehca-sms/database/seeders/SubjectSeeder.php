<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            ['name' => 'English Language',              'code' => 'ENG'],
            ['name' => 'Mathematics',                   'code' => 'MTH'],
            ['name' => 'Basic Science',                 'code' => 'BSC'],
            ['name' => 'Basic Technology',              'code' => 'BTH'],
            ['name' => 'Social Studies',                'code' => 'SST'],
            ['name' => 'Civic Education',               'code' => 'CIV'],
            ['name' => 'Computer Studies',              'code' => 'CMP'],
            ['name' => 'Agricultural Science',          'code' => 'AGR'],
            ['name' => 'Business Studies',              'code' => 'BST'],
            ['name' => 'Christian Religious Studies',   'code' => 'CRS'],
            ['name' => 'French',                        'code' => 'FRN'],
            ['name' => 'Cultural and Creative Arts',    'code' => 'CCA'],
            ['name' => 'Physical and Health Education', 'code' => 'PHE'],
            ['name' => 'Home Economics',                'code' => 'HEC'],
        ];

        foreach ($subjects as $subject) {
            Subject::firstOrCreate(
                ['code' => $subject['code']],
                [
                    'name'      => $subject['name'],
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Subjects seeded successfully (14 default subjects).');
    }
}
