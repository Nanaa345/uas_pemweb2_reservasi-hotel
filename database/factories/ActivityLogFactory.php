<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'activity' => fake()->randomElement(['Create', 'Update', 'Delete', 'Login', 'Logout']),
            'description' => fake()->sentence(12),
            'created_at' => now(),
        ];
    }
}
