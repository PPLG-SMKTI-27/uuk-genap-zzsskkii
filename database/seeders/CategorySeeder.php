<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Sembako', 'description' => 'Beras, minyak, gula, tepung, dan kebutuhan pokok.'],
            ['category_name' => 'Minuman', 'description' => 'Air mineral, teh, kopi, dan minuman kemasan.'],
            ['category_name' => 'Snack', 'description' => 'Makanan ringan dan camilan.'],
            ['category_name' => 'ATK', 'description' => 'Alat tulis kantor seperti pena, buku, dan kertas.'],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['category_name' => $category['category_name']],
                $category,
            );
        }
    }
}
