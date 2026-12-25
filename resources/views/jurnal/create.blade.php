<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-[#0B3478] leading-tight">
                Tambah Catatan Jurnal — {{ $kendaraan->nama_kendaraan }}
            </h2>
            <a href="{{ route('kendaraan.jurnal.index', $kendaraan) }}"
                class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-sm px-3.5 py-2 rounded-lg font-medium shadow-sm transition">
                ← Batal & Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F7F9FA] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-[#E2E8ED] rounded-xl shadow-sm p-6 space-y-6">

                <form method="POST" action="{{ route('kendaraan.jurnal.store', $kendaraan) }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Tanggal Catatan --}}
                        <div>
                            <x-input-label for="tanggal" :value="__('Tanggal')" />
                            <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full font-mono"
                                :value="old('tanggal', date('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('tanggal')" class="mt-1" />
                        </div>

                        {{-- Odometer (Opsional) --}}
                        <div>
                            <x-input-label for="odometer" :value="__('Odometer Saat Ini (km, Opsional)')" />
                            <x-text-input id="odometer" name="odometer" type="number" class="mt-1 block w-full font-mono"
                                :value="old('odometer', $kendaraan->odometer_terakhir)" min="0" />
                            <p class="text-xs text-[#5A6B85] mt-1 font-sans">Odometer saat ini: <span class="font-mono font-medium">{{ number_format($kendaraan->odometer_terakhir) }} km</span></p>
                            <x-input-error :messages="$errors->get('odometer')" class="mt-1" />
                        </div>
                    </div>

                    {{-- Isi Catatan --}}
                    <div>
                        <x-input-label for="catatan" :value="__('Isi Catatan Jurnal')" />
                        <textarea id="catatan" name="catatan" rows="6" required
                            class="mt-1 block w-full border-[#E2E8ED] rounded-lg shadow-sm focus:border-[#0B3478] focus:ring-[#0B3478] text-sm text-gray-900 font-sans"
                            placeholder="Tuliskan keluhan fisik, hasil pemeriksaan berkala, pemasangan aksesoris, atau catatan perjalanan...">{{ old('catatan') }}</textarea>
                        <x-input-error :messages="$errors->get('catatan')" class="mt-1" />
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-[#E2E8ED]">
                        <a href="{{ route('kendaraan.jurnal.index', $kendaraan) }}"
                            class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-sm px-4 py-2 rounded-lg font-medium">
                            Batal
                        </a>
                        <x-primary-button class="bg-[#0B3478] hover:bg-navy-800">
                            Simpan Catatan Jurnal
                        </x-primary-button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
