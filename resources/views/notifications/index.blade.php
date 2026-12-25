<x-app-layout>
    {{-- Header Pusat Notifikasi --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-[#0B3478] leading-tight flex items-center gap-2">
                <span>🔔</span> Pusat Notifikasi
            </h2>
            @if (Auth::user()->unreadNotifications->isNotEmpty())
                <form method="POST" action="{{ route('notifications.markAllAsRead') }}">
                    @csrf
                    <button type="submit"
                        class="bg-white border border-[#E2E8ED] hover:bg-[#EEF1F4] text-[#0B3478] text-xs px-3.5 py-2 rounded-lg font-medium shadow-sm transition">
                        ✓ Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8 bg-[#F7F9FA] min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Pesan Sukses --}}
            @if (session('success'))
                <div class="bg-[#1B8A4E]/10 border border-[#1B8A4E]/30 text-[#1B8A4E] px-4 py-3 rounded-xl flex justify-between items-center font-sans text-sm">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- TAB FILTER --}}
            <div class="flex items-center justify-between bg-white border border-[#E2E8ED] rounded-xl p-2 shadow-sm font-sans text-sm">
                <div class="flex gap-2">
                    <a href="{{ route('notifications.index', ['filter' => 'all']) }}"
                        class="px-4 py-2 rounded-lg font-medium transition {{ $filter === 'all' ? 'bg-[#0B3478] text-white shadow-sm' : 'text-[#5A6B85] hover:bg-[#EEF1F4]' }}">
                        Semua Notifikasi ({{ Auth::user()->notifications()->count() }})
                    </a>
                    <a href="{{ route('notifications.index', ['filter' => 'unread']) }}"
                        class="px-4 py-2 rounded-lg font-medium transition flex items-center gap-1.5 {{ $filter === 'unread' ? 'bg-[#0B3478] text-white shadow-sm' : 'text-[#5A6B85] hover:bg-[#EEF1F4]' }}">
                        <span>Belum Dibaca</span>
                        @if (Auth::user()->unreadNotifications->count() > 0)
                            <span class="bg-[#DC4B33] text-white text-[10px] px-1.5 py-0.5 rounded-full font-mono font-bold">
                                {{ Auth::user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>

            {{-- DAFTAR NOTIFIKASI --}}
            @if ($notifications->isEmpty())
                <div class="bg-white border border-[#E2E8ED] rounded-xl p-12 text-center text-[#5A6B85] font-sans shadow-sm">
                    <div class="text-4xl mb-3">🔔</div>
                    <p class="font-medium text-gray-700">Tidak ada notifikasi {{ $filter === 'unread' ? 'belum dibaca' : '' }}.</p>
                    <p class="text-xs text-[#5A6B85] mt-1">Sistem akan memberi tahu Anda jika ada pengingat servis atau pajak kendaraan.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($notifications as $notification)
                        @php
                            $isUnread = $notification->unread();
                            $data = $notification->data;
                            $tipe = $data['tipe'] ?? 'sistem';

                            $icon = match($tipe) {
                                'servis'   => '🔧',
                                'pajak'    => '📋',
                                'undangan' => '👥',
                                default    => '🔔',
                            };
                        @endphp

                        <div class="bg-white border border-[#E2E8ED] rounded-xl p-4 shadow-sm hover:border-[#0B3478]/30 transition flex items-start gap-4 relative {{ $isUnread ? 'bg-[#EEF1F4]/40 border-l-4 border-l-[#0B3478]' : '' }}">
                            
                            {{-- Ikon Tipe Notifikasi --}}
                            <div class="w-10 h-10 rounded-full bg-[#EEF1F4] text-[#0B3478] flex items-center justify-center font-bold text-lg flex-shrink-0">
                                {{ $icon }}
                            </div>

                            {{-- Content Notifikasi --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold uppercase tracking-wider text-[#0B3478]">
                                            {{ strtoupper($tipe) }}
                                        </span>
                                        @if ($isUnread)
                                            <span class="inline-block w-2 h-2 rounded-full bg-[#DC4B33]"></span>
                                        @endif
                                    </div>
                                    <span class="text-xs font-mono text-[#5A6B85]">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                <p class="text-sm font-sans text-gray-800 mt-1 font-medium leading-snug">
                                    {{ $data['pesan'] ?? ($data['message'] ?? 'Pemberitahuan dari sistem') }}
                                </p>

                                <div class="mt-3 flex items-center justify-between text-xs">
                                    <span class="font-mono text-[11px] text-[#5A6B85]">
                                        {{ $notification->created_at->format('d M Y, H:i') }} WIB
                                    </span>
                                    
                                    @if (isset($data['url']))
                                        <form method="POST" action="{{ route('notifications.markAsRead', $notification->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-[#0B3478] hover:underline font-semibold flex items-center gap-1">
                                                <span>Buka Detail</span> →
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $notifications->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
