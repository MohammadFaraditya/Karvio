{{-- resources/views/admin/dashboard.blade.php --}}
<x-layouts.admin>
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-semibold text-[#0B3478]">Dashboard Admin</h1>
        <p class="text-sm text-[#5A6B85] mt-1">Ringkasan statistik global pengguna, kendaraan, dan aktivitas di Karvio.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="karvio-card p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5A6B85]">Total User</p>
            <p class="mt-2 text-2xl font-mono font-semibold text-[#0B3478]">{{ number_format($stats['total_user']) }}</p>
            <p class="text-xs text-[#5A6B85] mt-1">Pengguna terdaftar</p>
        </div>
        <div class="karvio-card p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5A6B85]">Total Kendaraan</p>
            <p class="mt-2 text-2xl font-mono font-semibold text-[#0B3478]">{{ number_format($stats['total_kendaraan']) }}</p>
            <p class="text-xs text-[#5A6B85] mt-1">Kendaraan aktif</p>
        </div>
        <div class="karvio-card p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5A6B85]">Total Riwayat Servis</p>
            <p class="mt-2 text-2xl font-mono font-semibold text-[#0B3478]">{{ number_format($stats['total_servis']) }}</p>
            <p class="text-xs text-[#5A6B85] mt-1">Catatan perawatan</p>
        </div>
        <div class="karvio-card p-5">
            <p class="text-[11px] font-medium uppercase tracking-wider text-[#5A6B85]">Total Pengisian BBM</p>
            <p class="mt-2 text-2xl font-mono font-semibold text-[#0B3478]">{{ number_format($stats['total_pengisian_bbm']) }}</p>
            <p class="text-xs text-[#5A6B85] mt-1">Transaksi bahan bakar</p>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="karvio-card p-5 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium uppercase tracking-wider text-[#5A6B85]">User Baru Bulan Ini</p>
                <p class="mt-1.5 text-2xl font-mono font-semibold text-[#1B8A4E]">+{{ number_format($stats['user_baru_bulan_ini']) }}</p>
                <p class="text-xs text-[#5A6B85] mt-0.5">Periode {{ now()->translatedFormat('F Y') }}</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="karvio-btn-secondary text-xs">
                Kelola User →
            </a>
        </div>

        <div class="karvio-card p-5 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium uppercase tracking-wider text-[#5A6B85]">Aksi Cepat</p>
                <p class="mt-1.5 text-sm font-medium text-[#0B3478]">Perbarui referensi harga BBM global</p>
                <p class="text-xs text-[#5A6B85] mt-0.5">Dipakai otomatis saat user mencatat pengisian BBM</p>
            </div>
            <a href="{{ route('admin.harga-bbm.index') }}" class="karvio-btn-primary text-xs whitespace-nowrap">
                Harga BBM →
            </a>
        </div>
    </div>
</x-layouts.admin>
