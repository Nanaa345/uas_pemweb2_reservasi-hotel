<?php

namespace Database\Factories;

use App\Models\Guest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        $checkInDate = fake()->dateTimeBetween('-30 days', '+30 days');
        $checkOutDate = Carbon::instance($checkInDate)->addDays(fake()->numberBetween(1, 7));

        return [
            'guest_id' => Guest::factory(),
            'user_id' => User::factory(),
            'booking_code' => 'BK-' . now()->format('Ymd') . '-' . fake()->unique()->numberBetween(1000, 9999),
            'check_in_date' => Carbon::instance($checkInDate)->toDateString(),
            'check_out_date' => $checkOutDate->toDateString(),
            'total_price' => fake()->randomFloat(2, 250000, 8000000),
            'status' => fake()->randomElement(['pending', 'checked_in', 'checked_out']),
        ];
    }
}