{{--
    Halaman generic /dashboard bawaan Breeze. Dipertahankan sebagai landing page
    pasca-login untuk semua role (dashboard khusus per role dikerjakan di Tahap 5
    langkah 3). Isinya: ringkasan KPI (stat-card) dan tabel transaksi terbaru
    (data-table + status-badge) - bukan lagi showcase terpisah untuk tiap varian
    komponen, karena itu cuma relevan untuk developer, bukan untuk Admin/Kasir
    yang login sehari-hari.
--}}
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
                :count-to="1250000"
                prefix="Rp "
                trend="12% dari kemarin"
                :sparkline="[820, 910, 870, 960, 1040, 1180, 1250]"
            />
            <x-stat-card
                data-stat-reveal
                label="Jumlah Transaksi"
                icon="receipt"
                accent="brand"
                :count-to="38"
                trend="5 transaksi baru"
                :sparkline="[21, 24, 23, 27, 30, 34, 38]"
            />
            <x-stat-card
                data-stat-reveal
                label="Bahan Stok Rendah"
                icon="cube"
                accent="warning"
                :count-to="3"
                suffix=" item"
                trend="Perlu pembelian"
                trend-direction="down"
                :sparkline="[1, 1, 2, 2, 2, 3, 3]"
            />
            <x-stat-card
                data-stat-reveal
                label="Total Waste"
                icon="trash"
                accent="danger"
                :count-to="1.2"
                :decimals="1"
                suffix=" kg"
                trend="2% dari produksi"
                trend-direction="down"
                :sparkline="[1.6, 1.5, 1.5, 1.4, 1.3, 1.25, 1.2]"
            />
        </div>

        <div>
            <h2 class="mb-3 text-sm font-semibold text-ink">Transaksi Terbaru (contoh)</h2>
            <x-data-table :headers="['No. Transaksi', 'Waktu', 'Item', 'Total', 'Sumber', 'Status']">
                <x-slot name="toolbar">
                    <div class="relative w-full sm:max-w-xs">
                        <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-subtle" />
                        <input
                            type="search"
                            placeholder="Cari transaksi..."
                            disabled
                            class="focus-ring w-full rounded-lg border border-line bg-page py-2 pl-9 pr-3 text-sm text-ink placeholder:text-subtle"
                        >
                    </div>
                    <span class="text-xs text-subtle">Contoh tampilan — data akan tersambung di Tahap 5 langkah 3</span>
                </x-slot>

                <tr data-row-reveal>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">TRX-0001</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">23 Nov 2026, 09:12</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">3 item</td>
                    <td class="whitespace-nowrap px-4 py-3 tabular-nums text-ink">Rp 85.000</td>
                    <td class="whitespace-nowrap px-4 py-3"><x-status-badge status="simulation" /></td>
                    <td class="whitespace-nowrap px-4 py-3"><x-status-badge status="success" label="Selesai" /></td>
                </tr>
                <tr data-row-reveal>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">TRX-0002</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">23 Nov 2026, 09:40</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">1 item</td>
                    <td class="whitespace-nowrap px-4 py-3 tabular-nums text-ink">Rp 28.000</td>
                    <td class="whitespace-nowrap px-4 py-3"><x-status-badge status="simulation" /></td>
                    <td class="whitespace-nowrap px-4 py-3"><x-status-badge status="warning" label="Diproses" /></td>
                </tr>
            </x-data-table>
        </div>
    </div>
</x-app-layout>
