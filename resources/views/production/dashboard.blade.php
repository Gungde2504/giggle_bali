<x-app-layout
    title="Dashboard"
    :description="'Selamat datang, ' . auth()->user()->name . ' (' . (auth()->user()->role?->label() ?? '-') . ')'"
>
    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-stat-card
                data-stat-reveal
                label="Total Diproduksi Hari Ini"
                icon="cube"
                accent="brand"
                :count-to="$productionSummary['total_quantity_produced']"
                :decimals="2"
            />
            <x-stat-card
                data-stat-reveal
                label="Pemakaian Bahan Hari Ini"
                icon="beaker"
                accent="brand"
                :count-to="$productionSummary['total_ingredient_usage_quantity']"
                :decimals="2"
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

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('production.records.create') }}" class="focus-ring inline-flex items-center gap-1.5 rounded-lg bg-gradient-primary px-3 py-2 text-sm font-semibold text-white shadow-glow-sm transition-all duration-150 hover:scale-[1.02] hover:shadow-glow-md active:scale-95">
                <x-icon name="plus" class="h-4 w-4" />
                Catat Hasil Produksi
            </a>
            <a href="{{ route('production.ingredient-usages.create') }}" class="focus-ring inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-3 py-2 text-sm font-medium text-ink shadow-card transition-all duration-150 hover:border-brand/30 hover:bg-page">
                <x-icon name="arrows-right-left" class="h-4 w-4" />
                Catat Pemakaian Bahan
            </a>
            <a href="{{ route('production.waste.create') }}" class="focus-ring inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-3 py-2 text-sm font-medium text-ink shadow-card transition-all duration-150 hover:border-brand/30 hover:bg-page">
                <x-icon name="trash" class="h-4 w-4" />
                Catat Waste
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div>
                <div class="mb-3 flex items-center gap-2">
                    <h2 class="text-sm font-semibold text-ink">Estimasi Kebutuhan Bahan (7 Hari Terakhir)</h2>
                    <x-status-badge status="info" label="Estimasi, bukan pemakaian aktual" />
                </div>
                <x-data-table
                    :headers="['Bahan', 'Estimasi Kebutuhan']"
                    :empty="$ingredientRequirements->isEmpty()"
                    empty-title="Belum ada estimasi"
                    empty-description="Estimasi dihitung dari transaksi simulasi 7 hari terakhir dan resep aktif."
                >
                    @foreach ($ingredientRequirements as $row)
                        <tr data-row-reveal>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $row['ingredient']->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 tabular-nums text-subtle">
                                {{ number_format($row['required_quantity'], 2, ',', '.') }} {{ $row['ingredient']->unit->symbol ?? '' }}
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>
            </div>

            <div>
                <h2 class="mb-3 text-sm font-semibold text-ink">Produk Permintaan Tertinggi (7 Hari Terakhir)</h2>
                <x-data-table
                    :headers="['Produk', 'Kuantitas Terjual']"
                    :empty="$topProducts->isEmpty()"
                    empty-title="Belum ada data permintaan"
                    empty-description="Produk terlaris akan muncul di sini setelah ada transaksi simulasi."
                >
                    @foreach ($topProducts as $item)
                        <tr data-row-reveal>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $item->product->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 tabular-nums text-subtle">{{ number_format($item->total_quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </x-data-table>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            <div>
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-ink">Status Produksi Terbaru</h2>
                    <a href="{{ route('production.records.index') }}" class="text-xs font-medium text-brand transition-colors hover:text-brand/80">Lihat semua</a>
                </div>
                <x-data-table
                    :headers="['Produk', 'Qty', 'Waktu']"
                    :empty="$recentRecords->isEmpty()"
                    empty-title="Belum ada produksi tercatat"
                >
                    @foreach ($recentRecords as $record)
                        <tr data-row-reveal>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $record->product->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 tabular-nums text-subtle">{{ number_format($record->quantity_produced, 2, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $record->produced_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </x-data-table>
            </div>

            <div>
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-ink">Waste Terbaru</h2>
                    <a href="{{ route('production.waste.index') }}" class="text-xs font-medium text-brand transition-colors hover:text-brand/80">Lihat semua</a>
                </div>
                <x-data-table
                    :headers="['Bahan/Produk', 'Qty', 'Alasan']"
                    :empty="$recentWaste->isEmpty()"
                    empty-title="Belum ada waste tercatat"
                >
                    @foreach ($recentWaste as $waste)
                        <tr data-row-reveal>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $waste->ingredient->name ?? $waste->product->name ?? '-' }}</td>
                            <td class="whitespace-nowrap px-4 py-3 tabular-nums text-danger">{{ number_format($waste->quantity, 2, ',', '.') }}</td>
                            <td class="px-4 py-3 text-subtle">{{ $waste->reason ?: '-' }}</td>
                        </tr>
                    @endforeach
                </x-data-table>
            </div>
        </div>
    </div>
</x-app-layout>
