<x-app-layout
    title="Dashboard"
    :description="'Selamat datang, ' . auth()->user()->name . ' (' . (auth()->user()->role?->label() ?? '-') . ')'"
>
    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card
                data-stat-reveal
                label="Total Jenis Bahan Aktif"
                icon="cube"
                accent="brand"
                :count-to="$totalActiveIngredients"
                suffix=" item"
            />
            <x-stat-card
                data-stat-reveal
                label="Bahan Stok Rendah"
                icon="exclamation-triangle"
                accent="warning"
                :count-to="$lowStock->count()"
                suffix=" item"
                :trend="$lowStock->count() > 0 ? 'Perlu pembelian' : 'Stok aman'"
                :trend-direction="$lowStock->count() > 0 ? 'down' : 'up'"
            />
            <x-stat-card
                data-stat-reveal
                label="Mendekati Kedaluwarsa (7 hari)"
                icon="exclamation-triangle"
                accent="danger"
                :count-to="$expiring->count()"
                suffix=" item"
            />
            <x-stat-card
                data-stat-reveal
                label="Stok Masuk / Keluar Hari Ini"
                icon="arrows-right-left"
                accent="brand"
                :count-to="$stockInToday"
                :decimals="0"
                :trend="number_format($stockOutToday, 0, ',', '.') . ' keluar'"
            />
        </div>

        <div class="flex justify-end">
            <a href="{{ route('warehouse.stock-opnames.index') }}" class="focus-ring inline-flex items-center gap-1.5 rounded-lg bg-gradient-primary px-3 py-2 text-sm font-semibold text-white shadow-glow-sm transition-all duration-150 hover:scale-[1.02] hover:shadow-glow-md active:scale-95">
                <x-icon name="clipboard-check" class="h-4 w-4" />
                Stock Opname
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div>
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-ink">Bahan Stok Rendah</h2>
                    <a href="{{ route('warehouse.ingredients.index') }}" class="text-xs font-medium text-brand transition-colors hover:text-brand/80">Lihat semua bahan</a>
                </div>
                <x-data-table
                    :headers="['Nama', 'Stok Saat Ini', 'Stok Minimum']"
                    :empty="$lowStock->isEmpty()"
                    empty-title="Tidak ada bahan dengan stok rendah"
                >
                    @foreach ($lowStock->take(5) as $ingredient)
                        <tr data-row-reveal>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $ingredient->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 tabular-nums text-danger">{{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 tabular-nums text-subtle">{{ number_format($ingredient->minimum_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</td>
                        </tr>
                    @endforeach
                </x-data-table>
            </div>

            <div>
                <h2 class="mb-3 text-sm font-semibold text-ink">Bahan Mendekati Kedaluwarsa</h2>
                <x-data-table
                    :headers="['Nama', 'Tanggal Kedaluwarsa']"
                    :empty="$expiring->isEmpty()"
                    empty-title="Tidak ada bahan yang akan kedaluwarsa"
                >
                    @foreach ($expiring->take(5) as $ingredient)
                        <tr data-row-reveal>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $ingredient->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-warning">{{ $ingredient->expiry_date->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </x-data-table>
            </div>
        </div>

        <div>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-ink">Aktivitas Penerimaan Terbaru</h2>
                <a href="{{ route('warehouse.stock-movements.index') }}" class="text-xs font-medium text-brand transition-colors hover:text-brand/80">Lihat semua</a>
            </div>
            <x-data-table
                :headers="['Waktu', 'Bahan', 'Kuantitas Diterima']"
                :empty="$recentReceipts->isEmpty()"
                empty-title="Belum ada penerimaan barang"
                empty-description="Penerimaan barang akan tercatat otomatis saat pembelian diterima."
            >
                @foreach ($recentReceipts as $movement)
                    <tr data-row-reveal>
                        <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $movement->occurred_at->format('d/m/Y H:i') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $movement->ingredient->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 tabular-nums text-success">+{{ number_format($movement->quantity, 3, ',', '.') }}</td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>
    </div>
</x-app-layout>
