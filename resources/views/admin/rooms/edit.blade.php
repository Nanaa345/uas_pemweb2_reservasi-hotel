@extends('layouts.admin')

@section('title', 'Edit Kamar')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm dark:border-stone-800 dark:bg-stone-900">
        <div>
            <h3 class="text-lg font-semibold text-stone-900 dark:text-stone-100">Edit Kamar</h3>
            <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Perbarui tipe, nomor, atau status kamar.</p>
        </div>

        <form method="POST" action="{{ route('admin.rooms.update', $room) }}">
            @csrf
            @method('PUT')

            <div class="mt-6 grid gap-4">
                <div>
                    <label for="room_type_id" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Tipe Kamar</label>
                    <select id="room_type_id" name="room_type_id" required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 @error('room_type_id') border-red-500 @enderror">
                        <option value="">Pilih Tipe Kamar</option>
                        @foreach($roomTypes as $type)
                        <option value="{{ $type->id }}" {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>{{ $type->name }} - Rp {{ number_format($type->price, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                    @error('room_type_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="room_number" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Nomor Kamar</label>
                    <input type="text" id="room_number" name="room_number" value="{{ old('room_number', $room->room_number) }}" required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 @error('room_number') border-red-500 @enderror">
                    @error('room_number')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Status</label>
                    <select id="status" name="status" required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100">
                        <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="booked" {{ old('status', $room->status) == 'booked' ? 'selected' : '' }}>Terbooking</option>
                        <option value="occupied" {{ old('status', $room->status) == 'occupied' ? 'selected' : '' }}>Terisi</option>
                    </select>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-stone-200 pt-6 dark:border-stone-800">
                <a href="{{ route('admin.rooms.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800">
                    Batal
                </a>
                <button type="submit" class="rounded-xl bg-amber-500 px-6 py-2.5 text-sm font-semibold text-stone-900 transition hover:bg-amber-400">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
