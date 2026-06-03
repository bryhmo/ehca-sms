<?php

namespace Database\Factories;

use App\Enums\EmploymentType;
use App\Models\Department;
use App\Models\EmploymentHistory;
use App\Models\StaffProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EmploymentHistory>
 */
class EmploymentHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-5 years', 'now');

        return [
            'staff_profile_id' => StaffProfile::factory(),
            'position' => fake()->randomElement([
                'Principal',
                'Vice Principal Academics',
                'Vice Principal Administration',
                'Head of Department',
                'Senior Teacher',
                'Teacher II',
                'Teacher III',
                'Librarian',
                'Laboratory Technician',
                'Administrative Officer',
                'Bursar',
                'Accountant',
            ]),
            'employment_type' => fake()->randomElement(EmploymentType::cases())->value,
            'employment_grade' => fake()->optional()->randomElement([
                'Grade 1',
                'Grade 2',
                'Grade 3',
                'Grade 4',
                'Grade 5',
                'Senior Staff',
                'Junior Staff',
            ]),
            'salary_grade' => fake()->optional()->randomElement([
                'Level 07',
                'Level 08',
                'Level 09',
                'Level 10',
                'Level 12',
                'Level 14',
                'Level 15',
                'Level 16',
            ]),
            'department_id' => Department::factory(),
            'start_date' => $startDate,
            'end_date' => null, // Active by default
            'remarks' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the employment has ended.
     */
    public function ended(): static
    {
        return $this->state(function (array $attributes) {
            $startDate = $attributes['start_date'];
            $endDate = fake()->dateTimeBetween($startDate, 'now');

            return [
                'end_date' => $endDate,
                'remarks' => fake()->optional()->randomElement([
                    'Resigned',
                    'Retired',
                    'Promoted to new position',
                    'Transferred to another department',
                    'Contract ended',
                ]),
            ];
        });
    }

    /**
     * Indicate that this is an active employment record.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'end_date' => null,
        ]);
    }

    /**
     * Create employment of specific type.
     */
    public function ofType(EmploymentType $type): static
    {
        return $this->state(fn (array $attributes) => [
            'employment_type' => $type->value,
        ]);
    }

    /**
     * Create employment with specific position.
     */
    public function withPosition(string $position): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => $position,
        ]);
    }

    /**
     * Create employment for specific department.
     */
    public function forDepartment(Department $department): static
    {
        return $this->state(fn (array $attributes) => [
            'department_id' => $department->id,
        ]);
    }
}
