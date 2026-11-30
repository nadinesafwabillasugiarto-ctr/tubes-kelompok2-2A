<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            WasteCategorySeeder::class,
        ]);

        $customers = [
            [
                'name' => 'Inez Eriana',
                'email' => 'inez.eriana@example.com',
                'password' => Hash::make('password123'),
                'role' => 'nasabah',
                'points_balance' => 0,
            ],
            [
                'name' => 'Titania Putri',
                'email' => 'titania.putri@example.com',
                'password' => Hash::make('password123'),
                'role' => 'nasabah',
                'points_balance' => 0,
            ],
            [
                'name' => 'Nadine Safwabilla',
                'email' => 'nadine.safwabilla@example.com',
                'password' => Hash::make('password123'),
                'role' => 'nasabah',
                'points_balance' => 0,
            ],
        ];

        foreach ($customers as $customer) {
            User::firstOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'password' => $customer['password'],
                    'role' => $customer['role'],
                    'points_balance' => $customer['points_balance'],
                ]
            );
        }
    }
}