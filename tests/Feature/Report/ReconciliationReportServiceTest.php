<?php

namespace Tests\Feature\Report;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\IngredientUsage;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Unit;
use App\Models\User;
use App\Services\Inventory\ReconciliationReportService;
use App\Services\Recipe\IngredientRequirementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * PENYESUAIAN-TA.md Bagian 4: estimasi (resep x transaksi simulasi) vs
 * pemakaian aktual (IngredientUsage) per bahan - representasi §8.7.
 */
class ReconciliationReportServiceTest extends TestCase
{
    use RefreshDatabase;

    private function sellProduct(Product $product, int $quantity, Carbon $transactedAt): void
    {
        $transaction = Transaction::factory()->create(['transacted_at' => $transactedAt]);
        $transaction->items()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->price,
            'subtotal' => $product->price * $quantity,
        ]);
    }

    public function test_compares_estimated_and_actual_quantity_for_same_ingredient(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);
        $product = Product::factory()->create();
        $recipe = $product->recipes()->create(['effective_date' => now()->toDateString(), 'is_active' => true]);
        $recipe->items()->create(['ingredient_id' => $ingredient->id, 'unit_id' => $unit->id, 'quantity' => 10]);
        $staff = User::factory()->role(Role::StaffProduksi)->create();

        // Estimasi: 5 transaksi x 10g = 50g.
        $this->sellProduct($product, 5, Carbon::parse('2026-03-10'));

        // Aktual: tercatat 60g (lebih banyak dari estimasi -> selisih negatif).
        IngredientUsage::create([
            'ingredient_id' => $ingredient->id,
            'quantity' => 60,
            'used_at' => Carbon::parse('2026-03-12'),
            'recorded_by' => $staff->id,
        ]);

        $result = (new ReconciliationReportService(app(IngredientRequirementService::class)))
            ->compare(Carbon::parse('2026-03-01'), Carbon::parse('2026-03-31'));

        $this->assertCount(1, $result);
        $row = $result->first();
        $this->assertSame($ingredient->id, $row['ingredient']->id);
        $this->assertEquals(50.0, $row['estimated_quantity']);
        $this->assertEquals(60.0, $row['actual_quantity']);
        $this->assertEquals(-10.0, $row['difference']);
        $this->assertEquals(-20.0, $row['difference_percent']);
    }

    public function test_includes_ingredient_with_actual_usage_but_no_estimate(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);
        $staff = User::factory()->role(Role::StaffProduksi)->create();

        IngredientUsage::create([
            'ingredient_id' => $ingredient->id,
            'quantity' => 25,
            'used_at' => Carbon::parse('2026-03-12'),
            'recorded_by' => $staff->id,
        ]);

        $result = (new ReconciliationReportService(app(IngredientRequirementService::class)))
            ->compare(Carbon::parse('2026-03-01'), Carbon::parse('2026-03-31'));

        $this->assertCount(1, $result);
        $row = $result->first();
        $this->assertEquals(0.0, $row['estimated_quantity']);
        $this->assertEquals(25.0, $row['actual_quantity']);
        $this->assertEquals(-25.0, $row['difference']);
        $this->assertNull($row['difference_percent']);
    }

    public function test_filters_by_date_range(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);
        $staff = User::factory()->role(Role::StaffProduksi)->create();

        IngredientUsage::create([
            'ingredient_id' => $ingredient->id,
            'quantity' => 25,
            'used_at' => Carbon::parse('2026-01-01'), // di luar periode
            'recorded_by' => $staff->id,
        ]);

        $result = (new ReconciliationReportService(app(IngredientRequirementService::class)))
            ->compare(Carbon::parse('2026-03-01'), Carbon::parse('2026-03-31'));

        $this->assertCount(0, $result);
    }

    public function test_owner_can_view_reconciliation_report_page(): void
    {
        $owner = User::factory()->role(Role::Owner)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);
        $product = Product::factory()->create();
        $recipe = $product->recipes()->create(['effective_date' => now()->toDateString(), 'is_active' => true]);
        $recipe->items()->create(['ingredient_id' => $ingredient->id, 'unit_id' => $unit->id, 'quantity' => 10]);
        $this->sellProduct($product, 2, now());

        $response = $this->actingAs($owner)->get(route('owner.reports.reconciliation'));

        $response->assertOk();
        $response->assertSee($ingredient->name);
    }
}
