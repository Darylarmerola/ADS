<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Add the two requested administrator accounts.
        foreach ([
            ['Daryl', 'Armerola', 'daryl.admin@example.test'],
            ['Aeron', 'Sumayod', 'aeron.admin@example.test']
        ] as [$username, $password, $email]) {

            $admin = User::updateOrCreate(
                ['username' => $username],
                [
                    'name' => $username,
                    'email' => $email,
                    'password' => Hash::make($password),
                    'role' => 'admin',
                ]
            );

            Wallet::firstOrCreate(
                ['user_id' => $admin->id],
                ['balance_cents' => 250000, 'currency' => 'PHP']
            );
        }

        // Generate 100 sample users with complete profile information.
        User::factory(100)->create()->each(function (User $user) {

            // Add missing profile information.
            $user->update([
                'gender' => $user->gender ?: fake()->randomElement([
                    'Male',
                    'Female'
                ]),

                'age' => $user->age ?: fake()->numberBetween(18, 60),

                'phone' => $user->phone ?: (
                    '09' . fake()->unique()->numerify('#########')
                ),
            ]);

            // Create one wallet for each sample user.
            $wallet = Wallet::create([
                'user_id' => $user->id,
                'balance_cents' => fake()->numberBetween(0, 1000000),
                'currency' => 'PHP'
            ]);

            // Give each sample user three demo transactions.
            for ($i = 0; $i < 3; $i++) {

                Transaction::create([
                    'wallet_id' => $wallet->id,
                    'user_id' => $user->id,
                    'type' => fake()->randomElement([
                        'deposit',
                        'withdrawal'
                    ]),
                    'amount_cents' => fake()->numberBetween(5000, 150000),
                    'status' => 'completed',
                    'reference' => (string) Str::uuid(),
                    'description' => 'Sample transaction',
                ]);
            }
        });

        // Fill missing information in existing user accounts.
        // Existing values will not be overwritten.
        User::where('role', 'user')
            ->where(function ($query) {
                $query->whereNull('gender')
                    ->orWhereNull('age')
                    ->orWhereNull('phone')
                    ->orWhere('gender', '')
                    ->orWhere('phone', '');
            })
            ->chunkById(100, function ($users) {

                foreach ($users as $user) {

                    $user->update([
                        'gender' => $user->gender ?: fake()->randomElement([
                            'Male',
                            'Female'
                        ]),

                        'age' => $user->age ?: fake()->numberBetween(18, 60),

                        'phone' => $user->phone ?: (
                            '09' . fake()->unique()->numerify('#########')
                        ),
                    ]);
                }
            });

        // Payment options are informational in this demo version.
        foreach ([
            ['Bank Transfer', 'Demo bank transfer option'],
            ['Cash', 'Demo cash deposit option'],
            ['QR Payment', 'Pay another wallet using a QR code']
        ] as [$name, $description]) {

            PaymentMethod::firstOrCreate(
                ['name' => $name],
                [
                    'description' => $description,
                    'is_active' => true
                ]
            );
        }
    }
}