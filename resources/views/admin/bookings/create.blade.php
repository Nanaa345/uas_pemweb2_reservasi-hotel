@extends('layouts.admin')

@section('title', 'Tambah Booking')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="rounded-3xl border border-stone-200 bg-white p-6 shadow-[0_24px_80px_-32px_rgba(0,0,0,0.2)] transition-colors duration-200 dark:border-stone-800 dark:bg-stone-950 sm:p-7">
        <div class="mb-6 border-b border-stone-200 pb-5 dark:border-stone-800">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-amber-500">Reservasi</p>
            <h3 class="mt-2 text-2xl font-semibold text-stone-900 dark:text-stone-50">Tambah Booking Baru</h3>
            <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Form dibuat ringkas agar pilih tamu, tanggal, dan kamar lebih cepat.</p>
        </div>

        <form method="POST" action="{{ route('admin.bookings.store') }}" id="bookingForm">
            @csrf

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
                    <h4 class="mb-3 border-b border-stone-200 pb-2 text-sm font-semibold text-stone-700 dark:border-stone-800 dark:text-stone-300">Data Tamu</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label for="guest_id" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Pilih Tamu</label>
                            <select id="guest_id" name="guest_id" required
                                class="w-full rounded-2xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition-colors duration-150 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100 @error('guest_id') border-red-500 @enderror">
                                <option value="">Pilih Tamu</option>
                                @foreach($guests as $guest)
                                <option value="{{ $guest->id }}" {{ old('guest_id') == $guest->id ? 'selected' : '' }}>{{ $guest->name }} - {{ $guest->nik }}</option>
                                @endforeach
                            </select>
                            @error('guest_id')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="check_in_date" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Check In</label>
                            <input type="text" id="check_in_date" name="check_in_date" value="{{ old('check_in_date') }}" required data-datepicker placeholder="Pilih tanggal check in"
                                class="w-full rounded-2xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition-colors duration-150 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100 @error('check_in_date') border-red-500 @enderror">
                            @error('check_in_date')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="check_out_date" class="mb-1 block text-sm font-medium text-stone-700 dark:text-stone-300">Check Out</label>
                            <input type="text" id="check_out_date" name="check_out_date" value="{{ old('check_out_date') }}" required data-datepicker placeholder="Pilih tanggal check out"
                                class="w-full rounded-2xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition-colors duration-150 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-900 dark:text-stone-100 @error('check_out_date') border-red-500 @enderror">
                            @error('check_out_date')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="mb-3 border-b border-stone-200 pb-2 text-sm font-semibold text-stone-700 dark:border-stone-800 dark:text-stone-300">Pilih Kamar</h4>
                    @foreach($roomTypes as $roomType)
                    <div class="mb-5 rounded-2xl border border-stone-200 bg-stone-50/80 p-4 dark:border-stone-800 dark:bg-stone-900/50">
                        <div class="mb-3 flex items-center justify-between gap-3">
                            <div>
                                <h5 class="text-sm font-semibold text-stone-800 dark:text-stone-100">{{ $roomType->name }}</h5>
                                <p class="text-xs text-stone-500 dark:text-stone-400">{{ $roomType->rooms->count() }} kamar tersedia</p>
                            </div>
                            <span class="rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-600 dark:text-amber-400">Rp {{ number_format($roomType->price, 0, ',', '.') }}/malam</span>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($roomType->rooms as $room)
                            <label class="group relative flex cursor-pointer items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-white px-3.5 py-3 transition-all hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-sm dark:border-stone-800 dark:bg-stone-950/70 dark:hover:border-amber-500/50 has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50 dark:has-[:checked]:bg-amber-500/10">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-stone-100 text-sm font-bold text-stone-700 transition group-has-[:checked]:bg-amber-500 group-has-[:checked]:text-stone-950 dark:bg-stone-800 dark:text-stone-300 dark:group-has-[:checked]:bg-amber-500 dark:group-has-[:checked]:text-stone-950">
                                        {{ $room->room_number }}
                                    </div>
                                    <div class="min-w-0 text-sm">
                                        <span class="block truncate font-semibold text-stone-900 dark:text-stone-50">Kamar {{ $room->room_number }}</span>
                                        <span class="block truncate text-xs text-stone-500 dark:text-stone-400">{{ $roomType->name }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="text-xs font-semibold text-stone-500 dark:text-stone-400">Rp {{ number_format($roomType->price, 0, ',', '.') }}</span>
                                    <input type="checkbox" name="rooms[]" value="{{ $room->id }}"
                                        class="room-checkbox h-4 w-4 rounded border-stone-300 bg-stone-100 text-amber-600 focus:ring-amber-500 dark:border-stone-700 dark:bg-stone-900"
                                        data-price="{{ $roomType->price }}"
                                        {{ in_array($room->id, old('rooms', [])) ? 'checked' : '' }}>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                    @error('rooms')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-2xl border border-stone-200 bg-stone-50 p-4 dark:border-stone-800 dark:bg-stone-900/50">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-stone-600 dark:text-stone-300">Total Harga</span>
                        <div class="text-right">
                            <span class="block text-lg font-bold text-stone-900 dark:text-stone-50" id="totalPriceDisplay">Rp 0</span>
                            <span class="mt-1 block text-xs text-stone-500 dark:text-stone-400" id="totalPriceCompact">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end space-x-3 border-t border-stone-200 pt-6 dark:border-stone-800">
                <a href="{{ route('admin.bookings.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-medium text-stone-600 transition-colors duration-150 hover:bg-stone-100 hover:text-stone-900 dark:text-stone-300 dark:hover:bg-stone-800 dark:hover:text-stone-50">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-amber-500 px-6 py-2.5 text-sm font-semibold text-stone-950 transition-colors duration-150 hover:bg-amber-400">
                    Simpan Booking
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

document.getElementById('check_in_date')?.addEventListener('change', calculateTotal);
document.getElementById('check_out_date')?.addEventListener('change', calculateTotal);

function calculateTotal() {
    const checkIn = document.getElementById('check_in_date').value;
    const checkOut = document.getElementById('check_out_date').value;
    const selectedRooms = document.querySelectorAll('.room-checkbox:checked');

    if (!checkIn || !checkOut || selectedRooms.length === 0) {
        document.getElementById('totalPriceDisplay').textContent = formatRupiah(0);
        document.getElementById('totalPriceCompact').textContent = formatNominalRingkas(0);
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
}
</script>
@endpush
@endsection
