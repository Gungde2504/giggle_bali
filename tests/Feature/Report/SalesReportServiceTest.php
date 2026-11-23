<?php

namespace Tests\Feature\Report;

use App\Models\Product;
use App\Models\Transaction;
use App\Services\Sales\SalesReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * FR-38, FR-39, FR-40.
 */
class SalesReportServiceTest extends TestCase
{
    use RefreshDatabase;

    private function sell(Product $product, int $quantity, Carbon $transactedAt): void
    {
        $transaction = Transaction::factory()->create(['transacted_at' => $transactedAt]);
        $transaction->items()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->price,
            'subtotal' => $product->price * $quantity,
        ]);
        $transaction->update(['subtotal' => $product->price * $quantity, 'total' => $product->price * $quantity]);
    }

    public function test_summary_counts_transactions_and_revenue_within_period(): void
    {
        $product = Product::factory()->create(['price' => 20000]);
        $this->sell($product, 2, Carbon::parse('2026-03-10'));
        $this->sell($product, 1, Carbon::parse('2026-03-15'));
        $this->sell($product, 5, Carbon::parse('2026-04-01')); // di luar periode

        $summary = (new SalesReportService)->summary(Carbon::parse('2026-03-01'), Carbon::parse('2026-03-31'));

        $this->assertSame(2, $summary['transaction_count']);
        $this->assertEquals(60000, $summary['total_revenue']);
    }

    public function test_top_products_ranks_by_quantity_sold(): void
    {
        $bestSeller = Product::factory()->create(['price' => 15000]);
        $other = Product::factory()->create(['price' => 15000]);

        $this->sell($bestSeller, 10, Carbon::parse('2026-03-05'));
        $this->sell($other, 2, Carbon::parse('2026-03-06'));

        $topProducts = (new SalesReportService)->topProducts(Carbon::parse('2026-03-01'), Carbon::parse('2026-03-31'));

        $this->assertEquals($bestSeller->id, $topProducts->first()->product_id);
        $this->assertEquals(10, $topProducts->first()->total_quantity);
    }
}