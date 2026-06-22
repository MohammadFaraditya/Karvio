<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profil Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Alert Status --}}
            @if (session('status') === 'profile-updated')
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    Profil berhasil diperbarui.
                </div>
            @endif
            @if (session('status') === 'password-updated')
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    Password berhasil diubah.
                </div>
            @endif

            {{-- Form Edit Profil --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Profil</h3>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    {{-- Avatar --}}
                    <div class="mb-4 flex items-center gap-4">
                        <img src="{{ auth()->user()->avatar_url }}" alt="Avatar"
                            class="w-20 h-20 rounded-full object-cover border">
                        <div>
                            <x-input-label for="avatar" :value="__('Foto Profil')" />
                            <input id="avatar" name="avatar" type="file" accept="image/*"
                                class="mt-1 block text-sm text-gray-600" />
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP. Maks 2MB.</p>
                            <x-input-error :messages="$errors->get('avatar')" class="mt-1" />
                        </div>
                    </div>

                    {{-- Nama --}}
                    <div class="mb-4">
                        <x-input-label for="nama" :value="__('Nama Lengkap')" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
                            :value="old('nama', $user->nama)" required />
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                            :value="old('email', $user->email)" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- No HP --}}
                    <div class="mb-4">
                        <x-input-label for="no_hp" :value="__('No. HP')" />
                        <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full"
                            :value="old('no_hp', $user->no_hp)" />
                        <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                    </div>

                    {{-- Notifikasi Email --}}
                    <div class="mb-4 flex items-center gap-2">
                        <input id="notif_email" name="notif_email" type="checkbox" value="1"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            {{ old('notif_email', $user->notif_email) ? 'checked' : '' }}>
                        <x-input-label for="notif_email" :value="__('Terima notifikasi via Email')" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>Simpan Perubahan</x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Form Ubah Password --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Ubah Password</h3>

                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <x-input-label for="current_password" :value="__('Password Saat Ini')" />
                        <x-text-input id="current_password" name="current_password" type="password"
                            class="mt-1 block w-full" autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="password" :value="__('Password Baru')" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
                            autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Password Baru')" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                            class="mt-1 block w-full" autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>Ubah Password</x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Hapus Akun --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-red-600 mb-2">Hapus Akun</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Setelah akun dihapus, semua data akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                </p>

                <form method="POST" action="{{ route('profile.destroy') }}"
                    onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    @method('DELETE')

                    <div class="mb-4">
                        <x-input-label for="delete_password" :value="__('Konfirmasi Password')" />
                        <x-text-input id="delete_password" name="password" type="password" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->getBag('userDeletion')->get('password')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            Hapus Akun Saya
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
