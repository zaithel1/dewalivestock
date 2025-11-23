<?php

namespace Database\Factories;

use App\Models\SafetyTip;
use Illuminate\Database\Eloquent\Factories\Factory;

class SafetyTipFactory extends Factory
{
    protected $model = SafetyTip::class;

    public function definition()
    {
        return [
            'tip' => $this->faker->sentence(8), // Generate random safety tips
        ];
    }
}
