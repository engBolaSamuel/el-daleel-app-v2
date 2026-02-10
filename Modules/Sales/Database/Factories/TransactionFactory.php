<?php

namespace Modules\Sales\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Sales\Models\Transaction;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        return [
            'transaction_ref' => $this->faker->uuid,
            'payment_method' => $this->faker->randomElement(['cash', 'card', 'wallet']),
            'amount' => $this->faker->randomFloat(2, 50, 5000), // Should match order total technically
            'status' => $this->faker->randomElement(['pending', 'paid', 'failed', 'refunded']),
            'payload' => json_encode(['gateway_response' => 'success']),
        ];
    }
}
