<?php

namespace Database\Factories;

use App\Enums\QualificationType;
use App\Models\StaffProfile;
use App\Models\StaffQualification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StaffQualification>
 */
class StaffQualificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'staff_profile_id' => StaffProfile::factory(),
            'qualification_type' => fake()->randomElement(QualificationType::cases())->value,
            'qualification_name' => fake()->randomElement([
                'Bachelor of Science in Computer Science',
                'Master of Education',
                'Doctor of Philosophy in Mathematics',
                'Bachelor of Arts in English',
                'Higher National Diploma in Business Administration',
                'Master of Science in Physics',
                'Bachelor of Education',
                'Master of Business Administration',
                'Professional Teaching Certificate',
            ]),
            'institution' => fake()->randomElement([
                'University of Lagos',
                'University of Ibadan',
                'Ahmadu Bello University',
                'University of Nigeria',
                'Obafemi Awolowo University',
                'Covenant University',
                'Babcock University',
                'American University of Nigeria',
            ]),
            'course_of_study' => fake()->optional()->randomElement([
                'Computer Science',
                'Mathematics',
                'Physics',
                'Chemistry',
                'Biology',
                'English Language',
                'Education Administration',
                'Business Administration',
            ]),
            'year_obtained' => fake()->numberBetween(2000, 2025),
            'grade' => fake()->optional()->randomElement([
                'First Class',
                'Second Class Upper',
                'Second Class Lower',
                'Third Class',
                'Pass',
                'Distinction',
                'Credit',
            ]),
            'certificate_number' => fake()->optional()->bothify('CERT-####-???-###'),
            'certificate_file' => null, // Set explicitly in tests when needed
            'remarks' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the qualification has a certificate file.
     */
    public function withCertificate(): static
    {
        return $this->state(fn (array $attributes) => [
            'certificate_file' => 'staff/certificates/' . fake()->uuid() . '.pdf',
        ]);
    }

    /**
     * Create qualification of specific type.
     */
    public function ofType(QualificationType $type): static
    {
        return $this->state(fn (array $attributes) => [
            'qualification_type' => $type->value,
        ]);
    }
}
