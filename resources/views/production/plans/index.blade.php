<x-app-layout title="Rencana Produksi" description="Rencana produksi per produk sebagai acuan estimasi kebutuhan bahan.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('production.plans.create') }}">
                <x-primary-button type="button">
                    <x-icon name="plus" class="h-4 w-4" />
                    Buat Rencana
                </x-primary-button>
            </a>
        </div>

        <x-data-table
            :headers="['Produk', 'Tanggal Rencana', 'Kuantitas', 'Catatan', '']"
            :empty="$plans->isEmpty()"
            empty-title="Belum ada rencana produksi"
            empty-description="Buat rencana produksi untuk membantu estimasi kebutuhan bahan."
        >
            <x-slot name="emptyAction">
                <a href="{{ route('production.plans.create') }}">
                    <x-primary-button type="button">Buat Rencana</x-primary-button>
                </a>
            </x-slot>

            @foreach ($plans as $plan)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $plan->product->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $plan->planned_date->format('d/m/Y') }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">{{ number_format($plan->planned_quantity, 2, ',', '.') }}</td>
                    <td class="px-4 py-3 text-subtle">{{ $plan->notes ?: '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-right">
                        <a
                            href="{{ route('production.plans.edit', $plan) }}"
                            class="focus-ring rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink"
                            aria-label="Edit rencana {{ $plan->product->name }}"
                            title="Edit"
                        >
                            <x-icon name="pencil" class="h-4 w-4" />
                        </a>
                    </td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $plans->links() }}
            </x-slot>
        </x-data-table>
    </div>
</x-app-layout>
