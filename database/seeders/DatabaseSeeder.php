<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ✅ Create Admin User
        User::create([
            'name' => 'Paul Mutua',
            'email' => 'admin@amicfarm.com',
            'password' => Hash::make('password123'), // Change for production
            'role' => 'admin',
        ]);

        // ✅ Create Test Customer
        User::create([
            'name' => 'Test Customer',
            'email' => 'customer@amicfarm.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);

        // ✅ Optionally: Create 5 more fake customers using factory
        // User::factory(5)->create();

        // ✅ Seed Products, Orders, Vaccinations
        $this->call([
            ProductSeeder::class,
            OrderSeeder::class,
            VaccinationSeeder::class,
        ]);
    }
}