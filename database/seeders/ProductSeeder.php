<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'category_id' => 1,
            'name' => 'Laptop ASUS',
            'price' => 8500000,
            'stock' => 10,
            'is_active' => true
        ]);
    }
}