<?php

namespace Tests\Unit\Simulation;

use App\Models\Product;
use App\Models\TransactionItem;
use App\Services\Simulation\TransactionSimulatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * SEEDER-DATA-REAL.md Bagian 6: weightedRandomPick harus benar-benar
 * memengaruhi distribusi produk terpilih (bukan seragam), sesuai pola
 * popularitas observasi laporan Moka POS.
 */
class WeightedRandomPickTest extends TestCase
{
    use RefreshDatabase;

    public function test_popular_product_is_picked_far_more_often_than_rare_product(): void
    {
        config([
            'simulation.min_items_per_transaction' => 1,
            'simulation.max_items_per_transaction' => 1,
        ]);

        $popular = Product::factory()->create(['is_active' => true, 'popularity_weight' => 115]);
        $rare = Product::factory()->create(['is_active' => true, 'popularity_weight' => 5]);
        Product::factory()->count(3)->create(['is_active' => true, 'popularity_weight' => 5]);

        $service = new TransactionSimulatorService;

        for ($i = 0; $i < 500; $i++) {
            $service->run();
        }

        $popularCount = TransactionItem::where('product_id', $popular->id)->count();
        $rareCount = TransactionItem::where('product_id', $rare->id)->count();

        $this->assertGreaterThan(0, $rareCount);
        $this->assertGreaterThan($rareCount * 3, $popularCount);
    }
}
