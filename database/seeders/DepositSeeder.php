<?php

namespace Database\Seeders;

use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepositSeeder extends Seeder
{
    public function run(): void
    {
        if (Deposit::exists()) {
            return;
        }

        $nasabah = User::where('role', 'nasabah')->orderBy('id')->get();
        $categories = WasteCategory::orderBy('id')->get();

        if ($nasabah->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $samples = [
            [
                'user' => $nasabah[0],
                'category' => $categories[0],
                'weight_kg' => 5.00,
                'notes' => 'Setoran awal kardus bersih',
                'created_at' => now()->subDays(3)->setTime(9, 15, 0),
            ],
            [
                'user' => $nasabah[1] ?? $nasabah[0],
                'category' => $categories[1] ?? $categories[0],
                'weight_kg' => 3.50,
                'notes' => 'Botol plastik terpilah',
                'created_at' => now()->subDays(2)->setTime(14, 30, 0),
            ],
            [
                'user' => $nasabah[2] ?? $nasabah[0],
                'category' => $categories[2] ?? $nasabah[0],
                'weight_kg' => 2.00,
                'notes' => 'Kaleng aluminium bekas minuman',
                'created_at' => now()->subDay()->setTime(16, 45, 0),
            ],
        ];

        DB::transaction(function () use ($samples) {
            foreach ($samples as $item) {
                $pointsPerKg = $item['category']->points_per_kg ?? $item['category']->point_per_kg ?? 0;
                $pointsEarned = (int) round((float) $item['weight_kg'] * (float) $pointsPerKg);
                $timestamp = $item['created_at'] ?? now();

                Deposit::create([
                    'user_id' => $item['user']->id,
                    'waste_category_id' => $item['category']->id,
                    'weight_kg' => $item['weight_kg'],
                    'points_earned' => $pointsEarned,
                    'notes' => $item['notes'],
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);

                User::whereKey($item['user']->id)->increment('points_balance', $pointsEarned);
            }
        });
    }
}