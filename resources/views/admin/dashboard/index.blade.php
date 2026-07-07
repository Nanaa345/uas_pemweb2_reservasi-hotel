@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Kamar -->
        <div class="group rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 p-5 transition-all duration-200 hover:shadow-lg hover:shadow-stone-200/50 dark:hover:shadow-stone-900/50 hover:border-stone-300 dark:hover:border-stone-700">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-stone-500 dark:text-stone-400 uppercase tracking-wide">Total Kamar</p>
                    <p class="mt-2 text-3xl font-bold text-stone-900 dark:text-stone-100">{{ $totalRooms }}</p>
                </div>
                <div class="h-11 w-11 rounded-xl bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center ring-1 ring-amber-100 dark:ring-amber-500/20 group-hover:bg-amber-100 dark:group-hover:bg-amber-500/15 transition-colors">
                    <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015A3.001 3.001 0 0 0 21 9.349"/></svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-600 dark:text-emerald-400">
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941"/></svg>
                    {{ $availableRooms }} tersedia
                </span>
            </div>
        </div>

        <!-- Total Tamu -->
        <div class="group rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 p-5 transition-all duration-200 hover:shadow-lg hover:shadow-stone-200/50 dark:hover:shadow-stone-900/50 hover:border-stone-300 dark:hover:border-stone-700">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-stone-500 dark:text-stone-400 uppercase tracking-wide">Total Tamu</p>
                    <p class="mt-2 text-3xl font-bold text-stone-900 dark:text-stone-100">{{ $totalGuests }}</p>
                </div>
                <div class="h-11 w-11 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center ring-1 ring-emerald-100 dark:ring-emerald-500/20 group-hover:bg-emerald-100 dark:group-hover:bg-emerald-500/15 transition-colors">
                    <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="inline-flex items-center gap-1 text-xs font-medium text-stone-500 dark:text-stone-400">
                    {{ $totalBookings }} booking total
                </span>
            </div>
        </div>

        <!-- Booking Aktif -->
        <div class="group rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 p-5 transition-all duration-200 hover:shadow-lg hover:shadow-stone-200/50 dark:hover:shadow-stone-900/50 hover:border-stone-300 dark:hover:border-stone-700">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-stone-500 dark:text-stone-400 uppercase tracking-wide">Booking Aktif</p>
                    <p class="mt-2 text-3xl font-bold text-stone-900 dark:text-stone-100">{{ $activeBookings }}</p>
                </div>
                <div class="h-11 w-11 rounded-xl bg-sky-50 dark:bg-sky-500/10 flex items-center justify-center ring-1 ring-sky-100 dark:ring-sky-500/20 group-hover:bg-sky-100 dark:group-hover:bg-sky-500/15 transition-colors">
                    <svg class="h-5 w-5 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="inline-flex items-center gap-1 text-xs font-medium {{ $pendingCheckin > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                    {{ $pendingCheckin }} menunggu check-in
                </span>
            </div>
        </div>

        <!-- Pendapatan -->
        <div class="group rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 p-5 transition-all duration-200 hover:shadow-lg hover:shadow-stone-200/50 dark:hover:shadow-stone-900/50 hover:border-stone-300 dark:hover:border-stone-700">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-stone-500 dark:text-stone-400 uppercase tracking-wide">Pendapatan</p>
                    <p class="mt-2 text-2xl font-bold text-stone-900 dark:text-stone-100">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="h-11 w-11 rounded-xl bg-violet-50 dark:bg-violet-500/10 flex items-center justify-center ring-1 ring-violet-100 dark:ring-violet-500/20 group-hover:bg-violet-100 dark:group-hover:bg-violet-500/15 transition-colors">
                    <svg class="h-5 w-5 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659 1.171-1.171a4.5 4.5 0 0 1 6.364 0l.383.383a4.5 4.5 0 0 1 0 6.364l-1.414 1.414a4.5 4.5 0 0 1-6.364 0l-.383-.383a4.5 4.5 0 0 1 0-6.364L9.5 9.5"/></svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="inline-flex items-center gap-1 text-xs font-medium text-stone-500 dark:text-stone-400">
                    {{ $totalBookings }} transaksi
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="group rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 p-5 transition-all duration-200 hover:shadow-lg hover:shadow-stone-200/50 dark:hover:shadow-stone-900/50 hover:border-stone-300 dark:hover:border-stone-700">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-stone-500 dark:text-stone-400 uppercase tracking-wide">Total Booking</p>
                    <p class="mt-2 text-3xl font-bold text-stone-900 dark:text-stone-100">{{ $totalBookings }}</p>
                </div>
                <div class="h-11 w-11 rounded-xl bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center ring-1 ring-amber-100 dark:ring-amber-500/20">
                    <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="inline-flex items-center gap-1 text-xs font-medium text-stone-500 dark:text-stone-400">Semua booking tercatat</span>
            </div>
        </div>

        <div class="group rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 p-5 transition-all duration-200 hover:shadow-lg hover:shadow-stone-200/50 dark:hover:shadow-stone-900/50 hover:border-stone-300 dark:hover:border-stone-700">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-stone-500 dark:text-stone-400 uppercase tracking-wide">Pending</p>
                    <p class="mt-2 text-3xl font-bold text-stone-900 dark:text-stone-100">{{ $pendingCheckin }}</p>
                </div>
                <div class="h-11 w-11 rounded-xl bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center ring-1 ring-amber-100 dark:ring-amber-500/20">
                    <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="inline-flex items-center gap-1 text-xs font-medium text-stone-500 dark:text-stone-400">Menunggu proses check-in</span>
            </div>
        </div>

        <div class="group rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 p-5 transition-all duration-200 hover:shadow-lg hover:shadow-stone-200/50 dark:hover:shadow-stone-900/50 hover:border-stone-300 dark:hover:border-stone-700">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-stone-500 dark:text-stone-400 uppercase tracking-wide">Check In</p>
                    <p class="mt-2 text-3xl font-bold text-stone-900 dark:text-stone-100">{{ $activeBookings - $pendingCheckin }}</p>
                </div>
                <div class="h-11 w-11 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center ring-1 ring-emerald-100 dark:ring-emerald-500/20">
                    <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="inline-flex items-center gap-1 text-xs font-medium text-stone-500 dark:text-stone-400">Sedang menginap</span>
            </div>
        </div>

        <div class="group rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 p-5 transition-all duration-200 hover:shadow-lg hover:shadow-stone-200/50 dark:hover:shadow-stone-900/50 hover:border-stone-300 dark:hover:border-stone-700">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium text-stone-500 dark:text-stone-400 uppercase tracking-wide">Pendapatan Bulan Ini</p>
                    <p class="mt-2 text-2xl font-bold text-stone-900 dark:text-stone-100">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="h-11 w-11 rounded-xl bg-violet-50 dark:bg-violet-500/10 flex items-center justify-center ring-1 ring-violet-100 dark:ring-violet-500/20">
                    <svg class="h-5 w-5 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659 1.171-1.171a4.5 4.5 0 0 1 6.364 0l.383.383a4.5 4.5 0 0 1 0 6.364l-1.414 1.414a4.5 4.5 0 0 1-6.364 0l-.383-.383a4.5 4.5 0 0 1 0-6.364L9.5 9.5"/></svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5">
                <span class="inline-flex items-center gap-1 text-xs font-medium text-stone-500 dark:text-stone-400">Checkout di bulan berjalan</span>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 p-6">
            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Grafik Reservasi Bulanan</h3>
            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Jumlah booking per bulan</p>
            <div class="mt-4" style="height: 260px;">
                <canvas id="bookingChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 p-6">
            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Status Kamar</h3>
            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Distribusi kamar saat ini</p>
            <div class="mt-4 flex items-center justify-center" style="height: 260px;">
                <canvas id="roomChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Bookings Table -->
    <div class="rounded-2xl border border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 overflow-hidden">
        <div class="px-6 py-5 border-b border-stone-100 dark:border-stone-800">
            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Booking Terbaru</h3>
            <p class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">Reservasi yang baru masuk</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-stone-100 dark:border-stone-800">
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Tamu</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Check In</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Check Out</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-[11px] font-semibold text-stone-500 dark:text-stone-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                    @forelse($recentBookings as $booking)
                    <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="text-sm font-mono font-semibold text-amber-600 dark:text-amber-400">{{ $booking->booking_code }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-stone-700 dark:text-stone-300">{{ $booking->guest->name }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-stone-500 dark:text-stone-400">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-stone-500 dark:text-stone-400">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-stone-900 dark:text-stone-100">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusStyles = [
                                    'pending' => 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 ring-1 ring-amber-200 dark:ring-amber-500/20',
                                    'checked_in' => 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/20',
                                    'checked_out' => 'bg-stone-100 dark:bg-stone-800 text-stone-600 dark:text-stone-400 ring-1 ring-stone-200 dark:ring-stone-700',
                                ];
                                $statusLabels = [
                                    'pending' => 'Pending',
                                    'checked_in' => 'Check In',
                                    'checked_out' => 'Check Out',
                                ];
                            @endphp
                            <span class="inline-flex items-center rounded-lg px-2.5 py-1 text-xs font-medium {{ $statusStyles[$booking->status] ?? 'bg-stone-100 text-stone-600' }}">
                                {{ $statusLabels[$booking->status] ?? $booking->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="h-12 w-12 rounded-2xl bg-stone-100 dark:bg-stone-800 flex items-center justify-center mb-3">
                                    <svg class="h-6 w-6 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                                </div>
                                <p class="text-sm text-stone-500 dark:text-stone-400">Belum ada data booking</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#a8a29e' : '#78716c';
    const gridColor = isDark ? '#292524' : '#f5f5f4';

    const bookingCtx = document.getElementById('bookingChart').getContext('2d');
    new Chart(bookingCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyLabels) !!},
            datasets: [{
                label: 'Jumlah Booking',
                data: {!! json_encode($monthlyCounts) !!},
                borderColor: '#d97706',
                backgroundColor: function(context) {
                    const chart = context.chart;
                    const {ctx, chartArea} = chart;
                    if (!chartArea) return null;
                    const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                    gradient.addColorStop(0, 'rgba(217, 119, 6, 0.15)');
                    gradient.addColorStop(1, 'rgba(217, 119, 6, 0)');
                    return gradient;
                },
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#d97706',
                pointBorderColor: isDark ? '#292524' : '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                borderWidth: 2.5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: textColor, stepSize: 1, font: { size: 11 } },
                    grid: { color: gridColor, drawBorder: false }
                },
                x: {
                    ticks: { color: textColor, font: { size: 11 } },
                    grid: { display: false }
                }
            }
        }
    });

    const roomCtx = document.getElementById('roomChart').getContext('2d');
    new Chart(roomCtx, {
        type: 'doughnut',
        data: {
            labels: ['Tersedia', 'Terbooking', 'Terisi'],
            datasets: [{
                data: [{{ $availableRooms }}, {{ $bookedRooms }}, {{ $occupiedRooms }}],
                backgroundColor: ['#10b981', '#d97706', '#6366f1'],
                borderColor: isDark ? '#1c1917' : '#ffffff',
                borderWidth: 4,
                hoverBorderColor: isDark ? '#1c1917' : '#ffffff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: textColor, padding: 20, font: { size: 12 }, usePointStyle: true, pointStyleWidth: 10 }
                }
            }
        }
    });
});
</script>
@endpush
