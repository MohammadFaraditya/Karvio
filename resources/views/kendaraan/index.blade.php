<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kendaraan Saya</h2>
            <a href="{{ route('kendaraan.create') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                + Tambah Kendaraan
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if ($kendaraan->isEmpty())
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 17l4 4 4-4m-4-4V3M3 8l4-4 4 4" />
                    </svg>
                    <p class="text-gray-500 text-lg mb-2">Belum ada kendaraan</p>
                    <p class="text-gray-400 text-sm mb-6">Mulai dengan menambahkan kendaraan pertama Anda.</p>
                    <a href="{{ route('kendaraan.create') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg text-sm font-medium">
                        Tambah Kendaraan
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($kendaraan as $item)
                        <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-md transition">
                            {{-- Foto --}}
                            <div class="h-40 bg-gray-100 overflow-hidden flex items-center justify-center">
                                @if ($item->foto)
                                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama_kendaraan }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="flex flex-col items-center text-gray-300">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M3 17l2-7h14l2 7M3 17h18M3 17a2 2 0 01-2-2v-1h22v1a2 2 0 01-2 2M7 17v2m10-2v2M5 10h1m12 0h1" />
                                        </svg>
                                        <span class="text-xs mt-2 text-gray-400">Tidak ada foto</span>
                                    </div>
                                @endif
                            </div>

                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 text-lg">{{ $item->nama_kendaraan }}</h3>
                                <p class="text-sm text-gray-500">{{ $item->merk }} {{ $item->model }}
                                    @if ($item->tahun)
                                        &bull; {{ $item->tahun }}
                                    @endif
                                </p>
                                <p class="text-sm font-medium text-indigo-600 mt-1">{{ $item->plat_nomor }}</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Odometer: {{ number_format($item->odometer_terakhir) }} km
                                </p>

                                <div class="mt-4 flex gap-2">
                                    <a href="{{ route('kendaraan.show', $item) }}"
                                        class="flex-1 text-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm py-2 rounded-lg">
                                        Detail
                                    </a>
                                    <a href="{{ route('kendaraan.edit', $item) }}"
                                        class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm py-2 rounded-lg">
                                        Edit
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
