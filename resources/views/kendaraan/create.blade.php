<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-heading font-semibold text-xl text-[#0B3478] leading-tight">Tambah Kendaraan</h2>
            <a href="{{ route('kendaraan.index') }}" class="karvio-btn-secondary text-xs">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="karvio-card p-6">
                <form method="POST" action="{{ route('kendaraan.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <x-input-label for="nama_kendaraan" :value="__('Nama Kendaraan')" />
                            <x-text-input id="nama_kendaraan" name="nama_kendaraan" type="text"
                                class="block w-full" :value="old('nama_kendaraan')" placeholder="Contoh: Avanza Keluarga" required />
                            <x-input-error :messages="$errors->get('nama_kendaraan')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="merk" :value="__('Merk')" />
                            <x-text-input id="merk" name="merk" type="text" class="block w-full"
                                :value="old('merk')" required placeholder="Honda, Toyota, dll" />
                            <x-input-error :messages="$errors->get('merk')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="model" :value="__('Model')" />
                            <x-text-input id="model" name="model" type="text" class="block w-full"
                                :value="old('model')" required placeholder="Beat, Avanza, dll" />
                            <x-input-error :messages="$errors->get('model')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="tahun" :value="__('Tahun (Opsional)')" />
                            <x-text-input id="tahun" name="tahun" type="number" class="block w-full font-mono"
                                :value="old('tahun')" placeholder="2021" />
                            <x-input-error :messages="$errors->get('tahun')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="plat_nomor" :value="__('Plat Nomor')" />
                            <x-text-input id="plat_nomor" name="plat_nomor" type="text"
                                class="block w-full uppercase font-mono tracking-wider" :value="old('plat_nomor')" required
                                placeholder="B 1234 ABC" />
                            <x-input-error :messages="$errors->get('plat_nomor')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="odometer_terakhir" :value="__('Odometer Awal (km)')" />
                            <x-text-input id="odometer_terakhir" name="odometer_terakhir" type="number"
                                class="block w-full font-mono" :value="old('odometer_terakhir', 0)" min="0" />
                            <x-input-error :messages="$errors->get('odometer_terakhir')" class="mt-1" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label for="foto" :value="__('Foto Kendaraan (Opsional)')" />
                            <input id="foto" name="foto" type="file" accept="image/*"
                                class="mt-1 block w-full text-sm text-[#5A6B85] file:me-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-[#E2E8ED] file:text-xs file:font-medium file:bg-[#EEF1F4] file:text-[#0B3478] hover:file:bg-[#E2E8ED]" />
                            <p class="text-[11px] text-[#5A6B85] mt-1">JPG, PNG, WEBP. Maks 2MB.</p>
                            <x-input-error :messages="$errors->get('foto')" class="mt-1" />
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-[#E2E8ED]">
                        <a href="{{ route('kendaraan.index') }}" class="karvio-btn-secondary">Batal</a>
                        <x-primary-button>Simpan Kendaraan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
