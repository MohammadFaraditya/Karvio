{{-- resources/views/admin/harga-bbm/index.blade.php --}}
<x-layouts.admin>
    <div class="mb-6">
        <h1 class="font-heading text-2xl font-semibold text-[#0B3478]">Harga BBM Global</h1>
        <p class="text-sm text-[#5A6B85] mt-1">Referensi harga per liter yang digunakan otomatis saat pengguna mencatat pengisian BBM.</p>
    </div>

    {{-- Form Tambah Harga BBM --}}
    <div class="karvio-card p-5 mb-6">
        <h2 class="font-heading text-base font-semibold text-[#0B3478] mb-4">Tambah Harga BBM Baru</h2>
        <form method="POST" action="{{ route('admin.harga-bbm.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label for="jenis_bbm" class="block font-medium text-[11px] uppercase tracking-wider text-[#5A6B85] mb-1">
                    Jenis BBM
                </label>
                <input id="jenis_bbm" name="jenis_bbm" type="text" value="{{ old('jenis_bbm') }}"
                    placeholder="Pertalite, Pertamax, Solar" required
                    class="w-full border border-[#E2E8ED] rounded-lg px-3 py-2 text-sm focus:border-[#0B3478] focus:ring-[#0B3478]/20">
            </div>
            <div>
                <label for="harga_per_liter" class="block font-medium text-[11px] uppercase tracking-wider text-[#5A6B85] mb-1">
                    Harga per Liter (Rp)
                </label>
                <input id="harga_per_liter" name="harga_per_liter" type="number" step="0.01" min="1"
                    value="{{ old('harga_per_liter') }}" placeholder="10000" required
                    class="w-full border border-[#E2E8ED] rounded-lg px-3 py-2 text-sm font-mono focus:border-[#0B3478] focus:ring-[#0B3478]/20">
            </div>
            <div>
                <label for="tanggal_berlaku" class="block font-medium text-[11px] uppercase tracking-wider text-[#5A6B85] mb-1">
                    Tanggal Berlaku
                </label>
                <input id="tanggal_berlaku" name="tanggal_berlaku" type="date"
                    value="{{ old('tanggal_berlaku', date('Y-m-d')) }}" required
                    class="w-full border border-[#E2E8ED] rounded-lg px-3 py-2 text-sm font-mono focus:border-[#0B3478] focus:ring-[#0B3478]/20">
            </div>
            <div>
                <button type="submit" class="karvio-btn-primary w-full">+ Simpan Harga</button>
            </div>
        </form>
    </div>

    {{-- Tabel Riwayat Harga BBM --}}
    <div class="karvio-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F7F9FA] text-[#5A6B85] text-[11px] uppercase tracking-wider text-left border-b border-[#E2E8ED]">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Jenis BBM</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Harga / Liter</th>
                        <th class="px-5 py-3.5 font-semibold">Tanggal Berlaku</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Dipakai</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8ED]">
                    @forelse ($hargaBbm as $item)
                        <tr class="hover:bg-[#F7F9FA]/70 transition">
                            <td class="px-5 py-3.5 font-semibold text-[#0B3478]">{{ $item->jenis_bbm }}</td>
                            <td class="px-5 py-3.5 font-mono font-semibold text-[#0B3478] text-right">
                                Rp {{ number_format($item->harga_per_liter, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-[#5A6B85]">
                                {{ $item->tanggal_berlaku->format('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-[#5A6B85] text-right">
                                {{ $item->transaksi_count }} trx
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if ($item->transaksi_count > 0)
                                    <span class="text-xs text-[#5A6B85]" title="Sudah digunakan pada transaksi BBM">Terkunci</span>
                                @else
                                    <form method="POST" action="{{ route('admin.harga-bbm.destroy', $item) }}" class="inline"
                                        onsubmit="return confirm('Hapus harga {{ $item->jenis_bbm }} berlaku {{ $item->tanggal_berlaku->format('d M Y') }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-[#DC4B33] hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-[#5A6B85]">
                                Belum ada data harga BBM global.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $hargaBbm->links() }}</div>
</x-layouts.admin>
