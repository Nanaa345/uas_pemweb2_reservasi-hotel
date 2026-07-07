@extends('layouts.admin')

@section('title', 'Kategori Kamar')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-stone-900 dark:text-stone-100">Kategori Kamar</h2>
            <p class="text-sm text-stone-500 dark:text-stone-400 mt-0.5">Kelola kategori dan harga kamar hotel</p>
        </div>
        <a href="{{ route('admin.room-types.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-stone-900 shadow-lg shadow-amber-500/20 transition hover:bg-amber-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Kategori
        </a>
    </div>

    <div class="bg-white dark:bg-stone-900 rounded-2xl shadow-sm border border-stone-200 dark:border-stone-800 overflow-hidden">
        <div class="p-4 border-b border-stone-100 dark:border-stone-800">
            <form method="GET" action="{{ route('admin.room-types.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori kamar..." class="w-full pl-10 pr-4 py-2.5 bg-stone-50 dark:bg-stone-800 border border-stone-200 dark:border-stone-700 text-stone-900 dark:text-stone-100 rounded-xl text-sm focus:ring-2 focus:ring-amber-500/40 focus:border-amber-500 transition">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2.5 bg-stone-100 dark:bg-stone-800 hover:bg-stone-200 dark:hover:bg-stone-700 text-stone-700 dark:text-stone-200 text-sm font-medium rounded-xl transition">Cari</button>
                    @if(request('search'))<a href="{{ route('admin.room-types.index') }}" class="px-4 py-2.5 bg-stone-100 dark:bg-stone-800 hover:bg-stone-200 dark:hover:bg-stone-700 text-stone-700 dark:text-stone-200 text-sm font-medium rounded-xl transition">Reset</a>@endif
                </div>
            </form>
        </div>
        <div class="p-4 md:p-6">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse($roomTypes as $roomType)
                    <article class="rounded-2xl border border-stone-200 bg-stone-50/80 p-5 transition hover:-translate-y-0.5 hover:shadow-md dark:border-stone-800 dark:bg-stone-800/40">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-stone-900 dark:text-stone-100">{{ $roomType->name }}</h3>
                                <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">{{ \Illuminate\Support\Str::limit($roomType->description ?? 'Belum ada deskripsi.', 90) }}</p>
                            </div>
                            <span class="rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-700 dark:text-amber-300">{{ $roomType->rooms_count ?? 0 }} kamar</span>
                        </div>

                        <div class="mt-5 rounded-2xl bg-white p-4 shadow-sm dark:bg-stone-900">
                            <div class="text-xs font-semibold uppercase tracking-[0.24em] text-stone-400">Harga / malam</div>
                            <div class="mt-2 text-2xl font-bold text-stone-900 dark:text-stone-50">Rp {{ number_format($roomType->price, 0, ',', '.') }}</div>
                        </div>

                        <div class="mt-5 flex items-center justify-end gap-2">
                            <a href="{{ route('admin.room-types.edit', $roomType) }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-stone-700 dark:bg-stone-100 dark:text-stone-900 dark:hover:bg-white">Edit</a>
                            <form method="POST" action="{{ route('admin.room-types.destroy', $roomType) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" data-swal-confirm="Hapus kategori ini?" class="inline-flex items-center gap-2 rounded-xl bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100 dark:bg-red-500/10 dark:text-red-300 dark:hover:bg-red-500/20">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 xl:col-span-3 rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center dark:border-stone-700 dark:bg-stone-900">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Belum ada kategori kamar</p>
                        <a href="{{ route('admin.room-types.create') }}" class="mt-3 inline-flex rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-stone-900 transition hover:bg-amber-400">Tambah kategori baru</a>
                    </div>
                @endforelse
            </div>
        </div>
        @if($roomTypes->hasPages())
        <div class="px-6 py-4 border-t border-stone-100 dark:border-stone-800">{{ $roomTypes->links() }}</div>
        @endif
    </div>
</div>
@endsection
