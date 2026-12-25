{{-- resources/views/admin/users/index.blade.php --}}
<x-layouts.admin>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl font-semibold text-[#0B3478]">Kelola User</h1>
            <p class="text-sm text-[#5A6B85] mt-1">Kelola akun pengguna, status akses, dan jumlah kendaraan terdaftar.</p>
        </div>

        <form method="GET" class="flex gap-2">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau email..."
                class="border border-[#E2E8ED] rounded-lg px-3.5 py-2 w-60 text-sm focus:border-[#0B3478] focus:ring-[#0B3478]/20">
            <button type="submit" class="karvio-btn-primary text-xs">Cari</button>
            @if (request('cari'))
                <a href="{{ route('admin.users.index') }}" class="karvio-btn-secondary text-xs">Reset</a>
            @endif
        </form>
    </div>

    <div class="karvio-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#F7F9FA] text-[#5A6B85] text-[11px] uppercase tracking-wider text-left border-b border-[#E2E8ED]">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama</th>
                        <th class="px-5 py-3.5 font-semibold">Email</th>
                        <th class="px-5 py-3.5 font-semibold">No HP</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Kendaraan</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8ED]">
                    @forelse ($users as $user)
                        <tr class="hover:bg-[#F7F9FA]/70 transition">
                            <td class="px-5 py-3.5 font-medium text-[#0B3478]">
                                {{ $user->nama }}
                                @if ($user->hasRole('superadmin'))
                                    <span class="ms-1.5 text-[10px] font-semibold bg-[#0B3478]/[0.12] text-[#0B3478] px-2 py-0.5 rounded-full">
                                        Superadmin
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-[#5A6B85]">{{ $user->email }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs text-[#5A6B85]">{{ $user->no_hp ?? '-' }}</td>
                            <td class="px-5 py-3.5 font-mono font-semibold text-[#0B3478] text-right">{{ $user->kendaraan_count }}</td>
                            <td class="px-5 py-3.5">
                                @if ($user->is_banned)
                                    <span class="inline-block text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-[#DC4B33]/[0.12] text-[#DC4B33]">
                                        Banned
                                    </span>
                                @else
                                    <span class="inline-block text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-[#1B8A4E]/[0.12] text-[#1B8A4E]">
                                        Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-3 whitespace-nowrap">
                                @unless ($user->hasRole('superadmin'))
                                    <form method="POST" action="{{ route('admin.users.toggle-ban', $user) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-xs font-medium text-[#E08A1E] hover:underline">
                                            {{ $user->is_banned ? 'Unban' : 'Ban' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline"
                                        onsubmit="return confirm('Hapus user {{ $user->nama }} secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-[#DC4B33] hover:underline">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-[#5A6B85]">—</span>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-[#5A6B85]">
                                Tidak ada pengguna yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
</x-layouts.admin>
