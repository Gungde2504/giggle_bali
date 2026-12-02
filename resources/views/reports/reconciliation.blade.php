<x-app-layout title="Rekonsiliasi Bahan" description="Perbandingan estimasi kebutuhan bahan (dari resep) dengan pemakaian aktual dalam periode terpilih.">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-date-range-filter :from="$from" :to="$to" />
            <x-export-buttons
                :pdf-url="route('owner.reports.reconciliation.export.pdf', request()->only(['from', 'to']))"
                :excel-url="route('owner.reports.reconciliation.export.excel', request()->only(['from', 'to']))"
            />
        </div>

        <div class="rounded-lg bg-brand/10 px-4 py-3 text-sm text-brand">
            Estimasi dihitung dari resep aktif &times; kuantitas transaksi simulasi — bukan pemakaian aktual.
            Selisih besar antara estimasi dan aktual bisa jadi indikasi waste, pemborosan, atau resep yang perlu
            ditinjau ulang.
        </div>

        <x-data-table
            :headers="['Bahan', 'Estimasi', 'Aktual', 'Selisih', '% Selisih']"
            :empty="$rows->isEmpty()"
            empty-title="Belum ada data rekonsiliasi"
            empty-description="Rekonsiliasi membutuhkan transaksi simulasi (untuk estimasi) dan/atau pencatatan pemakaian bahan (untuk aktual) pada periode yang dipilih."
        >
            @foreach ($rows as $row)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $row['ingredient']->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ number_format($row['estimated_quantity'], 3, ',', '.') }} {{ $row['ingredient']->unit->symbol ?? '' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ number_format($row['actual_quantity'], 3, ',', '.') }} {{ $row['ingredient']->unit->symbol ?? '' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 {{ $row['difference'] < 0 ? 'text-danger' : ($row['difference'] > 0 ? 'text-success' : 'text-subtle') }}">
                        {{ $row['difference'] > 0 ? '+' : '' }}{{ number_format($row['difference'], 3, ',', '.') }} {{ $row['ingredient']->unit->symbol ?? '' }}
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">
                        {{ $row['difference_percent'] !== null ? number_format($row['difference_percent'], 1, ',', '.').'%' : '-' }}
                    </td>
                </tr>
            @endforeach
        </x-data-table>
    </div>
</x-app-layout>
