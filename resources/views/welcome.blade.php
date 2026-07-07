<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>{{ config('app.name', 'Sistem Reservasi Hotel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700;playfair+display:700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-display { font-family: 'Playfair Display', serif; }
        .font-body { font-family: 'Inter', sans-serif; }
        .hero-gradient {
            background: linear-gradient(135deg, #0c0a09 0%, #1c1917 40%, #292524 70%, #1c1917 100%);
        }
        .gold-shimmer {
            background: linear-gradient(135deg, #d4a853, #f0d48a, #d4a853);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .card-glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        .dot-pattern {
            background-image: radial-gradient(rgba(212, 168, 83, 0.08) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .float-anim {
            animation: floatUp 6s ease-in-out infinite;
        }
        @keyframes floatUp {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-12px); }
        }
        .line-accent {
            width: 48px;
            height: 2px;
            background: linear-gradient(90deg, #d4a853, transparent);
        }
    </style>
</head>
<body class="min-h-screen hero-gradient text-stone-200 antialiased font-body overflow-x-hidden">
    <!-- Subtle dot pattern overlay -->
    <div class="fixed inset-0 dot-pattern pointer-events-none"></div>

    <!-- Ambient glow -->
    <div class="fixed top-0 right-0 w-[600px] h-[600px] bg-amber-500/[0.04] rounded-full blur-[120px] pointer-events-none"></div>
    <div class="fixed bottom-0 left-0 w-[500px] h-[500px] bg-stone-600/[0.06] rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative z-10">
        <!-- Navigation -->
        <header class="mx-auto max-w-7xl px-6 py-6 lg:px-8">
            <nav class="flex items-center justify-between">
                <a href="/" class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-500/20">
                        <svg class="h-5 w-5 text-stone-900" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 21V7l9-4 9 4v14H3zm2-2h4v-5h2v5h4V8l-6-2.5L5 8v11zm6-2v-3h2v3h-2z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.35em] text-amber-400/80">Grand</span>
                        <span class="block text-sm font-semibold text-stone-200 -mt-0.5">Hotel Sistem</span>
                    </div>
                </a>

                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-amber-500/10 px-5 py-2.5 text-sm font-medium text-amber-400 ring-1 ring-amber-500/20 transition hover:bg-amber-500/15">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl px-5 py-2.5 text-sm font-medium text-stone-400 transition hover:text-stone-200">Masuk</a>
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-stone-900 shadow-lg shadow-amber-500/20 transition hover:bg-amber-400">Daftar</a>
                        @endif
                    @endauth
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <main class="mx-auto max-w-7xl px-6 pb-20 pt-12 lg:px-8">
            <div class="grid items-center gap-16 lg:grid-cols-2">
                <!-- Left: Copy -->
                <div>
                    <div class="flex items-center gap-3 mb-8">
                        <div class="line-accent"></div>
                        <span class="text-[11px] font-semibold uppercase tracking-[0.3em] text-amber-400/70">Sistem Reservasi</span>
                    </div>

                    <h1 class="font-display text-4xl font-800 leading-[1.1] tracking-tight text-stone-100 sm:text-5xl lg:text-6xl">
                        Kelola hotel<br>
                        <span class="gold-shimmer">lebih mudah.</span>
                    </h1>

                    <p class="mt-6 max-w-lg text-base leading-relaxed text-stone-400 sm:text-lg">
                        Satu tempat untuk semua kebutuhan operasional hotel — dari reservasi kamar, manajemen tamu, hingga cetak voucher.
                    </p>

                    <div class="mt-10 flex flex-wrap items-center gap-4">
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-7 py-3.5 text-sm font-semibold text-stone-900 shadow-xl shadow-amber-500/20 transition hover:bg-amber-400 hover:shadow-amber-500/30">
                            Mulai Sekarang
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <span class="text-sm text-stone-500">Butuh akun? <a href="{{ route('register') }}" class="text-amber-400/80 underline decoration-amber-400/30 underline-offset-2 hover:text-amber-400">Daftar di sini</a></span>
                    </div>


                    <div class="mt-14 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl border border-stone-800/80 bg-stone-900/40 px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="h-8 w-8 rounded-lg bg-amber-500/10 flex items-center justify-center">
                                    <svg class="h-4 w-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-stone-200">Master Data</p>
                                    <p class="text-[10px] text-stone-500">Kamar, tipe, tamu</p>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-stone-800/80 bg-stone-900/40 px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="h-8 w-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                                    <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-stone-200">QR Voucher</p>
                                    <p class="text-[10px] text-stone-500">Cetak otomatis</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-2 sm:col-span-1 rounded-2xl border border-stone-800/80 bg-stone-900/40 px-4 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="h-8 w-8 rounded-lg bg-sky-500/10 flex items-center justify-center">
                                    <svg class="h-4 w-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-stone-200">Export Laporan</p>
                                    <p class="text-[10px] text-stone-500">PDF & Excel</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative hidden lg:block">
                    <div class="absolute -inset-10 bg-amber-500/[0.06] rounded-[3rem] blur-[60px]"></div>

                    <div class="relative float-anim">
                        <div class="rounded-3xl border border-stone-800/60 bg-stone-900/70 p-7 shadow-2xl shadow-black/40 backdrop-blur-xl">
                            <div class="flex items-center justify-between border-b border-stone-800/60 pb-5">
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-amber-400/70">Dashboard</p>
                                    <p class="mt-1 text-lg font-semibold text-stone-100">Ringkasan Hari Ini</p>
                                </div>
                                <div class="flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-3 py-1 ring-1 ring-emerald-500/20">
                                    <div class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></div>
                                    <span class="text-[11px] font-medium text-emerald-400">Online</span>
                                </div>
                            </div>

                            <!-- Stats -->
                            <div class="mt-5 grid grid-cols-3 gap-3">
                                <div class="rounded-2xl bg-stone-800/50 p-4 ring-1 ring-stone-700/50">
                                    <p class="text-[11px] text-stone-500">Tersedia</p>
                                    <p class="mt-1.5 text-2xl font-bold text-emerald-400">{{ $availableRooms }}</p>
                                    <div class="mt-2 h-1 w-full rounded-full bg-stone-700/50">
                                        <div class="h-1 rounded-full bg-emerald-500/60" style="width: {{ ($availableRooms / $totalRooms) * 100 }}%"></div>
                                    </div>
                                </div>
                                <div class="rounded-2xl bg-stone-800/50 p-4 ring-1 ring-stone-700/50">
                                    <p class="text-[11px] text-stone-500">Terbooking</p>
                                    <p class="mt-1.5 text-2xl font-bold text-amber-400">{{ $bookedRooms }}</p>
                                    <div class="mt-2 h-1 w-full rounded-full bg-stone-700/50">
                                        <div class="h-1 rounded-full bg-amber-500/60" style="width: {{ ($bookedRooms / $totalRooms) * 100 }}%"></div>
                                    </div>
                                </div>
                                <div class="rounded-2xl bg-stone-800/50 p-4 ring-1 ring-stone-700/50">
                                    <p class="text-[11px] text-stone-500">Terisi</p>
                                    <p class="mt-1.5 text-2xl font-bold text-sky-400">{{ $occupiedRooms }}</p>
                                    <div class="mt-2 h-1 w-full rounded-full bg-stone-700/50">
                                        <div class="h-1 rounded-full bg-sky-500/60" style="width: {{ ($occupiedRooms / $totalRooms) * 100 }}%"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mini table -->
                            <div class="mt-5 rounded-2xl bg-stone-800/30 ring-1 ring-stone-700/40 overflow-hidden">
                                <div class="px-4 py-3 border-b border-stone-700/40">
                                    <p class="text-xs font-medium text-stone-400">Booking Terbaru</p>
                                </div>
                                <div class="divide-y divide-stone-700/30">
                                    @forelse($recentBookings as $booking)
                                        <div class="flex items-center justify-between px-4 py-3">
                                            <div class="flex items-center gap-3">
                                                <div class="h-8 w-8 rounded-lg bg-amber-500/10 flex items-center justify-center">
                                                    <span class="text-[10px] font-bold text-amber-400">BK</span>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-medium text-stone-200">{{ $booking->booking_code }}</p>
                                                    <p class="text-[10px] text-stone-500">Rm. {{ $booking->rooms->first()->room_number ?? '-' }}</p>
                                                </div>
                                            </div>
                                            @if($booking->status == 'checked_in')
                                                <span class="rounded-md bg-emerald-500/10 px-2 py-0.5 text-[10px] font-medium text-emerald-400">Check In</span>
                                            @elseif($booking->status == 'pending')
                                                <span class="rounded-md bg-amber-500/10 px-2 py-0.5 text-[10px] font-medium text-amber-400">Pending</span>
                                            @elseif($booking->status == 'checked_out')
                                                <span class="rounded-md bg-stone-500/10 px-2 py-0.5 text-[10px] font-medium text-stone-400">Check Out</span>
                                            @elseif($booking->status == 'cancelled')
                                                <span class="rounded-md bg-red-500/10 px-2 py-0.5 text-[10px] font-medium text-red-400">Cancelled</span>
                                            @else
                                                <span class="rounded-md bg-stone-500/10 px-2 py-0.5 text-[10px] font-medium text-stone-400">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="px-4 py-3 text-center">
                                            <p class="text-xs text-stone-500">Belum ada booking</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-stone-800/40 py-8">
            <div class="mx-auto max-w-7xl px-6 text-center lg:px-8">
                <p class="text-xs text-stone-600">&copy; {{ date('Y') }} Hotel System. Dibuat dengan teliti.</p>
            </div>
        </footer>
    </div>
</body>
</html>
