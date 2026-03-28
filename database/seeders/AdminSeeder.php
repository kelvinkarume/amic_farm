<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin already exists
        $admin = DB::table('users')->where('email', 'admin@amicfarm.com')->first();
        if (!$admin) {
            DB::table('users')->insert([
                'name' => 'Paul Mutua', // Admin name
                'email' => 'admin@amicfarm.com',
                'password' => Hash::make('password123'), // Change to strong password
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}