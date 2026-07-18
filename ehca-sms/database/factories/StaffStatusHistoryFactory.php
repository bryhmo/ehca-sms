<?php

namespace Database\Factories;

use App\Enums\EmploymentStatus;
use App\Models\StaffProfile;
use App\Models\StaffStatusHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StaffStatusHistory>
 */
class StaffStatusHistoryFactory extends Factory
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
            'old_status' => EmploymentStatus::Active,
            'new_status' => EmploymentStatus::OnLeave,
            'reason' => fake()->optional()->sentence(),
            'changed_by' => User::factory(),
            'effective_date' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'new_status' => EmploymentStatus::Active,
        ]);
    }

    public function onLeave(): static
    {
        return $this->state(fn (array $attributes) => [
            'new_status' => EmploymentStatus::OnLeave,
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'new_status' => EmploymentStatus::Suspended,
        ]);
    }

    public function retired(): static
    {
        return $this->state(fn (array $attributes) => [
            'new_status' => EmploymentStatus::Retired,
        ]);
    }

    public function resigned(): static
    {
        return $this->state(fn (array $attributes) => [
            'new_status' => EmploymentStatus::Resigned,
        ]);
    }
}
