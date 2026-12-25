@php
    $unreadCount = Auth::user()->unreadNotifications()->count();
    $userInitials = collect(explode(' ', trim(Auth::user()->nama)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'U';
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-[#E2E8ED]">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo Mark & Wordmark (DESIGN.md) -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <img src="{{ asset('images/logo.png') }}" alt="Karvio" class="block h-8 w-auto">
                        <span class="font-heading text-[17px] font-semibold tracking-tight text-[#0B3478]">Karvio</span>
                    </a>
                </div>

                <!-- Switch Kendaraan Desktop -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    @livewire('switch-kendaraan')
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('kendaraan.index')" :active="request()->routeIs('kendaraan.*')">
                        {{ __('Kendaraan') }}
                    </x-nav-link>
                    @if (Auth::user()->hasRole('superadmin'))
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                            {{ __('Admin Panel') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Notification Bell (Tabler outline) & Avatar Initials Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                <a href="{{ route('notifications.index') }}"
                    class="relative p-2 text-[#5A6B85] hover:text-[#0B3478] hover:bg-[#EEF1F4] rounded-full transition"
                    title="Pusat Notifikasi">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
                        <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
                    </svg>
                    @if ($unreadCount > 0)
                        <span class="absolute top-0.5 right-0.5 inline-flex items-center justify-center min-w-[16px] h-4 px-1 text-[10px] font-semibold font-mono leading-none text-white bg-[#DC4B33] rounded-full">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-2.5 px-2 py-1.5 rounded-full hover:bg-[#EEF1F4] focus:outline-none transition">
                            @if (Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->nama }}"
                                    class="w-8 h-8 rounded-full object-cover border border-[#E2E8ED]">
                            @else
                                <span class="w-8 h-8 rounded-full bg-[#EEF1F4] text-[#0B3478] font-mono text-xs font-semibold flex items-center justify-center border border-[#E2E8ED]">
                                    {{ $userInitials }}
                                </span>
                            @endif
                            <span class="text-sm font-medium text-[#1A2B3C] max-w-[140px] truncate">{{ Auth::user()->nama }}</span>
                            <svg class="w-4 h-4 text-[#5A6B85]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 9l6 6l6 -6" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-[#E2E8ED]">
                            <p class="text-xs font-semibold text-[#0B3478] truncate">{{ Auth::user()->nama }}</p>
                            <p class="text-[11px] text-[#5A6B85] truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profil Saya') }}
                        </x-dropdown-link>

                        @if (Auth::user()->hasRole('superadmin'))
                            <x-dropdown-link :href="route('admin.dashboard')">
                                {{ __('Admin Panel') }}
                            </x-dropdown-link>
                        @endif

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Keluar') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Mobile -->
            <div class="-me-2 flex items-center gap-2 sm:hidden">
                <a href="{{ route('notifications.index') }}"
                    class="relative p-2 text-[#5A6B85] hover:text-[#0B3478] rounded-full">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
                        <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
                    </svg>
                    @if ($unreadCount > 0)
                        <span class="absolute top-0.5 right-0.5 inline-flex items-center justify-center min-w-[16px] h-4 px-1 text-[10px] font-semibold font-mono leading-none text-white bg-[#DC4B33] rounded-full">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-lg text-[#5A6B85] hover:text-[#0B3478] hover:bg-[#EEF1F4] focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden border-t border-[#E2E8ED] bg-white">
        <div class="px-4 py-3 border-b border-[#E2E8ED]">
            @livewire('switch-kendaraan')
        </div>

        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('kendaraan.index')" :active="request()->routeIs('kendaraan.*')">
                {{ __('Kendaraan') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')">
                {{ __('Notifikasi') }}
                @if ($unreadCount > 0)
                    <span class="ms-2 text-[10px] bg-[#DC4B33] text-white px-2 py-0.5 rounded-full font-mono font-semibold">
                        {{ $unreadCount }}
                    </span>
                @endif
            </x-responsive-nav-link>
            @if (Auth::user()->hasRole('superadmin'))
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                    {{ __('Admin Panel') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-2 border-t border-[#E2E8ED]">
            <div class="px-4 flex items-center gap-3">
                <span class="w-9 h-9 rounded-full bg-[#EEF1F4] text-[#0B3478] font-mono text-xs font-semibold flex items-center justify-center border border-[#E2E8ED]">
                    {{ $userInitials }}
                </span>
                <div class="min-w-0">
                    <div class="font-medium text-sm text-[#0B3478] truncate">{{ Auth::user()->nama }}</div>
                    <div class="text-xs text-[#5A6B85] truncate">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profil Saya') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Keluar') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
