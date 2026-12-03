<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['deposit', 'withdrawal']);
        return [
            'wallet_id' => Wallet::factory(),
            'user_id' => User::factory(),
            'related_user_id' => null,
            'type' => $type,
            'amount_cents' => fake()->numberBetween(10000, 500000),
            'status' => 'completed',
            'reference' => (string) Str::uuid(),
            'description' => ucfirst($type) . ' sample transaction',
        ];
    }
}
