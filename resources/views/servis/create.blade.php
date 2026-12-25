<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-heading font-semibold text-xl text-[#0B3478] leading-tight">
                Catat Servis Baru — {{ $kendaraan->nama_kendaraan }}
            </h2>
            <a href="{{ route('kendaraan.servis.index', $kendaraan) }}" class="karvio-btn-secondary text-xs">
                ← Batal & Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="karvio-card p-6">
                <form method="POST" action="{{ route('kendaraan.servis.store', $kendaraan) }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="jenis_servis" :value="__('Jenis Servis / Pergantian Komponen')" />
                        <x-text-input id="jenis_servis" name="jenis_servis" type="text" class="block w-full"
                            :value="old('jenis_servis')" placeholder="Contoh: Oli Mesin, Ganti Ban, Tune Up" required />
                        <x-input-error :messages="$errors->get('jenis_servis')" class="mt-1" />

                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <span class="text-[11px] text-[#5A6B85] self-center mr-1">Pilihan cepat:</span>
                            @foreach ($komponenList as $k)
                                <button type="button" onclick="document.getElementById('jenis_servis').value=@js($k)"
                                    class="text-[11px] bg-[#EEF1F4] hover:bg-[#E2E8ED] text-[#0B3478] px-2.5 py-1 rounded-md transition">
                                    {{ $k }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="tanggal" :value="__('Tanggal Servis')" />
                            <x-text-input id="tanggal" name="tanggal" type="date" class="block w-full font-mono"
                                :value="old('tanggal', date('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('tanggal')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="odometer" :value="__('Odometer (km)')" />
                            <x-text-input id="odometer" name="odometer" type="number" class="block w-full font-mono"
                                :value="old('odometer', $kendaraan->odometer_terakhir)" min="0" required />
                            <p class="text-[11px] text-[#5A6B85] mt-1">
                                Saat ini: <span class="font-mono font-medium">{{ number_format($kendaraan->odometer_terakhir) }} km</span>
                            </p>
                            <x-input-error :messages="$errors->get('odometer')" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="biaya" :value="__('Biaya (Rp)')" />
                            <x-text-input id="biaya" name="biaya" type="number" step="0.01" class="block w-full font-mono font-semibold text-[#0B3478]"
                                :value="old('biaya', 0)" min="0" required />
                            <x-input-error :messages="$errors->get('biaya')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="bengkel" :value="__('Nama / Lokasi Bengkel (Opsional)')" />
                            <x-text-input id="bengkel" name="bengkel" type="text" class="block w-full"
                                :value="old('bengkel')" placeholder="Contoh: Bengkel Resmi AHASS / Auto2000" />
                            <x-input-error :messages="$errors->get('bengkel')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="catatan" :value="__('Catatan Perawatan (Opsional)')" />
                        <textarea id="catatan" name="catatan" rows="3"
                            class="block w-full border-[#E2E8ED] rounded-lg focus:border-[#0B3478] focus:ring-[#0B3478]/20 text-sm text-[#1A2B3C]"
                            placeholder="Detail suku cadang yang diganti, merk oli, keluhan, dll.">{{ old('catatan') }}</textarea>
                        <x-input-error :messages="$errors->get('catatan')" class="mt-1" />
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-[#E2E8ED]">
                        <a href="{{ route('kendaraan.servis.index', $kendaraan) }}" class="karvio-btn-secondary">Batal</a>
                        <x-primary-button>Simpan Riwayat Servis</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
