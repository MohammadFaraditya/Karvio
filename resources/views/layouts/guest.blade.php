<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Karvio') }} — {{ $title ?? 'Masuk' }}</title>

    <!-- Fonts DESIGN.md: Space Grotesk, Inter, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-heading { font-family: 'Space Grotesk', sans-serif; }

        /* Panel kiri — putih flat dengan border 1px sesuai DESIGN.md */
        .auth-brand-panel {
            background: #FFFFFF;
            border-right: 1px solid #E2E8ED;
        }

        /* Panel kanan — primary navy solid (flat & clean, tanpa gradient) */
        .auth-form-panel {
            background: #0B3478;
        }

        /* Input di atas background navy */
        .karvio-input {
            background: rgba(255,255,255,0.08) !important;
            border-color: rgba(255,255,255,0.22) !important;
            color: #FFFFFF !important;
        }
        .karvio-input::placeholder { color: rgba(255,255,255,0.45) !important; }
        .karvio-input:focus {
            border-color: rgba(255,255,255,0.65) !important;
            box-shadow: 0 0 0 3px rgba(255,255,255,0.12) !important;
            outline: none;
        }

        /* Button utama di atas navy — putih solid flat */
        .btn-primary {
            background: #FFFFFF;
            color: #0B3478;
            font-weight: 600;
            transition: background-color 0.15s ease;
        }
        .btn-primary:hover {
            background: #EEF1F4;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex bg-[#F7F9FA]">

    {{-- Split Panel Layout --}}
    <div class="flex min-h-screen w-full">

        {{-- Panel Kiri — Brand Karvio --}}
        <div class="auth-brand-panel hidden lg:flex lg:w-1/2 flex-col justify-between p-12">

            {{-- Logo Karvio --}}
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Karvio" class="h-14 w-auto">
                <span class="font-heading text-2xl font-semibold tracking-tight text-[#0B3478]">Karvio</span>
            </div>

            {{-- Tagline Tengah --}}
            <div>
                <h1 class="font-heading text-4xl font-semibold leading-tight mb-4 text-[#0B3478]">
                    Pantau kendaraanmu<br>dengan lebih cerdas.
                </h1>
                <p class="text-[#5A6B85] text-base leading-relaxed max-w-sm">
                    Jadwal servis, konsumsi BBM, pajak kendaraan, dan biaya kepemilikan — semua dalam satu aplikasi yang rapi.
                </p>

                {{-- Feature highlights dengan ikon outline --}}
                <div class="mt-8 space-y-3">
                    <div class="flex items-center gap-3 text-[#1A2B3C] text-sm">
                        <span class="w-9 h-9 bg-[#EEF1F4] rounded-lg flex items-center justify-center flex-shrink-0 border border-[#E2E8ED] text-[#5A6B85]">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l6 6a2 2 0 0 1 -3 3l-6 -6a6 6 0 0 1 -8 -8l3.5 3.5" /></svg>
                        </span>
                        Pengingat jadwal servis & oli berbasis KM atau waktu
                    </div>
                    <div class="flex items-center gap-3 text-[#1A2B3C] text-sm">
                        <span class="w-9 h-9 bg-[#EEF1F4] rounded-lg flex items-center justify-center flex-shrink-0 border border-[#E2E8ED] text-[#5A6B85]">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 11h1a2 2 0 0 1 2 2v3a1.5 1.5 0 0 0 3 0v-7l-3 -3" /><path d="M4 20v-14a2 2 0 0 1 2 -2h6a2 2 0 0 1 2 2v14" /><path d="M3 20l12 0" /><path d="M4 11l10 0" /></svg>
                        </span>
                        Analisis konsumsi dan efisiensi bahan bakar
                    </div>
                    <div class="flex items-center gap-3 text-[#1A2B3C] text-sm">
                        <span class="w-9 h-9 bg-[#EEF1F4] rounded-lg flex items-center justify-center flex-shrink-0 border border-[#E2E8ED] text-[#5A6B85]">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" /><path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M9 12l2 2l4 -4" /></svg>
                        </span>
                        Pengingat jatuh tempo pajak tahunan & 5 tahunan
                    </div>
                    <div class="flex items-center gap-3 text-[#1A2B3C] text-sm">
                        <span class="w-9 h-9 bg-[#EEF1F4] rounded-lg flex items-center justify-center flex-shrink-0 border border-[#E2E8ED] text-[#5A6B85]">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M9 8m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M15 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /></svg>
                        </span>
                        Ringkasan biaya kepemilikan & ekspor PDF/Excel
                    </div>
                </div>
            </div>

            {{-- Footer brand --}}
            <p class="text-[#5A6B85] text-xs">&copy; {{ date('Y') }} Karvio. Monitoring kendaraan pribadi & keluarga.</p>
        </div>

        {{-- Panel Kanan — Form Auth --}}
        <div class="auth-form-panel w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12">
            <div class="w-full max-w-md">

                {{-- Logo mobile --}}
                <div class="lg:hidden flex items-center gap-3 mb-8">
                    <div class="bg-white rounded-xl p-1.5">
                        <img src="{{ asset('images/logo.png') }}" alt="Karvio" class="h-7 w-auto">
                    </div>
                    <span class="font-heading text-xl font-semibold text-white">Karvio</span>
                </div>

                {{ $slot }}
            </div>
        </div>

    </div>

</body>
</html>
