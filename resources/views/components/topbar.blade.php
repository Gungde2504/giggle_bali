@props(['title' => null, 'description' => null])

@php
    // Role Admin/Kasir pakai aksen hijau (gradient-admin), role lain tetap brand
    // biru-ungu - konsisten dengan sidebar/stat-card/primary-button.
    $role = auth()->user()?->role;
    $isAdminRole = $role === \App\Enums\Role::AdminKasir;
    $accentGradient = $isAdminRole ? 'bg-gradient-admin' : 'bg-gradient-primary';
    $accentGlow = $isAdminRole ? 'shadow-glow-admin-sm' : 'shadow-glow-sm';
    $accentSoftHover = $isAdminRole ? 'group-hover:bg-admin/10 group-hover:text-admin' : 'group-hover:bg-brand/10 group-hover:text-brand';
@endphp

<header class="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-4 border-b border-line bg-surface px-4 sm:px-6 lg:px-8">
    <button
        type="button"
        @click="sidebarOpen = true"
        class="focus-ring rounded-lg p-2 text-subtle hover:bg-page hover:text-ink lg:hidden"
        aria-label="Buka menu navigasi"
    >
        <x-icon name="bars-3" class="h-6 w-6" />
    </button>

    <button
        type="button"
        @click="toggleSidebarCollapsed()"
        class="focus-ring hidden rounded-lg p-2 text-subtle hover:bg-page hover:text-ink lg:flex"
        :aria-label="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
    >
        <x-icon name="bars-3" class="h-5 w-5" />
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
            class="focus-ring group flex items-center gap-2 rounded-xl p-1.5 pr-2.5 transition-colors duration-150 hover:bg-page"
            aria-haspopup="true"
            :aria-expanded="open.toString()"
        >
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $accentGradient }} text-sm font-semibold text-white {{ $accentGlow }} ring-2 ring-surface transition-transform duration-150 group-hover:scale-105">
                {{ Illuminate\Support\Str::of(auth()->user()->name ?? '?')->substr(0, 1)->upper() }}
            </span>
            <span class="hidden text-left sm:block">
                <span class="block text-sm font-medium leading-tight text-ink">{{ auth()->user()->name }}</span>
                <span class="block text-xs leading-tight text-subtle">{{ $role?->label() ?? 'Pengguna' }}</span>
            </span>
            <x-icon name="chevron-down" class="hidden h-4 w-4 shrink-0 text-subtle transition-transform duration-200 sm:block" x-bind:class="{ 'rotate-180': open }" />
        </button>

        <div
            x-show="open"
            x-cloak
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.outside="open = false"
            class="absolute right-0 z-30 mt-2 w-64 origin-top-right overflow-hidden rounded-2xl border border-line bg-surface p-1.5 shadow-dropdown"
        >
            <div class="flex items-center gap-3 rounded-xl px-3 py-2.5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $accentGradient }} text-sm font-semibold text-white {{ $accentGlow }}">
                    {{ Illuminate\Support\Str::of(auth()->user()->name ?? '?')->substr(0, 1)->upper() }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-subtle">{{ auth()->user()->email }}</p>
                </div>
            </div>

            <div class="my-1 border-t border-line"></div>

            <a href="{{ route('profile.edit') }}" class="focus-ring group flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm text-ink transition-colors duration-150 hover:bg-page">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-page text-subtle transition-colors duration-150 {{ $accentSoftHover }}">
                    <x-icon name="identification" class="h-4 w-4" />
                </span>
                Profil Saya
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="focus-ring group flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm font-medium text-danger transition-colors duration-150 hover:bg-danger/10">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gradient-danger text-white shadow-[0_3px_10px_-2px_rgba(220,38,38,0.5)] transition-transform duration-150 group-hover:scale-105">
                        <x-icon name="arrow-right-on-rectangle" class="h-4 w-4" />
                    </span>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>
