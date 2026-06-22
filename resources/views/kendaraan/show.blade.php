<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $kendaraan->nama_kendaraan }}
            </h2>
            <div class="flex gap-2">

                @if ($akses->role === 'Owner')
                    <a href="{{ route('kendaraan.anggota.index', $kendaraan) }}"
                        class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 text-sm px-3 py-2 rounded-lg">
                        👥 Kelola Anggota
                    </a>
                @endif

                @if (in_array($akses->role, ['Owner', 'Editor']))
                    <a href="{{ route('kendaraan.edit', $kendaraan) }}"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-3 py-2 rounded-lg">
                        Edit
                    </a>
                @endif

                @if ($akses->role === 'Owner')
                    <form method="POST" action="{{ route('kendaraan.destroy', $kendaraan) }}"
                        onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-100 hover:bg-red-200 text-red-700 text-sm px-3 py-2 rounded-lg">
                            Hapus
                        </button>
                    </form>
                @endif

            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Info Kendaraan --}}
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="md:flex">
                    <div class="md:w-64 h-48 md:h-auto bg-gray-100 flex-shrink-0">
                        <img src="{{ $kendaraan->foto_url }}" alt="{{ $kendaraan->nama_kendaraan }}"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-1">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-400 uppercase">Merk / Model</p>
                                <p class="font-medium text-gray-800">{{ $kendaraan->merk }} {{ $kendaraan->model }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase">Tahun</p>
                                <p class="font-medium text-gray-800">{{ $kendaraan->tahun ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase">Plat Nomor</p>
                                <p class="font-medium text-indigo-600 text-lg">{{ $kendaraan->plat_nomor }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase">Odometer</p>
                                <p class="font-medium text-gray-800 text-lg">
                                    {{ number_format($kendaraan->odometer_terakhir) }} km
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase">Role Anda</p>
                                <span
                                    class="inline-block px-2 py-1 text-xs font-medium rounded-full
                                    {{ $akses->role === 'Owner'
                                        ? 'bg-indigo-100 text-indigo-700'
                                        : ($akses->role === 'Editor'
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-gray-100 text-gray-600') }}">
                                    {{ $akses->role }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Update Odometer --}}
            @if (in_array($akses->role, ['Owner', 'Editor']))
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-medium text-gray-900 mb-4">Update Odometer</h3>
                    <form method="POST" action="{{ route('kendaraan.odometer', $kendaraan) }}"
                        class="flex gap-3 items-end">
                        @csrf
                        @method('PATCH')
                        <div class="flex-1">
                            <x-input-label for="odometer_terakhir" :value="__('Odometer Baru (km)')" />
                            <x-text-input id="odometer_terakhir" name="odometer_terakhir" type="number"
                                class="mt-1 block w-full" :value="old('odometer_terakhir', $kendaraan->odometer_terakhir)" min="{{ $kendaraan->odometer_terakhir }}"
                                required />
                            <x-input-error :messages="$errors->get('odometer_terakhir')" class="mt-1" />
                        </div>
                        <x-primary-button>Update</x-primary-button>
                    </form>
                </div>
            @endif

            {{-- Menu Modul --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="#" class="bg-white rounded-lg shadow p-4 text-center hover:shadow-md transition">
                    <div class="text-2xl mb-2">🔧</div>
                    <p class="text-sm font-medium text-gray-700">Riwayat Servis</p>
                </a>
                <a href="#" class="bg-white rounded-lg shadow p-4 text-center hover:shadow-md transition">
                    <div class="text-2xl mb-2">⛽</div>
                    <p class="text-sm font-medium text-gray-700">Bahan Bakar</p>
                </a>
                <a href="#" class="bg-white rounded-lg shadow p-4 text-center hover:shadow-md transition">
                    <div class="text-2xl mb-2">📋</div>
                    <p class="text-sm font-medium text-gray-700">Pajak</p>
                </a>
                <a href="#" class="bg-white rounded-lg shadow p-4 text-center hover:shadow-md transition">
                    <div class="text-2xl mb-2">📓</div>
                    <p class="text-sm font-medium text-gray-700">Jurnal</p>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
