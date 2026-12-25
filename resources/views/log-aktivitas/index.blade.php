<x-app-layout>
    {{-- Header Modul Log Aktivitas --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-[#0B3478] leading-tight flex items-center gap-2">
                    <span>📜</span> Log Aktivitas — {{ $kendaraan->nama_kendaraan }}
                </h2>
                <p class="text-xs text-[#5A6B85] mt-1 font-sans">
                    {{ $kendaraan->merk }} {{ $kendaraan->model }} 
                    <span class="font-mono bg-gray-100 text-[#0B3478] px-1.5 py-0.5 rounded border border-[#E2E8ED] text-xs font-semibold">{{ $kendaraan->plat_nomor }}</span> 
                    • Rekam jejak audit perubahan data kendaraan
                </p>
            </div>
            <div>
                <a href="{{ route('kendaraan.show', $kendaraan) }}"
                    class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-sm px-3.5 py-2 rounded-lg font-medium shadow-sm transition">
                    ← Kembali ke Detail
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F7F9FA] min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- FILTER FORM BAR --}}
            <div class="bg-white border border-[#E2E8ED] rounded-xl p-4 shadow-sm">
                <form method="GET" action="{{ route('kendaraan.log-aktivitas.index', $kendaraan) }}" class="flex flex-col md:flex-row gap-4 items-end">
                    
                    {{-- Filter Subjek Aktivitas --}}
                    <div class="flex-1 w-full">
                        <x-input-label for="subjek_type" :value="__('Modul Aktivitas')" />
                        <select id="subjek_type" name="subjek_type"
                            class="mt-1 block w-full border-[#E2E8ED] rounded-lg shadow-sm focus:border-[#0B3478] focus:ring-[#0B3478] text-sm text-gray-900 font-sans">
                            <option value="">Semua Modul (Servis, BBM, Pajak, dll)</option>
                            <option value="Servis" {{ $subjekType === 'Servis' ? 'selected' : '' }}>🔧 Servis & Maintenance</option>
                            <option value="BBM" {{ $subjekType === 'BBM' ? 'selected' : '' }}>⛽ Pengisian BBM</option>
                            <option value="Pajak" {{ $subjekType === 'Pajak' ? 'selected' : '' }}>📋 Kewajiban Pajak</option>
                            <option value="Jurnal" {{ $subjekType === 'Jurnal' ? 'selected' : '' }}>📓 Jurnal Kondisi</option>
                            <option value="Kendaraan" {{ $subjekType === 'Kendaraan' ? 'selected' : '' }}>🚗 Informasi Kendaraan</option>
                            <option value="Anggota" {{ $subjekType === 'Anggota' ? 'selected' : '' }}>👥 Kelola Anggota</option>
                        </select>
                    </div>

                    {{-- Filter Dari Tanggal --}}
                    <div class="w-full md:w-44">
                        <x-input-label for="start_date" :value="__('Dari Tanggal')" />
                        <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full font-mono text-sm"
                            :value="$startDate" />
                    </div>

                    {{-- Filter Sampai Tanggal --}}
                    <div class="w-full md:w-44">
                        <x-input-label for="end_date" :value="__('Sampai Tanggal')" />
                        <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full font-mono text-sm"
                            :value="$endDate" />
                    </div>

                    {{-- Tombol Filter & Reset --}}
                    <div class="flex gap-2 w-full md:w-auto">
                        <button type="submit"
                            class="bg-[#0B3478] hover:bg-navy-800 text-white text-sm px-4 py-2 rounded-lg font-medium shadow-sm transition">
                            Terapkan Filter
                        </button>
                        @if ($subjekType || $startDate || $endDate)
                            <a href="{{ route('kendaraan.log-aktivitas.index', $kendaraan) }}"
                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-3 py-2 rounded-lg transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- TIMELINE AUDIT LOG --}}
            @if ($logs->isEmpty())
                <div class="bg-white border border-[#E2E8ED] rounded-xl p-12 text-center text-[#5A6B85] font-sans shadow-sm">
                    <div class="text-4xl mb-3">📜</div>
                    <p class="font-medium text-gray-700">Belum ada riwayat aktivitas yang tercatat.</p>
                    <p class="text-xs text-[#5A6B85] mt-1">Seluruh aktivitas penambahan, pengubahan, atau penghapusan data akan terekam di sini secara otomatis.</p>
                </div>
            @else
                <div class="bg-white border border-[#E2E8ED] rounded-xl shadow-sm overflow-hidden">
                    <div class="divide-y divide-[#E2E8ED]">
                        @foreach ($logs as $log)
                            @php
                                $actionBadge = match($log->aksi) {
                                    'tambah'    => 'bg-[#1B8A4E]/[0.12] text-[#1B8A4E] border-[#1B8A4E]/25',
                                    'edit'      => 'bg-[#E08A1E]/[0.12] text-[#E08A1E] border-[#E08A1E]/25',
                                    'hapus'     => 'bg-[#DC4B33]/[0.12] text-[#DC4B33] border-[#DC4B33]/25',
                                    'ubah_role' => 'bg-[#0B3478]/[0.12] text-[#0B3478] border-[#0B3478]/25',
                                    default     => 'bg-[#EEF1F4] text-[#5A6B85] border-[#E2E8ED]',
                                };

                                $subjekIcon = match($log->subjek_type) {
                                    'Servis'    => '🔧',
                                    'BBM'       => '⛽',
                                    'Pajak'     => '📋',
                                    'Jurnal'    => '📓',
                                    'Kendaraan' => '🚗',
                                    'Anggota'   => '👥',
                                    default     => '📝',
                                };
                            @endphp

                            <div class="p-4 hover:bg-[#EEF1F4]/30 transition flex items-start justify-between gap-4">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <div class="w-9 h-9 rounded-full bg-[#EEF1F4] text-[#0B3478] flex items-center justify-center font-bold text-base flex-shrink-0 mt-0.5">
                                        {{ $subjekIcon }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-bold text-sm text-gray-900">{{ $log->causer_nama ?? 'Sistem' }}</span>
                                            <span class="text-xs px-2 py-0.5 rounded-full border font-semibold font-sans uppercase tracking-wider text-[10px] {{ $actionBadge }}">
                                                {{ strtoupper($log->aksi) }}
                                            </span>
                                            <span class="text-xs font-semibold text-[#0B3478] bg-[#0B3478]/5 px-2 py-0.5 rounded font-sans">
                                                {{ $log->subjek_type }}
                                            </span>
                                        </div>
                                        <p class="text-sm font-sans text-gray-700 mt-1">
                                            {{ $log->deskripsi }}
                                        </p>
                                    </div>
                                </div>

                                <div class="text-right flex-shrink-0">
                                    <span class="text-xs font-mono font-medium text-[#5A6B85] block">
                                        {{ $log->created_at->format('d M Y, H:i') }} WIB
                                    </span>
                                    <span class="text-[11px] font-mono text-gray-400 block mt-0.5">
                                        {{ $log->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="p-4 border-t border-[#E2E8ED]">
                        {{ $logs->links() }}
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
