<?php

namespace Database\Factories;

use App\Models\AssessmentConfiguration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AssessmentConfiguration>
 */
class AssessmentConfigurationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subject = \App\Models\Subject::factory()->create();
        $session = \App\Models\AcademicSession::factory()->create();
        $term = \App\Models\Term::factory()->create(['academic_session_id' => $session->id]);
        $user = \App\Models\User::factory()->create();

        return [
            'subject_id' => $subject->id,
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'assignment_weight' => 10,
            'class_test_weight' => 10,
            'project_weight' => 10,
            'mid_term_weight' => 10,
            'examination_weight' => 60,
            'configured_by' => $user->id,
        ];
    }

    /**
     * Configure with custom weights that sum to 100.
     */
    public function withWeights(int $assignment, int $classTest, int $project, int $midTerm, int $examination): static
    {
        return $this->state(fn (array $attributes) => [
            'assignment_weight' => $assignment,
            'class_test_weight' => $classTest,
            'project_weight' => $project,
            'mid_term_weight' => $midTerm,
            'examination_weight' => $examination,
        ]);
    }
}
