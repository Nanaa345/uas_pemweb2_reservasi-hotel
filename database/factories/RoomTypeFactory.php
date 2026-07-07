<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\RoomType>
 */
class RoomTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Standard', 'Deluxe', 'Suite', 'Family', 'Executive']),
            'description' => fake()->sentence(10),
            'price' => fake()->randomFloat(2, 250000, 1500000),
        ];
    }
}