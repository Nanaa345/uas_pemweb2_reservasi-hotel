<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $totalRooms = \App\Models\Room::count() ?: 1;
    $availableRooms = \App\Models\Room::where('status', 'available')->count();
    $bookedRooms = \App\Models\Room::where('status', 'booked')->count();
    $occupiedRooms = \App\Models\Room::where('status', 'occupied')->count();
    
    $recentBookings = \App\Models\Booking::with('rooms')
        ->orderBy('created_at', 'desc')
        ->take(3)
        ->get();

    return view('welcome', compact('totalRooms', 'availableRooms', 'bookedRooms', 'occupiedRooms', 'recentBookings'));
});

Route::middleware(['auth'])->get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard');

Route::middleware(['auth', 'role:admin,petugas'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('room-types', RoomTypeController::class)->except(['show']);
    Route::resource('rooms', RoomController::class)->except(['show']);
    Route::resource('guests', GuestController::class)->except(['show']);

    Route::post('/bookings/room-prices', [BookingController::class, 'roomPrices'])->name('bookings.room-prices');
    Route::post('/bookings/{booking}/checkin', [BookingController::class, 'checkin'])->name('bookings.checkin');
    Route::post('/bookings/{booking}/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');
    Route::get('/bookings/{booking}/print-pdf', [BookingController::class, 'printPdf'])->name('bookings.print-pdf');
    Route::get('/bookings/export-excel', [BookingController::class, 'exportExcel'])->name('bookings.export-excel');
    Route::get('/bookings/export-pdf', [BookingController::class, 'exportPdf'])->name('bookings.export-pdf');
    Route::resource('bookings', BookingController::class);
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
