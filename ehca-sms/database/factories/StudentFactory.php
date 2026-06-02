<?php

namespace Database\Factories;

use App\Enums\BloodGroup;
use App\Enums\Gender;
use App\Enums\Genotype;
use App\Enums\StudentStatus;
use App\Models\Student;
use App\Models\StudentGuardian;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'admission_number'  => 'EHCA/' . date('Y') . '/' . str_pad(fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'student_id_number' => 'STU-' . date('Y') . '-' . str_pad(fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'full_name'        => fake()->name(),
            'gender'           => fake()->randomElement(Gender::cases())->value,
            'date_of_birth'    => fake()->dateTimeBetween('-18 years', '-10 years')->format('Y-m-d'),
            'nationality'      => 'Nigerian',
            'state_of_origin'  => fake()->randomElement(['Abuja', 'Lagos', 'Kano', 'Rivers', 'Oyo', 'Kaduna']),
            'lga'              => fake()->city(),
            'religion'         => fake()->randomElement(['Christianity', 'Islam']),
            'home_address'     => fake()->address(),
            'blood_group'      => fake()->randomElement(BloodGroup::cases())->value,
            'genotype'         => fake()->randomElement(Genotype::cases())->value,
            'status'           => StudentStatus::Active->value,
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Student $student) {
            // Automatically create a guardian for each student
            StudentGuardian::factory()->create([
                'student_id' => $student->id,
            ]);
        });
    }

    /**
     * Indicate that the student is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StudentStatus::Active->value,
        ]);
    }

    /**
     * Indicate that the student has graduated.
     */
    public function graduated(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StudentStatus::Graduated->value,
        ]);
    }
}
