{{--
    Halaman generic /dashboard bawaan Breeze. Dipertahankan sebagai landing page
    pasca-login untuk semua role (dashboard khusus per role dikerjakan di Tahap 5
    langkah 3). Di sini dipakai sebagai showcase komponen dasar: stat-card,
    status-badge, data-table, dan empty-state (varian empty/loading/error).
--}}
<x-app-layout
    title="Dashboard"
    :description="'Selamat datang, ' . auth()->user()->name . ' (' . (auth()->user()->role?->label() ?? '-') . ')'"
>
    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Total Penjualan Hari Ini" value="Rp 1.250.000" icon="chart-bar" accent="brand" trend="12% dari kemarin" />
            <x-stat-card label="Jumlah Transaksi" value="38" icon="receipt" accent="accent" trend="5 transaksi baru" />
            <x-stat-card label="Bahan Stok Rendah" value="3 item" icon="cube" accent="warning" trend="Perlu pembelian" trend-direction="down" />
            <x-stat-card label="Total Waste" value="1.2 kg" icon="trash" accent="danger" trend="2% dari produksi" trend-direction="down" />
        </div>

        <div class="rounded-2xl border border-line bg-surface p-5 shadow-card">
            <h2 class="text-sm font-semibold text-ink">Status Badge</h2>
            <p class="mt-1 text-sm text-subtle">Contoh badge status yang dipakai konsisten di seluruh halaman.</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <x-status-badge status="success" />
                <x-status-badge status="warning" />
                <x-status-badge status="danger" />
                <x-status-badge status="info" />
                <x-status-badge status="simulation" />
                <x-status-badge status="neutral" />
            </div>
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

                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">TRX-0001</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">23 Nov 2026, 09:12</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">3 item</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">Rp 85.000</td>
                    <td class="whitespace-nowrap px-4 py-3"><x-status-badge status="simulation" /></td>
                    <td class="whitespace-nowrap px-4 py-3"><x-status-badge status="success" label="Selesai" /></td>
                </tr>
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">TRX-0002</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">23 Nov 2026, 09:40</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">1 item</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">Rp 28.000</td>
                    <td class="whitespace-nowrap px-4 py-3"><x-status-badge status="simulation" /></td>
                    <td class="whitespace-nowrap px-4 py-3"><x-status-badge status="warning" label="Diproses" /></td>
                </tr>
            </x-data-table>
        </div>

        <div>
            <h2 class="mb-3 text-sm font-semibold text-ink">Contoh State: Empty / Loading / Error</h2>
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <div class="rounded-2xl border border-line bg-surface shadow-card">
                    <x-empty-state variant="empty" description="Data akan muncul di sini setelah ditambahkan.">
                        <button type="button" class="focus-ring rounded-lg bg-brand px-3 py-2 text-sm font-medium text-white shadow-glow-sm transition-shadow hover:shadow-glow-md">
                            Tambah Data
                        </button>
                    </x-empty-state>
                </div>
                <div class="rounded-2xl border border-line bg-surface shadow-card">
                    <x-empty-state variant="loading" description="Mohon tunggu sebentar." />
                </div>
                <div class="rounded-2xl border border-line bg-surface shadow-card">
                    <x-empty-state variant="error" description="Gagal memuat data. Silakan coba lagi.">
                        <button type="button" class="focus-ring rounded-lg border border-line px-3 py-2 text-sm font-medium text-ink hover:bg-page">
                            Coba Lagi
                        </button>
                    </x-empty-state>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
