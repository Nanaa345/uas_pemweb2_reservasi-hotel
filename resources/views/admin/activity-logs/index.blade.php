@extends('layouts.admin')

@section('title', 'Activity Log')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-stone-900 dark:text-stone-100">Activity Log</h2>
            <p class="mt-0.5 text-sm text-stone-500 dark:text-stone-400">Catatan aktivitas pengguna dalam sistem</p>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm dark:border-stone-800 dark:bg-stone-900">
            <div class="text-xs font-semibold uppercase tracking-[0.24em] text-stone-400">Total Log</div>
            <div class="mt-2 text-2xl font-bold text-stone-900 dark:text-stone-50">{{ $totalLogs }}</div>
            <div class="mt-1 text-sm text-stone-500 dark:text-stone-400">Semua aktivitas yang cocok</div>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm dark:border-amber-500/20 dark:bg-amber-500/10">
            <div class="text-xs font-semibold uppercase tracking-[0.24em] text-amber-600 dark:text-amber-300">Hari Ini</div>
            <div class="mt-2 text-2xl font-bold text-amber-700 dark:text-amber-200">{{ $todayLogs }}</div>
            <div class="mt-1 text-sm text-amber-700/80 dark:text-amber-200/80">Log yang masuk hari ini</div>
        </div>
        <div class="rounded-2xl border border-sky-200 bg-sky-50 p-4 shadow-sm dark:border-sky-500/20 dark:bg-sky-500/10">
            <div class="text-xs font-semibold uppercase tracking-[0.24em] text-sky-600 dark:text-sky-300">Login</div>
            <div class="mt-2 text-2xl font-bold text-sky-700 dark:text-sky-200">{{ $loginLogs }}</div>
            <div class="mt-1 text-sm text-sky-700/80 dark:text-sky-200/80">Aktivitas masuk sistem</div>
        </div>
        <div class="rounded-2xl border border-violet-200 bg-violet-50 p-4 shadow-sm dark:border-violet-500/20 dark:bg-violet-500/10">
            <div class="text-xs font-semibold uppercase tracking-[0.24em] text-violet-600 dark:text-violet-300">User Aktif</div>
            <div class="mt-2 text-2xl font-bold text-violet-700 dark:text-violet-200">{{ $distinctUsers }}</div>
            <div class="mt-1 text-sm text-violet-700/80 dark:text-violet-200/80">Pengguna yang tercatat</div>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm dark:border-stone-800 dark:bg-stone-900">
        <div class="border-b border-stone-100 p-4 dark:border-stone-800">
            <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <svg class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aktivitas, deskripsi, atau user..." class="w-full rounded-xl border border-stone-200 bg-stone-50 py-2.5 pl-10 pr-4 text-sm text-stone-900 transition focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="rounded-xl bg-stone-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-stone-700 dark:bg-stone-100 dark:text-stone-900 dark:hover:bg-white">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('admin.activity-logs.index') }}" class="rounded-xl bg-stone-100 px-4 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-200 dark:bg-stone-800 dark:text-stone-200 dark:hover:bg-stone-700">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="p-4 md:p-6">
            <div class="grid gap-4">
                @forelse($logs as $log)
                    @php
                        $activity = strtolower($log->activity);
                        $badgeStyles = [
                            'login' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
                            'create' => 'bg-sky-50 text-sky-700 dark:bg-sky-500/10 dark:text-sky-300',
                            'update' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
                            'delete' => 'bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-300',
                        ];
                        $badgeLabel = ucfirst($activity);
                    @endphp
                    <article class="rounded-2xl border border-stone-200 bg-stone-50/80 p-5 transition hover:-translate-y-0.5 hover:shadow-md dark:border-stone-800 dark:bg-stone-800/40">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div class="flex items-start gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-stone-900 text-sm font-bold text-white dark:bg-stone-100 dark:text-stone-900">
                                    {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base font-semibold text-stone-900 dark:text-stone-100">{{ $log->user->name ?? 'System' }}</h3>
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badgeStyles[$activity] ?? 'bg-stone-100 text-stone-600 dark:bg-stone-800 dark:text-stone-300' }}">{{ $badgeLabel }}</span>
                                    </div>
                                    <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">{{ $log->description }}</p>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-white px-4 py-3 shadow-sm dark:bg-stone-900 lg:text-right">
                                <div class="text-xs font-semibold uppercase tracking-[0.24em] text-stone-400">Waktu</div>
                                <div class="mt-2 text-sm font-semibold text-stone-900 dark:text-stone-100">{{ $log->created_at->format('d M Y H:i') }}</div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-stone-300 bg-stone-50 p-10 text-center dark:border-stone-700 dark:bg-stone-900">
                        <p class="text-sm text-stone-500 dark:text-stone-400">Belum ada aktivitas</p>
                    </div>
                @endforelse
            </div>
        </div>

        @if($logs->hasPages())
            <div class="border-t border-stone-100 px-6 py-4 dark:border-stone-800">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
