<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'                => fake()->name(),
            'email'               => fake()->unique()->safeEmail(),
            'email_verified_at'   => now(),
            'password'            => static::$password ??= Hash::make('password'),
            'role'                => UserRole::Teacher,
            'is_active'           => true,
            'failed_login_count'  => 0,
            'locked_at'           => null,
            'remember_token'      => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Super Administrator state.
     */
    public function superAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::SuperAdministrator,
        ])->afterCreating(function (User $user) {
            $user->assignRole('super_administrator');
        });
    }

    /**
     * Principal state.
     */
    public function principal(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Principal,
        ])->afterCreating(function (User $user) {
            $user->assignRole('principal');
        });
    }

    /**
     * VP Academics state.
     */
    public function vpAcademics(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::VpAcademics,
        ])->afterCreating(function (User $user) {
            $user->assignRole('vp_academics');
        });
    }

    /**
     * VP Administration state.
     */
    public function vpAdministration(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::VpAdministration,
        ])->afterCreating(function (User $user) {
            $user->assignRole('vp_administration');
        });
    }

    /**
     * Bursar state.
     */
    public function bursar(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Bursar,
        ])->afterCreating(function (User $user) {
            $user->assignRole('bursar');
        });
    }

    /**
     * Teacher state.
     */
    public function teacher(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Teacher,
        ])->afterCreating(function (User $user) {
            $user->assignRole('teacher');
        });
    }

    /**
     * Parent state.
     */
    public function parent(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Parent,
        ])->afterCreating(function (User $user) {
            $user->assignRole('parent');
        });
    }
}
