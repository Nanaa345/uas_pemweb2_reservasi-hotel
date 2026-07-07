@extends('layouts.admin')

@section('title', 'Edit Tamu')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm dark:border-stone-800 dark:bg-stone-900">
        <div>
            <h3 class="text-lg font-semibold text-stone-900 dark:text-stone-100">Edit Tamu</h3>
            <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Perbarui data identitas tamu bila ada perubahan.</p>
        </div>

        <form method="POST" action="{{ route('admin.guests.update', $guest) }}">
            @csrf
            @method('PUT')

            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="nik" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">NIK</label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik', $guest->nik) }}" required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 @error('nik') border-red-500 @enderror">
                    @error('nik')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $guest->name) }}" required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">No. Telepon</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $guest->phone) }}" required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $guest->email) }}"
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Alamat</label>
                    <textarea id="address" name="address" rows="2"
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 @error('address') border-red-500 @enderror">{{ old('address', $guest->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-stone-200 pt-6 dark:border-stone-800">
                <a href="{{ route('admin.guests.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800">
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
