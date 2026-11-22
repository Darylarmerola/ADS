<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Add the two requested administrator accounts.
        foreach ([['Daryl', 'Armerola', 'daryl.admin@example.test'], ['Aeron', 'Sumayod', 'aeron.admin@example.test']] as [$username, $password, $email]) {
            $admin = User::updateOrCreate(['username' => $username], [
                'name' => $username, 'email' => $email, 'password' => Hash::make($password), 'role' => 'admin',
            ]);
            Wallet::firstOrCreate(['user_id' => $admin->id], ['balance_cents' => 250000, 'currency' => 'PHP']);
        }

        // Create exactly 100 additional sample users and one wallet for each.
        User::factory(100)->create()->each(function (User $user) {
            $wallet = Wallet::create(['user_id' => $user->id, 'balance_cents' => fake()->numberBetween(0, 1000000), 'currency' => 'PHP']);
            // Give each sample user a few believable demo transactions.
            for ($i = 0; $i < 3; $i++) {
                Transaction::create([
                    'wallet_id' => $wallet->id, 'user_id' => $user->id, 'type' => fake()->randomElement(['deposit', 'withdrawal']),
                    'amount_cents' => fake()->numberBetween(5000, 150000), 'status' => 'completed',
                    'reference' => (string) Str::uuid(), 'description' => 'Sample transaction',
                ]);
            }
        });

        // Payment options are informational in this demo version.
        foreach ([['Bank Transfer', 'Demo bank transfer option'], ['Cash', 'Demo cash deposit option'], ['QR Payment', 'Pay another wallet using a QR code']] as [$name, $description]) {
            PaymentMethod::firstOrCreate(['name' => $name], ['description' => $description, 'is_active' => true]);
        }
    }
}
