<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-[#0B3478] leading-tight">
                Edit Catatan BBM — {{ $kendaraan->nama_kendaraan }}
            </h2>
            <a href="{{ route('kendaraan.bbm.index', $kendaraan) }}"
                class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-sm px-3.5 py-2 rounded-lg font-medium shadow-sm transition">
                ← Batal & Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-[#F7F9FA] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-[#E2E8ED] rounded-xl shadow-sm p-6 space-y-6">

                <form method="POST" action="{{ route('kendaraan.bbm.update', [$kendaraan, $bbm]) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Pilihan Jenis BBM --}}
                    <div>
                        <x-input-label for="harga_bbm_id" :value="__('Pilih Jenis BBM & Harga Aktif')" />
                        <select id="harga_bbm_id" name="harga_bbm_id" required
                            class="mt-1 block w-full border-[#E2E8ED] rounded-lg shadow-sm focus:border-[#0B3478] focus:ring-[#0B3478] font-mono text-sm text-[#0B3478]">
                            @foreach ($listHargaBbm as $harga)
                                <option value="{{ $harga->id }}" {{ old('harga_bbm_id', $bbm->harga_bbm_id) == $harga->id ? 'selected' : '' }}>
                                    {{ $harga->jenis_bbm }} — Rp {{ number_format($harga->harga_per_liter, 0, ',', '.') }}/Liter (berlaku {{ $harga->tanggal_berlaku->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('harga_bbm_id')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Tanggal Pengisian --}}
                        <div>
                            <x-input-label for="tanggal" :value="__('Tanggal Pengisian')" />
                            <x-text-input id="tanggal" name="tanggal" type="date" class="mt-1 block w-full font-mono"
                                :value="old('tanggal', $bbm->tanggal ? $bbm->tanggal->format('Y-m-d') : '')" required />
                            <x-input-error :messages="$errors->get('tanggal')" class="mt-1" />
                        </div>

                        {{-- Odometer --}}
                        <div>
                            <x-input-label for="odometer" :value="__('Odometer Saat Pengisian (km)')" />
                            <x-text-input id="odometer" name="odometer" type="number" class="mt-1 block w-full font-mono"
                                :value="old('odometer', $bbm->odometer)" min="0" required />
                            <x-input-error :messages="$errors->get('odometer')" class="mt-1" />
                        </div>
                    </div>

                    {{-- Total Biaya Pembelian --}}
                    <div>
                        <x-input-label for="total_harga" :value="__('Total Biaya Pembelian (Rp)')" />
                        <x-text-input id="total_harga" name="total_harga" type="number" step="0.01" class="mt-1 block w-full font-mono text-lg font-bold text-[#0B3478]"
                            :value="old('total_harga', $bbm->total_harga)" min="1" required />
                        <x-input-error :messages="$errors->get('total_harga')" class="mt-1" />
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-[#E2E8ED]">
                        <a href="{{ route('kendaraan.bbm.index', $kendaraan) }}"
                            class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-sm px-4 py-2 rounded-lg font-medium">
                            Batal
                        </a>
                        <x-primary-button class="bg-[#0B3478] hover:bg-navy-800">
                            Perbarui Pengisian BBM
                        </x-primary-button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
