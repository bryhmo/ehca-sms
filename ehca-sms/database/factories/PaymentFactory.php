<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'amount'           => fake()->randomFloat(2, 10000, 100000),
            'payment_date'     => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'payment_method'   => fake()->randomElement(PaymentMethod::cases())->value,
            'reference_number' => strtoupper(fake()->bothify('REF-####-????')),
            'receipt_number'   => 'RCP-' . date('Y') . '-' . str_pad(fake()->unique()->numberBetween(1, 99999), 5, '0', STR_PAD_LEFT),
            'is_reversed'      => false,
        ];
    }

    /**
     * Indicate that the payment has been reversed.
     */
    public function reversed(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_reversed'     => true,
            'reversal_reason' => fake()->sentence(),
            'reversed_at'     => now(),
        ]);
    }
}
