@php
    $pendingItems = $purchaseOrder->items->filter(fn ($item) => $item->quantity_received < $item->quantity_ordered);
@endphp

<x-app-layout title="Terima Barang" :description="$purchaseOrder->po_number">
    <div class="mx-auto max-w-2xl space-y-4">
        <a href="{{ route('warehouse.purchase-orders.show', $purchaseOrder) }}" class="focus-ring inline-flex items-center gap-1 rounded text-sm font-medium text-subtle hover:text-ink">
            <x-icon name="chevron-down" class="h-4 w-4 rotate-90" />
            Kembali ke detail PO
        </a>

        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <p class="text-sm text-subtle">
                Pemasok: <span class="font-medium text-ink">{{ $purchaseOrder->supplier->name }}</span>
            </p>

            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-danger/10 px-4 py-3 text-sm text-danger">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($pendingItems->isEmpty())
                <div class="mt-4">
                    <x-empty-state variant="empty" title="Semua item sudah diterima" description="Tidak ada lagi barang yang perlu diterima untuk PO ini." />
                </div>
            @else
                <form method="POST" action="{{ route('warehouse.goods-receipts.store', $purchaseOrder) }}" class="mt-4 space-y-4">
                    @csrf

                    <div class="space-y-3">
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
                    </div>

                    <div class="flex items-center justify-end gap-2 border-t border-line pt-4">
                        <a href="{{ route('warehouse.purchase-orders.show', $purchaseOrder) }}">
                            <x-secondary-button type="button"><x-icon name="x-mark" class="h-4 w-4" />Batal</x-secondary-button>
                        </a>
                        <x-primary-button>Catat Penerimaan</x-primary-button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
