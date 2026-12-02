<x-app-layout title="Laporan Persediaan" description="Peringatan stok rendah, bahan mendekati kedaluwarsa, dan pergerakan stok dalam periode terpilih.">
    <div class="space-y-6">
        <div class="flex justify-end">
            <x-export-buttons
                :pdf-url="route('owner.reports.inventory.export.pdf', request()->only(['from', 'to']))"
                :excel-url="route('owner.reports.inventory.export.excel', request()->only(['from', 'to']))"
            />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-stat-card label="Bahan Stok Rendah" :count-to="$lowStock->count()" suffix=" item" icon="exclamation-triangle" accent="warning" />
            <x-stat-card label="Bahan Akan Kedaluwarsa (7 hari)" :count-to="$expiring->count()" suffix=" item" icon="cube" accent="danger" />
        </div>

        <div>
            <h2 class="mb-3 text-sm font-semibold text-ink">Peringatan Stok Rendah</h2>
            <x-data-table
                :headers="['Nama', 'Kategori', 'Stok Saat Ini', 'Stok Minimum']"
                :empty="$lowStock->isEmpty()"
                empty-title="Tidak ada bahan dengan stok rendah"
            >
                @foreach ($lowStock as $ingredient)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $ingredient->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $ingredient->category->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-danger">{{ number_format($ingredient->current_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ number_format($ingredient->minimum_stock, 3, ',', '.') }} {{ $ingredient->unit->symbol ?? '' }}</td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>

        <div>
            <h2 class="mb-3 text-sm font-semibold text-ink">Bahan Akan Kedaluwarsa</h2>
            <x-data-table
                :headers="['Nama', 'Kategori', 'Tanggal Kedaluwarsa']"
                :empty="$expiring->isEmpty()"
                empty-title="Tidak ada bahan yang akan kedaluwarsa"
            >
                @foreach ($expiring as $ingredient)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $ingredient->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $ingredient->category->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-warning">{{ $ingredient->expiry_date->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>

        <x-date-range-filter :from="$from" :to="$to" />

        <div>
            <h2 class="mb-3 text-sm font-semibold text-ink">Pergerakan Stok</h2>
            <x-data-table
                :headers="['Tanggal', 'Bahan', 'Tipe', 'Kuantitas', 'Saldo Akhir']"
                :empty="$movements->isEmpty()"
                empty-title="Belum ada pergerakan stok"
                empty-description="Tidak ada pergerakan stok pada periode yang dipilih."
            >
                @foreach ($movements as $movement)
                    @php
                        $typeVariant = match ($movement->type->value) {
                            'in' => 'success',
                            'out' => 'warning',
                            'adjustment' => 'info',
                            'waste' => 'danger',
                        };
                    @endphp
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $movement->occurred_at->format('d/m/Y H:i') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $movement->ingredient->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3"><x-status-badge :status="$typeVariant" :label="$movement->type->label()" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-ink">{{ number_format($movement->quantity, 3, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ number_format($movement->balance_after, 3, ',', '.') }}</td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>
    </div>
</x-app-layout>
