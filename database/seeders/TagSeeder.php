<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tags')->insert([
            [
                'name' => 'Best Seller',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Promo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Limited',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}