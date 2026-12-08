<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin User
        User::create([
            'name' => 'Admin BetafishIT',
            'email' => 'admin@betafishit.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '0877-4011-1563',
        ]);

        // Customer Demo
        User::create([
            'name' => 'Customer Demo',
            'email' => 'customer@betafishit.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '08123456789',
        ]);

        // Categories
        $categories = [
            ['name' => 'Ikan Cupang', 'slug' => 'ikan-cupang', 'image' => null],
            ['name' => 'Ikan Guppy', 'slug' => 'ikan-guppy', 'image' => null],
            ['name' => 'Ikan Molly', 'slug' => 'ikan-molly', 'image' => null],
            ['name' => 'Perlengkapan Aquarium', 'slug' => 'perlengkapan-aquarium', 'image' => null],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Products - Ikan Cupang
        $cupangProducts = [
            ['name' => 'Cupang Halfmoon Blue', 'price' => 75000, 'discount_price' => 65000, 'stock' => 15, 'is_featured' => true, 'description' => 'Cupang Halfmoon dengan warna biru elektrik yang memukau. Ekor mengembang 180 derajat membentuk setengah bulan sempurna.'],
            ['name' => 'Cupang Plakat Red Samurai', 'price' => 120000, 'discount_price' => null, 'stock' => 8, 'is_featured' => true, 'description' => 'Cupang Plakat premium dengan warna merah menyala. Postur tubuh kekar dan agresif.'],
            ['name' => 'Cupang Crown Tail Galaxy', 'price' => 95000, 'discount_price' => 80000, 'stock' => 12, 'is_featured' => true, 'description' => 'Cupang Crown Tail dengan pattern galaxy yang unik. Perpaduan warna biru, ungu, dan hitam.'],
            ['name' => 'Cupang Giant Blue Rim', 'price' => 250000, 'discount_price' => null, 'stock' => 5, 'is_featured' => true, 'description' => 'Cupang Giant berukuran besar dengan rim biru pada sirip. Ukuran tubuh 2x lipat cupang biasa.'],
            ['name' => 'Cupang Fancy Nemo', 'price' => 85000, 'discount_price' => 70000, 'stock' => 20, 'is_featured' => false, 'description' => 'Cupang Fancy dengan pattern Nemo yang lucu. Perpaduan warna orange, putih dan hitam.'],
            ['name' => 'Cupang Avatar Gordon', 'price' => 150000, 'discount_price' => null, 'stock' => 6, 'is_featured' => false, 'description' => 'Cupang Avatar premium hasil persilangan terbaik. Warna biru kehijauan seperti karakter Avatar.'],
        ];

        foreach ($cupangProducts as $p) {
            Product::create(array_merge($p, [
                'category_id' => 1,
                'slug' => Str::slug($p['name']) . '-' . Str::random(4),
            ]));
        }

        // Products - Ikan Guppy
        $guppyProducts = [
            ['name' => 'Guppy Cobra Red', 'price' => 15000, 'discount_price' => 12000, 'stock' => 50, 'is_featured' => true, 'description' => 'Guppy Cobra dengan ekor merah menyala dan pattern cobra pada tubuh. Harga per ekor.'],
            ['name' => 'Guppy Albino Full Red', 'price' => 20000, 'discount_price' => null, 'stock' => 35, 'is_featured' => false, 'description' => 'Guppy Albino dengan warna full red pada ekor dan sirip. Kontras indah dengan tubuh putih.'],
            ['name' => 'Guppy Blue Moscow', 'price' => 25000, 'discount_price' => 20000, 'stock' => 30, 'is_featured' => true, 'description' => 'Guppy Blue Moscow premium dengan warna biru metalik di seluruh tubuh dan ekor.'],
            ['name' => 'Guppy Dumbo Ear', 'price' => 30000, 'discount_price' => null, 'stock' => 20, 'is_featured' => false, 'description' => 'Guppy Dumbo Ear dengan sirip dada besar menyerupai telinga gajah. Sangat unik dan cantik.'],
        ];

        foreach ($guppyProducts as $p) {
            Product::create(array_merge($p, [
                'category_id' => 2,
                'slug' => Str::slug($p['name']) . '-' . Str::random(4),
            ]));
        }

        // Products - Ikan Molly
        $mollyProducts = [
            ['name' => 'Molly Balon Orange', 'price' => 10000, 'discount_price' => 8000, 'stock' => 40, 'is_featured' => true, 'description' => 'Molly Balon dengan perut bulat dan warna orange cerah. Mudah dipelihara, cocok untuk pemula.'],
            ['name' => 'Molly Black Lyretail', 'price' => 15000, 'discount_price' => null, 'stock' => 25, 'is_featured' => false, 'description' => 'Molly hitam elegan dengan ekor lyretail yang panjang dan anggun.'],
            ['name' => 'Molly Dalmatian', 'price' => 12000, 'discount_price' => 10000, 'stock' => 30, 'is_featured' => false, 'description' => 'Molly Dalmatian dengan bintik-bintik hitam pada tubuh putih. Pattern unik seperti anjing dalmatian.'],
        ];

        foreach ($mollyProducts as $p) {
            Product::create(array_merge($p, [
                'category_id' => 3,
                'slug' => Str::slug($p['name']) . '-' . Str::random(4),
            ]));
        }

        // Products - Perlengkapan Aquarium
        $perlengkapanProducts = [
            ['name' => 'Aquarium Mini Kaca 30cm', 'price' => 85000, 'discount_price' => 75000, 'stock' => 20, 'is_featured' => true, 'description' => 'Aquarium mini kaca bening ukuran 30x15x20cm. Cocok untuk ikan cupang atau ikan hias kecil.'],
            ['name' => 'Filter Aquarium Hang On', 'price' => 45000, 'discount_price' => null, 'stock' => 15, 'is_featured' => false, 'description' => 'Filter aquarium tipe hang-on untuk aquarium 20-40cm. Mudah dipasang dan dibersihkan.'],
            ['name' => 'Lampu LED Aquarium 30cm', 'price' => 55000, 'discount_price' => 48000, 'stock' => 18, 'is_featured' => false, 'description' => 'Lampu LED aquarium panjang 30cm dengan 2 mode: putih dan biru. Hemat energi.'],
            ['name' => 'Pakan Ikan Cupang Premium 50g', 'price' => 25000, 'discount_price' => null, 'stock' => 100, 'is_featured' => false, 'description' => 'Pakan cupang premium high protein. Meningkatkan warna dan vitalitas ikan.'],
            ['name' => 'Batu Hias Aquarium Natural 1kg', 'price' => 18000, 'discount_price' => 15000, 'stock' => 50, 'is_featured' => false, 'description' => 'Batu hias natural untuk dekorasi aquarium. Sudah dibersihkan dan siap pakai.'],
        ];

        foreach ($perlengkapanProducts as $p) {
            Product::create(array_merge($p, [
                'category_id' => 4,
                'slug' => Str::slug($p['name']) . '-' . Str::random(4),
            ]));
        }
    }
}
