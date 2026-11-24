@php
    use App\Enums\Role;

    $role = auth()->user()->role ?? null;

    // Menu dikelompokkan per role sesuai DESIGN_GUIDELINE §4.2.
    $groups = match ($role) {
        Role::Owner => [
            ['label' => 'Utama', 'items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'owner.dashboard'],
            ]],
            ['label' => 'Manajemen', 'items' => [
                ['label' => 'Pengguna', 'icon' => 'users', 'route' => 'owner.users.index'],
            ]],
            ['label' => 'Laporan', 'items' => [
                ['label' => 'Laporan Penjualan', 'icon' => 'chart-bar', 'route' => 'owner.reports.sales'],
                ['label' => 'Laporan Persediaan', 'icon' => 'cube', 'route' => 'owner.reports.inventory'],
                ['label' => 'Laporan Produksi', 'icon' => 'beaker', 'route' => 'owner.reports.production'],
            ]],
        ],
        Role::AdminKasir => [
            ['label' => 'Utama', 'items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ]],
            ['label' => 'Operasional', 'items' => [
                ['label' => 'Menu', 'icon' => 'shopping-bag', 'route' => 'admin.menu.index'],
                ['label' => 'Transaksi', 'icon' => 'receipt', 'route' => 'admin.transactions.index'],
            ]],
        ],
        Role::StaffProduksi => [
            ['label' => 'Utama', 'items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ]],
            ['label' => 'Produksi', 'items' => [
                ['label' => 'Resep / BOM', 'icon' => 'beaker', 'route' => 'production.recipes.index'],
                ['label' => 'Rencana Produksi', 'icon' => 'clipboard-list', 'route' => 'production.plans.index'],
                ['label' => 'Hasil Produksi', 'icon' => 'cube', 'route' => 'production.records.index'],
                ['label' => 'Pemakaian Bahan', 'icon' => 'arrows-right-left', 'route' => 'production.ingredient-usages.index'],
                ['label' => 'Waste', 'icon' => 'trash', 'route' => 'production.waste.index'],
            ]],
        ],
        Role::StaffGudang => [
            ['label' => 'Utama', 'items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ]],
            ['label' => 'Gudang', 'items' => [
                ['label' => 'Bahan Baku', 'icon' => 'cube', 'route' => 'warehouse.ingredients.index'],
                ['label' => 'Pemasok', 'icon' => 'truck', 'route' => 'warehouse.suppliers.index'],
                ['label' => 'Pembelian', 'icon' => 'shopping-bag', 'route' => 'warehouse.purchase-orders.index'],
                ['label' => 'Stok Masuk/Keluar', 'icon' => 'arrows-right-left', 'route' => 'warehouse.stock-movements.index'],
                ['label' => 'Kartu Stok', 'icon' => 'identification', 'route' => 'warehouse.stock-cards.index'],
                ['label' => 'Stock Opname', 'icon' => 'clipboard-check', 'route' => 'warehouse.stock-opnames.index'],
            ]],
        ],
        default => [
            ['label' => 'Utama', 'items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ]],
        ],
    };

    $flatItems = collect($groups)->flatMap(fn ($group) => $group['items']);
@endphp

{{-- Backdrop drawer mobile/tablet --}}
<div
    x-show="sidebarOpen"
    x-transition.opacity
    @click="sidebarOpen = false"
    class="fixed inset-0 z-30 bg-ink/50 lg:hidden"
    x-cloak
    aria-hidden="true"
></div>

<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-40 flex transition-transform duration-200 ease-out lg:translate-x-0"
>
    {{-- Icon-rail: selalu tampil di desktop, berisi ikon menu + toggle collapse + profil mengambang --}}
    <div class="hidden w-20 shrink-0 flex-col items-center border-r border-line bg-surface py-4 lg:flex">
        <a href="{{ route('dashboard') }}" class="focus-ring flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-primary text-sm font-bold text-white shadow-glow-sm" aria-label="Giggle Bali - Dashboard">
            GB
        </a>

        <nav class="mt-8 flex flex-1 flex-col items-center gap-1" aria-label="Navigasi utama (ringkas)">
            @foreach ($flatItems as $item)
                @php $active = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*'); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @if($active) aria-current="page" @endif
                    title="{{ $item['label'] }}"
                    aria-label="{{ $item['label'] }}"
                    class="focus-ring flex h-11 w-11 items-center justify-center rounded-xl transition-all duration-150 ease-out {{ $active ? 'bg-gradient-primary text-white shadow-glow-sm' : 'text-subtle hover:scale-105 hover:bg-page hover:text-ink' }}"
                >
                    <x-icon :name="$item['icon']" class="h-5 w-5" />
                </a>
            @endforeach
        </nav>

        <button
            type="button"
            @click="toggleSidebarCollapsed()"
            class="focus-ring mb-3 flex h-9 w-9 items-center justify-center rounded-lg text-subtle transition-colors hover:bg-page hover:text-ink"
            :aria-label="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
        >
            <x-icon name="chevron-right" x-bind:class="{ 'rotate-180': !sidebarCollapsed }" class="h-4 w-4 transition-transform duration-200" />
        </button>

        {{-- Dropdown profil mengambang --}}
        <div x-data="{ profileOpen: false }" class="relative" @keydown.escape.window="profileOpen = false">
            <button
                type="button"
                @click="profileOpen = !profileOpen"
                class="focus-ring flex h-10 w-10 items-center justify-center rounded-full bg-gradient-primary text-sm font-semibold text-white shadow-glow-sm transition-transform duration-150 hover:scale-105"
                aria-haspopup="true"
                :aria-expanded="profileOpen.toString()"
                aria-label="Menu profil"
            >
                {{ Illuminate\Support\Str::of(auth()->user()->name ?? '?')->substr(0, 1)->upper() }}
            </button>

            <div
                x-show="profileOpen"
                x-cloak
                x-transition.origin.bottom.left
                @click.outside="profileOpen = false"
                class="absolute bottom-0 left-full z-30 ml-2 w-56 rounded-xl border border-line bg-surface py-1 shadow-card"
            >
                <div class="border-b border-line px-4 py-2.5">
                    <p class="truncate text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-subtle">{{ auth()->user()->email }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="focus-ring flex items-center gap-2 px-4 py-2 text-sm text-ink hover:bg-page">
                    <x-icon name="identification" class="h-4 w-4 text-subtle" />
                    Profil Saya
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
    </div>

    {{-- Panel berlabel: drawer penuh di mobile, collapsible di sisi rail pada desktop --}}
    <div
        class="flex w-72 shrink-0 flex-col overflow-hidden border-r border-line bg-surface transition-all duration-200 ease-out"
        :class="sidebarCollapsed ? 'lg:w-0 lg:border-0 lg:opacity-0' : 'lg:w-60 lg:opacity-100'"
    >
        <div class="flex h-16 shrink-0 items-center justify-between border-b border-line px-5 lg:hidden">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 focus-ring rounded-lg">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-primary text-sm font-bold text-white shadow-glow-sm">GB</span>
                <span class="text-sm font-semibold leading-tight text-ink">
                    Giggle Bali
                    <span class="block text-xs font-normal text-subtle">Coffee Management</span>
                </span>
            </a>
            <button
                type="button"
                @click="sidebarOpen = false"
                class="focus-ring rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink"
                aria-label="Tutup menu navigasi"
            >
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>

        <div class="hidden h-16 shrink-0 items-center px-5 lg:flex">
            <span class="text-sm font-semibold text-ink">Menu</span>
        </div>

        <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4" aria-label="Navigasi utama">
            @foreach ($groups as $group)
                <div>
                    <p class="px-3 text-xs font-semibold uppercase tracking-wide text-subtle/70">{{ $group['label'] }}</p>
                    <div class="mt-1.5 space-y-1">
                        @foreach ($group['items'] as $item)
                            @php $active = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*'); @endphp
                            <a
                                href="{{ route($item['route']) }}"
                                @if($active) aria-current="page" @endif
                                class="focus-ring group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors duration-150 {{ $active ? 'bg-gradient-primary text-white shadow-glow-sm' : 'text-subtle hover:bg-page hover:text-ink' }}"
                            >
                                <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0 {{ $active ? 'text-white' : 'text-subtle group-hover:text-ink' }}" />
                                <span class="truncate">{{ $item['label'] }}</span>
                                @if ($active)
                                    <span class="ml-auto h-1.5 w-1.5 shrink-0 rounded-full bg-white"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        {{-- Profil ringkas di mobile (rail tersembunyi di breakpoint ini) --}}
        <div class="space-y-1 border-t border-line p-3 lg:hidden">
            <div class="flex items-center gap-2.5 rounded-lg px-2 py-2">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-primary text-sm font-semibold text-white shadow-glow-sm">
                    {{ Illuminate\Support\Str::of(auth()->user()->name ?? '?')->substr(0, 1)->upper() }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-subtle">{{ $role?->label() ?? 'Pengguna' }}</p>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}" class="focus-ring flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-ink hover:bg-page">
                <x-icon name="identification" class="h-4 w-4 text-subtle" />
                Profil Saya
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="focus-ring flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-danger hover:bg-page">
                    <x-icon name="arrow-right-on-rectangle" class="h-4 w-4" />
                    Keluar
                </button>
            </form>
        </div>
    </div>
</aside>
