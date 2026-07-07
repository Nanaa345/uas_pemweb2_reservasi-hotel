<?php

namespace Tests\Feature\Admin;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_booking_page(): void
    {
        $response = $this->get(route('admin.bookings.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_petugas_can_access_booking_page(): void
    {
        $user = User::factory()->petugas()->create();

        $response = $this->actingAs($user)->get(route('admin.bookings.index'));

        $response->assertOk();
    }

    public function test_booking_can_be_created_and_rooms_marked_booked(): void
    {
        Mail::fake();

        $user = User::factory()->petugas()->create();
        $guest = Guest::factory()->create();
        $roomType = RoomType::factory()->create(['price' => 350000]);
        $room = Room::factory()->create([
            'room_type_id' => $roomType->id,
            'status' => 'available',
        ]);

        $response = $this->actingAs($user)->post(route('admin.bookings.store'), [
            'guest_id' => $guest->id,
            'check_in_date' => '2026-07-10',
            'check_out_date' => '2026-07-12',
            'rooms' => [$room->id],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'guest_id' => $guest->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('booking_room', [
            'room_id' => $room->id,
        ]);

        $this->assertSame('booked', $room->fresh()->status);
    }

    public function test_overlapping_booking_is_rejected(): void
    {
        Mail::fake();

        $user = User::factory()->petugas()->create();
        $guestOne = Guest::factory()->create();
        $guestTwo = Guest::factory()->create();
        $roomType = RoomType::factory()->create(['price' => 450000]);
        $room = Room::factory()->create([
            'room_type_id' => $roomType->id,
            'status' => 'available',
        ]);

        $firstBooking = Booking::create([
            'guest_id' => $guestOne->id,
            'user_id' => $user->id,
            'booking_code' => 'BK-20260703-AAAA',
            'check_in_date' => '2026-07-10',
            'check_out_date' => '2026-07-12',
            'total_price' => 900000,
            'status' => 'pending',
        ]);
        $firstBooking->rooms()->attach($room->id);

        $room->update(['status' => 'available']);

        $response = $this->actingAs($user)
            ->from(route('admin.bookings.create'))
            ->post(route('admin.bookings.store'), [
                'guest_id' => $guestTwo->id,
                'check_in_date' => '2026-07-11',
                'check_out_date' => '2026-07-13',
                'rooms' => [$room->id],
            ]);

        $response->assertRedirect(route('admin.bookings.create'));
        $response->assertSessionHasErrors('rooms');
    }

    public function test_checkin_and_checkout_follow_valid_transitions(): void
    {
        $user = User::factory()->petugas()->create();
        $guest = Guest::factory()->create();
        $roomType = RoomType::factory()->create(['price' => 500000]);
        $room = Room::factory()->create([
            'room_type_id' => $roomType->id,
            'status' => 'booked',
        ]);
        $booking = Booking::create([
            'guest_id' => $guest->id,
            'user_id' => $user->id,
            'booking_code' => 'BK-20260703-BBBB',
            'check_in_date' => '2026-07-14',
            'check_out_date' => '2026-07-16',
            'total_price' => 1000000,
            'status' => 'pending',
        ]);
        $booking->rooms()->attach($room->id);

        $checkInResponse = $this->actingAs($user)->post(route('admin.bookings.checkin', $booking));
        $checkInResponse->assertRedirect();
        $this->assertSame('checked_in', $booking->fresh()->status);
        $this->assertSame('occupied', $room->fresh()->status);

        $checkOutResponse = $this->actingAs($user)->post(route('admin.bookings.checkout', $booking));
        $checkOutResponse->assertRedirect();
        $this->assertSame('checked_out', $booking->fresh()->status);
        $this->assertSame('available', $room->fresh()->status);
    }

    public function test_export_routes_are_downloadable_for_admin(): void
    {
        $user = User::factory()->admin()->create();

        $excelResponse = $this->actingAs($user)->get(route('admin.bookings.export-excel'));
        $excelResponse->assertOk();
        $excelResponse->assertHeader('content-disposition');

        $pdfResponse = $this->actingAs($user)->get(route('admin.bookings.export-pdf'));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-disposition');
    }
}
