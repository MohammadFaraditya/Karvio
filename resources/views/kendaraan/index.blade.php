<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-heading font-semibold text-xl text-[#0B3478] leading-tight">Kendaraan Saya</h2>
                <p class="text-xs text-[#5A6B85] mt-0.5">Kelola daftar kendaraan pribadi dan keluarga Anda.</p>
            </div>
            <a href="{{ route('kendaraan.create') }}" class="karvio-btn-primary text-xs sm:text-sm whitespace-nowrap">
                + Tambah Kendaraan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-5 bg-[#1B8A4E]/[0.12] border border-[#1B8A4E]/25 text-[#1B8A4E] px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($kendaraan->isEmpty())
                <div class="karvio-card p-12 text-center">
                    <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-[#EEF1F4] text-[#0B3478] flex items-center justify-center">
                        <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                            <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                            <path d="M5 17h-2v-6l2 -5h9l4 5h1a2 2 0 0 1 2 2v4h-2m-4 0h-6m-6 -6h15m-6 0v-5" />
                        </svg>
                    </div>
                    <p class="font-heading text-[#0B3478] font-semibold text-lg mb-1">Belum ada kendaraan</p>
                    <p class="text-[#5A6B85] text-sm mb-6">Mulai dengan menambahkan kendaraan pertama Anda.</p>
                    <a href="{{ route('kendaraan.create') }}" class="karvio-btn-primary px-6 py-2.5">
                        + Tambah Kendaraan
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($kendaraan as $item)
                        <div class="karvio-card overflow-hidden hover:border-[#0B3478]/30 transition">
                            {{-- Foto --}}
                            <div class="h-40 bg-[#EEF1F4] overflow-hidden flex items-center justify-center border-b border-[#E2E8ED]">
                                @if ($item->foto)
                                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama_kendaraan }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="flex flex-col items-center text-[#5A6B85]/60">
                                        <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                            <path d="M5 17h-2v-6l2 -5h9l4 5h1a2 2 0 0 1 2 2v4h-2m-4 0h-6m-6 -6h15m-6 0v-5" />
                                        </svg>
                                        <span class="text-xs mt-1.5">Tidak ada foto</span>
                                    </div>
                                @endif
                            </div>

                            <div class="p-5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="font-heading font-semibold text-[#0B3478] text-lg truncate">{{ $item->nama_kendaraan }}</h3>
                                        <p class="text-xs text-[#5A6B85]">
                                            {{ $item->merk }} {{ $item->model }}
                                            @if ($item->tahun)
                                                &bull; <span class="font-mono">{{ $item->tahun }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-3 flex items-center justify-between gap-2">
                                    <span class="badge-plat">{{ $item->plat_nomor }}</span>
                                    <span class="text-xs font-mono font-semibold text-[#0B3478]">
                                        {{ number_format($item->odometer_terakhir) }} <span class="font-normal text-[#5A6B85]">km</span>
                                    </span>
                                </div>

                                <div class="mt-4 pt-3 border-t border-[#E2E8ED] flex gap-2">
                                    <a href="{{ route('kendaraan.show', $item) }}" class="flex-1 karvio-btn-primary text-xs py-2">
                                        Detail
                                    </a>
                                    <a href="{{ route('kendaraan.edit', $item) }}" class="flex-1 karvio-btn-secondary text-xs py-2">
                                        Edit
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
