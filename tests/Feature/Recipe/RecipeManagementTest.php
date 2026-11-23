<?php

namespace Tests\Feature\Recipe;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductRecipe;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * FR-17, FR-18: resep/BOM per produk. Setiap simpan resep membuat
 * versi baru (product_recipes), bukan edit in-place (FR-24).
 */
class RecipeManagementTest extends TestCase
{
    use RefreshDatabase;

    private function staffProduksi(): User
    {
        return User::factory()->role(Role::StaffProduksi)->create();
    }

    private function gram(): Unit
    {
        return Unit::create(['name' => 'Gram', 'symbol' => 'g']);
    }

    private function milliliter(): Unit
    {
        return Unit::create(['name' => 'Mililiter', 'symbol' => 'ml']);
    }

    public function test_staff_can_create_recipe_for_product(): void
    {
        $staff = $this->staffProduksi();
        $product = Product::factory()->create();
        $gram = $this->gram();
        $matcha = Ingredient::factory()->create(['unit_id' => $gram->id]);

        $response = $this->actingAs($staff)->post(route('production.recipes.store', $product), [
            'items' => [
                ['ingredient_id' => $matcha->id, 'unit_id' => $gram->id, 'quantity' => 10],
            ],
        ]);

        $response->assertRedirect(route('production.recipes.index'));
        $this->assertDatabaseHas('product_recipes', ['product_id' => $product->id, 'is_active' => true]);
        $this->assertDatabaseHas('recipe_items', [
            'ingredient_id' => $matcha->id,
            'unit_id' => $gram->id,
            'quantity' => 10,
        ]);
    }

    public function test_cannot_create_second_active_recipe(): void
    {
        $staff = $this->staffProduksi();
        $product = Product::factory()->create();
        $gram = $this->gram();
        $ingredient = Ingredient::factory()->create(['unit_id' => $gram->id]);

        $this->actingAs($staff)->post(route('production.recipes.store', $product), [
            'items' => [['ingredient_id' => $ingredient->id, 'unit_id' => $gram->id, 'quantity' => 5]],
        ]);

        $response = $this->actingAs($staff)->post(route('production.recipes.store', $product), [
            'items' => [['ingredient_id' => $ingredient->id, 'unit_id' => $gram->id, 'quantity' => 5]],
        ]);

        $response->assertStatus(409);
    }

    public function test_recipe_item_unit_must_match_ingredient_base_unit(): void
    {
        $staff = $this->staffProduksi();
        $product = Product::factory()->create();
        $gram = $this->gram();
        $ml = $this->milliliter();
        $ingredient = Ingredient::factory()->create(['unit_id' => $gram->id]);

        $response = $this->actingAs($staff)->post(route('production.recipes.store', $product), [
            'items' => [['ingredient_id' => $ingredient->id, 'unit_id' => $ml->id, 'quantity' => 150]],
        ]);

        $response->assertSessionHasErrors('items.0.unit_id');
        $this->assertDatabaseMissing('product_recipes', ['product_id' => $product->id]);
    }

    public function test_duplicate_ingredient_in_same_recipe_is_rejected(): void
    {
        $staff = $this->staffProduksi();
        $product = Product::factory()->create();
        $gram = $this->gram();
        $ingredient = Ingredient::factory()->create(['unit_id' => $gram->id]);

        $response = $this->actingAs($staff)->post(route('production.recipes.store', $product), [
            'items' => [
                ['ingredient_id' => $ingredient->id, 'unit_id' => $gram->id, 'quantity' => 5],
                ['ingredient_id' => $ingredient->id, 'unit_id' => $gram->id, 'quantity' => 3],
            ],
        ]);

        $response->assertSessionHasErrors();
        $this->assertDatabaseMissing('product_recipes', ['product_id' => $product->id]);
    }

    public function test_update_creates_new_version_and_keeps_old_version_as_history(): void
    {
        $staff = $this->staffProduksi();
        $product = Product::factory()->create();
        $gram = $this->gram();
        $matcha = Ingredient::factory()->create(['unit_id' => $gram->id]);
        $susu = Ingredient::factory()->create(['unit_id' => $gram->id]);

        $this->actingAs($staff)->post(route('production.recipes.store', $product), [
            'items' => [['ingredient_id' => $matcha->id, 'unit_id' => $gram->id, 'quantity' => 10]],
        ]);

        $oldRecipeId = ProductRecipe::where('product_id', $product->id)->where('is_active', true)->value('id');

        $response = $this->actingAs($staff)->put(route('production.recipes.update', $product), [
            'items' => [['ingredient_id' => $susu->id, 'unit_id' => $gram->id, 'quantity' => 150]],
        ]);

        $response->assertRedirect(route('production.recipes.index'));

        $this->assertDatabaseHas('product_recipes', ['id' => $oldRecipeId, 'is_active' => false]);
        $this->assertSame(2, ProductRecipe::where('product_id', $product->id)->count());

        $newActive = ProductRecipe::where('product_id', $product->id)->where('is_active', true)->first();
        $this->assertSame(1, $newActive->items()->count());
        $this->assertSame($susu->id, $newActive->items()->first()->ingredient_id);

        // Versi lama tetap tersimpan sebagai histori, item-nya tidak terhapus.
        $this->assertSame(1, ProductRecipe::find($oldRecipeId)->items()->count());
    }

    public function test_update_requires_an_existing_active_recipe(): void
    {
        $staff = $this->staffProduksi();
        $product = Product::factory()->create();
        $gram = $this->gram();
        $ingredient = Ingredient::factory()->create(['unit_id' => $gram->id]);

        $response = $this->actingAs($staff)->put(route('production.recipes.update', $product), [
            'items' => [['ingredient_id' => $ingredient->id, 'unit_id' => $gram->id, 'quantity' => 5]],
        ]);

        $response->assertStatus(404);
    }

    #[DataProvider('nonProductionRoleProvider')]
    public function test_non_production_role_is_forbidden_from_creating_recipe(Role $role): void
    {
        $user = User::factory()->role($role)->create();
        $product = Product::factory()->create();
        $gram = $this->gram();
        $ingredient = Ingredient::factory()->create(['unit_id' => $gram->id]);

        $response = $this->actingAs($user)->post(route('production.recipes.store', $product), [
            'items' => [['ingredient_id' => $ingredient->id, 'unit_id' => $gram->id, 'quantity' => 5]],
        ]);

        $response->assertForbidden();
    }

    public static function nonProductionRoleProvider(): array
    {
        return [
            'owner' => [Role::Owner],
            'admin_kasir' => [Role::AdminKasir],
            'staff_gudang' => [Role::StaffGudang],
        ];
    }
}