<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🌍 Kategori Global (tanpa user_id)
        $globalCategories = [
            [
                'name' => 'Gaji',
                'type' => 'income',
                'color' => '#16a34a',
                'icon' => 'fa-solid fa-money-bill-wave',
            ],
            [
                'name' => 'Bonus',
                'type' => 'income',
                'color' => '#22c55e',
                'icon' => 'fa-solid fa-gift',
            ],
            [
                'name' => 'Investasi',
                'type' => 'income',
                'color' => '#15803d',
                'icon' => 'fa-solid fa-chart-line',
            ],
            [
                'name' => 'Makan',
                'type' => 'expense',
                'color' => '#f97316',
                'icon' => 'fa-solid fa-utensils',
            ],
            [
                'name' => 'Transportasi',
                'type' => 'expense',
                'color' => '#0284c7',
                'icon' => 'fa-solid fa-bus',
            ],
            [
                'name' => 'Belanja',
                'type' => 'expense',
                'color' => '#a855f7',
                'icon' => 'fa-solid fa-shopping-bag',
            ],
        ];

        foreach ($globalCategories as $category) {
            Category::create($category);
        }

        // 👤 Kategori Pribadi untuk setiap user
        $users = User::all();

        foreach ($users as $user) {
            $personalCategories = [
                [
                    'user_id' => $user->id,
                    'name' => 'Tabungan Pribadi',
                    'type' => 'income',
                    'color' => '#0ea5e9',
                    'icon' => 'fa-solid fa-piggy-bank',
                ],
                [
                    'user_id' => $user->id,
                    'name' => 'Hiburan',
                    'type' => 'expense',
                    'color' => '#e11d48',
                    'icon' => 'fa-solid fa-film',
                ],
            ];

            foreach ($personalCategories as $category) {
                Category::create($category);
            }
        }
    }
}
