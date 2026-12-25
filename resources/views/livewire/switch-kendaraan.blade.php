<div x-data="{ open: false }" class="relative">
    {{-- Trigger Button --}}
    <button @click="open = !open" type="button"
        class="w-full sm:w-auto flex items-center justify-between sm:justify-start gap-2 bg-white border border-[#E2E8ED] rounded-lg px-3 py-1.5 text-sm font-medium text-[#0B3478] hover:bg-[#EEF1F4] transition">
        <span class="flex items-center gap-2 min-w-0">
            <svg class="w-4 h-4 text-[#5A6B85] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                <path d="M5 17h-2v-6l2 -5h9l4 5h1a2 2 0 0 1 2 2v4h-2m-4 0h-6m-6 -6h15m-6 0v-5" />
            </svg>
            <span class="truncate">
                @if (!empty($aktifKendaraan))
                    <span class="font-medium text-[#0B3478]">{{ $aktifKendaraan['nama_kendaraan'] }}</span>
                    <span class="ms-1 font-mono text-[11px] text-[#5A6B85] tracking-wider">{{ $aktifKendaraan['plat_nomor'] }}</span>
                @else
                    <span class="text-[#5A6B85]">Pilih Kendaraan</span>
                @endif
            </span>
        </span>
        <svg class="w-4 h-4 text-[#5A6B85] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 9l6 6l6 -6" />
        </svg>
    </button>

    {{-- Dropdown --}}
    <div x-show="open" @click.away="open = false" x-cloak
        class="absolute left-0 mt-2 w-full sm:w-72 bg-white border border-[#E2E8ED] rounded-xl shadow-[0_4px_16px_rgba(11,52,120,0.08)] z-50" x-transition>
        <div class="p-2">
            <p class="text-[11px] font-semibold text-[#5A6B85] uppercase tracking-wider px-2.5 py-1.5">Kendaraan Saya</p>

            @forelse($kendaraanList as $item)
                <button wire:click="switch('{{ $item['id'] }}')" @click="open = false" type="button"
                    class="w-full flex items-center gap-3 px-2.5 py-2 rounded-lg text-left hover:bg-[#F7F9FA] transition
                        {{ $aktifId === $item['id'] ? 'bg-[#EEF1F4] border border-[#0B3478]/20' : 'border border-transparent' }}">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-[#0B3478] truncate">{{ $item['nama_kendaraan'] }}</p>
                        <p class="text-[11px] text-[#5A6B85] truncate">
                            {{ $item['merk'] }} {{ $item['model'] }}
                            <span class="mx-1">&bull;</span>
                            <span class="font-mono tracking-wider">{{ $item['plat_nomor'] }}</span>
                        </p>
                    </div>
                    @if ($aktifId === $item['id'])
                        <svg class="w-4 h-4 text-[#1B8A4E] flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l5 5l10 -10" />
                        </svg>
                    @endif
                </button>
            @empty
                <p class="text-xs text-[#5A6B85] px-2.5 py-2">Belum ada kendaraan.</p>
            @endforelse

            <div class="border-t border-[#E2E8ED] mt-2 pt-2">
                <a href="{{ route('kendaraan.create') }}"
                    class="flex items-center gap-2 px-2.5 py-2 text-xs font-semibold text-[#0B3478] hover:bg-[#EEF1F4] rounded-lg transition">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5l0 14" />
                        <path d="M5 12l14 0" />
                    </svg>
                    Tambah Kendaraan
                </a>
            </div>
        </div>
    </div>
</div>
