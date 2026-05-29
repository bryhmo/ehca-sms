<?php

namespace Database\Factories;

use App\Models\StudentScore;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentScore>
 */
class StudentScoreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $assignment    = fake()->numberBetween(0, 10);
        $classTest     = fake()->numberBetween(0, 10);
        $project       = fake()->numberBetween(0, 10);
        $midTermTest   = fake()->numberBetween(0, 10);
        $examination   = fake()->numberBetween(0, 60);

        return [
            'assignment'    => $assignment,
            'class_test'    => $classTest,
            'project'       => $project,
            'mid_term_test' => $midTermTest,
            'examination'   => $examination,
            'total_score'   => $assignment + $classTest + $project + $midTermTest + $examination,
            'is_approved'   => false,
            'submitted_at'  => now(),
        ];
    }

    /**
     * Indicate that the score has been approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_approved' => true,
            'approved_at' => now(),
        ]);
    }
}
