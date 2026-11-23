<?php

namespace Tests\Feature\Simulation;

use App\Enums\TransactionSource;
use App\Models\Product;
use App\Services\Simulation\TransactionSimulatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-09-FR-13, FR-16, ALUR §3 & §14: generator transaksi dummy
 * dan anti-duplikasi (aturan bisnis §8.3).
 */
class TransactionSimulatorServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_generates_transaction_from_active_products(): void
    {
        Product::factory()->count(5)->create(['is_active' => true]);

        $log = (new TransactionSimulatorService)->run();

        $this->assertSame('success', $log->status);
        $this->assertSame(1, $log->transactions_generated);
        $this->assertDatabaseCount('transactions', 1);

        $transaction = \App\Models\Transaction::first();
        $this->assertSame(TransactionSource::Simulation, $transaction->source);
        $this->assertGreaterThanOrEqual(1, $transaction->items()->count());
        $this->assertEquals($transaction->subtotal, $transaction->total);

        $expectedSubtotal = $transaction->items->sum(fn ($item) => $item->price * $item->quantity);
        $this->assertEquals(round($expectedSubtotal, 2), round($transaction->subtotal, 2));
    }

    public function test_skips_when_no_active_products(): void
    {
        Product::factory()->count(3)->create(['is_active' => false]);

        $log = (new TransactionSimulatorService)->run();

        $this->assertSame('skipped', $log->status);
        $this->assertSame(0, $log->transactions_generated);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_does_not_duplicate_transaction_with_same_code(): void
    {
        Product::factory()->count(2)->create(['is_active' => true]);

        $firstLog = (new TransactionSimulatorService)->run('TRX-REPLAY-TEST');
        $secondLog = (new TransactionSimulatorService)->run('TRX-REPLAY-TEST');

        $this->assertSame('success', $firstLog->status);
        $this->assertSame('skipped', $secondLog->status);
        $this->assertDatabaseCount('transactions', 1);
        $this->assertSame(1, \App\Models\Transaction::where('transaction_code', 'TRX-REPLAY-TEST')->count());
    }
}