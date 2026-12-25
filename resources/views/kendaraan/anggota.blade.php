<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-heading font-semibold text-xl text-[#0B3478] leading-tight">
                Kelola Anggota — {{ $kendaraan->nama_kendaraan }}
            </h2>
            <a href="{{ route('kendaraan.show', $kendaraan) }}" class="karvio-btn-secondary text-xs">
                ← Kembali ke Detail
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('success'))
                <div class="bg-[#1B8A4E]/[0.12] border border-[#1B8A4E]/25 text-[#1B8A4E] px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-[#DC4B33]/[0.12] border border-[#DC4B33]/25 text-[#DC4B33] px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Form Undang Anggota --}}
            <div class="karvio-card p-6">
                <h3 class="font-heading font-semibold text-base text-[#0B3478] mb-4">Undang Anggota</h3>
                <form method="POST" action="{{ route('kendaraan.anggota.store', $kendaraan) }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <x-input-label for="email" :value="__('Email Anggota')" />
                            <x-text-input id="email" name="email" type="email" class="block w-full"
                                :value="old('email')" placeholder="email@contoh.com" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="role" :value="__('Role')" />
                            <select id="role" name="role"
                                class="block w-full border-[#E2E8ED] rounded-lg text-sm text-[#1A2B3C] focus:ring-[#0B3478]/20 focus:border-[#0B3478]">
                                <option value="Editor" {{ old('role') === 'Editor' ? 'selected' : '' }}>Editor</option>
                                <option value="Viewer" {{ old('role') === 'Viewer' ? 'selected' : '' }}>Viewer</option>
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-1" />
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-between gap-4">
                        <p class="text-[11px] text-[#5A6B85]">
                            Jika email belum terdaftar, akan dikirim link undangan untuk mendaftar.
                        </p>
                        <x-primary-button class="flex-shrink-0">Kirim Undangan</x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Daftar Anggota --}}
            <div class="karvio-card overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E2E8ED]">
                    <h3 class="font-heading font-semibold text-base text-[#0B3478]">
                        Daftar Anggota (<span class="font-mono">{{ $anggota->count() }}</span>)
                    </h3>
                </div>

                <ul class="divide-y divide-[#E2E8ED]">
                    @foreach ($anggota as $item)
                        <li class="px-6 py-4 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $item->user->avatar_url }}" alt="Avatar"
                                    class="w-10 h-10 rounded-full object-cover border border-[#E2E8ED] bg-[#EEF1F4] flex-shrink-0">
                                <div class="min-w-0">
                                    <p class="font-medium text-[#1A2B3C] truncate">{{ $item->user->nama }}</p>
                                    <p class="text-xs text-[#5A6B85] truncate">{{ $item->user->email }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 flex-shrink-0">
                                @if ($item->role === 'Owner')
                                    <span class="px-2.5 py-0.5 text-[10px] font-semibold bg-[#0B3478]/[0.12] text-[#0B3478] rounded-full">
                                        Owner
                                    </span>
                                @else
                                    <form method="POST"
                                        action="{{ route('kendaraan.anggota.update', [$kendaraan, $item]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" onchange="this.form.submit()"
                                            class="text-xs border-[#E2E8ED] rounded-lg focus:ring-[#0B3478]/20 focus:border-[#0B3478]">
                                            <option value="Editor" {{ $item->role === 'Editor' ? 'selected' : '' }}>Editor</option>
                                            <option value="Viewer" {{ $item->role === 'Viewer' ? 'selected' : '' }}>Viewer</option>
                                        </select>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('kendaraan.anggota.destroy', [$kendaraan, $item]) }}"
                                        onsubmit="return confirm('Yakin ingin mencabut akses anggota ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-[#DC4B33] hover:underline">
                                            Cabut
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Keterangan Role --}}
            <div class="bg-[#0B3478]/[0.05] border border-[#0B3478]/15 rounded-2xl p-4">
                <h4 class="text-xs font-semibold text-[#0B3478] uppercase tracking-wider mb-2">Keterangan Role</h4>
                <ul class="text-xs text-[#5A6B85] space-y-1">
                    <li><strong class="text-[#0B3478]">Owner</strong> — Kontrol penuh: CRUD semua data + kelola anggota</li>
                    <li><strong class="text-[#0B3478]">Editor</strong> — Dapat tambah dan ubah data (servis, BBM, pajak, jurnal)</li>
                    <li><strong class="text-[#0B3478]">Viewer</strong> — Hanya dapat melihat data, tidak bisa mengubah</li>
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>
