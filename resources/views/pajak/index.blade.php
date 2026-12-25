<x-app-layout>
    {{-- Header Modul Pajak Kendaraan --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-[#0B3478] leading-tight">
                    📋 Pajak Kendaraan — {{ $kendaraan->nama_kendaraan }}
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
                    <a href="{{ route('kendaraan.pajak.create', $kendaraan) }}"
                        class="bg-[#0B3478] hover:bg-navy-800 text-white text-sm px-4 py-2 rounded-lg font-medium shadow-sm transition">
                        + Tambah Data Pajak
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F7F9FA] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Pesan Sukses --}}
            @if (session('success'))
                <div class="bg-[#1B8A4E]/10 border border-[#1B8A4E]/30 text-[#1B8A4E] px-4 py-3 rounded-xl flex justify-between items-center font-sans text-sm">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- SECTION 1: WIDGET KARTU STATUS PAJAK AKTIF --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Status Pajak Tahunan --}}
                <div class="bg-white border border-[#E2E8ED] rounded-xl p-5 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <span class="text-xs font-semibold text-[#5A6B85] uppercase tracking-wider">Pajak Tahunan (STNK)</span>
                                <h3 class="text-lg font-bold text-[#0B3478] mt-0.5">PKB Tahunan</h3>
                            </div>
                            @if ($pajakTahunan)
                                @php
                                    $st = $pajakTahunan->status_indikator;
                                    $badgeStyle = match($st['color']) {
                                        'green' => 'bg-[#1B8A4E]/10 text-[#1B8A4E] border-[#1B8A4E]/30',
                                        'amber' => 'bg-[#E08A1E]/10 text-[#E08A1E] border-[#E08A1E]/30',
                                        'red'   => 'bg-[#DC4B33]/10 text-[#DC4B33] border-[#DC4B33]/30',
                                        default => 'bg-gray-100 text-gray-800 border-gray-200',
                                    };
                                @endphp
                                <span class="font-sans font-semibold text-xs px-3 py-1 rounded-full border {{ $badgeStyle }}">
                                    {{ $st['label'] }}
                                </span>
                            @else
                                <span class="font-sans text-xs px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 border border-gray-200">
                                    Belum Ada Data
                                </span>
                            @endif
                        </div>

                        @if ($pajakTahunan)
                            <div class="mt-3 pt-3 border-t border-[#E2E8ED] space-y-2 text-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-[#5A6B85] text-xs">Jatuh Tempo:</span>
                                    <span class="font-mono font-bold text-gray-900 text-base">
                                        {{ $pajakTahunan->tanggal_jatuh_tempo->format('d M Y') }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-[#5A6B85] text-xs">Status Sisa Waktu:</span>
                                    <span class="font-mono font-medium text-xs text-gray-700">
                                        {{ $pajakTahunan->status_indikator['detail'] }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-[#5A6B85] text-xs">Estimasi Biaya:</span>
                                    <span class="font-mono font-semibold text-[#0B3478]">
                                        {{ $pajakTahunan->biaya ? 'Rp ' . number_format($pajakTahunan->biaya, 0, ',', '.') : '-' }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <p class="text-xs text-[#5A6B85] mt-2 italic">Belum ada catatan jatuh tempo pajak tahunan.</p>
                        @endif
                    </div>
                </div>

                {{-- Status Pajak 5 Tahunan --}}
                <div class="bg-white border border-[#E2E8ED] rounded-xl p-5 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <span class="text-xs font-semibold text-[#5A6B85] uppercase tracking-wider">Pajak 5 Tahunan (Ganti Plat)</span>
                                <h3 class="text-lg font-bold text-[#0B3478] mt-0.5">STNK 5 Tahunan</h3>
                            </div>
                            @if ($pajak5Tahunan)
                                @php
                                    $st5 = $pajak5Tahunan->status_indikator;
                                    $badgeStyle5 = match($st5['color']) {
                                        'green' => 'bg-[#1B8A4E]/10 text-[#1B8A4E] border-[#1B8A4E]/30',
                                        'amber' => 'bg-[#E08A1E]/10 text-[#E08A1E] border-[#E08A1E]/30',
                                        'red'   => 'bg-[#DC4B33]/10 text-[#DC4B33] border-[#DC4B33]/30',
                                        default => 'bg-gray-100 text-gray-800 border-gray-200',
                                    };
                                @endphp
                                <span class="font-sans font-semibold text-xs px-3 py-1 rounded-full border {{ $badgeStyle5 }}">
                                    {{ $st5['label'] }}
                                </span>
                            @else
                                <span class="font-sans text-xs px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 border border-gray-200">
                                    Belum Ada Data
                                </span>
                            @endif
                        </div>

                        @if ($pajak5Tahunan)
                            <div class="mt-3 pt-3 border-t border-[#E2E8ED] space-y-2 text-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-[#5A6B85] text-xs">Jatuh Tempo:</span>
                                    <span class="font-mono font-bold text-gray-900 text-base">
                                        {{ $pajak5Tahunan->tanggal_jatuh_tempo->format('d M Y') }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-[#5A6B85] text-xs">Status Sisa Waktu:</span>
                                    <span class="font-mono font-medium text-xs text-gray-700">
                                        {{ $pajak5Tahunan->status_indikator['detail'] }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-[#5A6B85] text-xs">Estimasi Biaya:</span>
                                    <span class="font-mono font-semibold text-[#0B3478]">
                                        {{ $pajak5Tahunan->biaya ? 'Rp ' . number_format($pajak5Tahunan->biaya, 0, ',', '.') : '-' }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <p class="text-xs text-[#5A6B85] mt-2 italic">Belum ada catatan jatuh tempo pajak 5 tahunan.</p>
                        @endif
                    </div>
                </div>

            </div>

            {{-- SECTION 2: TABEL DAFTAR DATA PAJAK --}}
            <div class="bg-white border border-[#E2E8ED] rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 border-b border-[#E2E8ED] flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-[#0B3478]">Daftar Kewajiban & History Pajak</h3>
                        <p class="text-xs text-[#5A6B85]">Seluruh catatan jatuh tempo pembayaran pajak kendaraan.</p>
                    </div>
                    @if (in_array($akses->role, ['Owner', 'Editor']))
                        <a href="{{ route('kendaraan.pajak.create', $kendaraan) }}"
                            class="text-xs bg-[#EEF1F4] hover:bg-[#E2E8ED] text-[#0B3478] font-semibold px-3 py-1.5 rounded-lg border border-[#E2E8ED]">
                            + Tambah Data Pajak
                        </a>
                    @endif
                </div>

                @if ($dataPajakList->isEmpty())
                    <div class="p-12 text-center text-[#5A6B85] font-sans">
                        <div class="text-4xl mb-3">📋</div>
                        <p class="font-medium text-gray-700">Belum ada data pajak yang dicatat.</p>
                        <p class="text-xs text-[#5A6B85] mt-1">Klik tombol "+ Tambah Data Pajak" untuk mencatat jatuh tempo pajak kendaraan Anda.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#E2E8ED] text-sm">
                            <thead class="bg-[#F7F9FA] text-[#5A6B85] uppercase text-xs font-sans">
                                <tr>
                                    <th class="px-6 py-3 text-left font-semibold">Jenis Pajak</th>
                                    <th class="px-6 py-3 text-left font-semibold">Jatuh Tempo</th>
                                    <th class="px-6 py-3 text-left font-semibold">Status Indikator</th>
                                    <th class="px-6 py-3 text-right font-semibold">Biaya (Rp)</th>
                                    @if (in_array($akses->role, ['Owner', 'Editor']))
                                        <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E2E8ED] bg-white">
                                @foreach ($dataPajakList as $pajak)
                                    @php
                                        $st = $pajak->status_indikator;
                                        $badgeStyle = match($st['color']) {
                                            'green' => 'bg-[#1B8A4E]/10 text-[#1B8A4E] border-[#1B8A4E]/30',
                                            'amber' => 'bg-[#E08A1E]/10 text-[#E08A1E] border-[#E08A1E]/30',
                                            'red'   => 'bg-[#DC4B33]/10 text-[#DC4B33] border-[#DC4B33]/30',
                                            default => 'bg-gray-100 text-gray-800 border-gray-200',
                                        };
                                    @endphp
                                    <tr class="hover:bg-[#F7F9FA] transition">
                                        {{-- Jenis Pajak --}}
                                        <td class="px-6 py-4 whitespace-nowrap font-bold text-[#0B3478]">
                                            {{ $pajak->jenis_pajak }}
                                        </td>
                                        {{-- Tanggal Jatuh Tempo (Font Monospace) --}}
                                        <td class="px-6 py-4 whitespace-nowrap font-mono text-gray-900 font-medium">
                                            {{ $pajak->tanggal_jatuh_tempo->format('d M Y') }}
                                        </td>
                                        {{-- Status Indikator --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-sans font-semibold text-xs px-2.5 py-0.5 rounded-full border {{ $badgeStyle }}">
                                                {{ $st['label'] }}
                                            </span>
                                            <span class="font-mono text-xs text-[#5A6B85] ml-2">({{ $st['detail'] }})</span>
                                        </td>
                                        {{-- Biaya (Font Monospace) --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-right font-mono font-bold text-[#0B3478]">
                                            {{ $pajak->biaya ? 'Rp ' . number_format($pajak->biaya, 0, ',', '.') : '-' }}
                                        </td>
                                        {{-- Aksi --}}
                                        @if (in_array($akses->role, ['Owner', 'Editor']))
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-xs font-medium space-x-2">
                                                <a href="{{ route('kendaraan.pajak.edit', [$kendaraan, $pajak]) }}"
                                                    class="text-[#0B3478] hover:underline font-medium">Edit</a>
                                                <form method="POST" action="{{ route('kendaraan.pajak.destroy', [$kendaraan, $pajak]) }}"
                                                    class="inline-block"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pajak ini?')">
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
                        {{ $dataPajakList->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
