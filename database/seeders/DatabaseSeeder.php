<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sorebakery.com'],
            [
                'name' => 'Admin Sore Bakery',
                'password' => Hash::make('admin123'),
            ]
        );

        $roti = Category::updateOrCreate(['slug' => 'roti'], ['name' => 'Roti']);
        $pastry = Category::updateOrCreate(['slug' => 'pastry'], ['name' => 'Pastry']);
        $donat = Category::updateOrCreate(['slug' => 'donat'], ['name' => 'Donat']);
        $dessert = Category::updateOrCreate(['slug' => 'dessert'], ['name' => 'Dessert']);

        $produk = [
            [$roti, 'roti-cokelat', 'Roti Cokelat', 'Roti lembut dengan isian cokelat', 12000, 20],
            [$pastry, 'croissant-butter', 'Croissant Butter', 'Croissant renyah dan gurih', 15000, 15],
            [$donat, 'donat-strawberry', 'Donat Strawberry', 'Donat lembut dengan topping strawberry', 10000, 30],
            [$dessert, 'tiramisu-cup', 'Tiramisu Cup', 'Dessert creamy dengan rasa kopi yang khas', 18000, 12],
        ];

        foreach ($produk as [$kategori, $slug, $nama, $deskripsi, $harga, $stok]) {
            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $kategori->id,
                    'name' => $nama,
                    'description' => $deskripsi,
                    'price' => $harga,
                    'stock' => $stok,
                    'is_available' => true,
                ]
            );
        }
    }
}