<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-amber-400">Masuk sistem</p>
        <h2 class="mt-2 text-2xl font-bold text-white">Selamat datang kembali</h2>
        <p class="mt-2 text-sm leading-6 text-stone-400">Gunakan akun yang sudah terdaftar untuk melanjutkan pengelolaan hotel.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-400">
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-stone-300 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="block w-full rounded-xl border border-stone-700 bg-stone-800/50 px-4 py-2.5 text-sm text-white shadow-sm placeholder:text-stone-500 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/40 transition">
            @error('email')<p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>@enderror
        </div>

        <div class="mt-4">
            <label for="password" class="block text-sm font-medium text-stone-300 mb-1.5">Kata Sandi</label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="block w-full rounded-xl border border-stone-700 bg-stone-800/50 px-4 py-2.5 pr-10 text-sm text-white shadow-sm placeholder:text-stone-500 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/40 transition">
                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-500 hover:text-stone-300 transition">
                    <svg id="eye-open" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                    <svg id="eye-closed" class="h-5 w-5 hidden" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
            @error('password')<p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>@enderror
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded-lg border-stone-600 bg-stone-800 text-amber-500 shadow-sm focus:ring-amber-500/40" name="remember">
                <span class="text-sm text-stone-400">Ingat saya</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-6 gap-3">
            @if (Route::has('password.request'))
                <a class="text-sm text-stone-500 hover:text-amber-400 transition" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-stone-900 shadow-lg shadow-amber-500/20 transition hover:bg-amber-400">
                Masuk
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </button>
        </div>

        <p class="mt-6 text-center text-sm text-stone-500">
            Belum punya akun? <a href="{{ route('register') }}" class="text-amber-400 hover:text-amber-300 font-medium transition">Daftar sekarang</a>
        </p>
    </form>

    <script>
    function togglePassword() {
        const pw = document.getElementById('password');
        const open = document.getElementById('eye-open');
        const closed = document.getElementById('eye-closed');
        if (pw.type === 'password') {
            pw.type = 'text';
            open.classList.add('hidden');
            closed.classList.remove('hidden');
        } else {
            pw.type = 'password';
            open.classList.remove('hidden');
            closed.classList.add('hidden');
        }
    }
    </script>
</x-guest-layout>
