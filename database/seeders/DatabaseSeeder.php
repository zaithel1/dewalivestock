<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ 1. Seed roles first
        $this->call([
            RoleSeeder::class,
        ]);

            User::factory()->create([
            'name' => 'Demo Farmer',
            'phone' => '0712345678',
            'email' => 'test@gmail.com', 
            'password' => bcrypt('password'),
            'role_id' => 1,
        ]);


        // ✅ 3. Seed the rest
        $this->call([
            CategorySeeder::class,
            BreedSeeder::class,
            LivestockSeeder::class,
            SafetyTipsTableSeeder::class,
            
        ]);
    }
}
