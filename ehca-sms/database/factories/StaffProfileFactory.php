<?php

namespace Database\Factories;

use App\Enums\EmploymentStatus;
use App\Enums\Gender;
use App\Enums\StaffType;
use App\Models\Department;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StaffProfileFactory extends Factory
{
    protected $model = StaffProfile::class;

    protected static int $staffCounter = 1;

    public function definition(): array
    {
        $gender = fake()->randomElement(Gender::cases());
        $firstName = fake()->firstName($gender->value);
        $lastName = fake()->lastName();

        return [
            'user_id' => User::factory(),
            'staff_id_number' => sprintf('EHCA-STF-%04d', self::$staffCounter++),
            'first_name' => $firstName,
            'middle_name' => fake()->optional()->firstName($gender->value),
            'last_name' => $lastName,
            'gender' => $gender,
            'date_of_birth' => fake()->date('Y-m-d', '-25 years'),
            'phone_number' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'state_of_origin' => fake()->randomElement([
                'Lagos', 'Kano', 'Kaduna', 'Oyo', 'Rivers', 'Bayelsa', 'Enugu', 'Anambra',
                'Imo', 'Abia', 'Akwa Ibom', 'Cross River', 'Delta', 'Edo', 'Bauchi', 'Borno'
            ]),
            'nationality' => 'Nigerian',
            'passport_photo' => null,
            'employment_date' => fake()->dateTimeBetween('-10 years', 'now')->format('Y-m-d'),
            'designation' => fake()->randomElement([
                'Teacher', 'Senior Teacher', 'Head of Department', 'Vice Principal',
                'Accountant', 'Bursar', 'Librarian', 'ICT Officer', 'Lab Technician',
                'School Secretary', 'Administrator', 'Security Officer', 'Driver'
            ]),
            'department_id' => Department::factory(),
            'employment_status' => fake()->randomElement(EmploymentStatus::cases()),
            'staff_type' => fake()->randomElement(StaffType::cases()),
            'highest_qualification' => fake()->randomElement([
                'SSCE', 'NCE', 'OND', 'HND', 'B.Ed', 'B.Sc', 'M.Ed', 'M.Sc', 'Ph.D'
            ]),
        ];
    }

    /**
     * Indicate that the staff is a teacher.
     */
    public function teacher(): static
    {
        return $this->state(fn (array $attributes) => [
            'staff_type' => StaffType::Teaching,
            'designation' => fake()->randomElement([
                'Teacher', 'Senior Teacher', 'Head of Department', 'Vice Principal'
            ]),
        ]);
    }

    /**
     * Indicate that the staff is non-teaching.
     */
    public function nonTeaching(): static
    {
        return $this->state(fn (array $attributes) => [
            'staff_type' => StaffType::NonTeaching,
            'designation' => fake()->randomElement([
                'Lab Technician', 'Librarian', 'Security Officer', 'Driver', 'Cleaner'
            ]),
        ]);
    }

    /**
     * Indicate that the staff is administrative.
     */
    public function administrative(): static
    {
        return $this->state(fn (array $attributes) => [
            'staff_type' => StaffType::Administrative,
            'designation' => fake()->randomElement([
                'Principal', 'Vice Principal', 'Bursar', 'Accountant', 'Administrator', 'School Secretary'
            ]),
        ]);
    }

    /**
     * Indicate that the staff is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'employment_status' => EmploymentStatus::Active,
        ]);
    }

    /**
     * Indicate that the staff is on leave.
     */
    public function onLeave(): static
    {
        return $this->state(fn (array $attributes) => [
            'employment_status' => EmploymentStatus::OnLeave,
        ]);
    }

    /**
     * Indicate that the staff is suspended.
     */
    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'employment_status' => EmploymentStatus::Suspended,
        ]);
    }
}
