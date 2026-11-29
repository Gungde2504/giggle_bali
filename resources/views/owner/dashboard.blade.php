@php
    $trendLabels = $salesTrend->pluck('label');
    $trendValues = $salesTrend->pluck('total_revenue');
    $trendRevenues = $trendValues->all();
    $trendTransactionCounts = $salesTrend->pluck('transaction_count')->all();
@endphp

<x-app-layout
    title="Dashboard"
    :description="'Selamat datang, ' . auth()->user()->name . ' (' . (auth()->user()->role?->label() ?? '-') . ')'"
>
    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card
                data-stat-reveal
                label="Total Penjualan Hari Ini"
                icon="chart-bar"
                accent="brand"
                :count-to="$todaySummary['total_revenue']"
                prefix="Rp "
                :trend="$revenueChangePercent !== null ? abs($revenueChangePercent) . '% dari kemarin' : null"
                :trend-direction="($revenueChangePercent ?? 0) < 0 ? 'down' : 'up'"
                :sparkline="$trendRevenues"
            />
            <x-stat-card
                data-stat-reveal
                label="Jumlah Transaksi Hari Ini"
                icon="receipt"
                accent="brand"
                :count-to="$todaySummary['transaction_count']"
                :trend="$transactionDelta !== 0 ? abs($transactionDelta) . ' transaksi dari kemarin' : null"
                :trend-direction="$transactionDelta < 0 ? 'down' : 'up'"
                :sparkline="$trendTransactionCounts"
            />
            <x-stat-card
                data-stat-reveal
                label="Bahan Stok Rendah"
                icon="exclamation-triangle"
                accent="warning"
                :count-to="$lowStockCount"
                suffix=" item"
                :trend="$lowStockCount > 0 ? 'Perlu pembelian' : 'Stok aman'"
                :trend-direction="$lowStockCount > 0 ? 'down' : 'up'"
            />
            <x-stat-card
                data-stat-reveal
                label="Waste Hari Ini"
                icon="trash"
                accent="danger"
                :count-to="$productionSummary['total_waste_quantity']"
                :decimals="2"
            />
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
            <div class="rounded-2xl border border-line bg-surface p-5 shadow-card lg:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-semibold text-ink">Tren Penjualan 7 Hari Terakhir</h2>
                    <div class="flex items-center gap-2 text-xs text-subtle">
                        Mencakup transaksi
                        <x-status-badge status="simulation" />
                    </div>
                </div>

                <div
                    class="mt-4 h-64"
                    x-data
                    x-init="initGiggleLineChart($refs.chart, { labels: @js($trendLabels), data: @js($trendValues), label: 'Pendapatan', valuePrefix: 'Rp ' })"
                >
                    <canvas x-ref="chart" role="img" aria-label="Grafik tren penjualan 7 hari terakhir"></canvas>
                </div>
            </div>

            <div class="rounded-2xl border border-line bg-surface p-5 shadow-card">
                <h2 class="text-sm font-semibold text-ink">Ringkasan Produksi Hari Ini</h2>
                <dl class="mt-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-subtle">Total Diproduksi</dt>
                        <dd class="text-sm font-semibold text-ink">{{ number_format($productionSummary['total_quantity_produced'], 2, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-subtle">Pemakaian Bahan</dt>
                        <dd class="text-sm font-semibold text-ink">{{ number_format($productionSummary['total_ingredient_usage_quantity'], 2, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-sm text-subtle">Waste</dt>
                        <dd class="text-sm font-semibold text-danger">{{ number_format($productionSummary['total_waste_quantity'], 2, ',', '.') }}</dd>
                    </div>
                </dl>
                <a href="{{ route('owner.reports.production') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-brand transition-colors hover:text-brand/80">
                    Lihat Laporan Produksi
                    <x-icon name="chevron-right" class="h-3 w-3" />
                </a>
            </div>
        </div>

        <div>
            <h2 class="mb-3 text-sm font-semibold text-ink">Produk Terlaris (30 Hari Terakhir)</h2>
            <x-data-table
                :headers="['Produk', 'Kuantitas Terjual', 'Total Pendapatan']"
                :empty="$topProducts->isEmpty()"
                empty-title="Belum ada penjualan"
                empty-description="Produk terlaris akan muncul di sini setelah ada transaksi."
            >
                @foreach ($topProducts as $item)
                    <tr data-row-reveal>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $item->product->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 tabular-nums text-subtle">{{ number_format($item->total_quantity, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 tabular-nums text-ink">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>

        <div>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-ink">Bahan Stok Rendah</h2>
                <a href="{{ route('owner.reports.inventory') }}" class="text-xs font-medium text-brand transition-colors hover:text-brand/80">Lihat semua</a>
            </div>
            <x-data-table
                :headers="['Nama', 'Kategori', 'Stok Saat Ini', 'Stok Minimum']"
                :empty="$lowStockIngredients->isEmpty()"
                empty-title="Tidak ada bahan dengan stok rendah"
            >
                @foreach ($lowStockIngredients->take(5) as $ingredient)
                    <tr data-row-reveal>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $ingredient->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $ingredient->category->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 tabular-nums text-danger">{{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 tabular-nums text-subtle">{{ number_format($ingredient->minimum_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>
    </div>
</x-app-layout>
