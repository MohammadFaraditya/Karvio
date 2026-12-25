<x-app-layout>
    {{-- Header Modul Bahan Bakar --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-[#0B3478] leading-tight">
                    ⛽ Bahan Bakar (BBM) — {{ $kendaraan->nama_kendaraan }}
                </h2>
                <p class="text-xs text-[#5A6B85] mt-1 flex flex-wrap items-center gap-2">
                    <span>{{ $kendaraan->merk }} {{ $kendaraan->model }}</span>
                    <span class="badge-plat text-[10px] py-0">{{ $kendaraan->plat_nomor }}</span>
                    <span>Odometer: <span class="font-mono font-medium text-[#0B3478]">{{ number_format($kendaraan->odometer_terakhir) }} km</span></span>
                </p>
            </div>
            <div class="flex gap-2">
                <button onclick="document.getElementById('modal-export-bbm').classList.remove('hidden')"
                    class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-sm px-3.5 py-2 rounded-lg font-medium shadow-sm transition flex items-center gap-1.5">
                    <span>📄</span> Export Laporan
                </button>
                <a href="{{ route('kendaraan.show', $kendaraan) }}"
                    class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-sm px-3.5 py-2 rounded-lg font-medium shadow-sm transition">
                    ← Kembali ke Detail
                </a>
                @if (in_array($akses->role, ['Owner', 'Editor']))
                    <a href="{{ route('kendaraan.bbm.create', $kendaraan) }}"
                        class="bg-[#0B3478] hover:bg-navy-800 text-white text-sm px-4 py-2 rounded-lg font-medium shadow-sm transition">
                        + Catat Pengisian BBM
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F7F9FA] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Pesan Sukses / Error --}}
            @if (session('success'))
                <div class="bg-[#1B8A4E]/10 border border-[#1B8A4E]/30 text-[#1B8A4E] px-4 py-3 rounded-xl flex justify-between items-center font-sans text-sm">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- KARTU METRIK RINGKASAN BBM (DESAIN KARTU SESUAI DESIGN.MD) --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                {{-- Biaya Bulan Ini --}}
                <div class="bg-white border border-[#E2E8ED] rounded-xl p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-[#5A6B85] uppercase tracking-wider">BBM Bulan Ini</span>
                        <div class="w-8 h-8 rounded-full bg-[#EEF1F4] flex items-center justify-center text-sm">💳</div>
                    </div>
                    <div class="mt-2 text-xl font-bold font-mono text-[#0B3478]">
                        Rp {{ number_format($biayaBulanIni, 0, ',', '.') }}
                    </div>
                    <p class="text-xs font-mono text-[#5A6B85] mt-1">
                        Total {{ number_format($literBulanIni, 2, ',', '.') }} Liter
                    </p>
                </div>

                {{-- Biaya Tahun Ini --}}
                <div class="bg-white border border-[#E2E8ED] rounded-xl p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-[#5A6B85] uppercase tracking-wider">BBM Tahun Ini</span>
                        <div class="w-8 h-8 rounded-full bg-[#EEF1F4] flex items-center justify-center text-sm">📅</div>
                    </div>
                    <div class="mt-2 text-xl font-bold font-mono text-[#0B3478]">
                        Rp {{ number_format($biayaTahunIni, 0, ',', '.') }}
                    </div>
                    <p class="text-xs font-sans text-[#5A6B85] mt-1">Tahun {{ date('Y') }}</p>
                </div>

                {{-- Rata-rata Efisiensi Bulan Ini --}}
                <div class="bg-white border border-[#E2E8ED] rounded-xl p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-[#5A6B85] uppercase tracking-wider">Rata-rata KM/L</span>
                        <div class="w-8 h-8 rounded-full bg-[#EEF1F4] flex items-center justify-center text-sm">⚡</div>
                    </div>
                    <div class="mt-2 text-xl font-bold font-mono text-[#0B3478]">
                        {{ $avgKmLiterBulanIni ? number_format($avgKmLiterBulanIni, 2, ',', '.') : '-' }} <span class="text-sm font-normal text-[#5A6B85]">km/l</span>
                    </div>
                    <p class="text-xs font-sans text-[#5A6B85] mt-1">Konsumsi rata-rata bulan ini</p>
                </div>

                {{-- Komparasi Efisiensi Bulan Ini vs Bulan Lalu --}}
                <div class="bg-white border border-[#E2E8ED] rounded-xl p-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-[#5A6B85] uppercase tracking-wider">Efisiensi vs Bln Lalu</span>
                        <div class="w-8 h-8 rounded-full bg-[#EEF1F4] flex items-center justify-center text-sm">📊</div>
                    </div>
                    <div class="mt-2">
                        @php
                            $badgeStyle = match($statusEfisiensi['color']) {
                                'green' => 'bg-[#1B8A4E]/10 text-[#1B8A4E] border-[#1B8A4E]/30',
                                'red'   => 'bg-[#DC4B33]/10 text-[#DC4B33] border-[#DC4B33]/30',
                                default => 'bg-[#0B3478]/10 text-[#0B3478] border-[#0B3478]/30',
                            };
                        @endphp
                        <span class="inline-block font-sans font-semibold text-xs px-2.5 py-1 rounded-full border {{ $badgeStyle }}">
                            {{ $statusEfisiensi['label'] }}
                        </span>
                    </div>
                    <p class="text-xs font-sans text-[#5A6B85] mt-2 truncate" title="{{ $statusEfisiensi['detail'] }}">
                        {{ $statusEfisiensi['detail'] }}
                    </p>
                </div>

            </div>

            {{-- INFORMASI HARGA MASTER BBM AKTIFF --}}
            @if ($hargaBbmAktif->isNotEmpty())
                <div class="bg-white border border-[#E2E8ED] rounded-xl p-4 flex flex-wrap items-center gap-4 text-xs font-sans">
                    <span class="font-bold text-[#0B3478] uppercase tracking-wider flex items-center gap-1">
                        <span>🏷️</span> Referensi Harga BBM:
                    </span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($hargaBbmAktif as $h)
                            <div class="bg-[#EEF1F4] px-3 py-1 rounded-lg border border-[#E2E8ED] text-gray-700">
                                <span class="font-medium text-[#0B3478]">{{ $h->jenis_bbm }}:</span> 
                                <span class="font-mono font-bold">Rp {{ number_format($h->harga_per_liter, 0, ',', '.') }}</span>/L 
                                <span class="text-[10px] text-[#5A6B85] font-mono">({{ $h->tanggal_berlaku->format('d M Y') }})</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- TABEL RIWAYAT PENGISIAN BBM --}}
            <div class="bg-white border border-[#E2E8ED] rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 border-b border-[#E2E8ED] flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-[#0B3478]">Riwayat Pengisian BBM</h3>
                        <p class="text-xs text-[#5A6B85]">Daftar histori transaksi pembelian bahan bakar dan tingkat efisiensi.</p>
                    </div>
                    @if (in_array($akses->role, ['Owner', 'Editor']))
                        <a href="{{ route('kendaraan.bbm.create', $kendaraan) }}"
                            class="text-xs bg-[#EEF1F4] hover:bg-[#E2E8ED] text-[#0B3478] font-semibold px-3 py-1.5 rounded-lg border border-[#E2E8ED]">
                            + Tambah Pengisian
                        </a>
                    @endif
                </div>

                @if ($riwayatBbm->isEmpty())
                    <div class="p-12 text-center text-[#5A6B85] font-sans">
                        <div class="text-4xl mb-3">⛽</div>
                        <p class="font-medium text-gray-700">Belum ada catatan pengisian BBM.</p>
                        <p class="text-xs text-[#5A6B85] mt-1">Klik tombol "+ Catat Pengisian BBM" untuk menambahkan catatan transaksi pertama.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#E2E8ED] text-sm">
                            <thead class="bg-[#F7F9FA] text-[#5A6B85] uppercase text-xs font-sans">
                                <tr>
                                    <th class="px-6 py-3 text-left font-semibold">Tanggal</th>
                                    <th class="px-6 py-3 text-left font-semibold">Jenis BBM</th>
                                    <th class="px-6 py-3 text-right font-semibold">Liter</th>
                                    <th class="px-6 py-3 text-right font-semibold">Total Biaya</th>
                                    <th class="px-6 py-3 text-right font-semibold">Odometer</th>
                                    <th class="px-6 py-3 text-right font-semibold">Efisiensi (KM/L)</th>
                                    @if (in_array($akses->role, ['Owner', 'Editor']))
                                        <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E2E8ED] bg-white">
                                @foreach ($riwayatBbm as $bbm)
                                    <tr class="hover:bg-[#F7F9FA] transition">
                                        {{-- Tanggal (Font Monospace) --}}
                                        <td class="px-6 py-4 whitespace-nowrap font-mono text-gray-900 font-medium">
                                            {{ $bbm->tanggal->format('d M Y') }}
                                        </td>
                                        {{-- Jenis BBM --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-[#0B3478] font-semibold">
                                            {{ $bbm->hargaBbm->jenis_bbm ?? '-' }}
                                            <span class="text-[11px] font-mono text-[#5A6B85] block font-normal">
                                                @ Rp {{ number_format($bbm->hargaBbm->harga_per_liter ?? 0, 0, ',', '.') }}/L
                                            </span>
                                        </td>
                                        {{-- Liter (Font Monospace) --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-medium text-gray-800">
                                            {{ number_format($bbm->liter, 2, ',', '.') }} L
                                        </td>
                                        {{-- Total Biaya (Font Monospace) --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-bold text-[#0B3478]">
                                            Rp {{ number_format($bbm->total_harga, 0, ',', '.') }}
                                        </td>
                                        {{-- Odometer (Font Monospace) --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono text-gray-700">
                                            {{ number_format($bbm->odometer) }} km
                                        </td>
                                        {{-- Efisiensi (Font Monospace) --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-bold">
                                            @if ($bbm->km_per_liter !== null)
                                                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs bg-[#1B8A4E]/10 text-[#1B8A4E]">
                                                    {{ number_format($bbm->km_per_liter, 2, ',', '.') }} km/l
                                                </span>
                                            @else
                                                <span class="text-[#5A6B85] text-xs font-sans font-normal italic">- (Awal)</span>
                                            @endif
                                        </td>
                                        {{-- Aksi Edit & Hapus --}}
                                        @if (in_array($akses->role, ['Owner', 'Editor']))
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-xs font-medium space-x-2">
                                                <a href="{{ route('kendaraan.bbm.edit', [$kendaraan, $bbm]) }}"
                                                    class="text-[#0B3478] hover:underline font-medium">Edit</a>
                                                <form method="POST" action="{{ route('kendaraan.bbm.destroy', [$kendaraan, $bbm]) }}"
                                                    class="inline-block"
                                                    onsubmit="return confirm('Yakin ingin menghapus catatan pengisian BBM ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-[#DC4B33] hover:text-red-900 font-medium">Hapus</button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 border-t border-[#E2E8ED]">
                        {{ $riwayatBbm->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- MODAL EXPORT LAPORAN BBM --}}
    <div id="modal-export-bbm" class="fixed inset-0 z-50 overflow-y-auto hidden bg-gray-900 bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl relative">
            <button onclick="document.getElementById('modal-export-bbm').classList.add('hidden')"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-lg">✕</button>

            <h3 class="text-lg font-bold text-[#0B3478] mb-1">Export Laporan Pengisian BBM</h3>
            <p class="text-xs text-[#5A6B85] mb-4">Pilih format ekspor dan opsional rentang tanggal laporan.</p>

            <form id="form-export-bbm" method="GET" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="export_start_date" :value="__('Dari Tanggal')" />
                        <x-text-input id="export_start_date" name="start_date" type="date" class="mt-1 block w-full font-mono text-sm" />
                    </div>
                    <div>
                        <x-input-label for="export_end_date" :value="__('Sampai Tanggal')" />
                        <x-text-input id="export_end_date" name="end_date" type="date" class="mt-1 block w-full font-mono text-sm" />
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E2E8ED] flex justify-end gap-3">
                    <button type="button" onclick="submitExportBbm('{{ route('export.bbm.pdf', $kendaraan) }}')"
                        class="bg-[#DC4B33] hover:bg-red-700 text-white text-sm px-4 py-2 rounded-lg font-medium shadow-sm transition flex items-center gap-1.5">
                        <span>📕</span> Download PDF
                    </button>
                    <button type="button" onclick="submitExportBbm('{{ route('export.bbm.excel', $kendaraan) }}')"
                        class="bg-[#1B8A4E] hover:bg-green-700 text-white text-sm px-4 py-2 rounded-lg font-medium shadow-sm transition flex items-center gap-1.5">
                        <span>📊</span> Download Excel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function submitExportBbm(urlAction) {
            const form = document.getElementById('form-export-bbm');
            form.action = urlAction;
            form.submit();
            document.getElementById('modal-export-bbm').classList.add('hidden');
        }
    </script>
</x-app-layout>
