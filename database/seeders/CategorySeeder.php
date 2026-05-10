<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Ayam',
                'description' => 'Produk frozen berbahan ayam',
                'created_at' => '2026-01-01 08:00:00',
            ],
            [
                'name' => 'Seafood',
                'description' => 'Produk frozen seafood',
                'created_at' => '2026-01-01 09:00:00',
            ],
            [
                'name' => 'Sapi',
                'description' => 'Produk frozen berbahan sapi',
                'created_at' => '2026-01-05 10:00:00',
            ],
            [
                'name' => 'Sayuran',
                'description' => 'Frozen vegetable dan olahan',
                'created_at' => '2026-01-10 11:00:00',
            ],
            [
                'name' => 'Siap Saji',
                'description' => 'Makanan siap masak dan siap saji',
                'created_at' => '2026-01-12 12:00:00',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}