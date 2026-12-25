<x-app-layout>
    {{-- Header Modul Jurnal Kondisi Kendaraan --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-[#0B3478] leading-tight">
                    📓 Jurnal Kondisi Kendaraan — {{ $kendaraan->nama_kendaraan }}
                </h2>
                <p class="text-xs text-[#5A6B85] mt-1 flex flex-wrap items-center gap-2">
                    <span>{{ $kendaraan->merk }} {{ $kendaraan->model }}</span>
                    <span class="badge-plat text-[10px] py-0">{{ $kendaraan->plat_nomor }}</span>
                    <span>Odometer: <span class="font-mono font-medium text-[#0B3478]">{{ number_format($kendaraan->odometer_terakhir) }} km</span></span>
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('kendaraan.show', $kendaraan) }}"
                    class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-sm px-3.5 py-2 rounded-lg font-medium shadow-sm transition">
                    ← Kembali ke Detail
                </a>
                @if (in_array($akses->role, ['Owner', 'Editor']))
                    <a href="{{ route('kendaraan.jurnal.create', $kendaraan) }}"
                        class="bg-[#0B3478] hover:bg-navy-800 text-white text-sm px-4 py-2 rounded-lg font-medium shadow-sm transition">
                        + Tambah Catatan Jurnal
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F7F9FA] min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Pesan Sukses --}}
            @if (session('success'))
                <div class="bg-[#1B8A4E]/10 border border-[#1B8A4E]/30 text-[#1B8A4E] px-4 py-3 rounded-xl flex justify-between items-center font-sans text-sm">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- BANNER TIMELINE JURNAL KONDISI --}}
            <div class="bg-white border border-[#E2E8ED] rounded-xl p-5 shadow-sm flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-[#0B3478]">Catatan Kondisi & Inspeksi Kendaraan</h3>
                    <p class="text-xs text-[#5A6B85] mt-0.5">Buku jurnal digital untuk mencatat keluhan fisik, hasil inspeksi, atau histori perawatan umum.</p>
                </div>
                @if (in_array($akses->role, ['Owner', 'Editor']))
                    <a href="{{ route('kendaraan.jurnal.create', $kendaraan) }}"
                        class="text-xs bg-[#EEF1F4] hover:bg-[#E2E8ED] text-[#0B3478] font-semibold px-3.5 py-2 rounded-lg border border-[#E2E8ED] flex items-center gap-1.5 whitespace-nowrap">
                        <span>✏️</span> Tulis Catatan Baru
                    </a>
                @endif
            </div>

            {{-- TIMELINE LIST CATATAN JURNAL --}}
            @if ($jurnalList->isEmpty())
                <div class="bg-white border border-[#E2E8ED] rounded-xl p-12 text-center text-[#5A6B85] font-sans shadow-sm">
                    <div class="text-4xl mb-3">📓</div>
                    <p class="font-medium text-gray-700">Belum ada catatan jurnal yang dibuat.</p>
                    <p class="text-xs text-[#5A6B85] mt-1">Klik "+ Tambah Catatan Jurnal" untuk menulis catatan fisik / keluhan kendaraan Anda.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($jurnalList as $jurnal)
                        <div class="bg-white border border-[#E2E8ED] rounded-xl p-5 shadow-sm hover:shadow-md transition">
                            <div class="flex items-start justify-between border-b border-[#E2E8ED] pb-3 mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-[#EEF1F4] text-[#0B3478] flex items-center justify-center font-bold text-base flex-shrink-0">
                                        📝
                                    </div>
                                    <div>
                                        {{-- Tanggal (Font Monospace) --}}
                                        <div class="font-mono font-bold text-gray-900 text-base">
                                            {{ $jurnal->tanggal->format('d M Y') }}
                                        </div>
                                        {{-- Odometer --}}
                                        <div class="text-xs text-[#5A6B85] font-sans">
                                            Odometer saat catatan: 
                                            @if ($jurnal->odometer !== null)
                                                <span class="font-mono font-semibold text-[#0B3478]">{{ number_format($jurnal->odometer) }} km</span>
                                            @else
                                                <span class="italic text-gray-400">Tidak dicatat</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Aksi Edit & Delete --}}
                                @if (in_array($akses->role, ['Owner', 'Editor']))
                                    <div class="flex items-center gap-2 text-xs font-medium">
                                        <a href="{{ route('kendaraan.jurnal.edit', [$kendaraan, $jurnal]) }}"
                                            class="text-[#0B3478] hover:underline font-medium bg-[#EEF1F4] px-2.5 py-1 rounded-md">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('kendaraan.jurnal.destroy', [$kendaraan, $jurnal]) }}"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan jurnal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-[#DC4B33] hover:underline font-medium bg-[#DC4B33]/[0.12] px-2.5 py-1 rounded-md">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            {{-- Isi Catatan --}}
                            <div class="text-gray-800 text-sm whitespace-pre-line leading-relaxed font-sans pl-1 border-l-2 border-[#0B3478]/30">
                                {{ $jurnal->catatan }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $jurnalList->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
