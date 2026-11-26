<?php

namespace Database\Seeders;

use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class DepositSeeder extends Seeder
{
    public function run(): void
    {
        $nasabah = User::where('role', 'nasabah')->first();
        if (! $nasabah) {
            return;
        }

        $categories = WasteCategory::all()->keyBy('name');
        if ($categories->isEmpty()) {
            return;
        }

        $samples = [
            [
                'category_name' => 'Botol Plastik PET Bening',
                'weight_kg' => 3.50,
                'notes' => 'Setoran awal botol PET bersih tanpa label.',
            ],
            [
                'category_name' => 'Kardus & Kertas Karton',
                'weight_kg' => 4.00,
                'notes' => 'Kardus kemasan kering sudah dilipat rapi.',
            ],
            [
                'category_name' => 'Kaleng Aluminium & Logam',
                'weight_kg' => 1.50,
                'notes' => 'Kaleng minuman bekas bersih.',
            ],
        ];

        foreach ($samples as $item) {
            $category = $categories->get($item['category_name']) ?? $categories->first();
            $pointsEarned = (int) round($item['weight_kg'] * $category->points_per_kg);

            $deposit = Deposit::firstOrCreate(
                [
                    'user_id' => $nasabah->id,
                    'waste_category_id' => $category->id,
                    'weight_kg' => $item['weight_kg'],
                    'notes' => $item['notes'],
                ],
                [
                    'points_earned' => $pointsEarned,
                ]
            );

            if ($deposit->wasRecentlyCreated) {
                $nasabah->increment('points_balance', $pointsEarned);
            }
        }
    }
}