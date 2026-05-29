<?php

namespace Database\Factories;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalAmount = fake()->randomFloat(2, 50000, 500000);

        return [
            'invoice_number'      => 'INV-' . date('Y') . '-' . str_pad(fake()->unique()->numberBetween(1, 99999), 5, '0', STR_PAD_LEFT),
            'total_amount'        => $totalAmount,
            'amount_paid'         => 0.00,
            'outstanding_balance' => $totalAmount,
            'status'              => InvoiceStatus::Unpaid->value,
        ];
    }

    /**
     * Indicate that the invoice is partially paid.
     */
    public function partial(): static
    {
        return $this->state(function (array $attributes) {
            $totalAmount = $attributes['total_amount'];
            $amountPaid  = fake()->randomFloat(2, 1, $totalAmount - 1);

            return [
                'amount_paid'         => $amountPaid,
                'outstanding_balance' => $totalAmount - $amountPaid,
                'status'              => InvoiceStatus::Partial->value,
            ];
        });
    }

    /**
     * Indicate that the invoice is fully paid.
     */
    public function paid(): static
    {
        return $this->state(function (array $attributes) {
            $totalAmount = $attributes['total_amount'];

            return [
                'amount_paid'         => $totalAmount,
                'outstanding_balance' => 0.00,
                'status'              => InvoiceStatus::Paid->value,
            ];
        });
    }
}
