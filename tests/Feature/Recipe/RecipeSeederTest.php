<?php

namespace Tests\Feature\Recipe;

use App\Models\Ingredient;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian D: test untuk Bagian A (adonan
 * pastry dibuat sendiri) dan Bagian B.2 (perbaikan resep Affogato/Mont
 * Blanc/Matcha Cloud).
 */
class RecipeSeederTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, float>
     */
    private function ingredientQuantities(string $productName): array
    {
        $product = Product::where('name', $productName)->firstOrFail();
        $recipe = $product->recipes()->where('is_active', true)->firstOrFail();

        return $recipe->items()->with('ingredient')->get()
            ->mapWithKeys(fn ($item) => [$item->ingredient->name => (float) $item->quantity])
            ->all();
    }

    public function test_dough_production_recipes_have_correct_item_count(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertCount(8, $this->ingredientQuantities('Adonan Croissant (Batch Pagi)'));
        $this->assertCount(9, $this->ingredientQuantities('Adonan Cinnamon Roll (Batch Pagi)'));
        $this->assertCount(9, $this->ingredientQuantities('Adonan Cookies (Batch Pagi)'));
    }

    /**
     * @return iterable<string, array{0: string, 1: string}>
     */
    public static function pastryAndCookieProducts(): iterable
    {
        yield 'Almond Croissant' => ['Almond Croissant', 'Lembaran Adonan Croissant'];
        yield 'Pain Au Chocolate' => ['Pain Au Chocolate', 'Lembaran Adonan Croissant'];
        yield 'Cinnamon Roll' => ['Cinnamon Roll', 'Gulungan Adonan Cinnamon'];
        yield 'Plain Butter Croissant' => ['Plain Butter Croissant', 'Lembaran Adonan Croissant'];
        yield 'Plain Butter Croissant (With Gelato)' => ['Plain Butter Croissant (With Gelato)', 'Lembaran Adonan Croissant'];
        yield 'Biscof Cookies' => ['Biscof Cookies', 'Adonan Cookies Siap Panggang'];
        yield 'Biscof Cookies (With Gelato)' => ['Biscof Cookies (With Gelato)', 'Adonan Cookies Siap Panggang'];
        yield 'Double Choco Cookies' => ['Double Choco Cookies', 'Adonan Cookies Siap Panggang'];
        yield 'Double Choco Cookies (With Gelato)' => ['Double Choco Cookies (With Gelato)', 'Adonan Cookies Siap Panggang'];
        yield 'Matcha White Chocolate' => ['Matcha White Chocolate', 'Adonan Cookies Siap Panggang'];
        yield 'Matcha White Chocolate (With Gelato)' => ['Matcha White Chocolate (With Gelato)', 'Adonan Cookies Siap Panggang'];
    }

    #[DataProvider('pastryAndCookieProducts')]
    public function test_pastry_and_cookie_recipes_point_to_new_dough_ingredient(string $productName, string $expectedIngredient): void
    {
        $this->seed(DatabaseSeeder::class);

        $quantities = $this->ingredientQuantities($productName);

        $this->assertArrayHasKey($expectedIngredient, $quantities);
        $this->assertArrayNotHasKey('Adonan Croissant Beku', $quantities);
        $this->assertArrayNotHasKey('Adonan Cinnamon Roll Beku', $quantities);
        $this->assertArrayNotHasKey('Adonan Cookies Beku', $quantities);
    }

    public function test_affogato_uses_vanilla_gelato_not_milk(): void
    {
        $this->seed(DatabaseSeeder::class);

        $quantities = $this->ingredientQuantities('Affogato');

        $this->assertArrayHasKey('Vanilla', $quantities);
        $this->assertArrayHasKey('Basis Gelato Netral (Gelato Base Mix)', $quantities);
        $this->assertArrayNotHasKey('Susu UHT Full Cream', $quantities);
        $this->assertArrayNotHasKey('Tutup Cup', $quantities);
    }

    public function test_mont_blanc_and_matcha_cloud_contain_whipped_cream(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertArrayHasKey('Krim Kocok (Whipped Cream)', $this->ingredientQuantities('Mont Blanc'));
        $this->assertArrayHasKey('Krim Kocok (Whipped Cream)', $this->ingredientQuantities('Matcha Cloud'));
    }

    public function test_legacy_frozen_dough_ingredients_are_deactivated(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['Adonan Croissant Beku', 'Adonan Cinnamon Roll Beku', 'Adonan Cookies Beku'] as $name) {
            $ingredient = Ingredient::where('name', $name)->first();

            $this->assertNotNull($ingredient, "Ingredient \"{$name}\" harus tetap ada (riwayat data), bukan dihapus.");
            $this->assertFalse($ingredient->is_active, "Ingredient \"{$name}\" harus is_active = false.");
        }
    }
}
