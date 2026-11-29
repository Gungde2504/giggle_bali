<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Giggle Bali') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-page px-4 py-10">
            <div class="pointer-events-none absolute -top-32 -left-24 h-72 w-72 rounded-full bg-brand/20 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -right-24 h-72 w-72 rounded-full bg-accent/20 blur-3xl" aria-hidden="true"></div>

            <div class="relative mb-6 flex items-center gap-2.5">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand text-base font-bold text-white shadow-glow-sm">GB</span>
                <span class="text-base font-semibold leading-tight text-ink">
                    Giggle Bali
                    <span class="block text-xs font-normal text-subtle">Coffee Management System</span>
                </span>
            </div>

            <div class="relative w-full sm:max-w-md">
                <div class="overflow-hidden rounded-2xl border border-line bg-surface px-6 py-8 shadow-card sm:px-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
