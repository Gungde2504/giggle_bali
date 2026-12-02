<x-app-layout title="Laporan Penjualan" description="Ringkasan penjualan, tren per hari, dan produk terlaris dalam periode terpilih.">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-date-range-filter :from="$from" :to="$to" />
            <x-export-buttons
                :pdf-url="route('owner.reports.sales.export.pdf', request()->only(['from', 'to']))"
                :excel-url="route('owner.reports.sales.export.excel', request()->only(['from', 'to']))"
            />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-stat-card label="Jumlah Transaksi" :count-to="$summary['transaction_count']" icon="receipt" accent="brand" />
            <x-stat-card label="Total Pendapatan" :count-to="$summary['total_revenue']" prefix="Rp " icon="chart-bar" accent="brand" />
        </div>

        <div>
            <h2 class="mb-3 text-sm font-semibold text-ink">Penjualan per Hari</h2>
            <x-data-table
                :headers="['Tanggal', 'Jumlah Transaksi', 'Total Pendapatan']"
                :empty="$byPeriod->isEmpty()"
                empty-title="Belum ada transaksi"
                empty-description="Tidak ada transaksi pada periode yang dipilih."
            >
                @foreach ($byPeriod as $row)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ \Illuminate\Support\Carbon::parse($row->date)->format('d/m/Y') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $row->transaction_count }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-ink">Rp {{ number_format($row->total_revenue, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>

        <div>
            <h2 class="mb-3 text-sm font-semibold text-ink">Produk Terlaris</h2>
            <x-data-table
                :headers="['Produk', 'Kuantitas Terjual', 'Total Pendapatan']"
                :empty="$topProducts->isEmpty()"
                empty-title="Belum ada data produk terlaris"
                empty-description="Tidak ada produk terjual pada periode yang dipilih."
            >
                @foreach ($topProducts as $item)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $item->product->name ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ number_format($item->total_quantity, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-ink">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </x-data-table>
        </div>
    </div>
</x-app-layout>
