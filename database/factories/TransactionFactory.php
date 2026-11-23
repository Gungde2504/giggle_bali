<?php

namespace Database\Factories;

use App\Enums\TransactionSource;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $total = fake()->randomFloat(2, 15000, 150000);

        return [
            'transaction_code' => 'TRX-'.now()->format('Ymd').'-'.Str::upper(Str::random(8)),
            'transacted_at' => fake()->dateTimeBetween('-1 month', 'now'),
            'source' => TransactionSource::Simulation,
            'subtotal' => $total,
            'total' => $total,
        ];
    }
}
