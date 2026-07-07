@extends('layouts.admin')

@section('title', 'Kamar')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-stone-900 dark:text-stone-100">Kamar</h2>
            <p class="text-sm text-stone-500 dark:text-stone-400 mt-0.5">Kelola data kamar hotel</p>
        </div>
        <a href="{{ route('admin.rooms.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-stone-900 shadow-lg shadow-amber-500/20 transition hover:bg-amber-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Tambah Kamar
        </a>
    </div>

    <div class="rounded-2xl border border-stone-200 bg-white shadow-sm dark:border-stone-800 dark:bg-stone-900 overflow-hidden">
        <div class="border-b border-stone-200 p-4 dark:border-stone-800">
            <form method="GET" action="{{ route('admin.rooms.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative flex-1">
                    <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor atau tipe kamar..." class="w-full rounded-xl border border-stone-200 bg-stone-50 py-2.5 pl-10 pr-4 text-sm text-stone-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="rounded-xl bg-stone-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-700 dark:bg-stone-100 dark:text-stone-900 dark:hover:bg-white">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('admin.rooms.index') }}" class="rounded-xl bg-stone-100 px-4 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-200 dark:bg-stone-800 dark:text-stone-200 dark:hover:bg-stone-700">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="p-4 md:p-6">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse($rooms as $room)
                    @php
                        $statusStyles = [
                            'available' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
                            'booked' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
                            'occupied' => 'bg-sky-50 text-sky-700 dark:bg-sky-500/10 dark:text-sky-300',
                        ];
                        $statusLabels = ['available' => 'Tersedia', 'booked' => 'Terbooking', 'occupied' => 'Terisi'];
                    @endphp
                    <article class="rounded-2xl border border-stone-200 bg-stone-50/80 p-5 transition hover:-translate-y-0.5 hover:shadow-md dark:border-stone-800 dark:bg-stone-800/40">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-stone-400">Nomor Kamar</p>
                                <h3 class="mt-2 text-3xl font-bold text-stone-900 dark:text-stone-50">{{ $room->room_number }}</h3>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$room->status] ?? 'bg-stone-100 text-stone-600' }}">{{ $statusLabels[$room->status] ?? $room->status }}</span>
                        </div>

                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl bg-white p-4 shadow-sm dark:bg-stone-900">
                                <div class="text-xs font-semibold uppercase tracking-[0.24em] text-stone-400">Tipe Kamar</div>
                                <div class="mt-2 text-sm font-semibold text-stone-900 dark:text-stone-100">{{ $room->roomType->name }}</div>
                            </div>
                            <div class="rounded-2xl bg-white p-4 shadow-sm dark:bg-stone-900">
                                <div class="text-xs font-semibold uppercase tracking-[0.24em] text-stone-400">Harga / malam</div>
                                <div class="mt-2 text-sm font-semibold text-stone-900 dark:text-stone-100">Rp {{ number_format($room->roomType->price, 0, ',', '.') }}</div>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center justify-end gap-2">
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="inline-flex items-center gap-2 rounded-xl bg-stone-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-stone-700 dark:bg-stone-100 dark:text-stone-900 dark:hover:bg-white">Edit</a>
                            <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" data-swal-confirm="Hapus kamar ini?" class="inline-flex items-center gap-2 rounded-xl bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100 dark:bg-red-500/10 dark:text-red-300 dark:hover:bg-red-500/20">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 xl:col-span-3 rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center dark:border-stone-700 dark:bg-stone-900">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Belum ada data kamar atau data tidak ditemukan</p>
                        <a href="{{ route('admin.rooms.create') }}" class="mt-3 inline-flex rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-stone-900 transition hover:bg-amber-400">Tambah kamar baru</a>
                    </div>
                @endforelse
            </div>
        </div>
        @if($rooms->hasPages())
        <div class="px-6 py-4 border-t border-stone-100 dark:border-stone-800">{{ $rooms->links() }}</div>
        @endif
    </div>
</div>
@endsection
