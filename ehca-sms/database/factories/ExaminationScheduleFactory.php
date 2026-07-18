<?php

namespace Database\Factories;

use App\Models\ExaminationSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExaminationSchedule>
 */
class ExaminationScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $examination = \App\Models\Examination::factory()->create();
        $subject = \App\Models\Subject::factory()->create();
        $classArm = \App\Models\ClassArm::factory()->create();

        return [
            'examination_id' => $examination->id,
            'subject_id' => $subject->id,
            'class_arm_id' => $classArm->id,
            'scheduled_date' => fake()->dateTimeBetween('+1 week', '+1 month'),
            'start_time' => fake()->time('H:i'),
            'end_time' => fake()->time('H:i'),
            'duration_minutes' => fake()->randomElement([60, 90, 120]),
            'venue' => fake()->randomElement(['Hall A', 'Hall B', 'Classroom 1', 'Classroom 2']),
            'instructions' => fake()->sentence(),
        ];
    }
}
