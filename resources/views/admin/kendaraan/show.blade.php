{{-- resources/views/admin/kendaraan/show.blade.php --}}
<x-layouts.admin>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('admin.kendaraan.index') }}" class="text-xs font-medium text-[#5A6B85] hover:text-[#0B3478]">
                ← Kembali ke Daftar Kendaraan
            </a>
            <div class="flex items-center gap-3 mt-2">
                <h1 class="font-heading text-2xl font-semibold text-[#0B3478]">{{ $kendaraan->nama_kendaraan }}</h1>
                <span class="badge-plat">{{ $kendaraan->plat_nomor }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.kendaraan.destroy', $kendaraan) }}"
            onsubmit="return confirm('Hapus kendaraan {{ $kendaraan->nama_kendaraan }}?')">
            @csrf @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-lg text-xs font-semibold bg-[#DC4B33]/[0.12] text-[#DC4B33] hover:bg-[#DC4B33] hover:text-white transition">
                Hapus Kendaraan
            </button>
        </form>
    </div>

    {{-- Kartu Utama Kendaraan --}}
    <div class="karvio-card-hero p-6 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <img src="{{ $kendaraan->foto_url }}" alt="{{ $kendaraan->nama_kendaraan }}"
                class="w-20 h-20 rounded-xl object-cover border border-[#E2E8ED] bg-[#EEF1F4] flex-shrink-0">
            <div>
                <p class="text-sm font-medium text-[#1A2B3C]">{{ $kendaraan->merk }} {{ $kendaraan->model }}</p>
                <p class="text-xs text-[#5A6B85] mt-0.5">
                    Tahun: <span class="font-mono">{{ $kendaraan->tahun ?? '-' }}</span>
                </p>
                <p class="text-xs text-[#5A6B85] mt-1">
                    Owner: <span class="font-semibold text-[#0B3478]">{{ $kendaraan->owner->nama ?? '-' }}</span>
                    ({{ $kendaraan->owner->email ?? '-' }})
                </p>
            </div>
        </div>

        <div class="sm:text-right border-t sm:border-t-0 pt-4 sm:pt-0 border-[#E2E8ED]">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5A6B85]">Odometer Terakhir</p>
            <p class="text-[22px] font-mono font-semibold text-[#0B3478] mt-1">
                {{ number_format($kendaraan->odometer_terakhir) }} <span class="text-sm font-normal text-[#5A6B85]">km</span>
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Daftar Anggota --}}
        <div class="karvio-card p-5">
            <h2 class="font-heading text-base font-semibold text-[#0B3478] mb-3">
                Anggota ({{ $kendaraan->aksesKendaraan->count() }})
            </h2>
            <div class="divide-y divide-[#E2E8ED]">
                @forelse ($kendaraan->aksesKendaraan as $akses)
                    <div class="py-2.5 flex items-center justify-between gap-2 text-sm">
                        <div class="min-w-0">
                            <p class="font-medium text-[#1A2B3C] truncate">{{ $akses->user->nama ?? '-' }}</p>
                            <p class="text-xs text-[#5A6B85] truncate">{{ $akses->user->email ?? '' }}</p>
                        </div>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#0B3478]/[0.12] text-[#0B3478] flex-shrink-0">
                            {{ $akses->role }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-[#5A6B85] py-2">Belum ada anggota terdaftar.</p>
                @endforelse
            </div>
        </div>

        {{-- Riwayat Servis --}}
        <div class="karvio-card p-5">
            <h2 class="font-heading text-base font-semibold text-[#0B3478] mb-3">
                Riwayat Servis ({{ $kendaraan->riwayatServis->count() }})
            </h2>
            <div class="divide-y divide-[#E2E8ED]">
                @forelse ($kendaraan->riwayatServis->sortByDesc('tanggal')->take(6) as $servis)
                    <div class="py-2.5 flex items-center justify-between gap-2 text-[13px]">
                        <div class="min-w-0">
                            <p class="font-medium text-[#1A2B3C] truncate">{{ $servis->jenis_servis }}</p>
                            <p class="text-[11px] font-mono text-[#5A6B85]">
                                {{ $servis->tanggal->format('d M Y') }} &bull; {{ number_format($servis->odometer) }} km
                            </p>
                        </div>
                        <span class="font-mono font-semibold text-[#0B3478] whitespace-nowrap">
                            Rp {{ number_format($servis->biaya, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-[#5A6B85] py-2">Belum ada catatan servis.</p>
                @endforelse
            </div>
        </div>

        {{-- Riwayat BBM --}}
        <div class="karvio-card p-5">
            <h2 class="font-heading text-base font-semibold text-[#0B3478] mb-3">
                Pengisian BBM ({{ $kendaraan->pengisianBbm->count() }})
            </h2>
            <div class="divide-y divide-[#E2E8ED]">
                @forelse ($kendaraan->pengisianBbm->sortByDesc('tanggal')->take(6) as $bbm)
                    <div class="py-2.5 flex items-center justify-between gap-2 text-[13px]">
                        <div class="min-w-0">
                            <p class="font-medium text-[#1A2B3C] truncate font-mono">
                                {{ number_format($bbm->liter, 2, ',', '.') }} L
                            </p>
                            <p class="text-[11px] font-mono text-[#5A6B85]">
                                {{ $bbm->tanggal->format('d M Y') }} &bull; {{ number_format($bbm->odometer) }} km
                            </p>
                        </div>
                        <span class="font-mono font-semibold text-[#0B3478] whitespace-nowrap">
                            Rp {{ number_format($bbm->total_harga, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-[#5A6B85] py-2">Belum ada catatan BBM.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.admin>
