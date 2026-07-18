<?php

namespace Database\Factories;

use App\Models\ClassArm;
use App\Models\Examination;
use App\Models\ExaminationScore;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExaminationScore>
 */
class ExaminationScoreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'subject_id' => Subject::factory(),
            'examination_id' => Examination::factory(),
            'class_arm_id' => ClassArm::factory(),
            'assignment_score' => fake()->randomFloat(2, 0, 10),
            'class_test_score' => fake()->randomFloat(2, 0, 10),
            'project_score' => fake()->randomFloat(2, 0, 10),
            'midterm_score' => fake()->randomFloat(2, 0, 10),
            'examination_score' => fake()->randomFloat(2, 0, 60),
            'total_score' => 0, // Will be calculated
            'grade' => null, // Will be calculated
            'remark' => null, // Will be calculated
            'status' => 'draft',
            'entered_by' => User::factory(),
            'teacher_comment' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the score is submitted.
     */
    public function submitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'submitted',
        ]);
    }

    /**
     * Indicate that the score is approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
            'approved_by' => User::factory(),
            'approved_at' => now(),
        ]);
    }

    /**
     * Set specific score values.
     */
    public function withScores(
        float $assignment = 8.0,
        float $classTest = 7.5,
        float $project = 9.0,
        float $midterm = 8.5,
        float $examination = 55.0
    ): static {
        return $this->state(fn (array $attributes) => [
            'assignment_score' => $assignment,
            'class_test_score' => $classTest,
            'project_score' => $project,
            'midterm_score' => $midterm,
            'examination_score' => $examination,
        ]);
    }
}
