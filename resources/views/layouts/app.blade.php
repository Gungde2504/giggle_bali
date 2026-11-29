<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Giggle Bali') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/pages/dashboard.js'])
    </head>
    <body class="bg-page font-sans text-ink antialiased">
        <div
            x-data="{
                sidebarOpen: false,
                sidebarCollapsed: localStorage.getItem('gb_sidebar_collapsed') === '1',
                toggleSidebarCollapsed() {
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                    localStorage.setItem('gb_sidebar_collapsed', this.sidebarCollapsed ? '1' : '0');
                },
            }"
            class="min-h-screen"
        >
            <x-sidebar />

            <div
                class="flex min-h-screen flex-col transition-[padding-left] duration-200 ease-out"
                :class="sidebarCollapsed ? 'lg:pl-0' : 'lg:pl-72'"
            >
                <x-topbar
                    :title="$title ?? (isset($header) ? trim(strip_tags($header)) : null)"
                    :description="$description ?? null"
                />

                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
