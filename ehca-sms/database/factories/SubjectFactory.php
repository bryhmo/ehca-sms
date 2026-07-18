<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subjects = [
            ['name' => 'Mathematics', 'code' => 'MATH'],
            ['name' => 'English Language', 'code' => 'ENG'],
            ['name' => 'Physics', 'code' => 'PHY'],
            ['name' => 'Chemistry', 'code' => 'CHEM'],
            ['name' => 'Biology', 'code' => 'BIO'],
            ['name' => 'Computer Science', 'code' => 'CS'],
            ['name' => 'Economics', 'code' => 'ECON'],
            ['name' => 'Geography', 'code' => 'GEO'],
            ['name' => 'History', 'code' => 'HIST'],
            ['name' => 'Civic Education', 'code' => 'CIV'],
            ['name' => 'Agricultural Science', 'code' => 'AGRIC'],
            ['name' => 'French', 'code' => 'FRE'],
            ['name' => 'Literature in English', 'code' => 'LIT'],
            ['name' => 'Government', 'code' => 'GOVT'],
            ['name' => 'Christian Religious Studies', 'code' => 'CRS'],
            ['name' => 'Islamic Religious Studies', 'code' => 'IRS'],
            ['name' => 'Physical Health Education', 'code' => 'PHE'],
            ['name' => 'Fine Arts', 'code' => 'ART'],
            ['name' => 'Music', 'code' => 'MUS'],
            ['name' => 'Home Economics', 'code' => 'HE'],
        ];

        $subject = fake()->unique()->randomElement($subjects);

        return [
            'name' => $subject['name'],
            'code' => $subject['code'],
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the subject is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
