<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Sesuaikan dengan nama seeder kategori sampah jika sudah ada di proyekmu
        if (class_exists(\Database\Seeders\WasteCategorySeeder::class)) {
            $this->call(WasteCategorySeeder::class);
        }

        $nasabahAccounts = [
            [
                'name' => 'Siti Aminah',
                'email' => 'nasabah@banksampah.test',
                'password' => Hash::make('password'),
                'role' => 'nasabah',
                'points_balance' => 0,
            ],
            [
                'name' => 'Inez Eriana',
                'email' => 'inez.eriana@example.com',
                'password' => Hash::make('password'),
                'role' => 'nasabah',
                'points_balance' => 0,
            ],
            [
                'name' => 'Titania Putri',
                'email' => 'titania.putri@example.com',
                'password' => Hash::make('password'),
                'role' => 'nasabah',
                'points_balance' => 0,
            ],
            [
                'name' => 'Nadine Safwabilla',
                'email' => 'nadine.safwabilla@example.com',
                'password' => Hash::make('password'),
                'role' => 'nasabah',
                'points_balance' => 0,
            ],
        ];

        foreach ($nasabahAccounts as $account) {
            User::firstOrCreate(
                ['email' => $account['email']],
                $account
            );
        }

        $this->call([
            DepositSeeder::class,
        ]);
    }
}