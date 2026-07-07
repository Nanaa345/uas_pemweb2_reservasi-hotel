<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $bookedRooms = Room::where('status', 'booked')->count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $totalGuests = Guest::count();
        $totalBookings = Booking::count();
        $activeBookings = Booking::whereIn('status', ['pending', 'checked_in'])->count();
        $pendingCheckin = Booking::where('status', 'pending')->count();
        $checkedOutBookings = Booking::where('status', 'checked_out')->count();
        $totalRevenue = Booking::where('status', 'checked_out')->sum('total_price');
        $monthlyRevenue = Booking::where('status', 'checked_out')
            ->whereYear('check_out_date', Carbon::now()->year)
            ->whereMonth('check_out_date', Carbon::now()->month)
            ->sum('total_price');

        $recentBookings = Booking::with('guest')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $monthlyLabels = [];
        $monthlyCounts = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $date->format('M Y');
            $monthlyCounts[] = Booking::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }

        return view('admin.dashboard.index', compact(
            'totalRooms',
            'availableRooms',
            'bookedRooms',
            'occupiedRooms',
            'totalGuests',
            'totalBookings',
            'activeBookings',
            'pendingCheckin',
            'checkedOutBookings',
            'totalRevenue',
            'monthlyRevenue',
            'recentBookings',
            'monthlyLabels',
            'monthlyCounts'
        ));
    }
}
