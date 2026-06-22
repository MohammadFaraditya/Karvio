<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Kelola Anggota — {{ $kendaraan->nama_kendaraan }}
            </h2>
            <a href="{{ route('kendaraan.show', $kendaraan) }}" class="text-sm text-gray-500 hover:text-gray-700">
                ← Kembali ke Detail
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Alert --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Form Undang Anggota --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-medium text-gray-900 mb-4">Undang Anggota</h3>
                <form method="POST" action="{{ route('kendaraan.anggota.store', $kendaraan) }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <x-input-label for="email" :value="__('Email Anggota')" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                                :value="old('email')" placeholder="email@contoh.com" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="role" :value="__('Role')" />
                            <select id="role" name="role"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="Editor" {{ old('role') === 'Editor' ? 'selected' : '' }}>Editor</option>
                                <option value="Viewer" {{ old('role') === 'Viewer' ? 'selected' : '' }}>Viewer</option>
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-1" />
                        </div>
                    </div>
                    <div class="mt-4">
                        <x-primary-button>Kirim Undangan</x-primary-button>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">
                        Jika email belum terdaftar, akan dikirim link undangan untuk mendaftar.
                    </p>
                </form>
            </div>

            {{-- Daftar Anggota --}}
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-medium text-gray-900">Daftar Anggota ({{ $anggota->count() }})</h3>
                </div>

                <ul class="divide-y divide-gray-100">
                    @foreach ($anggota as $item)
                        <li class="px-6 py-4 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->user->avatar_url }}" alt="Avatar"
                                    class="w-10 h-10 rounded-full object-cover border">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $item->user->nama }}</p>
                                    <p class="text-sm text-gray-500">{{ $item->user->email }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3">
                                @if ($item->role === 'Owner')
                                    <span
                                        class="px-3 py-1 text-xs font-medium bg-indigo-100 text-indigo-700 rounded-full">
                                        Owner
                                    </span>
                                @else
                                    {{-- Form update role --}}
                                    <form method="POST"
                                        action="{{ route('kendaraan.anggota.update', [$kendaraan, $item]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" onchange="this.form.submit()"
                                            class="text-sm border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                            <option value="Editor" {{ $item->role === 'Editor' ? 'selected' : '' }}>
                                                Editor</option>
                                            <option value="Viewer" {{ $item->role === 'Viewer' ? 'selected' : '' }}>
                                                Viewer</option>
                                        </select>
                                    </form>

                                    {{-- Cabut akses --}}
                                    <form method="POST"
                                        action="{{ route('kendaraan.anggota.destroy', [$kendaraan, $item]) }}"
                                        onsubmit="return confirm('Yakin ingin mencabut akses anggota ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">
                                            Cabut
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Keterangan Role --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-800 mb-2">Keterangan Role</h4>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li><strong>Owner</strong> — Kontrol penuh: CRUD semua data + kelola anggota</li>
                    <li><strong>Editor</strong> — Dapat tambah dan ubah data (servis, BBM, pajak, jurnal)</li>
                    <li><strong>Viewer</strong> — Hanya dapat melihat data, tidak bisa mengubah</li>
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>
