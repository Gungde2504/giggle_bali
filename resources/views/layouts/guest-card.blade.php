<!DOCTYPE html>
<html lang="id" data-type="software">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="page-type" content="software">
        <meta name="site-kind" content="software">
        <meta name="theme-color" content="#3B82F6">
        <meta name="description" content="Atur ulang kata sandi akun Giggle Bali - sistem manajemen internal penjualan, produksi, persediaan, dan pembelian.">
        <meta property="og:title" content="{{ config('app.name', 'Giggle Bali') }} - Lupa Kata Sandi">
        <meta property="og:description" content="Atur ulang kata sandi akun Giggle Bali lewat email terdaftar.">
        <meta property="og:type" content="website">
        <meta name="twitter:card" content="summary">

        <title>{{ config('app.name', 'Giggle Bali') }}</title>

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/pages/forgot-password.js'])
    </head>
    <body class="bg-page font-brand text-ink antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden px-4 py-10 sm:py-16">
          <div class="relative flex w-full flex-col items-center">
            {{-- Tekstur biji kopi yang sama dengan halaman login: menyatukan tema alur auth, mengisi ruang kosong di sekeliling kartu --}}
            <svg class="pointer-events-none fixed inset-0 h-full w-full text-ink opacity-[0.05]" aria-hidden="true" preserveAspectRatio="xMidYMid slice">
                <defs>
                    <pattern id="coffee-bean-pattern-bg" width="150" height="150" patternUnits="userSpaceOnUse" patternTransform="rotate(8)">
                        <g fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round">
                            <g transform="translate(14 18)">
                                <path d="M20 2C10.6 2 3 10.8 3 21.5S10.6 41 20 41s17-8.8 17-19.5S29.4 2 20 2z" />
                                <path d="M20 5c-4.3 6-4.3 9.3 0 15.5S24.3 31 20 38" />
                            </g>
                            <g transform="translate(92 70) rotate(35) scale(0.8)">
                                <path d="M20 2C10.6 2 3 10.8 3 21.5S10.6 41 20 41s17-8.8 17-19.5S29.4 2 20 2z" />
                                <path d="M20 5c-4.3 6-4.3 9.3 0 15.5S24.3 31 20 38" />
                            </g>
                            <g transform="translate(40 96) rotate(-20) scale(0.6)">
                                <path d="M20 2C10.6 2 3 10.8 3 21.5S10.6 41 20 41s17-8.8 17-19.5S29.4 2 20 2z" />
                                <path d="M20 5c-4.3 6-4.3 9.3 0 15.5S24.3 31 20 38" />
                            </g>
                        </g>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#coffee-bean-pattern-bg)" />
            </svg>

            {{-- Satu glow lembut untuk kedalaman di dekat logo --}}
            <div class="pointer-events-none fixed -top-28 -left-20 h-72 w-72 rounded-full bg-brand/10 blur-3xl" aria-hidden="true"></div>

            {{-- Ilustrasi cangkir kopi besar yang memanfaatkan ruang kosong pojok kanan-bawah (bukan background polos) --}}
            <x-icon name="coffee-cup" class="pointer-events-none fixed -bottom-20 -right-20 h-80 w-80 text-brand/[0.07] sm:-bottom-24 sm:-right-24 sm:h-[26rem] sm:w-[26rem]" />

            <div class="relative w-full sm:max-w-md" data-card-reveal>
                <div class="overflow-hidden rounded-2xl border border-line bg-surface shadow-2xl shadow-ink/10">
                    <div class="px-6 py-8 sm:px-10 sm:py-10">
                        <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-primary text-white shadow-glow-sm" data-hero-reveal data-icon-float>
                            <x-icon :name="$icon" class="h-7 w-7" />
                        </div>

                        <h1 class="text-2xl font-semibold leading-tight text-ink sm:text-[1.75rem]" data-hero-reveal>
                            {{ $title }}
                        </h1>
                        <p class="mt-2 max-w-sm text-sm leading-relaxed text-slate-700" data-hero-reveal>
                            {{ $description }}
                        </p>

                        <div class="mt-6" data-hero-reveal>
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
          </div>
        </div>
    </body>
</html>
