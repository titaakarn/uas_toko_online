<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Budi Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
        ]);

        // 2. Seed Categories
        $elektronik = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
            'description' => 'Gadget dan barang elektronik modern',
            'image_path' => null,
        ]);

        $pakaian = Category::create([
            'name' => 'Pakaian',
            'slug' => 'pakaian',
            'description' => 'Pakaian pria dan wanita kekinian',
            'image_path' => null,
        ]);

        $kuliner = Category::create([
            'name' => 'Makanan & Minuman',
            'slug' => 'makanan-minuman',
            'description' => 'Snack dan minuman segar',
            'image_path' => null,
        ]);

        // 3. Seed Products
        // Elektronik
        Product::create([
            'category_id' => $elektronik->id,
            'name' => 'Smartphone Pro X',
            'slug' => 'smartphone-pro-x',
            'description' => 'Smartphone canggih dengan kamera 108MP, RAM 8GB, dan baterai 5000mAh.',
            'price' => 5999000,
            'stock' => 15,
            'image_path' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=900&q=80',
        ]);

        Product::create([
            'category_id' => $elektronik->id,
            'name' => 'Wireless Headphone Premium',
            'slug' => 'wireless-headphone-premium',
            'description' => 'Headphone wireless dengan Active Noise Cancelling (ANC) super jernih.',
            'price' => 899000,
            'stock' => 30,
            'image_path' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80',
        ]);

        // Pakaian
        Product::create([
            'category_id' => $pakaian->id,
            'name' => 'Kaos Oversized Katun',
            'slug' => 'kaos-oversized-katun',
            'description' => 'Kaos santai oversized bahan katun combed 24s adem dan lembut.',
            'price' => 129000,
            'stock' => 50,
            'image_path' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80',
        ]);

        Product::create([
            'category_id' => $pakaian->id,
            'name' => 'Jaket Hoodie Fleece',
            'slug' => 'jaket-hoodie-fleece',
            'description' => 'Jaket hoodie tebal bahan premium cotton fleece nyaman untuk segala cuaca.',
            'price' => 249000,
            'stock' => 25,
            'image_path' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=900&q=80',
        ]);

        // Kuliner
        Product::create([
            'category_id' => $kuliner->id,
            'name' => 'Kopi Susu Gula Aren 1L',
            'slug' => 'kopi-susu-gula-aren-1l',
            'description' => 'Kopi susu espresso blend dengan gula aren murni ukuran satu liter botol.',
            'price' => 65000,
            'stock' => 40,
            'image_path' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=80',
        ]);

        Product::create([
            'category_id' => $kuliner->id,
            'name' => 'Keripik Singkong Pedas',
            'slug' => 'keripik-singkong-pedas',
            'description' => 'Keripik singkong renyah dengan taburan bumbu pedas manis daun jeruk.',
            'price' => 18000,
            'stock' => 100,
            'image_path' => 'https://images.unsplash.com/photo-1566478989037-eec170784d0b?auto=format&fit=crop&w=900&q=80',
        ]);
    }
}
