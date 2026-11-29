<x-app-layout title="Rencana Produksi" description="Rencana produksi per produk sebagai acuan estimasi kebutuhan bahan.">
    <div class="space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex justify-end">
            <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-plan')">
                <x-icon name="plus" class="h-4 w-4" />
                Buat Rencana
            </x-primary-button>
        </div>

        <x-data-table
            :headers="['Produk', 'Tanggal Rencana', 'Kuantitas', 'Catatan', ['label' => 'Aksi', 'align' => 'center']]"
            :empty="$plans->isEmpty()"
            empty-title="Belum ada rencana produksi"
            empty-description="Buat rencana produksi untuk membantu estimasi kebutuhan bahan."
        >
            <x-slot name="emptyAction">
                <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'create-plan')">Buat Rencana</x-primary-button>
            </x-slot>

            @foreach ($plans as $plan)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $plan->product->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $plan->planned_date->format('d/m/Y') }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">{{ number_format($plan->planned_quantity, 2, ',', '.') }}</td>
                    <td class="px-4 py-3 text-subtle">{{ $plan->notes ?: '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-center">
                            <button
                                type="button"
                                x-data=""
                                x-on:click="$dispatch('open-modal', 'edit-plan-{{ $plan->id }}')"
                                class="focus-ring flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)] transition-all duration-150 hover:scale-105 active:scale-95"
                                aria-label="Edit rencana {{ $plan->product->name }}"
                                title="Edit"
                            >
                                <x-icon name="pencil" class="h-4 w-4" />
                            </button>
                        </div>
                    </td>
                </tr>

                <x-modal :name="'edit-plan-' . $plan->id" max-width="md" :show="old('_form') === 'edit-plan' && (int) old('_edit_plan_id') === $plan->id" focusable>
                    <div class="flex items-start gap-4 border-b border-line p-6">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-edit text-white shadow-[0_4px_12px_-3px_rgba(37,99,235,0.45)]">
                            <x-icon name="pencil" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <h2 class="truncate text-base font-semibold text-ink">Ubah Rencana Produksi</h2>
                            <p class="mt-0.5 truncate text-sm text-subtle">{{ $plan->product->name }}</p>
                        </div>
                        <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                            <x-icon name="x-mark" class="h-5 w-5" />
                        </button>
                    </div>
                    <div class="p-6">
                        @include('production.plans._form', [
                            'plan' => $plan,
                            'products' => $products,
                            'action' => route('production.plans.update', $plan),
                            'method' => 'PUT',
                            'submitLabel' => 'Simpan Perubahan',
                            'inModal' => true,
                        ])
                    </div>
                </x-modal>
            @endforeach

            <x-slot name="pagination">
                {{ $plans->links() }}
            </x-slot>
        </x-data-table>
    </div>

    <x-modal name="create-plan" max-width="md" :show="old('_form') === 'create-plan'" focusable>
        <div class="flex items-start gap-4 border-b border-line p-6">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-primary text-white shadow-glow-sm">
                <x-icon name="plus" class="h-5 w-5" />
            </span>
            <div class="min-w-0">
                <h2 class="text-base font-semibold text-ink">Buat Rencana Produksi</h2>
                <p class="mt-0.5 text-sm text-subtle">Tentukan produk, kuantitas, dan tanggal rencana produksi.</p>
            </div>
            <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>
        <div class="p-6">
            @include('production.plans._form', [
                'plan' => null,
                'products' => $products,
                'action' => route('production.plans.store'),
                'method' => 'POST',
                'submitLabel' => 'Simpan Rencana',
                'inModal' => true,
            ])
        </div>
    </x-modal>
</x-app-layout>
