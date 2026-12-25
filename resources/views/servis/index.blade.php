<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-heading font-semibold text-xl text-[#0B3478] leading-tight">
                    Servis & Maintenance — {{ $kendaraan->nama_kendaraan }}
                </h2>
                <p class="text-xs text-[#5A6B85] mt-1 flex flex-wrap items-center gap-2">
                    <span>{{ $kendaraan->merk }} {{ $kendaraan->model }}</span>
                    <span class="badge-plat text-[10px] py-0">{{ $kendaraan->plat_nomor }}</span>
                    <span>Odometer: <span class="font-mono font-medium text-[#0B3478]">{{ number_format($kendaraan->odometer_terakhir) }} km</span></span>
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="document.getElementById('modal-export-servis').classList.remove('hidden')"
                    class="karvio-btn-secondary text-xs">
                    Export Laporan
                </button>
                <a href="{{ route('kendaraan.show', $kendaraan) }}" class="karvio-btn-secondary text-xs">
                    ← Kembali
                </a>
                @if (in_array($akses->role, ['Owner', 'Editor']))
                    <a href="{{ route('kendaraan.servis.create', $kendaraan) }}" class="karvio-btn-primary text-xs">
                        + Catat Servis
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if (session('success'))
                <div class="bg-[#1B8A4E]/[0.12] border border-[#1B8A4E]/25 text-[#1B8A4E] px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-[#DC4B33]/[0.12] border border-[#DC4B33]/25 text-[#DC4B33] px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- SECTION 1: INDIKATOR JADWAL SERVIS PER KOMPONEN --}}
            <div class="karvio-card p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <h3 class="font-heading text-base font-semibold text-[#0B3478]">Status Komponen & Jadwal Servis</h3>
                        <p class="text-xs text-[#5A6B85]">Estimasi kondisi komponen berdasarkan jarak (KM) dan interval waktu (bulan).</p>
                    </div>
                    @if (in_array($akses->role, ['Owner', 'Editor']))
                        <button type="button" onclick="document.getElementById('modal-jadwal').classList.remove('hidden')"
                            class="karvio-btn-secondary text-xs whitespace-nowrap">
                            Atur Interval Komponen
                        </button>
                    @endif
                </div>

                @if ($jadwalList->isEmpty())
                    <div class="text-center py-8 border border-dashed border-[#E2E8ED] rounded-xl">
                        <p class="text-[#5A6B85] text-sm">Belum ada interval servis komponen yang diatur.</p>
                        @if (in_array($akses->role, ['Owner', 'Editor']))
                            <button type="button" onclick="document.getElementById('modal-jadwal').classList.remove('hidden')"
                                class="mt-3 karvio-btn-primary text-xs">
                                Set Jadwal Komponen Pertama
                            </button>
                        @endif
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3.5">
                        @foreach ($jadwalList as $jadwal)
                            @php
                                $status = $jadwal->getStatusIndikator($kendaraan->odometer_terakhir);
                                $badgeClass = match($status['color']) {
                                    'red'    => 'bg-[#DC4B33]/[0.12] text-[#DC4B33]',
                                    'yellow' => 'bg-[#E08A1E]/[0.12] text-[#E08A1E]',
                                    'green'  => 'bg-[#1B8A4E]/[0.12] text-[#1B8A4E]',
                                    default  => 'bg-[#EEF1F4] text-[#5A6B85]',
                                };
                            @endphp
                            <div class="border border-[#E2E8ED] rounded-xl p-4 flex flex-col justify-between bg-white hover:border-[#0B3478]/30 transition">
                                <div>
                                    <div class="flex justify-between items-start gap-2 mb-1.5">
                                        <h4 class="font-semibold text-[#0B3478] text-sm">{{ $jadwal->jenis_komponen }}</h4>
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full whitespace-nowrap {{ $badgeClass }}">
                                            {{ $status['label'] }}
                                        </span>
                                    </div>
                                    <p class="text-xs font-mono text-[#5A6B85]">{{ $status['detail'] }}</p>

                                    <div class="mt-3 pt-3 border-t border-[#E2E8ED] text-[11px] space-y-1 text-[#5A6B85]">
                                        <div>
                                            Interval:
                                            <span class="font-mono font-medium text-[#1A2B3C]">
                                                {{ $jadwal->interval_km ? number_format($jadwal->interval_km) . ' km' : '' }}
                                                {{ $jadwal->interval_km && $jadwal->interval_bulan ? ' / ' : '' }}
                                                {{ $jadwal->interval_bulan ? $jadwal->interval_bulan . ' bln' : '' }}
                                            </span>
                                        </div>
                                        <div>
                                            Terakhir:
                                            @if ($jadwal->servis_terakhir)
                                                <span class="font-mono text-[#1A2B3C]">
                                                    {{ $jadwal->servis_terakhir->translatedFormat('d M Y') }} ({{ number_format($jadwal->odometer_servis_terakhir) }} km)
                                                </span>
                                            @else
                                                <span class="italic">Belum ada catatan</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if (in_array($akses->role, ['Owner', 'Editor']))
                                    <div class="mt-3 pt-2 border-t border-[#E2E8ED] flex justify-end gap-3 text-xs">
                                        <button type="button"
                                            onclick="openEditModal(@js($jadwal->jenis_komponen), '{{ $jadwal->interval_km }}', '{{ $jadwal->interval_bulan }}')"
                                            class="text-[#0B3478] hover:underline font-medium">Edit</button>
                                        <form method="POST" action="{{ route('kendaraan.jadwal-servis.destroy', [$kendaraan, $jadwal]) }}"
                                            onsubmit="return confirm('Hapus interval jadwal untuk {{ $jadwal->jenis_komponen }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[#DC4B33] hover:underline font-medium">Hapus</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- SECTION 2: DAFTAR RIWAYAT SERVIS --}}
            <div class="karvio-card overflow-hidden">
                <div class="p-5 sm:p-6 border-b border-[#E2E8ED] flex justify-between items-center gap-3">
                    <div>
                        <h3 class="font-heading text-base font-semibold text-[#0B3478]">Riwayat Servis Kendaraan</h3>
                        <p class="text-xs text-[#5A6B85]">Catatan historis perawatan & pergantian suku cadang.</p>
                    </div>
                    @if (in_array($akses->role, ['Owner', 'Editor']))
                        <a href="{{ route('kendaraan.servis.create', $kendaraan) }}" class="karvio-btn-secondary text-xs whitespace-nowrap">
                            + Tambah Riwayat
                        </a>
                    @endif
                </div>

                @if ($riwayatList->isEmpty())
                    <div class="p-12 text-center text-[#5A6B85]">
                        <p class="font-medium text-[#1A2B3C]">Belum ada riwayat servis yang dicatat.</p>
                        <p class="text-xs mt-1">Klik tombol "+ Catat Servis" di atas untuk menambahkan catatan pertama.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#E2E8ED] text-sm">
                            <thead class="bg-[#F7F9FA] text-[#5A6B85] uppercase text-[11px] tracking-wider">
                                <tr>
                                    <th class="px-5 py-3 text-left font-semibold">Tanggal</th>
                                    <th class="px-5 py-3 text-left font-semibold">Jenis Servis</th>
                                    <th class="px-5 py-3 text-right font-semibold">Odometer</th>
                                    <th class="px-5 py-3 text-right font-semibold">Biaya</th>
                                    <th class="px-5 py-3 text-left font-semibold">Bengkel</th>
                                    <th class="px-5 py-3 text-left font-semibold">Catatan</th>
                                    @if (in_array($akses->role, ['Owner', 'Editor']))
                                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E2E8ED] bg-white">
                                @foreach ($riwayatList as $servis)
                                    <tr class="hover:bg-[#F7F9FA] transition">
                                        <td class="px-5 py-3.5 whitespace-nowrap font-mono text-xs text-[#1A2B3C]">
                                            {{ $servis->tanggal->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap text-[#0B3478] font-semibold">
                                            {{ $servis->jenis_servis }}
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap text-right font-mono text-xs text-[#5A6B85]">
                                            {{ number_format($servis->odometer) }} km
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap text-right font-mono font-semibold text-[#0B3478]">
                                            Rp {{ number_format($servis->biaya, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-3.5 whitespace-nowrap text-[#5A6B85]">
                                            {{ $servis->bengkel ?? '-' }}
                                        </td>
                                        <td class="px-5 py-3.5 text-[#5A6B85] max-w-xs truncate">
                                            {{ $servis->catatan ?? '-' }}
                                        </td>
                                        @if (in_array($akses->role, ['Owner', 'Editor']))
                                            <td class="px-5 py-3.5 whitespace-nowrap text-right text-xs font-medium space-x-3">
                                                <a href="{{ route('kendaraan.servis.edit', [$kendaraan, $servis]) }}"
                                                    class="text-[#0B3478] hover:underline">Edit</a>
                                                <form method="POST" action="{{ route('kendaraan.servis.destroy', [$kendaraan, $servis]) }}"
                                                    class="inline-block"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan servis ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-[#DC4B33] hover:underline">Hapus</button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-5 py-4 border-t border-[#E2E8ED]">
                        {{ $riwayatList->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- MODAL ATUR JADWAL SERVIS --}}
    @if (in_array($akses->role, ['Owner', 'Editor']))
        <div id="modal-jadwal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-black/40 flex items-center justify-center p-4">
            <div class="karvio-card max-w-md w-full p-6 relative">
                <button type="button" onclick="document.getElementById('modal-jadwal').classList.add('hidden')"
                    class="absolute top-4 right-4 text-[#5A6B85] hover:text-[#0B3478] text-lg leading-none">&times;</button>

                <h3 class="font-heading text-lg font-semibold text-[#0B3478] mb-1">Atur Interval Jadwal Komponen</h3>
                <p class="text-xs text-[#5A6B85] mb-4">Tentukan jarak (KM) atau interval waktu (bulan) untuk pengingat servis berkala.</p>

                <form method="POST" action="{{ route('kendaraan.jadwal-servis.store', $kendaraan) }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="jenis_komponen" :value="__('Jenis Komponen / Servis')" />
                        <x-text-input id="jenis_komponen" name="jenis_komponen" type="text" class="block w-full"
                            placeholder="Contoh: Oli Mesin, Aki, Ban" required />
                        <div class="flex flex-wrap gap-1.5 mt-2">
                            @foreach ($komponenDefaults as $def)
                                <button type="button" onclick="document.getElementById('jenis_komponen').value=@js($def)"
                                    class="text-[11px] bg-[#EEF1F4] hover:bg-[#E2E8ED] text-[#0B3478] px-2.5 py-1 rounded-md transition">
                                    {{ $def }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="interval_km" :value="__('Interval KM')" />
                            <x-text-input id="interval_km" name="interval_km" type="number" class="block w-full font-mono"
                                placeholder="5000" min="1" />
                            <span class="text-[11px] text-[#5A6B85]">Kosongkan jika N/A</span>
                        </div>
                        <div>
                            <x-input-label for="interval_bulan" :value="__('Interval Bulan')" />
                            <x-text-input id="interval_bulan" name="interval_bulan" type="number" class="block w-full font-mono"
                                placeholder="6" min="1" />
                            <span class="text-[11px] text-[#5A6B85]">Kosongkan jika N/A</span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-[#E2E8ED]">
                        <button type="button" onclick="document.getElementById('modal-jadwal').classList.add('hidden')"
                            class="karvio-btn-secondary text-xs">
                            Batal
                        </button>
                        <x-primary-button>Simpan Jadwal</x-primary-button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openEditModal(komponen, km, bulan) {
                document.getElementById('jenis_komponen').value = komponen;
                document.getElementById('interval_km').value = km || '';
                document.getElementById('interval_bulan').value = bulan || '';
                document.getElementById('modal-jadwal').classList.remove('hidden');
            }
        </script>
    @endif

    {{-- MODAL EXPORT LAPORAN SERVIS --}}
    <div id="modal-export-servis" class="fixed inset-0 z-50 overflow-y-auto hidden bg-black/40 flex items-center justify-center p-4">
        <div class="karvio-card max-w-md w-full p-6 relative">
            <button type="button" onclick="document.getElementById('modal-export-servis').classList.add('hidden')"
                class="absolute top-4 right-4 text-[#5A6B85] hover:text-[#0B3478] text-lg leading-none">&times;</button>

            <h3 class="font-heading text-lg font-semibold text-[#0B3478] mb-1">Export Laporan Riwayat Servis</h3>
            <p class="text-xs text-[#5A6B85] mb-4">Pilih format ekspor dan rentang tanggal (opsional).</p>

            <form id="form-export-servis" method="GET" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="export_start_date" :value="__('Dari Tanggal')" />
                        <x-text-input id="export_start_date" name="start_date" type="date" class="block w-full font-mono text-sm" />
                    </div>
                    <div>
                        <x-input-label for="export_end_date" :value="__('Sampai Tanggal')" />
                        <x-text-input id="export_end_date" name="end_date" type="date" class="block w-full font-mono text-sm" />
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E2E8ED] flex justify-end gap-2.5">
                    <button type="button" onclick="submitExportServis('{{ route('export.servis.pdf', $kendaraan) }}')"
                        class="bg-[#DC4B33] hover:bg-[#c03d27] text-white text-xs px-4 py-2 rounded-lg font-medium transition">
                        Download PDF
                    </button>
                    <button type="button" onclick="submitExportServis('{{ route('export.servis.excel', $kendaraan) }}')"
                        class="bg-[#1B8A4E] hover:bg-[#157240] text-white text-xs px-4 py-2 rounded-lg font-medium transition">
                        Download Excel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function submitExportServis(urlAction) {
            const form = document.getElementById('form-export-servis');
            form.action = urlAction;
            form.submit();
            document.getElementById('modal-export-servis').classList.add('hidden');
        }
    </script>
</x-app-layout>
