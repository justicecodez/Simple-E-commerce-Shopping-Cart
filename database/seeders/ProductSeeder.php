<?php

namespace Database\Seeders;

use App\Models\Product\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Wireless Mouse',   'price' => 2999, 'stock_quantity' => 12],
            ['name' => 'Mechanical Keyboard', 'price' => 8999, 'stock_quantity' => 5],
            ['name' => '27"inch Monitor',      'price' => 19999, 'stock_quantity' => 3],
            ['name' => 'USB-C Cable',      'price' => 1299, 'stock_quantity' => 25],
            ['name' => 'Webcam HD',        'price' => 4999, 'stock_quantity' => 8],
            ['name' => 'Noise-Cancelling Headphones', 'price' => 15999, 'stock_quantity' => 4],
            ['name' => 'Phone Stand',      'price' => 999, 'stock_quantity' => 30],
            ['name' => 'HDMI Switch',      'price' => 3499, 'stock_quantity' => 7],
            ['name' => 'Power Bank 20k',   'price' => 3999, 'stock_quantity' => 11],
            ['name' => 'Desk Lamp LED',    'price' => 2499, 'stock_quantity' => 6],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
