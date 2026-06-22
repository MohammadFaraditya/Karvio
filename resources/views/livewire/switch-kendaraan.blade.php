<div x-data="{ open: false }" class="relative">
    {{-- Trigger Button --}}
    <button @click="open = !open"
        class="flex items-center gap-2 bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 shadow-sm">
        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
        </svg>
        <span>
            @if (!empty($aktifKendaraan))
                {{ $aktifKendaraan['nama_kendaraan'] }}
                <span class="text-gray-400 font-normal">({{ $aktifKendaraan['plat_nomor'] }})</span>
            @else
                Pilih Kendaraan
            @endif
        </span>
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    {{-- Dropdown --}}
    <div x-show="open" @click.away="open = false"
        class="absolute left-0 mt-2 w-72 bg-white border border-gray-200 rounded-lg shadow-lg z-50" x-transition>
        <div class="p-2">
            <p class="text-xs font-semibold text-gray-400 uppercase px-2 py-1">Kendaraan Saya</p>

            @forelse($kendaraanList as $item)
                <button wire:click="switch('{{ $item['id'] }}')" @click="open = false"
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left hover:bg-gray-50 transition
                        {{ $aktifId === $item['id'] ? 'bg-indigo-50 border border-indigo-200' : '' }}">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $item['nama_kendaraan'] }}</p>
                        <p class="text-xs text-gray-500">{{ $item['merk'] }} {{ $item['model'] }} &bull;
                            {{ $item['plat_nomor'] }}</p>
                    </div>
                    @if ($aktifId === $item['id'])
                        <svg class="w-4 h-4 text-indigo-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    @endif
                </button>
            @empty
                <p class="text-sm text-gray-500 px-3 py-2">Belum ada kendaraan.</p>
            @endforelse

            <div class="border-t border-gray-100 mt-2 pt-2">
                <a href="{{ route('kendaraan.create') }}"
                    class="flex items-center gap-2 px-3 py-2 text-sm text-indigo-600 hover:bg-indigo-50 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Kendaraan
                </a>
            </div>
        </div>
    </div>
</div>
