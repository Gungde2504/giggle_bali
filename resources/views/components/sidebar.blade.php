@php
    use App\Enums\Role;

    $role = auth()->user()->role ?? null;

    $menu = match ($role) {
        Role::Owner => [
            ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ['label' => 'Pengguna', 'icon' => 'users', 'route' => 'owner.users.index'],
            ['label' => 'Laporan Penjualan', 'icon' => 'chart-bar', 'route' => 'owner.reports.sales'],
            ['label' => 'Laporan Persediaan', 'icon' => 'cube', 'route' => 'owner.reports.inventory'],
            ['label' => 'Laporan Produksi', 'icon' => 'beaker', 'route' => 'owner.reports.production'],
        ],
        Role::AdminKasir => [
            ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ['label' => 'Menu', 'icon' => 'shopping-bag', 'route' => 'admin.menu.index'],
            ['label' => 'Transaksi', 'icon' => 'receipt', 'route' => 'admin.transactions.index'],
        ],
        Role::StaffProduksi => [
            ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ['label' => 'Resep / BOM', 'icon' => 'beaker', 'route' => 'production.recipes.index'],
            ['label' => 'Rencana Produksi', 'icon' => 'clipboard-list', 'route' => 'production.plans.index'],
            ['label' => 'Hasil Produksi', 'icon' => 'cube', 'route' => 'production.records.index'],
            ['label' => 'Pemakaian Bahan', 'icon' => 'arrows-right-left', 'route' => 'production.ingredient-usages.index'],
            ['label' => 'Waste', 'icon' => 'trash', 'route' => 'production.waste.index'],
        ],
        Role::StaffGudang => [
            ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
            ['label' => 'Bahan Baku', 'icon' => 'cube', 'route' => 'warehouse.ingredients.index'],
            ['label' => 'Pemasok', 'icon' => 'truck', 'route' => 'warehouse.suppliers.index'],
            ['label' => 'Pembelian', 'icon' => 'shopping-bag', 'route' => 'warehouse.purchase-orders.index'],
            ['label' => 'Stok Masuk/Keluar', 'icon' => 'arrows-right-left', 'route' => 'warehouse.stock-movements.index'],
            ['label' => 'Kartu Stok', 'icon' => 'identification', 'route' => 'warehouse.stock-cards.index'],
            ['label' => 'Stock Opname', 'icon' => 'clipboard-check', 'route' => 'warehouse.stock-opnames.index'],
        ],
        default => [
            ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
        ],
    };
@endphp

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
    class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-line bg-surface transition-transform duration-200 ease-in-out lg:translate-x-0"
>
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-line px-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 focus-ring rounded-lg">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand text-sm font-bold text-white shadow-glow-sm">GB</span>
            <span class="text-sm font-semibold leading-tight text-ink">
                Giggle Bali
                <span class="block text-xs font-normal text-subtle">Coffee Management</span>
            </span>
        </a>
        <button
            type="button"
            @click="sidebarOpen = false"
            class="focus-ring rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink lg:hidden"
            aria-label="Tutup menu navigasi"
        >
            <x-icon name="x-mark" class="h-5 w-5" />
        </button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi utama">
        @foreach ($menu as $item)
            @php $active = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*'); @endphp
            <a
                href="{{ route($item['route']) }}"
                @if($active) aria-current="page" @endif
                class="focus-ring group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors {{ $active ? 'bg-brand/10 text-brand' : 'text-subtle hover:bg-page hover:text-ink' }}"
            >
                <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0 {{ $active ? 'text-brand' : 'text-subtle group-hover:text-ink' }}" />
                <span class="truncate">{{ $item['label'] }}</span>
                @if ($active)
                    <span class="ml-auto h-1.5 w-1.5 shrink-0 rounded-full bg-brand shadow-glow-sm"></span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-line p-4">
        <span class="inline-flex items-center rounded-lg bg-page px-2.5 py-1.5 text-xs font-medium text-subtle">
            {{ $role?->label() ?? 'Pengguna' }}
        </span>
    </div>
</aside>
