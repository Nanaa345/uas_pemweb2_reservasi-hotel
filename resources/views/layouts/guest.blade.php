<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>{{ config('app.name', 'Hotel System') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700;playfair+display:700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-display { font-family: 'Playfair Display', serif; }
        .font-body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="font-body antialiased bg-stone-950 text-stone-100">
    <div class="relative min-h-screen overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-stone-950 via-stone-900 to-stone-950"></div>
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-amber-500/[0.04] rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-stone-700/[0.06] rounded-full blur-[100px]"></div>
        <div class="absolute inset-0 opacity-20 [background-image:linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] [background-size:24px_24px]"></div>

        <div class="relative mx-auto grid min-h-screen max-w-7xl grid-cols-1 lg:grid-cols-[0.95fr_1.05fr]">
            <!-- Left: Copy -->
            <div class="flex items-center px-6 py-10 lg:px-12">
                <div class="max-w-xl">
                    <a href="/" class="inline-flex items-center gap-3 group">
                        <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center shadow-lg shadow-amber-500/20">
                            <svg class="h-6 w-6 text-stone-900" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 21V7l9-4 9 4v14H3zm2-2h4v-5h2v5h4V8l-6-2.5L5 8v11zm6-2v-3h2v3h-2z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="block text-[10px] font-semibold uppercase tracking-[0.35em] text-amber-400/80">Grand</span>
                            <span class="block text-sm font-semibold text-stone-200 -mt-0.5">Sistem Hotel</span>
                        </div>
                    </a>

                    <h1 class="mt-10 font-display text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">
                        Kelola hotel<br>
                        <span class="bg-gradient-to-r from-amber-400 to-amber-300 bg-clip-text text-transparent">lebih mudah.</span>
                    </h1>
                    <p class="mt-4 max-w-md text-base leading-relaxed text-stone-400">
                        Satu tempat untuk semua kebutuhan operasional hotel — dari reservasi kamar, manajemen tamu, hingga cetak voucher.
                    </p>

                    <div class="mt-10 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl border border-stone-800/60 bg-stone-900/40 px-4 py-3.5 text-sm text-stone-400">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="h-6 w-6 rounded-md bg-amber-500/10 flex items-center justify-center">
                                    <svg class="h-3 w-3 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/></svg>
                                </div>
                                <span class="text-xs font-medium text-stone-300">Mode Gelap</span>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-stone-800/60 bg-stone-900/40 px-4 py-3.5 text-sm text-stone-400">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="h-6 w-6 rounded-md bg-amber-500/10 flex items-center justify-center">
                                    <svg class="h-3 w-3 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6Z"/></svg>
                                </div>
                                <span class="text-xs font-medium text-stone-300">Voucher QR</span>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-stone-800/60 bg-stone-900/40 px-4 py-3.5 text-sm text-stone-400">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="h-6 w-6 rounded-md bg-amber-500/10 flex items-center justify-center">
                                    <svg class="h-3 w-3 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                </div>
                                <span class="text-xs font-medium text-stone-300">Ekspor Laporan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Form Card -->
            <div class="flex items-center justify-center px-6 py-10 lg:px-12">
                <div class="w-full max-w-md">
                    <div class="rounded-3xl border border-stone-800/60 bg-stone-900/70 p-8 shadow-2xl shadow-black/40 backdrop-blur-xl">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
