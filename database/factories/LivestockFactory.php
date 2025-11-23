<?php

namespace Database\Factories;

use App\Models\Breed;
use App\Models\Category;
use App\Models\Livestock;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LivestockFactory extends Factory
{
    protected $model = Livestock::class;

    public function definition(): array
    {
        $locations = ['Nakuru', 'Eldoret', 'Kisumu', 'Nairobi', 'Meru', 'Nyeri', 'Machakos'];
        $conditions = ['Healthy', 'Average', 'Weak'];

        $name = ucfirst($this->faker->words(3, true)); // e.g., "Strong Dairy Cow"

        return [
            'user_id' => 1, // 👈 Make sure a user exists in the seeder
            'category_id' => Category::factory(),
            'breed_id' => Breed::factory(),
            'name' => $name,
            'slug' => Str::slug($name . '-' . $this->faker->unique()->randomNumber(6)),
            'description' => $this->faker->paragraph(4),
            'main_vaccines' => $this->faker->randomElement([
                'FMD, LSD, Brucellosis',
                'CBPP, Rift Valley Fever',
                'Newcastle, Gumboro',
                'Rabies, Anthrax',
                'Coccidiosis, Enterotoxemia',
            ]),
            'age' => $this->faker->numberBetween(1, 10), // years
            'weight' => $this->faker->numberBetween(150, 700), // kg
            'gender' => $this->faker->randomElement(['Male', 'Female']),
            'price' => $this->faker->numberBetween(10000, 120000),
            'county' => $this->faker->randomElement($locations),
            'availability_status' => 'available',
            'health_status' => $this->faker->randomElement($conditions),
            'is_featured' => $this->faker->boolean(15), // 15% chance to be featured
            'cover_image' => 'livestocks/default.jpg',
            'gallery_images' => json_encode([
                'livestock_gallery/sample1.jpg',
                'livestock_gallery/sample2.jpg',
            ]),
        ];
    }
}
