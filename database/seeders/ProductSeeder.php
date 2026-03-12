<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Get category IDs
        $gomesi = Category::where('name', 'Gomesi')->first();
        $kanzu = Category::where('name', 'Kanzu')->first();
        $busuuti = Category::where('name', 'Busuuti')->first();
        $changing = Category::where('name', 'Changing Dresses')->first();

        // Gomesi products
        Product::create([
            'category_id' => $gomesi->id,
            'name' => 'Elegant Gomesi',
            'price' => 150000,
            'description' => 'Beautiful traditional Gomesi with elegant embroidery',
            'color' => 'Royal Blue',
            'rating' => 4.8,
            'in_stock' => true,
            'is_featured' => true,
        ]);

        Product::create([
            'category_id' => $gomesi->id,
            'name' => 'Modern Gomesi',
            'price' => 180000,
            'description' => 'Contemporary Gomesi with modern design elements',
            'color' => 'Burgundy',
            'rating' => 4.9,
            'in_stock' => true,
            'is_featured' => true,
        ]);

        // Kanzu products
        Product::create([
            'category_id' => $kanzu->id,
            'name' => 'Traditional Kanzu',
            'price' => 120000,
            'description' => 'Classic white Kanzu for men',
            'color' => 'White',
            'rating' => 4.7,
            'in_stock' => true,
            'is_featured' => true,
        ]);

        Product::create([
            'category_id' => $kanzu->id,
            'name' => 'Wedding Kanzu',
            'price' => 150000,
            'description' => 'Special Kanzu for wedding ceremonies',
            'color' => 'White with Gold',
            'rating' => 5.0,
            'in_stock' => true,
            'is_featured' => true,
        ]);

        // Busuuti products
        Product::create([
            'category_id' => $busuuti->id,
            'name' => 'Modern Busuuti',
            'price' => 180000,
            'description' => 'Contemporary Busuuti with modern styling',
            'color' => 'Purple',
            'rating' => 4.8,
            'in_stock' => true,
            'is_featured' => true,
        ]);

        Product::create([
            'category_id' => $busuuti->id,
            'name' => 'Traditional Busuuti',
            'price' => 160000,
            'description' => 'Classic Busuuti for traditional ceremonies',
            'color' => 'Green',
            'rating' => 4.9,
            'in_stock' => true,
            'is_featured' => true,
        ]);

        // Changing Dresses
        Product::create([
            'category_id' => $changing->id,
            'name' => 'Elegant Changing Dress',
            'price' => 200000,
            'description' => 'Beautiful dress for bridal changing ceremony',
            'color' => 'Gold',
            'rating' => 4.9,
            'in_stock' => true,
            'is_featured' => true,
        ]);
    }
}