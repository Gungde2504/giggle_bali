<x-app-layout title="Transaksi" description="Riwayat transaksi penjualan (simulasi).">
    <x-data-table
        :headers="['No. Transaksi', 'Waktu', 'Item', 'Total', 'Sumber', '']"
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
                <td class="whitespace-nowrap px-4 py-3 text-right">
                    <a href="{{ route('admin.transactions.show', $transaction) }}" class="focus-ring rounded text-sm font-medium text-brand hover:text-brand/80">
                        Lihat Detail
                    </a>
                </td>
            </tr>
        @endforeach

        <x-slot name="pagination">
            {{ $transactions->links() }}
        </x-slot>
    </x-data-table>
</x-app-layout>
