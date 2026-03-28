<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Product;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Get products (ensure they exist from ProductSeeder)
        $products = Product::all();

        // Fallback check (prevents crash if no products)
        if ($products->count() == 0) {
            return;
        }

        Order::insert([
            [
                'customer_name' => 'John Doe',
                'phone' => '0712345678',
                'product_id' => $products[0]->id, // First product
                'quantity' => 1,
                'total_amount' => 500,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'customer_name' => 'Jane Wanjiku',
                'phone' => '0723456789',
                'product_id' => $products->count() > 1 ? $products[1]->id : $products[0]->id, // Second or fallback
                'quantity' => 2,
                'total_amount' => 1200,
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}