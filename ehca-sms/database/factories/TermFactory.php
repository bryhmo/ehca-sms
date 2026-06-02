<?php

namespace Database\Factories;

use App\Enums\TermName;
use App\Models\AcademicSession;
use App\Models\Term;
use Illuminate\Database\Eloquent\Factories\Factory;

class TermFactory extends Factory
{
    protected $model = Term::class;

    public function definition(): array
    {
        $openingDate = fake()->dateTimeBetween('now', '+1 month');
        $closingDate = fake()->dateTimeBetween($openingDate, '+4 months');

        return [
            'academic_session_id' => AcademicSession::factory(),
            'name' => fake()->randomElement(TermName::cases()),
            'opening_date' => $openingDate,
            'closing_date' => $closingDate,
            'is_active' => false,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }
}
