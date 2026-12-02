@php
    $statusVariant = match ($purchaseOrder->status->value) {
        'draft' => 'neutral',
        'ordered' => 'info',
        'partially_received' => 'warning',
        'received' => 'success',
        'cancelled' => 'danger',
    };
    $pendingItems = $purchaseOrder->items->filter(fn ($item) => $item->quantity_received < $item->quantity_ordered);
@endphp

<x-app-layout title="Detail PO" :description="$purchaseOrder->po_number">
    <div class="mx-auto max-w-2xl space-y-4">
        @if (session('status'))
            <div class="rounded-lg bg-success/10 px-4 py-3 text-sm font-medium text-success">{{ session('status') }}</div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('warehouse.purchase-orders.index') }}" class="focus-ring inline-flex items-center gap-1 rounded text-sm font-medium text-subtle hover:text-ink">
                <x-icon name="chevron-down" class="h-4 w-4 rotate-90" />
                Kembali ke daftar PO
            </a>
            <x-export-buttons pdf-url="{{ route('warehouse.purchase-orders.export.pdf', $purchaseOrder) }}" />
        </div>

        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line pb-4">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-subtle">No. PO</p>
                    <p class="mt-1 text-lg font-semibold text-ink">{{ $purchaseOrder->po_number }}</p>
                    <p class="mt-1 text-sm text-subtle">{{ $purchaseOrder->supplier->name }} — {{ $purchaseOrder->order_date->format('d/m/Y') }}</p>
                </div>
                <x-status-badge :status="$statusVariant" :label="$purchaseOrder->status->label()" />
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[520px] text-left text-sm">
                    <thead class="text-xs font-medium uppercase tracking-wide text-subtle">
                        <tr>
                            <th class="py-2">Bahan</th>
                            <th class="py-2 text-right">Qty Pesan</th>
                            <th class="py-2 text-right">Qty Diterima</th>
                            <th class="py-2 text-right">Harga</th>
                            <th class="py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($purchaseOrder->items as $item)
                            <tr>
                                <td class="py-2.5 text-ink">{{ $item->ingredient->name }}</td>
                                <td class="py-2.5 text-right text-subtle">{{ number_format($item->quantity_ordered, 3, ',', '.') }}</td>
                                <td class="py-2.5 text-right text-subtle">{{ number_format($item->quantity_received, 3, ',', '.') }}</td>
                                <td class="py-2.5 text-right text-subtle">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="py-2.5 text-right text-ink">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-between border-t border-line pt-4 text-base font-semibold text-ink">
                <span>Total</span>
                <span>Rp {{ number_format($purchaseOrder->items->sum('subtotal'), 0, ',', '.') }}</span>
            </div>

            @if ($purchaseOrder->notes)
                <p class="mt-4 rounded-lg bg-page px-3 py-2 text-sm text-subtle">{{ $purchaseOrder->notes }}</p>
            @endif

            <div class="mt-4 flex flex-wrap items-center justify-end gap-2 border-t border-line pt-4">
                @if ($purchaseOrder->status->value === 'draft')
                    <form method="POST" action="{{ route('warehouse.purchase-orders.cancel', $purchaseOrder) }}" onsubmit="return confirm('Batalkan PO ini?')">
                        @csrf
                        @method('PATCH')
                        <x-secondary-button type="submit" class="!text-danger">Batalkan</x-secondary-button>
                    </form>
                    <form method="POST" action="{{ route('warehouse.purchase-orders.mark-ordered', $purchaseOrder) }}">
                        @csrf
                        @method('PATCH')
                        <x-primary-button type="submit">Pesan ke Pemasok</x-primary-button>
                    </form>
                @endif

                @if ($purchaseOrder->status->value === 'ordered')
                    <form method="POST" action="{{ route('warehouse.purchase-orders.cancel', $purchaseOrder) }}" onsubmit="return confirm('Batalkan PO ini?')">
                        @csrf
                        @method('PATCH')
                        <x-secondary-button type="submit" class="!text-danger">Batalkan</x-secondary-button>
                    </form>
                @endif

                @if ($pendingItems->isNotEmpty())
                    <x-primary-button type="button" x-data="" x-on:click="$dispatch('open-modal', 'receive-po-show')">
                        <x-icon name="clipboard-check" class="h-4 w-4" />
                        Terima Barang
                    </x-primary-button>
                @endif
            </div>
        </div>
    </div>

    @if ($pendingItems->isNotEmpty())
        <x-modal name="receive-po-show" max-width="lg" :show="$errors->any()" focusable>
            <form method="POST" action="{{ route('warehouse.goods-receipts.store', $purchaseOrder) }}">
                @csrf

                <div class="flex items-start gap-4 border-b border-line p-6">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-add text-white shadow-[0_4px_12px_-3px_rgba(5,150,105,0.4)]">
                        <x-icon name="clipboard-check" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <h2 class="truncate text-base font-semibold text-ink">Terima Barang</h2>
                        <p class="mt-0.5 truncate text-sm text-subtle">{{ $purchaseOrder->po_number }} — {{ $purchaseOrder->supplier->name }}</p>
                    </div>
                    <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                        <x-icon name="x-mark" class="h-5 w-5" />
                    </button>
                </div>

                <div class="space-y-3 p-6">
                    <div class="hidden gap-2 px-1 text-xs font-medium uppercase tracking-wide text-subtle sm:grid sm:grid-cols-[1fr_7rem_8rem]">
                        <span>Bahan</span>
                        <span>Sisa Pesan</span>
                        <span>Diterima Sekarang</span>
                    </div>

                    @foreach ($pendingItems as $item)
                        @php $remaining = $item->quantity_ordered - $item->quantity_received; @endphp
                        <div class="grid grid-cols-1 gap-2 rounded-lg border border-line p-3 sm:grid-cols-[1fr_7rem_8rem] sm:items-center sm:border-0 sm:p-0">
                            <input type="hidden" name="items[{{ $loop->index }}][purchase_order_item_id]" value="{{ $item->id }}">
                            <span class="text-sm font-medium text-ink">{{ $item->ingredient->name }}</span>
                            <span class="text-sm text-subtle">{{ number_format($remaining, 3, ',', '.') }}</span>
                            <x-text-input
                                type="number" step="0.001" min="0.001" :max="$remaining"
                                name="items[{{ $loop->index }}][quantity_received]"
                                :value="old('items.'.$loop->index.'.quantity_received', $remaining)"
                                required
                            />
                        </div>
                    @endforeach

                    <x-input-error :messages="$errors->get('items')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                    <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                    <x-primary-button>Catat Penerimaan</x-primary-button>
                </div>
            </form>
        </x-modal>
    @endif
</x-app-layout>
