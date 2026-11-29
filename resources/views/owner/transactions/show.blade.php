<x-app-layout title="Detail Transaksi" :description="$transaction->transaction_code">
    <div class="mx-auto max-w-2xl space-y-4">
        <a href="{{ route('owner.transactions.index') }}" class="focus-ring group inline-flex items-center gap-1 rounded text-sm font-medium text-subtle transition-colors hover:text-brand">
            <x-icon name="chevron-down" class="h-4 w-4 rotate-90 transition-transform duration-150 group-hover:-translate-x-0.5" />
            Kembali ke daftar transaksi
        </a>

        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line pb-4">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-subtle">No. Transaksi</p>
                    <p class="mt-1 text-lg font-semibold text-ink">{{ $transaction->transaction_code }}</p>
                    <p class="mt-1 text-sm text-subtle">{{ $transaction->transacted_at->format('d/m/Y H:i') }}</p>
                </div>
                <x-status-badge
                    :status="$transaction->source->value === 'simulation' ? 'simulation' : 'info'"
                    :label="$transaction->source->value === 'simulation' ? 'Dummy/Simulasi' : 'Aktual'"
                />
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[480px] text-left text-sm">
                    <thead class="text-xs font-medium uppercase tracking-wide text-subtle">
                        <tr>
                            <th class="py-2">Produk</th>
                            <th class="py-2 text-right">Qty</th>
                            <th class="py-2 text-right">Harga</th>
                            <th class="py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($transaction->items as $item)
                            <tr>
                                <td class="py-2.5 text-ink">{{ $item->product->name }}</td>
                                <td class="py-2.5 text-right text-subtle">{{ $item->quantity }}</td>
                                <td class="py-2.5 text-right text-subtle">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="py-2.5 text-right text-ink">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 space-y-1.5 border-t border-line pt-4 text-sm">
                <div class="flex justify-between text-subtle">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-base font-semibold text-ink">
                    <span>Total</span>
                    <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
