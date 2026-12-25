<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-[#0B3478] leading-tight">
                Tambah Data Pajak — {{ $kendaraan->nama_kendaraan }}
            </h2>
            <a href="{{ route('kendaraan.pajak.index', $kendaraan) }}"
                class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-sm px-3.5 py-2 rounded-lg font-medium shadow-sm transition">
                ← Batal & Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F7F9FA] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-[#E2E8ED] rounded-xl shadow-sm p-6 space-y-6">

                <form method="POST" action="{{ route('kendaraan.pajak.store', $kendaraan) }}" class="space-y-6">
                    @csrf

                    {{-- Jenis Pajak --}}
                    <div>
                        <x-input-label for="jenis_pajak" :value="__('Jenis Pajak')" />
                        <select id="jenis_pajak" name="jenis_pajak" required
                            class="mt-1 block w-full border-[#E2E8ED] rounded-lg shadow-sm focus:border-[#0B3478] focus:ring-[#0B3478] font-sans text-sm text-[#0B3478]">
                            <option value="Tahunan" {{ old('jenis_pajak') == 'Tahunan' ? 'selected' : '' }}>Pajak Tahunan (PKB / STNK)</option>
                            <option value="5 Tahunan" {{ old('jenis_pajak') == '5 Tahunan' ? 'selected' : '' }}>Pajak 5 Tahunan (Ganti Plat Nomor)</option>
                        </select>
                        <x-input-error :messages="$errors->get('jenis_pajak')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Tanggal Jatuh Tempo --}}
                        <div>
                            <x-input-label for="tanggal_jatuh_tempo" :value="__('Tanggal Jatuh Tempo')" />
                            <x-text-input id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" type="date" class="mt-1 block w-full font-mono"
                                :value="old('tanggal_jatuh_tempo')" required />
                            <x-input-error :messages="$errors->get('tanggal_jatuh_tempo')" class="mt-1" />
                        </div>

                        {{-- Estimasi Biaya (Opsional) --}}
                        <div>
                            <x-input-label for="biaya" :value="__('Estimasi Biaya Pajak (Rp, Opsional)')" />
                            <x-text-input id="biaya" name="biaya" type="number" step="0.01" class="mt-1 block w-full font-mono"
                                :value="old('biaya')" placeholder="Contoh: 350000" min="0" />
                            <x-input-error :messages="$errors->get('biaya')" class="mt-1" />
                        </div>
                    </div>

                    {{-- Box Info --}}
                    <div class="bg-[#EEF1F4] border border-[#E2E8ED] rounded-lg p-4 text-xs text-[#5A6B85] space-y-1 font-sans">
                        <div class="font-bold text-[#0B3478] flex items-center gap-1">
                            <span>💡</span> Informasi Pengingat Pajak:
                        </div>
                        <p>Status pajak akan otomatis dihitung sebagai <strong>Mendekati Jatuh Tempo</strong> jika sisa waktu 30 hari atau kurang, dan <strong>Sudah Lewat</strong> jika melewatinya.</p>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-[#E2E8ED]">
                        <a href="{{ route('kendaraan.pajak.index', $kendaraan) }}"
                            class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-sm px-4 py-2 rounded-lg font-medium">
                            Batal
                        </a>
                        <x-primary-button class="bg-[#0B3478] hover:bg-navy-800">
                            Simpan Data Pajak
                        </x-primary-button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
