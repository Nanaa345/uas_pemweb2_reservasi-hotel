<?php

namespace App\Http\Controllers\Admin;

use App\Exports\BookingsExport;
use App\Http\Controllers\Controller;
use App\Mail\BookingMail;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['guest', 'user', 'rooms']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('guest', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $summaryQuery = Booking::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $summaryQuery->where(function ($subQuery) use ($search) {
                $subQuery->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('guest', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        $bookingCount = (clone $summaryQuery)->count();
        $pendingCount = (clone $summaryQuery)->where('status', 'pending')->count();
        $checkedInCount = (clone $summaryQuery)->where('status', 'checked_in')->count();
        $checkedOutCount = (clone $summaryQuery)->where('status', 'checked_out')->count();
        $monthlyRevenue = Booking::where('status', 'checked_out')
            ->whereYear('check_out_date', now()->year)
            ->whereMonth('check_out_date', now()->month)
            ->sum('total_price');

        return view('admin.bookings.index', compact(
            'bookings',
            'bookingCount',
            'pendingCount',
            'checkedInCount',
            'checkedOutCount',
            'monthlyRevenue'
        ));
    }

    public function create()
    {
        $guests = Guest::orderBy('name')->get();
        $roomTypes = RoomType::with(['rooms' => function ($q) {
            $q->where('status', 'available')->orderBy('room_number');
        }])->orderBy('name')->get();

        return view('admin.bookings.create', compact('guests', 'roomTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'rooms' => 'required|array|min:1',
            'rooms.*' => 'exists:rooms,id',
        ]);

        $booking = DB::transaction(function () use ($request) {
            $rooms = Room::with('roomType')
                ->whereIn('id', $request->rooms)
                ->lockForUpdate()
                ->get();

            if ($rooms->count() !== count($request->rooms)) {
                throw ValidationException::withMessages([
                    'rooms' => 'Beberapa kamar tidak ditemukan.',
                ]);
            }

            foreach ($rooms as $room) {
                if ($room->status !== 'available') {
                    throw ValidationException::withMessages([
                        'rooms' => "Kamar {$room->room_number} tidak tersedia.",
                    ]);
                }
            }

            $checkInDate = Carbon::parse($request->check_in_date);
            $checkOutDate = Carbon::parse($request->check_out_date);

            $conflictingRooms = $this->findConflictingRoomNumbers($rooms->pluck('id')->all(), $checkInDate, $checkOutDate);

            if (! empty($conflictingRooms)) {
                throw ValidationException::withMessages([
                    'rooms' => 'Kamar ' . implode(', ', $conflictingRooms) . ' sudah dibooking pada rentang tanggal tersebut.',
                ]);
            }

            $days = max($checkInDate->diffInDays($checkOutDate), 1);

            $totalPrice = $rooms->sum(function (Room $room) use ($days) {
                return $room->roomType->price * $days;
            });

            $bookingCode = 'BK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $booking = Booking::create([
                'guest_id' => $request->guest_id,
                'user_id' => Auth::id(),
                'booking_code' => $bookingCode,
                'check_in_date' => $request->check_in_date,
                'check_out_date' => $request->check_out_date,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            $booking->rooms()->attach($rooms->pluck('id')->all());

            Room::whereIn('id', $rooms->pluck('id'))
                ->update(['status' => 'booked']);

            return $booking;
        });

        $booking->load(['guest', 'user', 'rooms.roomType']);

        if ($booking->guest?->email) {
            Mail::to($booking->guest->email)->send(new BookingMail($booking));
        }

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Booking berhasil dibuat.');
    }

    public function show(Booking $booking)
    {
        $booking->load(['guest', 'user', 'rooms.roomType']);

        $qrCodeSvg = QrCode::format('svg')
            ->size(200)
            ->errorCorrection('M')
            ->generate(route('admin.bookings.show', $booking));

        return view('admin.bookings.show', compact('booking', 'qrCodeSvg'));
    }

    public function edit(Booking $booking)
    {
        $guests = Guest::orderBy('name')->get();
        $roomTypes = RoomType::with(['rooms' => function ($q) {
            $q->orderBy('room_number');
        }])->orderBy('name')->get();
        $rooms = Room::with('roomType')->orderBy('room_number')->get();

        return view('admin.bookings.edit', compact('booking', 'guests', 'roomTypes', 'rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'status' => 'required|in:pending,checked_in,checked_out',
            'rooms' => 'required|array|min:1',
            'rooms.*' => 'exists:rooms,id',
        ]);

        DB::transaction(function () use ($request, $booking) {
            $previousRoomIds = $booking->rooms()->pluck('rooms.id')->all();

            $rooms = Room::with('roomType')
                ->whereIn('id', $request->rooms)
                ->lockForUpdate()
                ->get();

            if ($rooms->count() !== count($request->rooms)) {
                throw ValidationException::withMessages([
                    'rooms' => 'Beberapa kamar tidak ditemukan.',
                ]);
            }

            foreach ($rooms as $room) {
                if ($room->status !== 'available' && ! $booking->rooms->contains($room->id)) {
                    throw ValidationException::withMessages([
                        'rooms' => "Kamar {$room->room_number} tidak tersedia.",
                    ]);
                }
            }

            $checkInDate = Carbon::parse($request->check_in_date);
            $checkOutDate = Carbon::parse($request->check_out_date);

            $conflictingRooms = $this->findConflictingRoomNumbers(
                $rooms->pluck('id')->all(),
                $checkInDate,
                $checkOutDate,
                $booking
            );

            if (! empty($conflictingRooms)) {
                throw ValidationException::withMessages([
                    'rooms' => 'Kamar ' . implode(', ', $conflictingRooms) . ' sudah dibooking pada rentang tanggal tersebut.',
                ]);
            }

            $days = max($checkInDate->diffInDays($checkOutDate), 1);

            $totalPrice = $rooms->sum(function (Room $room) use ($days) {
                return $room->roomType->price * $days;
            });

            $booking->update([
                'guest_id' => $request->guest_id,
                'check_in_date' => $request->check_in_date,
                'check_out_date' => $request->check_out_date,
                'status' => $request->status,
                'total_price' => $totalPrice,
            ]);

            $selectedRoomIds = $rooms->pluck('id')->all();
            $removedRoomIds = array_values(array_diff($previousRoomIds, $selectedRoomIds));

            $booking->rooms()->sync($selectedRoomIds);

            if (! empty($removedRoomIds)) {
                Room::whereIn('id', $removedRoomIds)->update(['status' => 'available']);
            }

            $nextRoomStatus = match ($request->status) {
                'checked_in' => 'occupied',
                'checked_out' => 'available',
                default => 'booked',
            };

            Room::whereIn('id', $selectedRoomIds)->update(['status' => $nextRoomStatus]);

            if ($request->status === 'checked_out') {
                Room::whereIn('id', $selectedRoomIds)->update(['status' => 'available']);
            }
        });

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $booking->rooms()->update(['status' => 'available']);
            $booking->rooms()->detach();
            $booking->delete();
        });

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking berhasil dihapus.');
    }

    public function roomPrices(Request $request)
    {
        $roomIds = $request->room_ids;
        $checkIn = $request->check_in_date;
        $checkOut = $request->check_out_date;

        if (empty($roomIds) || empty($checkIn) || empty($checkOut)) {
            return response()->json(['total' => 0]);
        }

        $rooms = Room::with('roomType')->whereIn('id', $roomIds)->get();

        $days = max(Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut)), 1);
        $total = 0;

        foreach ($rooms as $room) {
            $total += $room->roomType->price * $days;
        }

        return response()->json(['total' => $total]);
    }

    public function exportExcel()
    {
        return Excel::download(new BookingsExport, 'bookings-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $bookings = Booking::with(['guest', 'rooms.roomType'])->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('admin.bookings.pdf-all', compact('bookings'));
        return $pdf->download('bookings-' . now()->format('Y-m-d') . '.pdf');
    }

    public function checkin(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'Booking hanya bisa di-check in dari status pending.',
            ]);
        }

        if ($booking->rooms()->where('status', '!=', 'booked')->exists()) {
            throw ValidationException::withMessages([
                'rooms' => 'Ada kamar booking yang tidak siap untuk check-in. Silakan cek data kamar terlebih dahulu.',
            ]);
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'checked_in']);
            $booking->rooms()->update(['status' => 'occupied']);
        });

        return back()->with('success', 'Check-in berhasil untuk booking ' . $booking->booking_code);
    }

    public function checkout(Booking $booking)
    {
        if ($booking->status !== 'checked_in') {
            throw ValidationException::withMessages([
                'status' => 'Booking hanya bisa di-check out dari status check in.',
            ]);
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'checked_out']);
            $booking->rooms()->update(['status' => 'available']);
        });

        return back()->with('success', 'Check-out berhasil untuk booking ' . $booking->booking_code);
    }

    public function printPdf(Booking $booking)
    {
        $booking->load(['guest', 'user', 'rooms.roomType']);

        $qrCodeSvg = QrCode::format('svg')
            ->size(200)
            ->errorCorrection('M')
            ->generate(route('admin.bookings.show', $booking));

        $pdf = Pdf::loadView('admin.bookings.pdf', compact('booking', 'qrCodeSvg'));

        return $pdf->download('booking-' . $booking->booking_code . '.pdf');
    }

    private function findConflictingRoomNumbers(array $roomIds, Carbon $checkInDate, Carbon $checkOutDate, ?Booking $ignoreBooking = null): array
    {
        if (empty($roomIds)) {
            return [];
        }

        return Room::query()
            ->whereIn('id', $roomIds)
            ->whereHas('bookings', function ($bookingQuery) use ($checkInDate, $checkOutDate, $ignoreBooking) {
                $bookingQuery->when($ignoreBooking, function ($query) use ($ignoreBooking) {
                    $query->whereKeyNot($ignoreBooking->getKey());
                })->where(function ($dateQuery) use ($checkInDate, $checkOutDate) {
                    $dateQuery->whereDate('check_in_date', '<', $checkOutDate->toDateString())
                        ->whereDate('check_out_date', '>', $checkInDate->toDateString());
                });
            })
            ->pluck('room_number')
            ->all();
    }
}
