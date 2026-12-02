<x-app-layout title="Laporan Produksi" description="Ringkasan hasil produksi, pemakaian bahan, dan waste dalam periode terpilih.">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-date-range-filter :from="$from" :to="$to" />
            <x-export-buttons
                :pdf-url="route('owner.reports.production.export.pdf', request()->only(['from', 'to']))"
                :excel-url="route('owner.reports.production.export.excel', request()->only(['from', 'to']))"
            />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-stat-card label="Total Diproduksi" :count-to="$summary['total_quantity_produced']" :decimals="3" icon="cube" accent="brand" />
            <x-stat-card label="Total Pemakaian Bahan" :count-to="$summary['total_ingredient_usage_quantity']" :decimals="3" icon="beaker" accent="brand" />
            <x-stat-card label="Total Waste" :count-to="$summary['total_waste_quantity']" :decimals="3" icon="trash" accent="danger" />
        </div>
    </div>
</x-app-layout>
