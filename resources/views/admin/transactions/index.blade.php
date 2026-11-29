<x-app-layout title="Transaksi" description="Riwayat transaksi penjualan (simulasi).">
    <x-data-table
        :headers="['No. Transaksi', 'Waktu', 'Item', 'Total', 'Sumber', ['label' => 'Aksi', 'align' => 'center']]"
        :empty="$transactions->isEmpty()"
        empty-title="Belum ada transaksi"
        empty-description="Transaksi akan muncul di sini setelah simulasi penjualan berjalan."
    >
        @foreach ($transactions as $transaction)
            <tr>
                <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $transaction->transaction_code }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $transaction->transacted_at->format('d/m/Y H:i') }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $transaction->items->sum('quantity') }} item</td>
                <td class="whitespace-nowrap px-4 py-3 text-ink">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                <td class="whitespace-nowrap px-4 py-3">
                    <x-status-badge
                        :status="$transaction->source->value === 'simulation' ? 'simulation' : 'info'"
                        :label="$transaction->source->value === 'simulation' ? 'Dummy/Simulasi' : 'Aktual'"
                    />
                </td>
                <td class="whitespace-nowrap px-4 py-3">
                    <div class="flex items-center justify-center">
                        <a
                            href="{{ route('admin.transactions.show', $transaction) }}"
                            class="focus-ring inline-flex items-center gap-1.5 rounded-lg bg-gradient-admin px-3 py-1.5 text-xs font-semibold text-white shadow-glow-admin-sm transition-all duration-150 hover:scale-105 hover:shadow-glow-admin-md active:scale-95"
                        >
                            <x-icon name="eye" class="h-3.5 w-3.5" />
                            Lihat Detail
                        </a>
                    </div>
                </td>
            </tr>
        @endforeach

        <x-slot name="pagination">
            {{ $transactions->links() }}
        </x-slot>
    </x-data-table>
</x-app-layout>
