@extends('layouts.admin')

@section('title', 'Booking')

@section('content')
<div class="space-y-6" data-booking-page>
    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow-sm dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-stone-900 dark:text-stone-100">Kelola Booking</h2>
            <p class="text-sm text-stone-500 dark:text-stone-400 mt-0.5">Semua reservasi kamar hotel</p>
        </div>
        <a href="{{ route('admin.bookings.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-stone-900 shadow-lg shadow-amber-500/20 transition hover:bg-amber-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Booking
        </a>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5" id="booking-summary">
        <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs font-semibold uppercase tracking-[0.24em] text-stone-400">Total Booking</div>
            <div class="mt-2 text-2xl font-bold text-stone-900 dark:text-stone-50">{{ $bookingCount }}</div>
            <div class="mt-1 text-sm text-stone-500 dark:text-stone-400">Semua data yang tampil</div>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm dark:border-amber-500/20 dark:bg-amber-500/10">
            <div class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-600 dark:text-amber-400">Pending</div>
            <div class="mt-2 text-2xl font-bold text-amber-700 dark:text-amber-300">{{ $pendingCount }}</div>
            <div class="mt-1 text-sm text-amber-700/80 dark:text-amber-300/80">Perlu diproses</div>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm dark:border-emerald-500/20 dark:bg-emerald-500/10">
            <div class="text-xs font-semibold uppercase tracking-[0.24em] text-emerald-600 dark:text-emerald-400">Check In</div>
            <div class="mt-2 text-2xl font-bold text-emerald-700 dark:text-emerald-300">{{ $checkedInCount }}</div>
            <div class="mt-1 text-sm text-emerald-700/80 dark:text-emerald-300/80">Sedang menginap</div>
        </div>
        <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4 shadow-sm dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs font-semibold uppercase tracking-[0.24em] text-stone-400">Check Out</div>
            <div class="mt-2 text-2xl font-bold text-stone-900 dark:text-stone-50">{{ $checkedOutCount }}</div>
            <div class="mt-1 text-sm text-stone-500 dark:text-stone-400">Sudah selesai</div>
        </div>
        <div class="rounded-2xl border border-sky-200 bg-sky-50 p-4 shadow-sm dark:border-sky-500/20 dark:bg-sky-500/10 md:col-span-2 xl:col-span-1">
            <div class="text-xs font-semibold uppercase tracking-[0.24em] text-sky-600 dark:text-sky-400">Pendapatan Bulan Ini</div>
            <div class="mt-2 text-2xl font-bold text-sky-700 dark:text-sky-300">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
            <div class="mt-1 text-sm text-sky-700/80 dark:text-sky-300/80">Booking yang sudah checkout</div>
        </div>
    </div>

    <div class="rounded-2xl border border-stone-200 bg-white shadow-sm dark:border-stone-800 dark:bg-stone-900 overflow-hidden" id="booking-panel">
        <div class="border-b border-stone-200 p-4 dark:border-stone-800" id="booking-filters">
            <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-col gap-3" data-booking-filter-form>
                <div class="relative flex-1">
                    <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking atau nama tamu..." class="w-full rounded-xl border border-stone-200 bg-stone-50 py-2.5 pl-10 pr-4 text-sm text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100">
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="rounded-xl bg-stone-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-700 dark:bg-stone-100 dark:text-stone-900 dark:hover:bg-white">Cari</button>
                    @if(request('search') || request('status'))
                        <a href="{{ route('admin.bookings.index') }}" class="rounded-xl bg-stone-100 px-4 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-200 dark:bg-stone-800 dark:text-stone-200 dark:hover:bg-stone-700" data-booking-filter-link>Reset</a>
                    @endif
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.bookings.index') }}" class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request('status') ? 'bg-stone-100 text-stone-600 dark:bg-stone-800 dark:text-stone-300' : 'bg-amber-500 text-stone-950' }}" data-booking-filter-link>Semua</a>
                        <a href="{{ route('admin.bookings.index', array_merge(request()->except('page'), ['status' => 'pending'])) }}" class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request('status') === 'pending' ? 'bg-amber-500 text-stone-950' : 'bg-stone-100 text-stone-600 dark:bg-stone-800 dark:text-stone-300' }}" data-booking-filter-link>Pending</a>
                        <a href="{{ route('admin.bookings.index', array_merge(request()->except('page'), ['status' => 'checked_in'])) }}" class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request('status') === 'checked_in' ? 'bg-emerald-500 text-white' : 'bg-stone-100 text-stone-600 dark:bg-stone-800 dark:text-stone-300' }}" data-booking-filter-link>Check In</a>
                        <a href="{{ route('admin.bookings.index', array_merge(request()->except('page'), ['status' => 'checked_out'])) }}" class="rounded-full px-4 py-2 text-xs font-semibold transition {{ request('status') === 'checked_out' ? 'bg-stone-900 text-white dark:bg-stone-100 dark:text-stone-900' : 'bg-stone-100 text-stone-600 dark:bg-stone-800 dark:text-stone-300' }}" data-booking-filter-link>Check Out</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="p-4 sm:p-6" id="booking-list">
            <div class="grid gap-4 lg:grid-cols-2 2xl:grid-cols-3">
                @forelse($bookings as $booking)
                    @php
                        $statusClasses = [
                            'pending' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-500/20',
                            'checked_in' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/20',
                            'checked_out' => 'bg-stone-100 text-stone-600 ring-1 ring-stone-200 dark:bg-stone-800 dark:text-stone-400 dark:ring-stone-700',
                        ];
                        $statusLabel = [
                            'pending' => 'Pending',
                            'checked_in' => 'Check In',
                            'checked_out' => 'Check Out',
                        ];
                    @endphp
                    <article class="rounded-2xl border border-stone-200 bg-stone-50 p-5 transition hover:-translate-y-0.5 hover:shadow-lg dark:border-stone-800 dark:bg-stone-950/70">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-stone-400">{{ $booking->booking_code }}</div>
                                <h3 class="mt-2 text-lg font-semibold text-stone-900 dark:text-stone-50">{{ $booking->guest->name }}</h3>
                                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">{{ $booking->guest->nik }}</p>
                            </div>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$booking->status] ?? 'bg-stone-100 text-stone-600' }}">{{ $statusLabel[$booking->status] ?? $booking->status }}</span>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-xl bg-white px-3 py-2.5 dark:bg-stone-900">
                                <div class="text-[11px] uppercase tracking-[0.2em] text-stone-400">Check In</div>
                                <div class="mt-1 font-medium text-stone-800 dark:text-stone-100">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('d M Y') }}</div>
                            </div>
                            <div class="rounded-xl bg-white px-3 py-2.5 dark:bg-stone-900">
                                <div class="text-[11px] uppercase tracking-[0.2em] text-stone-400">Check Out</div>
                                <div class="mt-1 font-medium text-stone-800 dark:text-stone-100">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('d M Y') }}</div>
                            </div>
                            <div class="rounded-xl bg-white px-3 py-2.5 dark:bg-stone-900">
                                <div class="text-[11px] uppercase tracking-[0.2em] text-stone-400">Total</div>
                                <div class="mt-1 font-semibold text-stone-900 dark:text-stone-50">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                                <div class="mt-0.5 text-xs text-stone-500 dark:text-stone-400">{{ $booking->total_price >= 1000000 ? 'Rp ' . number_format($booking->total_price / 1000000, 1, ',', '.') . ' juta' : ($booking->total_price >= 1000 ? 'Rp ' . number_format($booking->total_price / 1000, 1, ',', '.') . ' ribu' : 'Rp ' . number_format($booking->total_price, 0, ',', '.')) }}</div>
                            </div>
                            <div class="rounded-xl bg-white px-3 py-2.5 dark:bg-stone-900">
                                <div class="text-[11px] uppercase tracking-[0.2em] text-stone-400">Kamar</div>
                                <div class="mt-1 font-semibold text-stone-900 dark:text-stone-50">{{ $booking->rooms->count() }} kamar</div>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach($booking->rooms as $room)
                                <span class="inline-flex rounded-full bg-white px-2.5 py-1 text-xs font-medium text-stone-600 ring-1 ring-stone-200 dark:bg-stone-900 dark:text-stone-300 dark:ring-stone-800">{{ $room->room_number }}</span>
                            @endforeach
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-stone-200 pt-4 dark:border-stone-800">
                            <a href="{{ route('admin.bookings.edit', $booking) }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-stone-700 dark:bg-stone-100 dark:text-stone-900 dark:hover:bg-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/></svg>
                                Edit
                            </a>

                            @if($booking->status === 'pending')
                                <form method="POST" action="{{ route('admin.bookings.checkin', $booking) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-emerald-400">
                                        Check In
                                    </button>
                                </form>
                            @endif

                            @if($booking->status === 'checked_in')
                                <form method="POST" action="{{ route('admin.bookings.checkout', $booking) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-semibold text-stone-950 transition hover:bg-amber-400">
                                        Check Out
                                    </button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" data-swal-confirm="Hapus booking ini?" class="inline-flex items-center gap-2 rounded-xl bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100 dark:bg-red-500/10 dark:text-red-300 dark:hover:bg-red-500/20">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center dark:border-stone-700 dark:bg-stone-900/50">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-white shadow-sm dark:bg-stone-800">
                            <svg class="h-6 w-6 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/></svg>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-stone-900 dark:text-stone-50">Belum ada booking</h3>
                        <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Klik tombol tambah untuk membuat reservasi pertama.</p>
                        <a href="{{ route('admin.bookings.create') }}" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-stone-950 transition hover:bg-amber-400">Tambah Booking Baru</a>
                    </div>
                @endforelse
            </div>

            @if($bookings->hasPages())
                <div class="mt-6 border-t border-stone-200 pt-4 dark:border-stone-800" id="booking-pagination">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pageRoot = document.querySelector('[data-booking-page]');
    if (!pageRoot) {
        return;
    }

    const summaryRoot = document.getElementById('booking-summary');
    const panelRoot = document.getElementById('booking-panel');
    const filtersRoot = document.getElementById('booking-filters');
    const listRoot = document.getElementById('booking-list');
    const loadUrl = async (url, replaceHistory = true) => {
        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
            },
        });

        if (!response.ok) {
            throw new Error('Gagal memuat data booking.');
        }

        const html = await response.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');

        const nextSummary = doc.getElementById('booking-summary');
        const nextFilters = doc.getElementById('booking-filters');
        const nextList = doc.getElementById('booking-list');
        if (summaryRoot && nextSummary) {
            summaryRoot.innerHTML = nextSummary.innerHTML;
        }

        if (filtersRoot && nextFilters) {
            filtersRoot.innerHTML = nextFilters.innerHTML;
        }

        if (listRoot && nextList) {
            listRoot.innerHTML = nextList.innerHTML;
        }

        if (replaceHistory) {
            history.pushState({ bookingUrl: url }, '', url);
        }
    };

    const submitBookingFilter = (form) => {
        const url = new URL(form.action, window.location.origin);
        const formData = new FormData(form);

        formData.forEach((value, key) => {
            if (typeof value === 'string' && value.trim() !== '') {
                url.searchParams.set(key, value);
            }
        });

        if (!url.searchParams.has('search')) {
            url.searchParams.delete('search');
        }

        if (!url.searchParams.has('status')) {
            url.searchParams.delete('status');
        }

        loadUrl(url.toString()).catch(() => form.submit());
    };

    pageRoot.addEventListener('submit', function (event) {
        const form = event.target.closest('[data-booking-filter-form]');
        if (!form) {
            return;
        }

        event.preventDefault();
        submitBookingFilter(form);
    });

    pageRoot.addEventListener('click', function (event) {
        const link = event.target.closest('[data-booking-filter-link]');
        if (link) {
            event.preventDefault();
            loadUrl(link.href).catch(() => window.location.href = link.href);
            return;
        }

        const paginationLink = event.target.closest('#booking-pagination a');
        if (paginationLink) {
            event.preventDefault();
            loadUrl(paginationLink.href).catch(() => window.location.href = paginationLink.href);
        }
    });

    window.addEventListener('popstate', function (event) {
        if (event.state?.bookingUrl) {
            loadUrl(event.state.bookingUrl, false).catch(() => window.location.reload());
        }
    });
});
</script>
@endpush
