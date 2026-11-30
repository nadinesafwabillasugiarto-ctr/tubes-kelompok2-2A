<?php

namespace Database\Seeders;

use App\Models\RewardItem;
use Illuminate\Database\Seeder;

class RewardItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Beras Premium 5 kg',
                'description' => 'Beras putih kualitas premium kemasan 5 kg',
                'points_required' => 150,
                'stock' => 20,
            ],
            [
                'name' => 'Minyak Goreng 2 Liter',
                'description' => 'Minyak goreng kemasan pouch 2 liter',
                'points_required' => 90,
                'stock' => 30,
            ],
            [
                'name' => 'Gula Pasir 1 kg',
                'description' => 'Gula pasir kristal putih kemasan 1 kg',
                'points_required' => 50,
                'stock' => 40,
            ],
            [
                'name' => 'Telur Ayam Negeri 1 kg',
                'description' => 'Telur ayam segar kemasan 1 kg',
                'points_required' => 75,
                'stock' => 25,
            ],
        ];

        foreach ($items as $item) {
            RewardItem::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}