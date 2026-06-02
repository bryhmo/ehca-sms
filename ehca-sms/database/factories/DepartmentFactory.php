<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    private static int $sequence = 0;

    /**
     * Reset the sequence counter (useful for tests)
     */
    public static function resetSequence(): void
    {
        self::$sequence = 0;
    }

    public function definition(): array
    {
        // Generate unique department names using sequence number
        $uniqueId = ++self::$sequence;
        
        $baseDepartments = [
            'Administration',
            'Academics',
            'Finance',
            'ICT',
            'Library',
            'Transport',
            'Sports',
            'Security',
            'Maintenance',
            'Human Resources',
            'Counseling',
            'Health Services',
        ];

        // Use base name if available, otherwise generate with sequence
        if ($uniqueId <= count($baseDepartments)) {
            $name = $baseDepartments[$uniqueId - 1];
            $code = strtoupper(substr($name, 0, 3)) . str_pad((string)$uniqueId, 2, '0', STR_PAD_LEFT);
        } else {
            $name = fake()->unique()->word() . ' Department ' . $uniqueId;
            $code = 'DEPT' . str_pad((string)$uniqueId, 3, '0', STR_PAD_LEFT);
        }

        return [
            'name' => $name,
            'code' => $code,
            'description' => fake()->optional()->sentence(),
            'head_of_department_id' => null, // Can be set after users are created
            'is_active' => fake()->boolean(90), // 90% active
        ];
    }

    /**
     * Indicate that the department is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the department is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Assign a head of department.
     */
    public function withHead(?string $userId = null): static
    {
        return $this->state(fn (array $attributes) => [
            'head_of_department_id' => $userId ?? User::factory(),
        ]);
    }
}
