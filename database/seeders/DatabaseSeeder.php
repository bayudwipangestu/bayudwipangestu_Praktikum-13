<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\Profile;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. USERS ──────────────────────────────────────
        $user1 = User::firstOrCreate(['email' => 'admin@toko.com'], [
            'name'     => 'Admin Toko',
            'password' => Hash::make('password'),
        ]);
        $user2 = User::firstOrCreate(['email' => 'budi@toko.com'], [
            'name'     => 'Budi Santoso',
            'password' => Hash::make('password'),
        ]);
        $user3 = User::firstOrCreate(['email' => 'siti@toko.com'], [
            'name'     => 'Siti Rahayu',
            'password' => Hash::make('password'),
        ]);

        // ── 2. CATEGORIES ─────────────────────────────────
        $elektronik = Category::firstOrCreate(['name' => 'Elektronik'],
            ['description' => 'Laptop, HP, dan aksesoris elektronik.']);
        $fashion = Category::firstOrCreate(['name' => 'Fashion'],
            ['description' => 'Pakaian, sepatu, dan aksesoris mode.']);
        $makanan = Category::firstOrCreate(['name' => 'Makanan & Minuman'],
            ['description' => 'Snack, minuman, dan kebutuhan dapur.']);
        $olahraga = Category::firstOrCreate(['name' => 'Olahraga'],
            ['description' => 'Perlengkapan dan pakaian olahraga.']);

        // ── 3. PRODUCTS (22 produk) ───────────────────────
        $productsData = [
            // Elektronik
            ['category_id' => $elektronik->id, 'name' => 'Laptop ASUS VivoBook 15',
             'description' => 'Intel Core i5, RAM 16GB, SSD 512GB.',
             'price' => 8500000, 'stock' => 10, 'is_active' => true],
            ['category_id' => $elektronik->id, 'name' => 'Laptop Lenovo IdeaPad',
             'description' => 'Layar 14 inci FHD, cocok untuk kuliah.',
             'price' => 6750000, 'stock' => 8, 'is_active' => true],
            ['category_id' => $elektronik->id, 'name' => 'Samsung Galaxy A54',
             'description' => 'Android 5G, kamera 50MP, baterai 5000mAh.',
             'price' => 4999000, 'stock' => 25, 'is_active' => true],
            ['category_id' => $elektronik->id, 'name' => 'Earphone TWS JBL Tune 230NC',
             'description' => 'True Wireless dengan noise cancelling.',
             'price' => 850000, 'stock' => 40, 'is_active' => true],
            ['category_id' => $elektronik->id, 'name' => 'Mouse Wireless Logitech M185',
             'description' => 'Mouse nirkabel, baterai tahan 12 bulan.',
             'price' => 185000, 'stock' => 60, 'is_active' => true],
            ['category_id' => $elektronik->id, 'name' => 'Keyboard Mechanical Rexus',
             'description' => 'Switch blue, RGB backlight.',
             'price' => 650000, 'stock' => 0, 'is_active' => false],

            // Fashion
            ['category_id' => $fashion->id, 'name' => 'Kaos Polos Cotton Combed 30s',
             'description' => 'Bahan combed 30s, berbagai warna.',
             'price' => 75000, 'stock' => 150, 'is_active' => true],
            ['category_id' => $fashion->id, 'name' => 'Celana Jeans Slim Fit',
             'description' => 'Jeans stretch, cocok casual & semi formal.',
             'price' => 280000, 'stock' => 60, 'is_active' => true],
            ['category_id' => $fashion->id, 'name' => 'Sepatu Sneakers Lokal',
             'description' => 'Kanvas premium, sol karet anti slip.',
             'price' => 350000, 'stock' => 30, 'is_active' => true],
            ['category_id' => $fashion->id, 'name' => 'Jaket Hoodie Fleece Unisex',
             'description' => 'Fleece tebal, cocok musim dingin.',
             'price' => 220000, 'stock' => 45, 'is_active' => true],
            ['category_id' => $fashion->id, 'name' => 'Dress Wanita Motif Bunga',
             'description' => 'Bahan rayon lembut, motif bunga.',
             'price' => 195000, 'stock' => 35, 'is_active' => true],
            ['category_id' => $fashion->id, 'name' => 'Topi Baseball Bordir',
             'description' => 'Bordir logo, adjustable strap.',
             'price' => 95000, 'stock' => 0, 'is_active' => false],

            // Makanan & Minuman
            ['category_id' => $makanan->id, 'name' => 'Kopi Arabika Flores 250gr',
             'description' => 'Single origin Flores, sangrai medium.',
             'price' => 85000, 'stock' => 80, 'is_active' => true],
            ['category_id' => $makanan->id, 'name' => 'Teh Hijau Matcha Premium 100gr',
             'description' => 'Grade ceremonial dari Jepang.',
             'price' => 120000, 'stock' => 50, 'is_active' => true],
            ['category_id' => $makanan->id, 'name' => 'Cokelat Dark 72% Kakao',
             'description' => 'Dark chocolate premium, tanpa pemanis.',
             'price' => 45000, 'stock' => 100, 'is_active' => true],
            ['category_id' => $makanan->id, 'name' => 'Madu Hutan Kalimantan 500ml',
             'description' => 'Madu murni, tanpa campuran gula.',
             'price' => 145000, 'stock' => 40, 'is_active' => true],
            ['category_id' => $makanan->id, 'name' => 'Granola Oat Serba Kacang 500gr',
             'description' => 'Campuran oat, kacang, dan buah kering.',
             'price' => 65000, 'stock' => 70, 'is_active' => true],

            // Olahraga
            ['category_id' => $olahraga->id, 'name' => 'Sepatu Lari Nike Revolution 6',
             'description' => 'Ringan, cushioning foam, untuk jogging.',
             'price' => 950000, 'stock' => 20, 'is_active' => true],
            ['category_id' => $olahraga->id, 'name' => 'Dumbbell Set 2x5kg Rubber',
             'description' => 'Rubber anti slip, tidak berisik.',
             'price' => 320000, 'stock' => 15, 'is_active' => true],
            ['category_id' => $olahraga->id, 'name' => 'Yoga Mat Anti Slip 6mm',
             'description' => 'Bahan TPE ramah lingkungan.',
             'price' => 175000, 'stock' => 50, 'is_active' => true],
            ['category_id' => $olahraga->id, 'name' => 'Jersey Futsal Custom',
             'description' => 'Sublimasi full printing, dry-fit.',
             'price' => 135000, 'stock' => 100, 'is_active' => true],
            ['category_id' => $olahraga->id, 'name' => 'Raket Badminton Yonex Nanoray',
             'description' => 'Frame carbon, untuk pemain intermediate.',
             'price' => 780000, 'stock' => 12, 'is_active' => true],
        ];

        $createdProducts = [];
        foreach ($productsData as $data) {
            $createdProducts[] = Product::firstOrCreate(['name' => $data['name']], $data);
        }

        // ── 4. TAGS (12 tag) ──────────────────────────────
        $tagNames = [
            'promo', 'baru', 'bestseller', 'limited',
            'flash-sale', 'gratis-ongkir', 'diskon', 'premium',
            'lokal', 'impor', 'ramah-lingkungan', 'trending',
        ];
        $tags = [];
        foreach ($tagNames as $name) {
            $tags[$name] = Tag::firstOrCreate(['name' => $name]);
        }

        // ── 5. PRODUCT_TAG — hubungkan tag ke produk ──────
        $allProducts = Product::all();
        $allTagIds   = Tag::pluck('id')->toArray();
        foreach ($allProducts as $product) {
            $randomCount  = rand(2, 4);
            $randomTagIds = array_rand(array_flip($allTagIds), $randomCount);
            $product->tags()->sync((array) $randomTagIds);
        }

        // Pastikan 5 produk pertama punya tag 'promo' (untuk kebutuhan query tugas)
        $promoTag = $tags['promo'];
        foreach (array_slice($createdProducts, 0, 5) as $p) {
            $p->tags()->syncWithoutDetaching([$promoTag->id]);
        }

        // ── 6. PROFILES ───────────────────────────────────
        Profile::firstOrCreate(['user_id' => $user1->id], [
            'phone' => '08111222333', 'address' => 'Jl. Raya Darmo No. 1, Surabaya',
            'birthdate' => '1990-05-15',
        ]);
        Profile::firstOrCreate(['user_id' => $user2->id], [
            'phone' => '08222333444', 'address' => 'Jl. Pemuda No. 45, Jakarta',
            'birthdate' => '1995-08-20',
        ]);
        Profile::firstOrCreate(['user_id' => $user3->id], [
            'phone' => '08333444555', 'address' => 'Jl. Gajah Mada No. 10, Semarang',
            'birthdate' => '1998-12-01',
        ]);

        $this->command->info('✅ Seeder selesai:');
        $this->command->info('   - ' . User::count()     . ' users');
        $this->command->info('   - ' . Category::count() . ' categories');
        $this->command->info('   - ' . Product::count()  . ' products');
        $this->command->info('   - ' . Tag::count()      . ' tags');
        $this->command->info('   - ' . Profile::count()  . ' profiles');
    }
}