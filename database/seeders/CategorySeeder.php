<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Cattle', 'icon' => 'fas fa-cow', 'color' => 'bg-green-100', 'description' => 'Beef & Dairy'],
            ['name' => 'Horses', 'icon' => 'fas fa-horse', 'color' => 'bg-blue-100', 'description' => 'Riding & Work'],
            ['name' => 'Sheep', 'icon' => 'fas fa-sheep', 'color' => 'bg-yellow-100', 'description' => 'Wool & Meat'],
            ['name' => 'Pigs', 'icon' => 'fas fa-pig', 'color' => 'bg-purple-100', 'description' => 'Various Breeds'],
            ['name' => 'Poultry', 'icon' => 'fas fa-kiwi-bird', 'color' => 'bg-red-100', 'description' => 'Chickens & More'],
            ['name' => 'Goats', 'icon' => 'fas fa-goat', 'color' => 'bg-indigo-100', 'description' => 'Meat & Dairy'],
            ['name' => 'Exotics', 'icon' => 'fas fa-feather', 'color' => 'bg-pink-100', 'description' => 'Bison, Elk, etc.'],
            ['name' => 'Equipment', 'icon' => 'fas fa-egg', 'color' => 'bg-gray-100', 'description' => 'Feed & Supplies'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
