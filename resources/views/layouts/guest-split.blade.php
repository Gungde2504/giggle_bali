<!DOCTYPE html>
<html lang="id" data-type="software">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="page-type" content="software">
        <meta name="site-kind" content="software">
        <meta name="theme-color" content="#3B82F6">
        <meta name="description" content="Masuk ke sistem manajemen internal Giggle Bali - penjualan, produksi, persediaan, dan pembelian dalam satu platform.">
        <meta property="og:title" content="{{ config('app.name', 'Giggle Bali') }} - Masuk">
        <meta property="og:description" content="Sistem manajemen internal Giggle Bali: penjualan, produksi, persediaan, dan pembelian dalam satu platform.">
        <meta property="og:type" content="website">
        <meta name="twitter:card" content="summary">

        <title>{{ config('app.name', 'Giggle Bali') }}</title>

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/pages/login.js'])
    </head>
    <body class="bg-page font-brand text-ink antialiased">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden p-3 sm:p-6 lg:p-10">
            {{-- Glow brand lembut khusus mobile/tablet: panel hero berwarna disembunyikan di lebar ini, jadi kartu butuh sedikit warna di baliknya supaya tidak terasa flat (DESIGN_GUIDELINE §9) --}}
            <div class="pointer-events-none absolute -top-24 -left-16 h-72 w-72 rounded-full bg-brand/20 blur-3xl lg:hidden" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-16 h-72 w-72 rounded-full bg-accent/20 blur-3xl lg:hidden" aria-hidden="true"></div>

            {{-- Mega card: satu wrapper rounded besar + shadow lembut membungkus kedua panel (DESIGN_GUIDELINE §6.1) --}}
            <div class="relative flex w-full max-w-5xl overflow-hidden rounded-2xl bg-surface shadow-2xl shadow-ink/10 sm:rounded-[28px]" data-card-reveal>
                {{-- Aksen gradient tipis di tepi atas kartu, khusus mobile/tablet (pengganti warna dari panel hero yang disembunyikan) --}}
                <span class="absolute inset-x-0 top-0 z-10 h-1.5 bg-gradient-primary lg:hidden" aria-hidden="true"></span>

                {{-- Panel kiri: foto asli coffee shop Giggle Bali sebagai header (bukan gradient/ilustrasi),
                     disembunyikan di mobile (DESIGN_GUIDELINE §9). bg-center + object-position dipilih
                     supaya papan nama "GIGGLE" di foto tidak terpotong di berbagai tinggi viewport. --}}
                <div
                    class="relative hidden w-full max-w-md flex-col justify-between overflow-hidden bg-cover bg-[position:50%_35%] px-10 py-12 text-white lg:flex xl:max-w-lg"
                    style="background-image: url('{{ asset('images/login-hero.png') }}')"
                >
                    {{-- Scrim ganda: lapisan rata untuk kontras dasar + penguatan gradient di bawah
                         (area headline, kartu statistik, tagline) supaya teks putih tetap AA meski
                         di atas foto langit cerah (WCAG AA, lihat ui-ux-pro-max "scrim-and-modal-legibility") --}}
                    <div class="pointer-events-none absolute inset-0 bg-black/55" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-black/75 via-black/35 to-transparent" aria-hidden="true"></div>

                    <div class="relative flex items-center gap-2.5" data-hero-reveal>
                        <span class="relative flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl border border-white/30 bg-gradient-to-br from-white/35 via-white/10 to-white/5 text-base font-bold text-white shadow-lg shadow-black/20 backdrop-blur-md">
                            <span class="pointer-events-none absolute -left-3 -top-3 h-8 w-8 rounded-full bg-white/60 blur-md" aria-hidden="true"></span>
                            <span class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/10 to-transparent" aria-hidden="true"></span>
                            <span class="relative drop-shadow-sm">GB</span>
                        </span>
                        <span class="text-base font-semibold leading-tight">
                            Giggle Bali
                            <span class="block text-xs font-normal text-white/80">Coffee Management System</span>
                        </span>
                    </div>

                    <div class="relative mt-auto space-y-6">
                        <h1 class="max-w-md text-3xl font-semibold leading-tight sm:text-4xl" data-hero-reveal>
                            {{ $heroTitle }}
                        </h1>
                        <p class="max-w-sm text-sm leading-relaxed text-white/90" data-hero-reveal>
                            {{ $heroSubtitle }}
                        </p>

                        {{-- Cuplikan nyata dari komponen x-stat-card dashboard, gaya "Liquid Glass" (Apple):
                             material translucent adaptif + lensing tipis di tepi atas, bukan kartu putih
                             solid - supaya foto di baliknya tetap "tembus" (ui-ux-pro-max style: liquid-glass). --}}
                        <div class="w-fit" data-hero-reveal>
                            <div class="relative w-56 overflow-hidden rounded-3xl border border-white/30 bg-white/15 p-4 text-white shadow-[0_8px_32px_rgba(0,0,0,0.35)] backdrop-blur-2xl backdrop-saturate-150" data-stat-float>
                                {{-- Lensing/specular: sapuan cahaya diagonal + garis tipis di tepi atas, khas material kaca --}}
                                <span class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/25 via-white/5 to-transparent" aria-hidden="true"></span>
                                <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-white/50" aria-hidden="true"></span>

                                <div class="relative flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-medium text-white/80">Penjualan Hari Ini</p>
                                        <p class="mt-1 text-xl font-semibold text-white drop-shadow-sm" data-count-up data-count-to="2450000" data-prefix="Rp&nbsp;" data-decimals="0">Rp&nbsp;0</p>
                                        <p class="mt-1.5 inline-flex items-center gap-1 rounded-full bg-white/20 px-2 py-0.5 text-[11px] font-medium text-white">
                                            <span aria-hidden="true">&#9650;</span> 12% dari kemarin
                                        </p>
                                    </div>
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-white/30 bg-white/20 text-white">
                                        <x-icon name="chart-bar" class="h-4 w-4" />
                                    </span>
                                </div>
                            </div>
                        </div>

                        <p class="pt-1 text-xs font-medium tracking-wide text-white/90" data-hero-reveal>
                            PENJUALAN &middot; PRODUKSI &middot; PERSEDIAAN &middot; PEMBELIAN
                        </p>
                    </div>

                    <p class="relative text-xs text-white/70" data-hero-reveal>
                        &copy; {{ now()->year }} Giggle Bali. Internal use only.
                    </p>
                </div>

                {{-- Panel kanan: form --}}
                <div class="relative flex w-full flex-1 items-center justify-center overflow-hidden px-4 py-10 sm:px-8 sm:py-14 lg:px-12">
                    <div class="relative w-full sm:max-w-sm" data-form-reveal>
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
