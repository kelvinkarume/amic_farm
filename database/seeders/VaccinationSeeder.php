<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vaccination;
use App\Models\Product;
use Carbon\Carbon;

class VaccinationSeeder extends Seeder
{
    public function run(): void
    {
        // Get some products to link to
        $products = Product::whereIn('type', ['chick', 'big_chicken'])->get();

        if ($products->isEmpty()) {
            $this->command->info('No products found, please seed products first.');
            return;
        }

        // Seed a few vaccinations
        Vaccination::insert([
            [
                'product_id' => $products->first()->id,
                'vaccine_name' => 'Newcastle',
                'date_given' => Carbon::now()->subDays(2),
                'next_due' => Carbon::now()->addWeeks(2),
                'notes' => 'Chicks need proper care',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => $products->last()->id,
                'vaccine_name' => 'Fowl Pox',
                'date_given' => Carbon::now()->subDays(10),
                'next_due' => Carbon::now()->addWeeks(3),
                'notes' => 'Big chicken vaccination',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}