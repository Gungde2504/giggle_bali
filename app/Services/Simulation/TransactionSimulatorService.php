<?php

namespace App\Services\Simulation;

use App\Enums\TransactionSource;
use App\Models\Product;
use App\Models\SimulationLog;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

/**
 * ALUR §3 langkah 2-10: satu titik logika pembuatan transaksi dummy.
 * Jangan duplikasi logika ini di Command atau Controller lain.
 */
class TransactionSimulatorService
{
    /**
     * @param string|null $transactionCode Jika diisi (replay proses gagal, ALUR §14),
     *                                     dan kode sudah pernah tersimpan, tidak disimpan ulang.
     */
    public function run(?string $transactionCode = null): SimulationLog
    {
        $products = Product::active()->get();

        if ($products->isEmpty()) {
            return SimulationLog::create([
                'run_at' => now(),
                'status' => 'skipped',
                'transactions_generated' => 0,
                'message' => 'Tidak ada produk aktif untuk disimulasikan.',
            ]);
        }

        $code = $transactionCode ?? $this->generateUniqueCode();

        if (Transaction::where('transaction_code', $code)->exists()) {
            return SimulationLog::create([
                'run_at' => now(),
                'status' => 'skipped',
                'transactions_generated' => 0,
                'message' => "Transaksi dengan ID {$code} sudah ada, tidak disimpan ulang.",
            ]);
        }

        try {
            DB::transaction(function () use ($products, $code) {
                $itemCount = min(
                    random_int(
                        (int) config('simulation.min_items_per_transaction'),
                        (int) config('simulation.max_items_per_transaction')
                    ),
                    $products->count()
                );

                $selectedProducts = $products->random($itemCount);

                $transaction = Transaction::create([
                    'transaction_code' => $code,
                    'transacted_at' => now(),
                    'source' => TransactionSource::Simulation,
                    'subtotal' => 0,
                    'total' => 0,
                ]);

                $subtotal = 0;

                foreach ($selectedProducts as $product) {
                    $quantity = random_int(
                        (int) config('simulation.min_quantity_per_item'),
                        (int) config('simulation.max_quantity_per_item')
                    );
                    $itemSubtotal = $product->price * $quantity;
                    $subtotal += $itemSubtotal;

                    $transaction->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $product->price,
                        'subtotal' => $itemSubtotal,
                    ]);
                }

                $transaction->update(['subtotal' => $subtotal, 'total' => $subtotal]);
            });

            return SimulationLog::create([
                'run_at' => now(),
                'status' => 'success',
                'transactions_generated' => 1,
                'message' => "Transaksi {$code} berhasil dibuat.",
            ]);
        } catch (Throwable $e) {
            return SimulationLog::create([
                'run_at' => now(),
                'status' => 'failed',
                'transactions_generated' => 0,
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = 'TRX-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6));
        } while (Transaction::where('transaction_code', $code)->exists());

        return $code;
    }
}