<x-app-layout>
    {{-- Include Chart.js via CDN --}}
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endpush

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-heading font-semibold text-xl text-[#0B3478] leading-tight">
                Dashboard Telemetry
            </h2>
            <span class="text-xs text-[#5A6B85] font-medium hidden sm:inline">
                Ringkasan kondisi, biaya, dan perawatan kendaraan
            </span>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (! $hasKendaraan)
                {{-- Empty State jika user belum memiliki kendaraan --}}
                <div class="karvio-card p-12 text-center text-[#5A6B85]">
                    <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-[#EEF1F4] text-[#0B3478] flex items-center justify-center">
                        <svg class="w-7 h-7" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                            <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                            <path d="M5 17h-2v-6l2 -5h9l4 5h1a2 2 0 0 1 2 2v4h-2m-4 0h-6m-6 -6h15m-6 0v-5" />
                        </svg>
                    </div>
                    <h3 class="font-heading text-xl font-semibold text-[#0B3478]">Selamat Datang di Karvio</h3>
                    <p class="mt-2 text-sm max-w-md mx-auto">Anda belum mendaftarkan kendaraan. Tambahkan kendaraan pertama Anda untuk mulai memantau servis, BBM, dan pajak.</p>
                    <a href="{{ route('kendaraan.create') }}" class="mt-6 karvio-btn-primary px-6 py-2.5">
                        + Tambah Kendaraan Pertama
                    </a>
                </div>
            @else

                {{-- KARTU KENDARAAN AKTIF (DESIGN.md Section 5) --}}
                <div class="karvio-card-hero p-5 sm:p-6">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-[#EEF1F4] rounded-xl overflow-hidden flex-shrink-0 border border-[#E2E8ED]">
                                <img src="{{ $kendaraan->foto_url }}" alt="{{ $kendaraan->nama_kendaraan }}" class="w-full h-full object-cover">
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h3 class="font-heading text-[18px] sm:text-xl font-semibold text-[#0B3478] tracking-tight truncate">
                                        {{ $kendaraan->nama_kendaraan }}
                                    </h3>
                                    <span class="badge-plat">{{ $kendaraan->plat_nomor }}</span>
                                </div>
                                <p class="text-[13px] text-[#5A6B85] mt-1">
                                    {{ $kendaraan->merk }} {{ $kendaraan->model }}
                                    @if ($kendaraan->tahun)
                                        &bull; <span class="font-mono">{{ $kendaraan->tahun }}</span>
                                    @endif
                                </p>
                                <div class="mt-2 flex flex-wrap items-center gap-2.5 text-xs">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#0B3478]/[0.12] text-[#0B3478]">
                                        Role: {{ $akses->role }}
                                    </span>
                                    <a href="{{ route('kendaraan.show', $kendaraan) }}" class="text-[#0B3478] hover:underline font-semibold">
                                        Detail Kendaraan →
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Odometer Besar (Rata Kanan) --}}
                        <div class="md:text-right border-t md:border-t-0 pt-4 md:pt-0 border-[#E2E8ED] flex-shrink-0">
                            <div class="text-[22px] sm:text-3xl font-semibold font-mono text-[#0B3478] leading-none">
                                {{ number_format($kendaraan->odometer_terakhir) }} <span class="text-sm font-normal text-[#5A6B85]">km</span>
                            </div>
                            <span class="text-[11px] text-[#5A6B85] font-medium block mt-1.5">Odometer Terakhir</span>
                        </div>
                    </div>
                </div>

                {{-- GAUGE RING STATUS (DESIGN.md Section 5: 72x72 SVG, r=30, stroke=6, track=#E2E8ED) --}}
                @if (!empty($gaugeItems))
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach ($gaugeItems as $item)
                            @php
                                $circumference = 188.5;
                                $dashArray = round(($item['percent'] / 100) * $circumference, 1);
                                $strokeColor = match ($item['color']) {
                                    'green' => '#1B8A4E',
                                    'amber' => '#E08A1E',
                                    'red'   => '#DC4B33',
                                    default => '#5A6B85',
                                };
                                $pillClass = match ($item['color']) {
                                    'green' => 'bg-[#1B8A4E]/[0.12] text-[#1B8A4E]',
                                    'amber' => 'bg-[#E08A1E]/[0.12] text-[#E08A1E]',
                                    'red'   => 'bg-[#DC4B33]/[0.12] text-[#DC4B33]',
                                    default => 'bg-[#EEF1F4] text-[#5A6B85]',
                                };
                            @endphp
                            <div class="karvio-card p-4 sm:p-5 flex items-center gap-4">
                                <div class="relative w-[72px] h-[72px] flex-shrink-0">
                                    <svg class="w-[72px] h-[72px] -rotate-90" viewBox="0 0 72 72">
                                        <circle cx="36" cy="36" r="30" fill="none" stroke="#E2E8ED" stroke-width="6" />
                                        <circle cx="36" cy="36" r="30" fill="none"
                                            stroke="{{ $strokeColor }}" stroke-width="6"
                                            stroke-linecap="round"
                                            stroke-dasharray="{{ $dashArray }} {{ $circumference }}" />
                                    </svg>
                                    <span class="absolute inset-0 flex items-center justify-center font-mono text-[13px] font-semibold text-[#0B3478]">
                                        {{ $item['center_text'] }}
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[12px] font-semibold text-[#0B3478] truncate">{{ $item['label'] }}</p>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $pillClass }}">
                                        {{ $item['badge'] }}
                                    </span>
                                    <p class="text-[11px] font-mono text-[#5A6B85] mt-1.5 truncate" title="{{ $item['detail'] }}">
                                        {{ $item['detail'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- GRID 4 KARTU METRIK RINGKASAN --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">

                    {{-- Card 1: Total Pengeluaran Bulan Ini --}}
                    <div class="karvio-card p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-medium text-[#5A6B85]">Pengeluaran Bulan Ini</span>
                            <div class="w-8 h-8 rounded-full bg-[#EEF1F4] text-[#5A6B85] flex items-center justify-center">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12" /><path d="M20 12v4h-4a2 2 0 0 1 0 -4h4" /></svg>
                            </div>
                        </div>
                        <div class="mt-2 text-[18px] font-semibold font-mono text-[#0B3478]">
                            Rp {{ number_format($biayaTotalBulanIni, 0, ',', '.') }}
                        </div>
                        <p class="text-[11px] font-mono text-[#5A6B85] mt-1 truncate">
                            BBM Rp {{ number_format($biayaBbmBulanIni, 0, ',', '.') }} &bull; Servis Rp {{ number_format($biayaServisBulanIni, 0, ',', '.') }}
                        </p>
                    </div>

                    {{-- Card 2: Total Pengeluaran Tahun Ini --}}
                    <div class="karvio-card p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-medium text-[#5A6B85]">Pengeluaran Tahun Ini</span>
                            <div class="w-8 h-8 rounded-full bg-[#EEF1F4] text-[#5A6B85] flex items-center justify-center">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M9 8m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M15 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /></svg>
                            </div>
                        </div>
                        <div class="mt-2 text-[18px] font-semibold font-mono text-[#0B3478]">
                            Rp {{ number_format($biayaTotalTahunIni, 0, ',', '.') }}
                        </div>
                        <p class="text-[11px] text-[#5A6B85] mt-1">Akumulasi tahun <span class="font-mono">{{ date('Y') }}</span></p>
                    </div>

                    {{-- Card 3: Efisiensi BBM --}}
                    <div class="karvio-card p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-medium text-[#5A6B85]">Efisiensi BBM</span>
                            <div class="w-8 h-8 rounded-full bg-[#EEF1F4] text-[#5A6B85] flex items-center justify-center">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 11h1a2 2 0 0 1 2 2v3a1.5 1.5 0 0 0 3 0v-7l-3 -3" /><path d="M4 20v-14a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v14" /><path d="M3 20l12 0" /><path d="M4 11l10 0" /></svg>
                            </div>
                        </div>
                        <div class="mt-2 text-[18px] font-semibold font-mono text-[#0B3478]">
                            {{ $avgKmLiterBulanIni ? number_format($avgKmLiterBulanIni, 2, ',', '.') : '-' }} <span class="text-xs font-normal text-[#5A6B85]">km/l</span>
                        </div>
                        <p class="text-[11px] text-[#5A6B85] mt-1">Rata-rata bulan ini</p>
                    </div>

                    {{-- Card 4: Ringkasan Status Komponen --}}
                    <div class="karvio-card p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-medium text-[#5A6B85]">Status Komponen</span>
                            <div class="w-8 h-8 rounded-full bg-[#EEF1F4] text-[#5A6B85] flex items-center justify-center">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l6 6a2 2 0 0 1 -3 3l-6 -6a6 6 0 0 1 -8 -8l3.5 3.5" /></svg>
                            </div>
                        </div>
                        <div class="mt-2.5 flex flex-wrap items-center gap-1.5 font-mono text-[10px]">
                            <span class="px-2 py-0.5 rounded-full bg-[#1B8A4E]/[0.12] text-[#1B8A4E] font-semibold">
                                {{ $countServisAman }} Aman
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-[#E08A1E]/[0.12] text-[#E08A1E] font-semibold">
                                {{ $countServisWarning }} Mendekati
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-[#DC4B33]/[0.12] text-[#DC4B33] font-semibold">
                                {{ $countServisDanger }} Lewat
                            </span>
                        </div>
                        <p class="text-[11px] text-[#5A6B85] mt-2">Komponen terjadwal</p>
                    </div>

                </div>

                {{-- SECTION GRAFIK CHART.JS (2 COLUMN GRID) --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

                    {{-- Chart 1: Line Chart Konsumsi BBM (KM/Liter) --}}
                    <div class="karvio-card p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h4 class="font-heading text-base font-semibold text-[#0B3478]">Tren Konsumsi BBM (KM/L)</h4>
                                <p class="text-xs text-[#5A6B85]">Efisiensi jarak tempuh per pengisian bahan bakar.</p>
                            </div>
                            <span class="text-[10px] bg-[#EEF1F4] text-[#0B3478] px-2.5 py-1 rounded-full font-mono font-semibold whitespace-nowrap">
                                10 Trx Terakhir
                            </span>
                        </div>
                        <div class="relative h-64 w-full">
                            <canvas id="chartBbm"></canvas>
                        </div>
                    </div>

                    {{-- Chart 2: Stacked Bar Chart Pengeluaran Bulanan --}}
                    <div class="karvio-card p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h4 class="font-heading text-base font-semibold text-[#0B3478]">Pengeluaran Bulanan</h4>
                                <p class="text-xs text-[#5A6B85]">Gabungan biaya BBM dan servis 6 bulan terakhir.</p>
                            </div>
                            <span class="text-[10px] bg-[#EEF1F4] text-[#0B3478] px-2.5 py-1 rounded-full font-mono font-semibold whitespace-nowrap">
                                6 Bulan Terakhir
                            </span>
                        </div>
                        <div class="relative h-64 w-full">
                            <canvas id="chartPengeluaran"></canvas>
                        </div>
                    </div>

                </div>

                {{-- SECTION WIDGET RINGKASAN BAWAH (3 COLUMN GRID) --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

                    {{-- Widget 1: Status Pajak --}}
                    <div class="karvio-card p-5">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-[#E2E8ED]">
                            <h4 class="font-heading font-semibold text-sm text-[#0B3478]">Status Pajak</h4>
                            <a href="{{ route('kendaraan.pajak.index', $kendaraan) }}" class="text-xs text-[#0B3478] hover:underline font-medium">
                                Kelola →
                            </a>
                        </div>
                        <div class="divide-y divide-[#E2E8ED]">
                            {{-- Pajak Tahunan --}}
                            <div class="py-2.5 flex items-center justify-between gap-2 text-[13px]">
                                <div>
                                    <span class="font-medium text-[#1A2B3C] block">PKB Tahunan</span>
                                    <span class="font-mono text-[11px] text-[#5A6B85]">
                                        {{ $pajakTahunan ? $pajakTahunan->tanggal_jatuh_tempo->format('d M Y') : 'Belum diset' }}
                                    </span>
                                </div>
                                @if ($pajakTahunan)
                                    @php
                                        $stT = $pajakTahunan->status_indikator;
                                        $bClassT = match ($stT['color']) {
                                            'green' => 'bg-[#1B8A4E]/[0.12] text-[#1B8A4E]',
                                            'amber' => 'bg-[#E08A1E]/[0.12] text-[#E08A1E]',
                                            'red'   => 'bg-[#DC4B33]/[0.12] text-[#DC4B33]',
                                            default => 'bg-[#EEF1F4] text-[#5A6B85]',
                                        };
                                    @endphp
                                    <span class="text-[10px] font-semibold px-2.5 py-0.5 rounded-full {{ $bClassT }}">
                                        {{ $stT['label'] }}
                                    </span>
                                @else
                                    <span class="text-[#5A6B85] font-mono text-xs">-</span>
                                @endif
                            </div>

                            {{-- Pajak 5 Tahunan --}}
                            <div class="py-2.5 flex items-center justify-between gap-2 text-[13px]">
                                <div>
                                    <span class="font-medium text-[#1A2B3C] block">STNK 5 Tahunan</span>
                                    <span class="font-mono text-[11px] text-[#5A6B85]">
                                        {{ $pajak5Tahunan ? $pajak5Tahunan->tanggal_jatuh_tempo->format('d M Y') : 'Belum diset' }}
                                    </span>
                                </div>
                                @if ($pajak5Tahunan)
                                    @php
                                        $st5 = $pajak5Tahunan->status_indikator;
                                        $bClass5 = match ($st5['color']) {
                                            'green' => 'bg-[#1B8A4E]/[0.12] text-[#1B8A4E]',
                                            'amber' => 'bg-[#E08A1E]/[0.12] text-[#E08A1E]',
                                            'red'   => 'bg-[#DC4B33]/[0.12] text-[#DC4B33]',
                                            default => 'bg-[#EEF1F4] text-[#5A6B85]',
                                        };
                                    @endphp
                                    <span class="text-[10px] font-semibold px-2.5 py-0.5 rounded-full {{ $bClass5 }}">
                                        {{ $st5['label'] }}
                                    </span>
                                @else
                                    <span class="text-[#5A6B85] font-mono text-xs">-</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Widget 2: Ringkasan Jadwal Servis --}}
                    <div class="karvio-card p-5">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-[#E2E8ED]">
                            <h4 class="font-heading font-semibold text-sm text-[#0B3478]">Jadwal Servis</h4>
                            <a href="{{ route('kendaraan.servis.index', $kendaraan) }}" class="text-xs text-[#0B3478] hover:underline font-medium">
                                Lihat Semua →
                            </a>
                        </div>
                        @if ($jadwalList->isEmpty())
                            <p class="text-xs text-[#5A6B85] py-2">Belum ada interval jadwal komponen yang diatur.</p>
                        @else
                            <div class="divide-y divide-[#E2E8ED] max-h-52 overflow-y-auto pr-1">
                                @foreach ($jadwalList->take(5) as $j)
                                    @php
                                        $stJ = $j->getStatusIndikator($kendaraan->odometer_terakhir);
                                        $bStyleJ = match ($stJ['color']) {
                                            'green'  => 'bg-[#1B8A4E]/[0.12] text-[#1B8A4E]',
                                            'yellow' => 'bg-[#E08A1E]/[0.12] text-[#E08A1E]',
                                            'red'    => 'bg-[#DC4B33]/[0.12] text-[#DC4B33]',
                                            default  => 'bg-[#EEF1F4] text-[#5A6B85]',
                                        };
                                    @endphp
                                    <div class="py-2.5 flex items-center justify-between gap-2 text-[13px]">
                                        <div class="min-w-0">
                                            <span class="font-medium text-[#1A2B3C] block truncate">{{ $j->jenis_komponen }}</span>
                                            <span class="text-[11px] font-mono text-[#5A6B85]">{{ $stJ['detail'] }}</span>
                                        </div>
                                        <span class="font-semibold text-[10px] px-2.5 py-0.5 rounded-full whitespace-nowrap {{ $bStyleJ }}">
                                            {{ $stJ['label'] }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Widget 3: Transaksi Terbaru (DESIGN.md List transaksi) --}}
                    <div class="karvio-card p-5">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-[#E2E8ED]">
                            <h4 class="font-heading font-semibold text-sm text-[#0B3478]">Aktivitas Terbaru</h4>
                            <span class="text-[11px] text-[#5A6B85]">BBM & Servis</span>
                        </div>
                        @if ($recentActivities->isEmpty())
                            <p class="text-xs text-[#5A6B85] py-2">Belum ada aktivitas transaksi.</p>
                        @else
                            <div class="divide-y divide-[#E2E8ED]">
                                @foreach ($recentActivities as $act)
                                    <div class="py-2.5 flex items-center justify-between gap-3 text-[13px]">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-full bg-[#EEF1F4] text-[#5A6B85] flex items-center justify-center flex-shrink-0">
                                                @if ($act['type'] === 'bbm')
                                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 11h1a2 2 0 0 1 2 2v3a1.5 1.5 0 0 0 3 0v-7l-3 -3" /><path d="M4 20v-14a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v14" /><path d="M3 20l12 0" /><path d="M4 11l10 0" /></svg>
                                                @else
                                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l6 6a2 2 0 0 1 -3 3l-6 -6a6 6 0 0 1 -8 -8l3.5 3.5" /></svg>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-medium text-[#1A2B3C] truncate">{{ $act['title'] }}</div>
                                                <div class="text-[11px] font-mono text-[#5A6B85] truncate">{{ $act['sub'] }}</div>
                                            </div>
                                        </div>
                                        <div class="text-right flex-shrink-0">
                                            <div class="font-mono font-semibold text-[#0B3478] text-xs whitespace-nowrap">
                                                Rp {{ number_format($act['amount'], 0, ',', '.') }}
                                            </div>
                                            <div class="font-mono text-[10px] text-[#5A6B85]">
                                                {{ $act['tanggal']->format('d M Y') }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                </div>

            @endif

        </div>
    </div>

    {{-- SCRIPTS CHART.JS --}}
    @if ($hasKendaraan)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const monoFont = "'JetBrains Mono', monospace";

                // 1. GRAFIK KONSUMSI BBM (LINE CHART)
                const ctxBbm = document.getElementById('chartBbm').getContext('2d');
                new Chart(ctxBbm, {
                    type: 'line',
                    data: {
                        labels: {!! $chartBbmLabels !!},
                        datasets: [{
                            label: 'Efisiensi (KM/L)',
                            data: {!! $chartBbmData !!},
                            borderColor: '#1B8A4E',
                            backgroundColor: 'rgba(27, 138, 78, 0.08)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.3,
                            pointRadius: 3.5,
                            pointBackgroundColor: '#0B3478'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#E2E8ED' },
                                ticks: { color: '#5A6B85', font: { family: monoFont, size: 10 } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#5A6B85', font: { family: monoFont, size: 10 } }
                            }
                        }
                    }
                });

                // 2. GRAFIK PENGELUARAN BULANAN (STACKED BAR CHART)
                const ctxPengeluaran = document.getElementById('chartPengeluaran').getContext('2d');
                new Chart(ctxPengeluaran, {
                    type: 'bar',
                    data: {
                        labels: {!! $chartMonthLabels !!},
                        datasets: [
                            {
                                label: 'BBM (Rp)',
                                data: {!! $chartBbmBiaya !!},
                                backgroundColor: '#0B3478',
                                borderRadius: 4
                            },
                            {
                                label: 'Servis (Rp)',
                                data: {!! $chartServisBiaya !!},
                                backgroundColor: '#E08A1E',
                                borderRadius: 4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { color: '#5A6B85', font: { size: 11 } }
                            }
                        },
                        scales: {
                            x: {
                                stacked: true,
                                grid: { display: false },
                                ticks: { color: '#5A6B85', font: { family: monoFont, size: 10 } }
                            },
                            y: {
                                stacked: true,
                                beginAtZero: true,
                                grid: { color: '#E2E8ED' },
                                ticks: {
                                    color: '#5A6B85',
                                    font: { family: monoFont, size: 10 },
                                    callback: function (value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
</x-app-layout>
