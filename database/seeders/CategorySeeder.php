<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Gomesi',
                'icon' => '👗',
                'description' => 'Traditional Gomesi dresses for weddings and special occasions',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kanzu',
                'icon' => '👔',
                'description' => 'Traditional Kanzu for men - perfect for weddings and ceremonies',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Busuuti',
                'icon' => '👘',
                'description' => 'Elegant Busuuti attire for traditional ceremonies',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Changing Dresses',
                'icon' => '👚',
                'description' => 'Beautiful changing dresses for bridal parties',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Accessories',
                'icon' => '💍',
                'description' => 'Traditional accessories to complete your look',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}