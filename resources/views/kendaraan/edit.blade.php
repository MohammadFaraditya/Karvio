<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-heading font-semibold text-xl text-[#0B3478] leading-tight">
                Edit Kendaraan — {{ $kendaraan->nama_kendaraan }}
            </h2>
            <a href="{{ route('kendaraan.show', $kendaraan) }}" class="karvio-btn-secondary text-xs">← Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="karvio-card p-6">
                <form method="POST" action="{{ route('kendaraan.update', $kendaraan) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <x-input-label for="nama_kendaraan" :value="__('Nama Kendaraan')" />
                            <x-text-input id="nama_kendaraan" name="nama_kendaraan" type="text"
                                class="block w-full" :value="old('nama_kendaraan', $kendaraan->nama_kendaraan)" required />
                            <x-input-error :messages="$errors->get('nama_kendaraan')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="merk" :value="__('Merk')" />
                            <x-text-input id="merk" name="merk" type="text" class="block w-full"
                                :value="old('merk', $kendaraan->merk)" required />
                            <x-input-error :messages="$errors->get('merk')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="model" :value="__('Model')" />
                            <x-text-input id="model" name="model" type="text" class="block w-full"
                                :value="old('model', $kendaraan->model)" required />
                            <x-input-error :messages="$errors->get('model')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="tahun" :value="__('Tahun')" />
                            <x-text-input id="tahun" name="tahun" type="number" class="block w-full font-mono"
                                :value="old('tahun', $kendaraan->tahun)" />
                            <x-input-error :messages="$errors->get('tahun')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="plat_nomor" :value="__('Plat Nomor')" />
                            <x-text-input id="plat_nomor" name="plat_nomor" type="text"
                                class="block w-full uppercase font-mono tracking-wider" :value="old('plat_nomor', $kendaraan->plat_nomor)" required />
                            <x-input-error :messages="$errors->get('plat_nomor')" class="mt-1" />
                        </div>

                        <div class="md:col-span-2">
                            <x-input-label :value="__('Foto Kendaraan')" />
                            <div class="mt-1 flex items-center gap-4">
                                <img src="{{ $kendaraan->foto_url }}" alt="Foto"
                                    class="w-20 h-20 object-cover rounded-xl border border-[#E2E8ED] bg-[#EEF1F4]">
                                <div>
                                    <input name="foto" type="file" accept="image/*"
                                        class="block text-sm text-[#5A6B85] file:me-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-[#E2E8ED] file:text-xs file:font-medium file:bg-[#EEF1F4] file:text-[#0B3478] hover:file:bg-[#E2E8ED]" />
                                    <p class="text-[11px] text-[#5A6B85] mt-1">Kosongkan jika tidak ingin mengubah foto.</p>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('foto')" class="mt-1" />
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-[#E2E8ED]">
                        <a href="{{ route('kendaraan.show', $kendaraan) }}" class="karvio-btn-secondary">Batal</a>
                        <x-primary-button>Simpan Perubahan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
