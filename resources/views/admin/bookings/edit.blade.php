@extends('layouts.admin')

@section('title', 'Edit Booking')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-[0_24px_80px_-32px_rgba(0,0,0,0.2)] transition-colors duration-200 dark:border-stone-800 dark:bg-stone-950 sm:p-7">
        <div class="mb-6 border-b border-stone-200 pb-5 dark:border-stone-800">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-amber-500">Reservasi</p>
            <h3 class="mt-2 text-2xl font-semibold text-stone-900 dark:text-stone-50">Edit Booking</h3>
            <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Ubah data tanpa kehilangan pilihan kamar yang sudah ada.</p>
        </div>

        <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" id="bookingForm">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900/50 dark:bg-red-950/20 dark:text-red-300">
                    <div class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                        <div class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <div class="space-y-6">
                <div>
                    <h4 class="mb-3 border-b border-stone-200 pb-2 text-sm font-semibold text-stone-700 dark:border-stone-800 dark:text-stone-300">Data Booking</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Kode Booking</label>
                            <input type="text" value="{{ $booking->booking_code }}" readonly
                                class="w-full rounded-2xl border border-stone-200 bg-stone-100 px-4 py-2.5 text-sm text-stone-500 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-400">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Tamu</label>
                            <input type="text" value="{{ $booking->guest->name }}" readonly
                                class="w-full rounded-2xl border border-stone-200 bg-stone-100 px-4 py-2.5 text-sm text-stone-500 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-400">
                        </div>

                        <div>
                            <label for="check_in_date" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Check In</label>
                            <input type="text" id="check_in_date" name="check_in_date" value="{{ old('check_in_date', $booking->check_in_date->format('Y-m-d')) }}" required data-datepicker placeholder="Pilih tanggal check in"
                                class="w-full rounded-2xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition-colors duration-150 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100 @error('check_in_date') border-red-500 @enderror">
                            @error('check_in_date')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="check_out_date" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Check Out</label>
                            <input type="text" id="check_out_date" name="check_out_date" value="{{ old('check_out_date', $booking->check_out_date->format('Y-m-d')) }}" required data-datepicker placeholder="Pilih tanggal check out"
                                class="w-full rounded-2xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition-colors duration-150 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100 @error('check_out_date') border-red-500 @enderror">
                            @error('check_out_date')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Status</label>
                            <select id="status" name="status" required
                                class="w-full rounded-2xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition-colors duration-150 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100">
                                <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="checked_in" {{ old('status', $booking->status) == 'checked_in' ? 'selected' : '' }}>Check In</option>
                                <option value="checked_out" {{ old('status', $booking->status) == 'checked_out' ? 'selected' : '' }}>Check Out</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Total Harga</label>
                            <input type="text" id="total_price_display" value="Rp {{ number_format($booking->total_price, 0, ',', '.') }}" readonly
                                class="w-full rounded-2xl border border-stone-200 bg-stone-100 px-4 py-2.5 text-sm font-semibold text-stone-500 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-400">
                            <input type="hidden" name="total_price" id="total_price" value="{{ $booking->total_price }}">
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="mb-3 border-b border-stone-200 pb-2 text-sm font-semibold text-stone-700 dark:border-stone-800 dark:text-stone-300">Kamar</h4>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3" id="roomsContainer">
                        @foreach($rooms as $room)
                        <label class="group relative flex cursor-pointer items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-stone-50 px-3.5 py-3 transition-all hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-sm dark:border-stone-800 dark:bg-stone-900/50 dark:hover:border-amber-500/50 has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50 dark:has-[:checked]:bg-amber-500/10">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-stone-100 text-sm font-bold text-stone-700 transition group-has-[:checked]:bg-amber-500 group-has-[:checked]:text-stone-950 dark:bg-stone-800 dark:text-stone-300 dark:group-has-[:checked]:bg-amber-500 dark:group-has-[:checked]:text-stone-950">
                                    {{ $room->room_number }}
                                </div>
                                <div class="min-w-0 text-sm">
                                    <span class="block truncate font-semibold text-stone-900 dark:text-stone-50">Kamar {{ $room->room_number }}</span>
                                    <span class="block truncate text-xs text-stone-500 dark:text-stone-400">{{ $room->roomType->name }}</span>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-1">
                                <span class="text-xs font-semibold text-stone-500 dark:text-stone-400">Rp {{ number_format($room->roomType->price, 0, ',', '.') }}</span>
                                <input type="checkbox" name="rooms[]" value="{{ $room->id }}"
                                    class="room-checkbox h-4 w-4 rounded border-stone-300 bg-stone-100 text-amber-600 focus:ring-amber-500 dark:border-stone-700 dark:bg-stone-900"
                                    data-price="{{ $room->roomType->price }}"
                                    {{ in_array($room->id, old('rooms', $booking->rooms->pluck('id')->toArray())) ? 'checked' : '' }}>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('rooms')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4 dark:border-stone-800 dark:bg-stone-900/50">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-stone-600 dark:text-stone-300">Total Harga</span>
                        <div class="text-right">
                            <span class="block text-lg font-bold text-stone-900 dark:text-stone-50" id="totalPriceDisplay">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            <span class="mt-1 block text-xs text-stone-500 dark:text-stone-400" id="totalPriceCompact">{{ $booking->total_price >= 1000000 ? 'Rp ' . number_format($booking->total_price / 1000000, 1, ',', '.') . ' juta' : ($booking->total_price >= 1000 ? 'Rp ' . number_format($booking->total_price / 1000, 1, ',', '.') . ' ribu' : 'Rp ' . number_format($booking->total_price, 0, ',', '.')) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end space-x-3 border-t border-stone-200 pt-6 dark:border-stone-800">
                <a href="{{ route('admin.bookings.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-medium text-stone-600 transition-colors duration-150 hover:bg-stone-100 hover:text-stone-900 dark:text-stone-300 dark:hover:bg-stone-800 dark:hover:text-stone-50">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-amber-500 px-6 py-2.5 text-sm font-semibold text-stone-950 transition-colors duration-150 hover:bg-amber-400">
                    Update Booking
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('bookingForm')?.addEventListener('change', function(e) {
    if (e.target.classList.contains('room-checkbox') || e.target.name === 'check_in_date' || e.target.name === 'check_out_date') {
        calculateTotal();
    }
});

function calculateTotal() {
    const checkIn = document.getElementById('check_in_date').value;
    const checkOut = document.getElementById('check_out_date').value;
    const selectedRooms = document.querySelectorAll('.room-checkbox:checked');

    if (!checkIn || !checkOut || selectedRooms.length === 0) {
        document.getElementById('totalPriceDisplay').textContent = formatRupiah(0);
        document.getElementById('totalPriceCompact').textContent = formatNominalRingkas(0);
        document.getElementById('total_price').value = 0;
        return;
    }

    const checkInDate = new Date(checkIn);
    const checkOutDate = new Date(checkOut);
    const days = Math.max(1, Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24)));

    let total = 0;
    selectedRooms.forEach(function(cb) {
        total += parseInt(cb.getAttribute('data-price')) * days;
    });

    document.getElementById('totalPriceDisplay').textContent = formatRupiah(total);
    document.getElementById('totalPriceCompact').textContent = formatNominalRingkas(total);
    document.getElementById('total_price').value = total;
}

calculateTotal();
</script>
@endpush
@endsection
