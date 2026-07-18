<?php

namespace Database\Factories;

use App\Enums\AttendanceStatus;
use App\Models\AcademicSession;
use App\Models\AttendanceRecord;
use App\Models\ClassArm;
use App\Models\Student;
use App\Models\Term;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AttendanceRecord>
 */
class AttendanceRecordFactory extends Factory
{
    protected $model = AttendanceRecord::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id'          => Student::factory(),
            'class_arm_id'        => ClassArm::factory(),
            'academic_session_id' => AcademicSession::factory(),
            'term_id'             => Term::factory(),
            'date'                => $this->faker->dateTimeBetween('-30 days', 'now'),
            'status'              => $this->faker->randomElement(AttendanceStatus::cases()),
            'recorded_by'         => User::factory(),
        ];
    }

    /**
     * Indicate that the attendance record is for today.
     */
    public function today(): static
    {
        return $this->state(fn (array $attributes) => [
            'date' => now()->toDateString(),
        ]);
    }

    /**
     * Indicate that the attendance status is Present.
     */
    public function present(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceStatus::Present,
        ]);
    }

    /**
     * Indicate that the attendance status is Absent.
     */
    public function absent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceStatus::Absent,
        ]);
    }

    /**
     * Indicate that the attendance status is Late.
     */
    public function late(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceStatus::Late,
        ]);
    }

    /**
     * Indicate that the attendance status is Excused.
     */
    public function excused(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceStatus::Excused,
        ]);
    }
}
