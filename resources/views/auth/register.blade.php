<x-guest-layout>
    <x-slot name="title">Daftar</x-slot>

    {{-- Heading --}}
    <div class="mb-6">
        <h2 class="font-heading text-2xl font-bold text-white">Buat akun baru</h2>
        <p class="mt-1 text-sm text-white/60">Daftarkan diri Anda dan mulai pantau kendaraan dengan mudah.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Nama Lengkap --}}
        <div>
            <label for="nama" class="block text-sm font-medium text-white/80 mb-1.5">Nama Lengkap</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required autofocus
                autocomplete="name" placeholder="Nama lengkap Anda"
                class="karvio-input w-full px-4 py-2.5 rounded-lg text-sm focus:outline-none transition">
            @error('nama')
                <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-white/80 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                autocomplete="username" placeholder="nama@email.com"
                class="karvio-input w-full px-4 py-2.5 rounded-lg text-sm focus:outline-none transition">
            @error('email')
                <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- No HP --}}
        <div>
            <label for="no_hp" class="block text-sm font-medium text-white/80 mb-1.5">
                No. HP <span class="text-white/40 font-normal">(opsional)</span>
            </label>
            <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}"
                autocomplete="tel" placeholder="08xxxxxxxxxx"
                class="karvio-input w-full px-4 py-2.5 rounded-lg text-sm focus:outline-none transition">
            @error('no_hp')
                <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-white/80 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required
                autocomplete="new-password" placeholder="Min. 8 karakter"
                class="karvio-input w-full px-4 py-2.5 rounded-lg text-sm focus:outline-none transition">
            @error('password')
                <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-white/80 mb-1.5">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                autocomplete="new-password" placeholder="Ulangi password"
                class="karvio-input w-full px-4 py-2.5 rounded-lg text-sm focus:outline-none transition">
            @error('password_confirmation')
                <p class="mt-1.5 text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <div class="pt-1">
            <button type="submit" class="btn-primary w-full py-3 rounded-lg text-sm tracking-wide">
                Buat Akun
            </button>
        </div>

        {{-- Login Link --}}
        <p class="text-center text-sm text-white/60">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-white font-semibold hover:underline">
                Masuk di sini
            </a>
        </p>
    </form>
</x-guest-layout>
