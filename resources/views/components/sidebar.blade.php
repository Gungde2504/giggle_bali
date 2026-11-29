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
            ['label' => 'Overview', 'items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ]],
            ['label' => 'Operasional', 'items' => [
                ['label' => 'Menu', 'icon' => 'shopping-bag', 'route' => 'admin.menu.index'],
                ['label' => 'Transaksi', 'icon' => 'receipt', 'route' => 'admin.transactions.index'],
            ]],
        ],
        Role::StaffProduksi => [
            ['label' => 'Overview', 'items' => [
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
            ['label' => 'Overview', 'items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ]],
            ['label' => 'Gudang', 'items' => [
                ['label' => 'Bahan Baku', 'icon' => 'cube', 'route' => 'warehouse.ingredients.index'],
                ['label' => 'Pemasok', 'icon' => 'truck', 'route' => 'warehouse.suppliers.index'],
            ]],
            ['label' => 'Pembelian & Stok', 'items' => [
                ['label' => 'Pembelian', 'icon' => 'shopping-bag', 'route' => 'warehouse.purchase-orders.index'],
                ['label' => 'Stok Masuk/Keluar', 'icon' => 'arrows-right-left', 'route' => 'warehouse.stock-movements.index'],
                ['label' => 'Kartu Stok', 'icon' => 'identification', 'route' => 'warehouse.stock-cards.index'],
                ['label' => 'Stock Opname', 'icon' => 'clipboard-check', 'route' => 'warehouse.stock-opnames.index'],
            ]],
        ],
        default => [
            ['label' => 'Overview', 'items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ]],
        ],
    };

    // Badge & info card live dari SidebarComposer (app/View/Composers/SidebarComposer.php).
    $badges = $sidebarBadges ?? [];
    $highlight = $sidebarHighlight ?? null;

    // Role Admin/Kasir pakai aksen hijau (gradient-admin) di seluruh chrome
    // sidebar, role lain tetap brand biru-ungu.
    $isAdminRole = $role === Role::AdminKasir;
    $accentGradient = $isAdminRole ? 'bg-gradient-admin' : 'bg-gradient-primary';
    $accentGlow = $isAdminRole ? 'shadow-glow-admin-sm' : 'shadow-glow-sm';
    $accentWash = $isAdminRole ? 'bg-admin/5 hover:bg-admin/10' : 'bg-brand/5 hover:bg-brand/10';
    $accentTextStrong = $isAdminRole ? 'text-admin-strong' : 'text-brand-strong';

    // Item nav aktif: dulu gradient solid memenuhi satu baris penuh ("ngeblok").
    // Sekarang cuma wash tipis + bar aksen kecil di kiri + teks/ikon berwarna -
    // pola "active indicator", bukan blok warna penuh.
    $activeDot = $isAdminRole ? 'bg-admin' : 'bg-brand';
    $activeBadge = $isAdminRole ? 'bg-admin/15 text-admin-strong' : 'bg-brand/15 text-brand-strong';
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
    {{-- Panel navigasi tunggal: drawer penuh di mobile, collapsible (ciut ke tersembunyi, toggle dari topbar) di desktop --}}
    <div
        x-data="{ sidebarQuery: '' }"
        class="font-brand flex w-72 shrink-0 flex-col overflow-hidden border-r border-line bg-surface transition-all duration-200 ease-out"
        :class="sidebarCollapsed ? 'lg:w-0 lg:border-0 lg:opacity-0' : 'lg:opacity-100'"
    >
        {{-- Header: logo + nama brand (h-16 disamakan dengan tinggi topbar supaya garis bawah sejajar) --}}
        <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-line px-5">
            <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5 focus-ring rounded-lg">
                <x-icon name="coffee-chart" class="h-8 w-8 shrink-0 text-brand" />
                <span class="min-w-0 text-sm font-semibold leading-tight text-ink">
                    <span class="block truncate">Giggle Bali</span>
                    <span class="block truncate text-xs font-normal text-subtle">Coffee Management</span>
                </span>
            </a>
            <button
                type="button"
                @click="sidebarOpen = false"
                class="focus-ring shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink lg:hidden"
                aria-label="Tutup menu navigasi"
            >
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>

        {{-- Quick search: menyaring item nav di bawah, murni client-side (tanpa query server) --}}
        <div class="shrink-0 px-3 pt-3">
            <label class="relative block">
                <span class="sr-only">Cari menu</span>
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-subtle" />
                <input
                    type="text"
                    x-model="sidebarQuery"
                    placeholder="Quick search"
                    class="focus-ring w-full rounded-lg border border-line bg-page py-1.5 pl-9 pr-3 text-sm text-ink placeholder:text-subtle"
                >
            </label>
        </div>

        {{-- Spacing diseimbangkan antara padat (supaya tidak perlu scroll) dan
             tidak terlalu rapat antar item - overflow-y-auto dipertahankan
             sebagai jaring pengaman untuk layar yang sangat pendek. --}}
        <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-3" aria-label="Navigasi utama">
            @foreach ($groups as $group)
                @php
                    $groupLabels = collect($group['items'])->map(fn ($item) => Illuminate\Support\Str::lower($item['label']))->implode('|');
                @endphp
                <div x-show="sidebarQuery === '' || '{{ $groupLabels }}'.split('|').some(l => l.includes(sidebarQuery.toLowerCase()))">
                    <p class="px-3 text-xs font-semibold uppercase tracking-wide text-subtle/70">{{ $group['label'] }}</p>
                    <div class="mt-2 space-y-1">
                        @foreach ($group['items'] as $item)
                            @php
                                $active = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*');
                                $badgeCount = $badges[$item['route']] ?? 0;
                            @endphp
                            <a
                                href="{{ route($item['route']) }}"
                                @if($active) aria-current="page" @endif
                                x-show="sidebarQuery === '' || '{{ Illuminate\Support\Str::lower($item['label']) }}'.includes(sidebarQuery.toLowerCase())"
                                class="focus-ring group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors duration-150 {{ $active ? "$accentWash $accentTextStrong font-semibold" : 'text-subtle hover:bg-page hover:text-ink' }}"
                            >
                                @if ($active)
                                    <span class="absolute inset-y-1.5 left-0 w-1 rounded-r-full {{ $accentGradient }}" aria-hidden="true"></span>
                                @endif
                                <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0 {{ $active ? $accentTextStrong : 'text-subtle group-hover:text-ink' }}" />
                                <span class="truncate">{{ $item['label'] }}</span>
                                @if ($badgeCount > 0)
                                    <span class="ml-auto shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold {{ $active ? $activeBadge : 'bg-page text-subtle' }}">
                                        {{ $badgeCount }}
                                    </span>
                                @elseif ($active)
                                    <span class="ml-auto h-1.5 w-1.5 shrink-0 rounded-full {{ $activeDot }}"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Info card: ringkasan status sistem yang relevan untuk role aktif --}}
            @if ($highlight)
                <a
                    href="{{ route($highlight['route']) }}"
                    class="focus-ring block rounded-xl border border-line p-3 transition-colors {{ $accentWash }}"
                >
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-subtle">{{ $highlight['label'] }}</p>
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg {{ $accentGradient }} text-xs font-bold text-white">
                            {{ $highlight['value'] }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs leading-snug text-subtle">{{ $highlight['description'] }}</p>
                    <span class="mt-1.5 inline-flex items-center gap-1 text-xs font-semibold {{ $accentTextStrong }}">
                        {{ $highlight['cta'] }}
                        <x-icon name="chevron-right" class="h-3 w-3" />
                    </span>
                </a>
            @endif
        </nav>

        {{-- Profil pengguna: selalu di paling bawah sidebar (mobile & desktop) --}}
        <div class="shrink-0 border-t border-line p-2.5">
            <div class="flex items-center gap-2.5 rounded-lg px-2 py-1.5">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $accentGradient }} text-sm font-semibold text-white {{ $accentGlow }}">
                    {{ Illuminate\Support\Str::of(auth()->user()->name ?? '?')->substr(0, 1)->upper() }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-ink">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-subtle">{{ $role?->label() ?? 'Pengguna' }}</p>
                </div>
            </div>
        </div>
    </div>
</aside>
