<?php

namespace Database\Factories;

use App\Models\AcademicSession;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicSessionFactory extends Factory
{
    protected $model = AcademicSession::class;

    public function definition(): array
    {
        // Use unique() to avoid duplicate labels
        $year = fake()->unique()->numberBetween(2020, 2030);
        
        return [
            'label' => "{$year}/" . ($year + 1),
            'is_active' => false,
            'created_by' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }
}
