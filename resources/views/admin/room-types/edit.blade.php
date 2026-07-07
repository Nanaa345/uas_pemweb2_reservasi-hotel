@extends('layouts.admin')

@section('title', 'Edit Kategori Kamar')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm dark:border-stone-800 dark:bg-stone-900">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-lg font-semibold text-stone-900 dark:text-stone-100">Edit Kategori Kamar</h3>
                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">Perbarui nama, deskripsi, atau harga kategori kamar.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.room-types.update', $roomType) }}">
            @csrf
            @method('PUT')

            <div class="mt-6 grid gap-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $roomType->name) }}" required
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Deskripsi</label>
                    <textarea id="description" name="description" rows="3"
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 @error('description') border-red-500 @enderror">{{ old('description', $roomType->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1">Harga per Malam (Rp)</label>
                    <input type="text" id="price" name="price" value="{{ old('price') ? number_format((int) old('price'), 0, ',', '.') : number_format((int) $roomType->price, 0, ',', '.') }}" required inputmode="numeric" autocomplete="off" data-rupiah-input
                        class="w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 @error('price') border-red-500 @enderror">
                    @error('price')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-stone-200 pt-6 dark:border-stone-800">
                <a href="{{ route('admin.room-types.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-100 dark:text-stone-300 dark:hover:bg-stone-800">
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
