<x-app-layout>
    <x-slot name="header">
        <h2 class="font-heading font-semibold text-xl text-[#0B3478] leading-tight">
            {{ __('Profil Saya') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- Alert Status --}}
            @if (session('status') === 'profile-updated')
                <div class="bg-[#1B8A4E]/[0.12] border border-[#1B8A4E]/25 text-[#1B8A4E] px-4 py-3 rounded-xl text-sm font-medium">
                    Profil berhasil diperbarui.
                </div>
            @endif
            @if (session('status') === 'password-updated')
                <div class="bg-[#1B8A4E]/[0.12] border border-[#1B8A4E]/25 text-[#1B8A4E] px-4 py-3 rounded-xl text-sm font-medium">
                    Password berhasil diubah.
                </div>
            @endif

            {{-- Form Edit Profil --}}
            <div class="karvio-card p-6">
                <h3 class="font-heading text-base font-semibold text-[#0B3478] mb-4">Informasi Profil</h3>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    {{-- Avatar --}}
                    <div class="flex items-center gap-4">
                        <img src="{{ auth()->user()->avatar_url }}" alt="Avatar"
                            class="w-16 h-16 rounded-full object-cover border border-[#E2E8ED] bg-[#EEF1F4]">
                        <div>
                            <x-input-label for="avatar" :value="__('Foto Profil')" />
                            <input id="avatar" name="avatar" type="file" accept="image/*"
                                class="block text-sm text-[#5A6B85] file:me-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-[#E2E8ED] file:text-xs file:font-medium file:bg-[#EEF1F4] file:text-[#0B3478] hover:file:bg-[#E2E8ED]" />
                            <p class="text-[11px] text-[#5A6B85] mt-1">JPG, PNG, WEBP. Maks 2MB.</p>
                            <x-input-error :messages="$errors->get('avatar')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="nama" :value="__('Nama Lengkap')" />
                        <x-text-input id="nama" name="nama" type="text" class="block w-full"
                            :value="old('nama', $user->nama)" required />
                        <x-input-error :messages="$errors->get('nama')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" class="block w-full"
                            :value="old('email', $user->email)" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="no_hp" :value="__('No. HP')" />
                        <x-text-input id="no_hp" name="no_hp" type="text" class="block w-full font-mono"
                            :value="old('no_hp', $user->no_hp)" />
                        <x-input-error :messages="$errors->get('no_hp')" class="mt-1" />
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <input id="notif_email" name="notif_email" type="checkbox" value="1"
                            class="rounded border-[#E2E8ED] text-[#0B3478] focus:ring-[#0B3478]/20"
                            {{ old('notif_email', $user->notif_email) ? 'checked' : '' }}>
                        <label for="notif_email" class="text-sm text-[#1A2B3C]">Terima notifikasi pengingat via Email</label>
                    </div>

                    <div class="flex justify-end pt-3 border-t border-[#E2E8ED]">
                        <x-primary-button>Simpan Perubahan</x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Form Ubah Password --}}
            <div class="karvio-card p-6">
                <h3 class="font-heading text-base font-semibold text-[#0B3478] mb-4">Ubah Password</h3>

                <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="current_password" :value="__('Password Saat Ini')" />
                        <x-text-input id="current_password" name="current_password" type="password"
                            class="block w-full" autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('current_password')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password Baru')" />
                        <x-text-input id="password" name="password" type="password" class="block w-full"
                            autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Password Baru')" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                            class="block w-full" autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                    </div>

                    <div class="flex justify-end pt-3 border-t border-[#E2E8ED]">
                        <x-primary-button>Ubah Password</x-primary-button>
                    </div>
                </form>
            </div>

            {{-- Hapus Akun --}}
            <div class="karvio-card p-6">
                <h3 class="font-heading text-base font-semibold text-[#DC4B33] mb-1.5">Hapus Akun</h3>
                <p class="text-xs text-[#5A6B85] mb-4">
                    Setelah akun dihapus, semua data akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                </p>

                <form method="POST" action="{{ route('profile.destroy') }}"
                    onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan.')" class="space-y-4">
                    @csrf
                    @method('DELETE')

                    <div>
                        <x-input-label for="delete_password" :value="__('Konfirmasi Password')" />
                        <x-text-input id="delete_password" name="password" type="password" class="block w-full" />
                        <x-input-error :messages="$errors->getBag('userDeletion')->get('password')" class="mt-1" />
                    </div>

                    <div class="flex justify-end">
                        <x-danger-button>Hapus Akun Saya</x-danger-button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
