<?php

namespace Database\Factories;

use App\Models\AcademicSession;
use App\Models\ClassArm;
use App\Models\Student;
use App\Models\StudentClassAssignment;
use App\Models\Term;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentClassAssignment>
 */
class StudentClassAssignmentFactory extends Factory
{
    protected $model = StudentClassAssignment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id'          => Student::factory(),
            'class_arm_id'        => ClassArm::factory(),
            'academic_session_id' => AcademicSession::factory(),
            'term_id'             => Term::factory(),
            'is_current'          => false,
        ];
    }

    /**
     * Indicate that this is the current assignment.
     */
    public function current(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_current' => true,
        ]);
    }
}
