<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample user
        $user = User::create([
            'name' => 'Kasir Demo',
            'email' => 'kasir@demo.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
        ]);

        // Create categories
        $categories = [
            ['name' => 'Makanan'],
            ['name' => 'Minuman'],
            ['name' => 'Snack'],
            ['name' => 'Rokok'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create products
        $products = [
            ['name' => 'Nasi Goreng', 'description' => 'Nasi goreng spesial', 'price' => 15000, 'category_id' => 1, 'stock' => 50],
            ['name' => 'Ayam Bakar', 'description' => 'Ayam bakar madu', 'price' => 25000, 'category_id' => 1, 'stock' => 30],
            ['name' => 'Es Teh', 'description' => 'Es teh manis', 'price' => 5000, 'category_id' => 2, 'stock' => 100],
            ['name' => 'Kopi Hitam', 'description' => 'Kopi hitam panas', 'price' => 8000, 'category_id' => 2, 'stock' => 80],
            ['name' => 'Keripik Kentang', 'description' => 'Keripik kentang original', 'price' => 12000, 'category_id' => 3, 'stock' => 60],
            ['name' => 'Coklat Batang', 'description' => 'Coklat batang premium', 'price' => 15000, 'category_id' => 3, 'stock' => 40],
            ['name' => 'Rokok Filter', 'description' => 'Rokok filter mild', 'price' => 25000, 'category_id' => 4, 'stock' => 20],
            ['name' => 'Rokok Kretek', 'description' => 'Rokok kretek klasik', 'price' => 20000, 'category_id' => 4, 'stock' => 25],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create sample sales
        $sales = [
            [
                'user_id' => $user->id,
                'total' => 35000,
                'items' => [
                    ['product_id' => 1, 'quantity' => 1, 'price' => 15000],
                    ['product_id' => 3, 'quantity' => 2, 'price' => 5000],
                ]
            ],
            [
                'user_id' => $user->id,
                'total' => 58000,
                'items' => [
                    ['product_id' => 2, 'quantity' => 1, 'price' => 25000],
                    ['product_id' => 5, 'quantity' => 2, 'price' => 12000],
                    ['product_id' => 4, 'quantity' => 1, 'price' => 8000],
                ]
            ],
            [
                'user_id' => $user->id,
                'total' => 42000,
                'items' => [
                    ['product_id' => 6, 'quantity' => 2, 'price' => 15000],
                    ['product_id' => 3, 'quantity' => 2, 'price' => 5000],
                    ['product_id' => 7, 'quantity' => 1, 'price' => 25000],
                ]
            ],
        ];

        foreach ($sales as $saleData) {
            $sale = Sale::create([
                'user_id' => $saleData['user_id'],
                'total' => $saleData['total'],
            ]);

            foreach ($saleData['items'] as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }
        }
    }
}
