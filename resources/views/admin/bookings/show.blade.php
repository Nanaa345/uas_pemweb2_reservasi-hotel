@extends('layouts.admin')

@section('title', 'Detail Booking - ' . $booking->booking_code)

@section('content')
<div class="max-w-4xl mx-auto">
    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Detail Booking</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $booking->booking_code }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
            <a href="{{ route('admin.bookings.print-pdf', $booking) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Download PDF
            </a>
            <a href="{{ route('admin.bookings.edit', $booking) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-blue-700 transition-colors duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Informasi Tamu</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nama Tamu</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white mt-1">{{ $booking->guest->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">NIK</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white mt-1">{{ $booking->guest->nik }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white mt-1">{{ $booking->guest->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Telepon</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white mt-1">{{ $booking->guest->phone }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Alamat</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-white mt-1">{{ $booking->guest->address }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Detail Kamar</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($booking->rooms as $room)
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-800 dark:text-white">Kamar {{ $room->room_number }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $room->roomType->name }}</p>
                            </div>
                            <span class="text-sm font-semibold text-gray-800 dark:text-white">Rp {{ number_format($room->roomType->price, 0, ',', '.') }}/malam</span>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Harga</p>
                        <p class="text-lg font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Status</h3>
                </div>
                <div class="p-6">
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
                            'checked_in' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
                            'checked_out' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                        ];
                        $statusLabels = [
                            'pending' => 'Pending',
                            'checked_in' => 'Check In',
                            'checked_out' => 'Check Out',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                    </span>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">QR Code</h3>
                </div>
                <div class="p-6 flex justify-center">
                    <div class="bg-white p-2 rounded-lg">
                        {!! $qrCodeSvg !!}
                    </div>
                </div>
                <div class="px-6 pb-4 text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Scan untuk verifikasi check-in</p>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Info Booking</h3>
                </div>
                <div class="p-6 space-y-3">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Check In</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-white mt-0.5">{{ $booking->check_in_date->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Check Out</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-white mt-0.5">{{ $booking->check_out_date->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Petugas</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-white mt-0.5">{{ $booking->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Dibuat</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-white mt-0.5">{{ $booking->created_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="flex space-x-3">
                @if($booking->status === 'pending')
                <form action="{{ route('admin.bookings.checkin', $booking) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-green-700 transition-colors duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Check In
                    </button>
                </form>
                @endif
                @if($booking->status === 'checked_in')
                <form action="{{ route('admin.bookings.checkout', $booking) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg text-sm font-medium text-white hover:bg-blue-700 transition-colors duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Check Out
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
