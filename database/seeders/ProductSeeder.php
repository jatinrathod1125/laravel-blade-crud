<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Wireless Mouse', 'sku' => 'SKU-1001', 'category' => 'Electronics', 'price' => 899, 'stock' => 45, 'description' => '2.4GHz wireless mouse with silent clicks.'],
            ['name' => 'Mechanical Keyboard', 'sku' => 'SKU-1002', 'category' => 'Electronics', 'price' => 2499, 'stock' => 20, 'description' => 'Hot-swappable switches, RGB backlight.'],
            ['name' => 'Cotton T-Shirt', 'sku' => 'SKU-1003', 'category' => 'Fashion', 'price' => 599, 'stock' => 120, 'description' => '100% cotton, regular fit.'],
            ['name' => 'Yoga Mat', 'sku' => 'SKU-1004', 'category' => 'Sports', 'price' => 799, 'stock' => 60, 'description' => '6mm anti-slip yoga mat.'],
            ['name' => 'Laravel in Action Book', 'sku' => 'SKU-1005', 'category' => 'Books', 'price' => 1299, 'stock' => 15, 'description' => 'Practical Laravel guide for beginners.'],
            ['name' => 'Ceramic Dinner Set', 'sku' => 'SKU-1006', 'category' => 'Home', 'price' => 1899, 'stock' => 8, 'description' => '16 piece ceramic dinner set.'],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['sku' => $product['sku']], $product);
        }

        // some extra dummy data for pagination testing
        Product::factory()->count(20)->create();
    }
}
