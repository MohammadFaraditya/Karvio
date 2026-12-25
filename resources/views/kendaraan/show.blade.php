<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <h2 class="font-heading font-semibold text-xl text-[#0B3478] leading-tight truncate">
                    {{ $kendaraan->nama_kendaraan }}
                </h2>
                <span class="badge-plat flex-shrink-0">{{ $kendaraan->plat_nomor }}</span>
            </div>
            <div class="flex flex-wrap gap-2">
                @if ($akses->role === 'Owner')
                    <a href="{{ route('kendaraan.anggota.index', $kendaraan) }}" class="karvio-btn-secondary text-xs">
                        Kelola Anggota
                    </a>
                @endif

                @if (in_array($akses->role, ['Owner', 'Editor']))
                    <a href="{{ route('kendaraan.edit', $kendaraan) }}" class="karvio-btn-secondary text-xs">
                        Edit
                    </a>
                @endif

                @if ($akses->role === 'Owner')
                    <form method="POST" action="{{ route('kendaraan.destroy', $kendaraan) }}"
                        onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-medium bg-[#DC4B33]/[0.12] text-[#DC4B33] hover:bg-[#DC4B33] hover:text-white transition">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('success'))
                <div class="bg-[#1B8A4E]/[0.12] border border-[#1B8A4E]/25 text-[#1B8A4E] px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Info Kendaraan Hero Card --}}
            <div class="karvio-card-hero overflow-hidden">
                <div class="md:flex">
                    <div class="md:w-64 h-48 md:h-auto bg-[#EEF1F4] flex-shrink-0 border-b md:border-b-0 md:border-r border-[#E2E8ED]">
                        <img src="{{ $kendaraan->foto_url }}" alt="{{ $kendaraan->nama_kendaraan }}"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <p class="text-[11px] font-medium text-[#5A6B85] uppercase tracking-wider">Merk / Model</p>
                                <p class="font-medium text-[#1A2B3C] mt-1">{{ $kendaraan->merk }} {{ $kendaraan->model }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium text-[#5A6B85] uppercase tracking-wider">Tahun</p>
                                <p class="font-mono font-medium text-[#1A2B3C] mt-1">{{ $kendaraan->tahun ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium text-[#5A6B85] uppercase tracking-wider">Plat Nomor</p>
                                <div class="mt-1.5">
                                    <span class="badge-plat">{{ $kendaraan->plat_nomor }}</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium text-[#5A6B85] uppercase tracking-wider">Odometer Terakhir</p>
                                <p class="font-mono font-semibold text-[#0B3478] text-[22px] mt-0.5 leading-tight">
                                    {{ number_format($kendaraan->odometer_terakhir) }} <span class="text-xs font-normal text-[#5A6B85]">km</span>
                                </p>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium text-[#5A6B85] uppercase tracking-wider">Role Anda</p>
                                @php
                                    $roleBadge = match ($akses->role) {
                                        'Owner'  => 'bg-[#0B3478]/[0.12] text-[#0B3478]',
                                        'Editor' => 'bg-[#E08A1E]/[0.12] text-[#E08A1E]',
                                        default  => 'bg-[#EEF1F4] text-[#5A6B85]',
                                    };
                                @endphp
                                <span class="inline-block mt-1.5 px-2.5 py-0.5 text-[10px] font-semibold rounded-full {{ $roleBadge }}">
                                    {{ $akses->role }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Update Odometer --}}
            @if (in_array($akses->role, ['Owner', 'Editor']))
                <div class="karvio-card p-5">
                    <h3 class="font-heading font-semibold text-base text-[#0B3478] mb-3">Update Odometer</h3>
                    <form method="POST" action="{{ route('kendaraan.odometer', $kendaraan) }}"
                        class="flex flex-col sm:flex-row gap-3 sm:items-end">
                        @csrf
                        @method('PATCH')
                        <div class="flex-1">
                            <x-input-label for="odometer_terakhir" :value="__('Odometer Baru (km)')" />
                            <x-text-input id="odometer_terakhir" name="odometer_terakhir" type="number"
                                class="block w-full font-mono" :value="old('odometer_terakhir', $kendaraan->odometer_terakhir)"
                                min="{{ $kendaraan->odometer_terakhir }}" required />
                            <x-input-error :messages="$errors->get('odometer_terakhir')" class="mt-1" />
                        </div>
                        <x-primary-button class="w-full sm:w-auto">Simpan Odometer</x-primary-button>
                    </form>
                </div>
            @endif

            {{-- Menu Modul (DESIGN.md Flat cards with Tabler outline icons) --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
                <a href="{{ route('kendaraan.servis.index', $kendaraan) }}"
                    class="karvio-card p-5 text-center hover:border-[#0B3478]/40 transition group">
                    <div class="w-10 h-10 mx-auto mb-2.5 rounded-full bg-[#EEF1F4] text-[#5A6B85] group-hover:text-[#0B3478] flex items-center justify-center transition">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l6 6a2 2 0 0 1 -3 3l-6 -6a6 6 0 0 1 -8 -8l3.5 3.5" /></svg>
                    </div>
                    <p class="text-[13px] font-semibold text-[#0B3478]">Riwayat Servis</p>
                </a>
                <a href="{{ route('kendaraan.bbm.index', $kendaraan) }}"
                    class="karvio-card p-5 text-center hover:border-[#0B3478]/40 transition group">
                    <div class="w-10 h-10 mx-auto mb-2.5 rounded-full bg-[#EEF1F4] text-[#5A6B85] group-hover:text-[#0B3478] flex items-center justify-center transition">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 11h1a2 2 0 0 1 2 2v3a1.5 1.5 0 0 0 3 0v-7l-3 -3" /><path d="M4 20v-14a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v14" /><path d="M3 20l12 0" /><path d="M4 11l10 0" /></svg>
                    </div>
                    <p class="text-[13px] font-semibold text-[#0B3478]">Bahan Bakar</p>
                </a>
                <a href="{{ route('kendaraan.pajak.index', $kendaraan) }}"
                    class="karvio-card p-5 text-center hover:border-[#0B3478]/40 transition group">
                    <div class="w-10 h-10 mx-auto mb-2.5 rounded-full bg-[#EEF1F4] text-[#5A6B85] group-hover:text-[#0B3478] flex items-center justify-center transition">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" /><path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M9 12l2 2l4 -4" /></svg>
                    </div>
                    <p class="text-[13px] font-semibold text-[#0B3478]">Pajak</p>
                </a>
                <a href="{{ route('kendaraan.jurnal.index', $kendaraan) }}"
                    class="karvio-card p-5 text-center hover:border-[#0B3478]/40 transition group">
                    <div class="w-10 h-10 mx-auto mb-2.5 rounded-full bg-[#EEF1F4] text-[#5A6B85] group-hover:text-[#0B3478] flex items-center justify-center transition">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h11a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-11a1 1 0 0 1 -1 -1v-14a1 1 0 0 1 1 -1m3 0v18" /><path d="M13 8l2 0" /><path d="M13 12l2 0" /></svg>
                    </div>
                    <p class="text-[13px] font-semibold text-[#0B3478]">Jurnal</p>
                </a>
                @if (in_array($akses->role, ['Owner', 'Editor']))
                    <a href="{{ route('kendaraan.log-aktivitas.index', $kendaraan) }}"
                        class="karvio-card p-5 text-center hover:border-[#0B3478]/40 transition group">
                        <div class="w-10 h-10 mx-auto mb-2.5 rounded-full bg-[#EEF1F4] text-[#5A6B85] group-hover:text-[#0B3478] flex items-center justify-center transition">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8l0 4l2 2" /><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5" /></svg>
                        </div>
                        <p class="text-[13px] font-semibold text-[#0B3478]">Log Aktivitas</p>
                    </a>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
