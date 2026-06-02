<?php

namespace Database\Factories;

use App\Models\StudentGuardian;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentGuardian>
 */
class StudentGuardianFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'father_name' => fake()->name('male'),
            'father_occupation' => fake()->jobTitle(),
            'mother_name' => fake()->name('female'),
            'mother_occupation' => fake()->jobTitle(),
            'guardian_name' => fake()->name(),
            'guardian_phone' => '080' . fake()->numerify('########'),
            'parent_phone' => '080' . fake()->numerify('########'),
            'parent_email' => fake()->safeEmail(),
        ];
    }
}
