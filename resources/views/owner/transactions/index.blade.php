<x-app-layout title="Transaksi" description="Riwayat transaksi penjualan (simulasi).">
    <div class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-date-range-filter :from="$from" :to="$to" />
            <x-export-buttons
                :pdf-url="route('owner.transactions.export.pdf', request()->only(['from', 'to']))"
                :excel-url="route('owner.transactions.export.excel', request()->only(['from', 'to']))"
            />
        </div>

        <x-data-table
            :headers="['No. Transaksi', 'Waktu', 'Item', 'Total', ['label' => 'Aksi', 'align' => 'center']]"
            :empty="$transactions->isEmpty()"
            empty-title="Belum ada transaksi"
            empty-description="Tidak ada transaksi pada periode yang dipilih."
        >
            @foreach ($transactions as $transaction)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-ink">{{ $transaction->transaction_code }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $transaction->transacted_at->format('d/m/Y H:i') }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-subtle">{{ $transaction->items->sum('quantity') }} item</td>
                    <td class="whitespace-nowrap px-4 py-3 text-ink">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center justify-center">
                            <button
                                type="button"
                                x-data=""
                                x-on:click="$dispatch('open-modal', 'transaction-{{ $transaction->id }}')"
                                class="focus-ring inline-flex items-center gap-1.5 rounded-lg bg-gradient-primary px-3 py-1.5 text-xs font-semibold text-white shadow-glow-sm transition-all duration-150 hover:scale-105 hover:shadow-glow-md active:scale-95"
                            >
                                <x-icon name="eye" class="h-3.5 w-3.5" />
                                Lihat Detail
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach

            <x-slot name="pagination">
                {{ $transactions->links() }}
            </x-slot>
        </x-data-table>
    </div>

    {{-- Modal detail per transaksi - dulunya halaman owner/transactions/show terpisah,
         sekarang jadi pop up. Sengaja DI LUAR <x-data-table> (bukan di dalam @foreach
         baris tabel) karena markup modal (<div>) bukan child valid dari <tbody> - kalau
         ditaruh di dalam tabel, browser akan foster-parenting-kan elemennya keluar dari
         struktur tabel dan merusak tampilan. Data items sudah eager-loaded dari index(),
         jadi tidak perlu AJAX. --}}
    @foreach ($transactions as $transaction)
        <x-modal :name="'transaction-' . $transaction->id" max-width="lg" focusable>
            <div class="flex items-start gap-4 border-b border-line p-6">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-primary text-white shadow-glow-sm">
                    <x-icon name="receipt" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <h2 class="truncate text-base font-semibold text-ink">{{ $transaction->transaction_code }}</h2>
                    <p class="mt-0.5 text-sm text-subtle">{{ $transaction->transacted_at->format('d/m/Y H:i') }}</p>
                </div>
                <button type="button" x-on:click="$dispatch('close')" class="focus-ring ml-auto shrink-0 rounded-lg p-1.5 text-subtle hover:bg-page hover:text-ink" aria-label="Tutup">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            <div class="p-6">
                <div class="overflow-x-auto">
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

            <div class="flex items-center justify-end gap-2 rounded-b-2xl border-t border-line bg-page px-6 py-4">
                <x-secondary-button type="button" x-on:click="$dispatch('close')"><x-icon name="x-mark" class="h-4 w-4" />Tutup</x-secondary-button>
            </div>
        </x-modal>
    @endforeach
</x-app-layout>
