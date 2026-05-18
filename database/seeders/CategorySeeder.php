<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Elektronik',
            'description' => 'Produk elektronik'
        ]);

        Category::create([
            'name' => 'Fashion',
            'description' => 'Produk fashion'
        ]);

        Category::create([
            'name' => 'Makanan',
            'description' => 'Produk makanan'
        ]);
    }
}