<?php

namespace Database\Factories;

use App\Models\Examination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Examination>
 */
class ExaminationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $session = \App\Models\AcademicSession::factory()->create();
        $term = \App\Models\Term::factory()->create(['academic_session_id' => $session->id]);
        $user = \App\Models\User::factory()->create();

        $baseNames = ['Mid-Term Examination', 'End of Term Examination', 'Mock Examination', 'First Term Examination', 'Second Term Examination', 'Third Term Examination'];
        $baseName = fake()->randomElement($baseNames);
        
        return [
            'name' => $baseName . ' ' . fake()->unique()->numberBetween(1000, 9999),
            'description' => fake()->sentence(),
            'academic_session_id' => $session->id,
            'term_id' => $term->id,
            'start_date' => fake()->dateTimeBetween('now', '+1 month'),
            'end_date' => fake()->dateTimeBetween('+1 month', '+2 months'),
            'is_published' => fake()->boolean(30),
            'created_by' => $user->id,
        ];
    }

    /**
     * Indicate that the examination is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
        ]);
    }

    /**
     * Indicate that the examination is unpublished.
     */
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
