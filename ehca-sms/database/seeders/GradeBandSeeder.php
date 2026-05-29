<?php

namespace Database\Seeders;

use App\Models\GradeBand;
use Illuminate\Database\Seeder;

class GradeBandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gradeBands = [
            [
                'grade'     => 'A',
                'min_score' => 70,
                'max_score' => 100,
                'label'     => 'Excellent',
                'remark'    => 'Outstanding performance',
            ],
            [
                'grade'     => 'B',
                'min_score' => 60,
                'max_score' => 69,
                'label'     => 'Very Good',
                'remark'    => 'Above average performance',
            ],
            [
                'grade'     => 'C',
                'min_score' => 50,
                'max_score' => 59,
                'label'     => 'Good',
                'remark'    => 'Average performance',
            ],
            [
                'grade'     => 'D',
                'min_score' => 45,
                'max_score' => 49,
                'label'     => 'Fair',
                'remark'    => 'Below average performance',
            ],
            [
                'grade'     => 'E',
                'min_score' => 40,
                'max_score' => 44,
                'label'     => 'Pass',
                'remark'    => 'Minimum pass mark',
            ],
            [
                'grade'     => 'F',
                'min_score' => 0,
                'max_score' => 39,
                'label'     => 'Fail',
                'remark'    => 'Below pass mark',
            ],
        ];

        foreach ($gradeBands as $band) {
            GradeBand::firstOrCreate(
                ['grade' => $band['grade']],
                [
                    'min_score' => $band['min_score'],
                    'max_score' => $band['max_score'],
                    'label'     => $band['label'],
                    'remark'    => $band['remark'],
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Grade bands seeded successfully (A–F).');
    }
}
