<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\PalletTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PalletTransaction>
 */
class PalletTransactionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'type' => 'out',
            'quantity' => fake()->numberBetween(1, 100),
            'transaction_date' => now()->toDateString(),
            'notes' => null,
        ];
    }
}
