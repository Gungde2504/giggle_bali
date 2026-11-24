<x-app-layout title="Laporan Produksi" description="Ringkasan hasil produksi, pemakaian bahan, dan waste dalam periode terpilih.">
    <div class="space-y-6">
        <form method="GET" class="flex flex-wrap items-end gap-3 rounded-2xl border border-line bg-surface p-4 shadow-card">
            <div>
                <x-input-label for="from" value="Dari Tanggal" />
                <x-text-input id="from" type="date" name="from" :value="$from->format('Y-m-d')" class="mt-1" />
                <x-input-error :messages="$errors->get('from')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="to" value="Sampai Tanggal" />
                <x-text-input id="to" type="date" name="to" :value="$to->format('Y-m-d')" class="mt-1" />
                <x-input-error :messages="$errors->get('to')" class="mt-1" />
            </div>
            <x-primary-button type="submit">Terapkan</x-primary-button>
        </form>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-stat-card label="Total Diproduksi" :value="number_format($summary['total_quantity_produced'], 3, ',', '.')" icon="cube" accent="brand" />
            <x-stat-card label="Total Pemakaian Bahan" :value="number_format($summary['total_ingredient_usage_quantity'], 3, ',', '.')" icon="beaker" accent="accent" />
            <x-stat-card label="Total Waste" :value="number_format($summary['total_waste_quantity'], 3, ',', '.')" icon="trash" accent="danger" />
        </div>
    </div>
</x-app-layout>
