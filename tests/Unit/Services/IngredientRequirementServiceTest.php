<?php

namespace Tests\Unit\Services;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Unit;
use App\Services\Recipe\IngredientRequirementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * FR-19, ALUR §6, aturan bisnis §8.6-8.7.
 */
class IngredientRequirementServiceTest extends TestCase
{
    use RefreshDatabase;

    private function sellProduct(Product $product, int $quantity, ?Carbon $transactedAt = null): void
    {
        $transaction = Transaction::factory()->create([
            'transacted_at' => $transactedAt ?? now(),
        ]);

        $transaction->items()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->price,
            'subtotal' => $product->price * $quantity,
        ]);
    }

    public function test_estimates_required_ingredient_from_sold_transactions(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $matcha = Ingredient::factory()->create(['unit_id' => $unit->id]);
        $product = Product::factory()->create();
        $recipe = $product->recipes()->create(['effective_date' => now()->toDateString(), 'is_active' => true]);
        $recipe->items()->create(['ingredient_id' => $matcha->id, 'unit_id' => $unit->id, 'quantity' => 10]);

        $this->sellProduct($product, 5);

        $result = (new IngredientRequirementService)->estimate();

        $this->assertCount(1, $result);
        $entry = $result->first();
        $this->assertSame($matcha->id, $entry['ingredient']->id);
        $this->assertEquals(50.0, $entry['required_quantity']);
    }

    public function test_accumulates_requirement_across_multiple_transactions_and_products(): void
    {
        $unit = Unit::create(['name' => 'Mililiter', 'symbol' => 'ml']);
        $susu = Ingredient::factory()->create(['unit_id' => $unit->id]);

        $latte = Product::factory()->create();
        $latteRecipe = $latte->recipes()->create(['effective_date' => now()->toDateString(), 'is_active' => true]);
        $latteRecipe->items()->create(['ingredient_id' => $susu->id, 'unit_id' => $unit->id, 'quantity' => 150]);

        $cappuccino = Product::factory()->create();
        $cappuccinoRecipe = $cappuccino->recipes()->create(['effective_date' => now()->toDateString(), 'is_active' => true]);
        $cappuccinoRecipe->items()->create(['ingredient_id' => $susu->id, 'unit_id' => $unit->id, 'quantity' => 100]);

        $this->sellProduct($latte, 3);
        $this->sellProduct($cappuccino, 2);

        $result = (new IngredientRequirementService)->estimate();

        $this->assertCount(1, $result);
        $this->assertEquals(650.0, $result->first()['required_quantity']);
    }

    public function test_skips_products_without_active_recipe(): void
    {
        $product = Product::factory()->create();
        $this->sellProduct($product, 4);

        $result = (new IngredientRequirementService)->estimate();

        $this->assertCount(0, $result);
    }

    public function test_filters_by_date_range(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);
        $product = Product::factory()->create();
        $recipe = $product->recipes()->create(['effective_date' => now()->toDateString(), 'is_active' => true]);
        $recipe->items()->create(['ingredient_id' => $ingredient->id, 'unit_id' => $unit->id, 'quantity' => 5]);

        $this->sellProduct($product, 2, Carbon::parse('2026-01-01'));
        $this->sellProduct($product, 10, Carbon::parse('2026-06-01'));

        $result = (new IngredientRequirementService)->estimate(Carbon::parse('2026-05-01'), Carbon::parse('2026-07-01'));

        $this->assertCount(1, $result);
        $this->assertEquals(50.0, $result->first()['required_quantity']);
    }

    public function test_estimation_does_not_change_ingredient_current_stock(): void
    {
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 1000]);
        $product = Product::factory()->create();
        $recipe = $product->recipes()->create(['effective_date' => now()->toDateString(), 'is_active' => true]);
        $recipe->items()->create(['ingredient_id' => $ingredient->id, 'unit_id' => $unit->id, 'quantity' => 10]);

        $this->sellProduct($product, 50);

        (new IngredientRequirementService)->estimate();

        $this->assertEquals(1000, $ingredient->refresh()->current_stock);
    }
}