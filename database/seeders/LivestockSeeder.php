<?php

namespace Database\Seeders;

use App\Models\Livestock;
use App\Models\Breed;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LivestockSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id')->toArray();
        $breeds = Breed::pluck('id')->toArray();

        if (empty($categories) || empty($breeds)) {
            $this->command->warn('⚠️ Please seed categories and breeds first.');
            return;
        }

        $sampleLivestocks = [
            [
                'name' => 'Healthy Angus Heifers',
                'description' => 'Strong Angus heifers, well-fed and ready for breeding.',
                'main_vaccines' => 'FMD, LSD, Brucellosis',
                'age' => 3,
                'weight' => 450,
                'gender' => 'Female',
                'price' => 55000,
                'county' => 'Nakuru',
                'availability_status' => 'available',
                'health_status' => 'Healthy',
                'is_featured' => true,
            ],
            [
                'name' => 'Pure Boer Goats',
                'description' => 'Excellent Boer goats with great genetic background, ideal for breeding and meat.',
                'main_vaccines' => 'Anthrax, Brucellosis',
                'age' => 2,
                'weight' => 70,
                'gender' => 'Male',
                'price' => 18000,
                'county' => 'Eldoret',
                'availability_status' => 'available',
                'health_status' => 'Healthy',
                'is_featured' => false,
            ],
            [
                'name' => 'Proven Dorset Ewes',
                'description' => 'Grass-fed Dorset ewes with lambs, raised in optimal farm conditions.',
                'main_vaccines' => 'CBPP, Rift Valley Fever',
                'age' => 4,
                'weight' => 80,
                'gender' => 'Female',
                'price' => 25000,
                'county' => 'Nyeri',
                'availability_status' => 'available',
                'health_status' => 'Healthy',
                'is_featured' => true,
            ],
            [
                'name' => 'Quarter Horses',
                'description' => 'Well-trained Quarter horses suitable for riding and farm work.',
                'main_vaccines' => 'Rabies, Tetanus',
                'age' => 5,
                'weight' => 400,
                'gender' => 'Male',
                'price' => 120000,
                'county' => 'Machakos',
                'availability_status' => 'available',
                'health_status' => 'Healthy',
                'is_featured' => false,
            ],
        ];

        foreach ($sampleLivestocks as $data) {
            Livestock::create([
                'user_id' => 1, // Assuming a default user exists
                'category_id' => $categories[array_rand($categories)],
                'breed_id' => $breeds[array_rand($breeds)],
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . uniqid(),
                'description' => $data['description'],
                'main_vaccines' => $data['main_vaccines'],
                'age' => $data['age'],
                'weight' => $data['weight'],
                'gender' => $data['gender'],
                'price' => $data['price'],
                'county' => $data['county'],
                'availability_status' => $data['availability_status'],
                'health_status' => $data['health_status'],
                'is_featured' => $data['is_featured'],
                'cover_image' => 'livestocks/default.jpg',
                'gallery_images' => json_encode([
                    'livestock_gallery/sample1.jpg',
                    'livestock_gallery/sample2.jpg',
                ]),
            ]);
        }

        $this->command->info('✅ Livestock seeded successfully with matching migration fields!');
    }
}
