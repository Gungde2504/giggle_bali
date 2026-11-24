@props(['title' => null, 'description' => null])

<header class="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-4 border-b border-line bg-surface px-4 sm:px-6 lg:px-8">
    <button
        type="button"
        @click="sidebarOpen = true"
        class="focus-ring rounded-lg p-2 text-subtle hover:bg-page hover:text-ink lg:hidden"
        aria-label="Buka menu navigasi"
    >
        <x-icon name="bars-3" class="h-6 w-6" />
    </button>

    <div class="min-w-0 flex-1">
        <h1 class="truncate text-lg font-semibold text-ink sm:text-xl">{{ $title ?? config('app.name', 'Giggle Bali') }}</h1>
        @if ($description)
            <p class="hidden truncate text-sm text-subtle sm:block">{{ $description }}</p>
        @endif
    </div>

    <button
        type="button"
        class="focus-ring relative hidden rounded-lg p-2 text-subtle hover:bg-page hover:text-ink sm:flex"
        aria-label="Notifikasi"
    >
        <x-icon name="bell" class="h-5 w-5" />
    </button>

    <div x-data="{ open: false }" class="relative">
        <button
            type="button"
            @click="open = !open"
            class="focus-ring flex items-center gap-2 rounded-lg p-1.5 pr-2 hover:bg-page"
            aria-haspopup="true"
            :aria-expanded="open.toString()"
        >
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-primary text-sm font-semibold text-white shadow-glow-sm">
                {{ Illuminate\Support\Str::of(auth()->user()->name ?? '?')->substr(0, 1)->upper() }}
            </span>
            <span class="hidden text-sm font-medium text-ink sm:block">{{ auth()->user()->name }}</span>
            <x-icon name="chevron-down" class="hidden h-4 w-4 text-subtle sm:block" />
        </button>

        <div
            x-show="open"
            x-cloak
            x-transition
            @click.outside="open = false"
            class="absolute right-0 z-30 mt-2 w-56 rounded-xl border border-line bg-surface py-1 shadow-card"
        >
            <div class="border-b border-line px-4 py-2.5">
                <p class="truncate text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-subtle">{{ auth()->user()->email }}</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="focus-ring flex items-center gap-2 px-4 py-2 text-sm text-ink hover:bg-page">
                <x-icon name="identification" class="h-4 w-4 text-subtle" />
                Profil
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="focus-ring flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-danger hover:bg-page">
                    <x-icon name="arrow-right-on-rectangle" class="h-4 w-4" />
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>
