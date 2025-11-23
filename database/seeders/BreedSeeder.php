<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Breed;
use App\Models\Category;

class BreedSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id')->toArray();

        if (empty($categories)) {
            $this->command->warn('⚠️ Please seed categories first.');
            return;
        }

        $breeds = [
            ['name' => 'Angus', 'description' => 'Popular beef cattle known for quality meat.'],
            ['name' => 'Dorset', 'description' => 'Sheep breed known for lambing ability and quality wool.'],
            ['name' => 'Boer', 'description' => 'Goat breed prized for meat production.'],
            ['name' => 'Quarter Horse', 'description' => 'Versatile horse breed known for speed and temperament.'],
        ];

        foreach ($breeds as $breed) {
            Breed::create([
                'category_id' => $categories[array_rand($categories)],
                'name' => $breed['name'],
                'description' => $breed['description'],
            ]);
        }

        $this->command->info('✅ Breeds seeded successfully!');
    }
}
