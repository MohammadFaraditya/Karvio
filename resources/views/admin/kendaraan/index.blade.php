{{-- resources/views/admin/kendaraan/index.blade.php --}}
<x-layouts.admin>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl font-semibold text-[#0B3478]">Kelola Kendaraan</h1>
            <p class="text-sm text-[#5A6B85] mt-1">Daftar seluruh kendaraan yang terdaftar di platform Karvio.</p>
        </div>

        <form method="GET" class="flex gap-2">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau plat nomor..."
                class="border border-[#E2E8ED] rounded-lg px-3.5 py-2 w-64 text-sm focus:border-[#0B3478] focus:ring-[#0B3478]/20">
            <button type="submit" class="karvio-btn-primary text-xs">Cari</button>
            @if (request('cari'))
                <a href="{{ route('admin.kendaraan.index') }}" class="karvio-btn-secondary text-xs">Reset</a>
            @endif
        </form>
    </div>

    <div class="karvio-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F7F9FA] text-[#5A6B85] text-[11px] uppercase tracking-wider text-left border-b border-[#E2E8ED]">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Kendaraan</th>
                        <th class="px-5 py-3.5 font-semibold">Plat Nomor</th>
                        <th class="px-5 py-3.5 font-semibold">Pemilik</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Odometer</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8ED]">
                    @forelse ($kendaraan as $item)
                        <tr class="hover:bg-[#F7F9FA]/70 transition">
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-[#0B3478]">{{ $item->nama_kendaraan }}</p>
                                <p class="text-xs text-[#5A6B85]">
                                    {{ $item->merk }} {{ $item->model }}
                                    @if ($item->tahun)
                                        &bull; <span class="font-mono">{{ $item->tahun }}</span>
                                    @endif
                                </p>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="badge-plat">{{ $item->plat_nomor }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-[#1A2B3C] font-medium">{{ $item->owner->nama ?? '-' }}</p>
                                <p class="text-xs text-[#5A6B85]">{{ $item->owner->email ?? '' }}</p>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-[#0B3478] font-medium text-right whitespace-nowrap">
                                {{ number_format($item->odometer_terakhir) }} km
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('admin.kendaraan.show', $item) }}"
                                    class="text-xs font-semibold text-[#0B3478] hover:underline">Detail</a>
                                <form method="POST" action="{{ route('admin.kendaraan.destroy', $item) }}" class="inline"
                                    onsubmit="return confirm('Hapus kendaraan {{ $item->nama_kendaraan }} ({{ $item->plat_nomor }})?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-[#DC4B33] hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-[#5A6B85]">
                                Tidak ada kendaraan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $kendaraan->links() }}</div>
</x-layouts.admin>
