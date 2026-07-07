<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Administrator',
            'email' => 'admin@hotel.test',
            'password' => Hash::make('password'),
        ]);

        $petugas = User::factory()->petugas()->create([
            'name' => 'Petugas Resepsionis',
            'email' => 'petugas@hotel.test',
            'password' => Hash::make('password'),
        ]);

        $roomTypes = RoomType::factory()->count(4)->create();

        $rooms = Room::factory()
            ->count(20)
            ->state(function () use ($roomTypes) {
                return [
                    'room_type_id' => $roomTypes->random()->id,
                ];
            })
            ->create();

        $guests = Guest::factory()->count(12)->create();

        $bookings = Booking::factory()
            ->count(15)
            ->state(function () use ($guests, $admin, $petugas) {
                $checkInDate = now()->addDays(rand(1, 30));
                return [
                    'guest_id' => $guests->random()->id,
                    'user_id' => fake()->randomElement([$admin->id, $petugas->id]),
                    'check_in_date' => $checkInDate->toDateString(),
                    'check_out_date' => $checkInDate->copy()->addDays(rand(1, 7))->toDateString(),
                ];
            })
            ->create();

        foreach ($bookings as $booking) {
            $selectedRooms = $rooms->random(rand(1, 3));
            $booking->rooms()->attach($selectedRooms->pluck('id')->all());

            $selectedRooms->each(function (Room $room) {
                $room->update([
                    'status' => fake()->randomElement(['booked', 'occupied']),
                ]);
            });
        }

        ActivityLog::factory()
            ->count(25)
            ->state(function () use ($admin, $petugas) {
                return [
                    'user_id' => fake()->randomElement([$admin->id, $petugas->id]),
                    'created_at' => now()->subMinutes(rand(1, 1440)),
                ];
            })
            ->create();
    }
}
