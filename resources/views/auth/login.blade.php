<x-guest-layout>
    <x-slot name="title">Masuk</x-slot>

    {{-- Heading --}}
    <div class="mb-8">
        <h2 class="font-heading text-2xl font-bold text-white">Selamat datang kembali</h2>
        <p class="mt-1 text-sm text-white/60">Masuk ke akun Karvio Anda untuk melanjutkan.</p>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="mb-4 p-3 bg-white/10 border border-white/20 rounded-lg text-sm text-white">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-white/80 mb-1.5">
                Alamat Email
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
                class="karvio-input w-full px-4 py-2.5 rounded-lg text-sm focus:outline-none transition"
            >
            @error('email')
                <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-white/80">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-white/60 hover:text-white transition">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="karvio-input w-full px-4 py-2.5 rounded-lg text-sm focus:outline-none transition"
            >
            @error('password')
                <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center gap-2">
            <input
                id="remember_me"
                type="checkbox"
                name="remember"
                class="w-4 h-4 rounded border-white/30 bg-white/10 text-white focus:ring-white/30"
            >
            <label for="remember_me" class="text-sm text-white/70">Ingat saya</label>
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="btn-primary w-full py-3 rounded-lg text-sm tracking-wide">
            Masuk ke Karvio
        </button>

        {{-- Register Link --}}
        <p class="text-center text-sm text-white/60">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-white font-semibold hover:underline">
                Daftar sekarang
            </a>
        </p>
    </form>
</x-guest-layout>
