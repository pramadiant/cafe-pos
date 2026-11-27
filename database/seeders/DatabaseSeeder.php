<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil UserSeeder
        $this->call(UserSeeder::class);

        // Kategori awal
        $catBeverage = Category::firstOrCreate(
            ['name' => 'Minuman & Kopi'],
            ['description' => 'Aneka kopi espresso, latte, teh, dan minuman segar.']
        );

        $catFood = Category::firstOrCreate(
            ['name' => 'Makanan Ringan & Pastry'],
            ['description' => 'Croissant, toast, kentang goreng, dan cemilan cafe.']
        );

        // Produk awal
        Product::firstOrCreate(
            ['sku' => 'CF-001'],
            [
                'category_id' => $catBeverage->id,
                'name' => 'Espresso Single',
                'description' => 'Single shot espresso arabica blend',
                'price' => 18000,
                'stock' => 50,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['sku' => 'CF-002'],
            [
                'category_id' => $catBeverage->id,
                'name' => 'Caffe Latte Ice',
                'description' => 'Espresso dengan fresh milk dingin creamy',
                'price' => 25000,
                'stock' => 45,
                'is_active' => true,
            ]
        );

        Product::firstOrCreate(
            ['sku' => 'SN-001'],
            [
                'category_id' => $catFood->id,
                'name' => 'Butter Croissant',
                'description' => 'Croissant renyah dengan butter premium',
                'price' => 22000,
                'stock' => 20,
                'is_active' => true,
            ]
        );
    }
}
