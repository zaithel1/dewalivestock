<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = \App\Models\Category::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
            'icon' => 'fas fa-question', // default icon
            'color' => 'bg-gray-100', // default color
            'description' => $this->faker->sentence(4),
        ];
    }
}
