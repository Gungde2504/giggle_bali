<?php

namespace Tests\Feature\Ingredient;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * FR-25, FR-26: kelola data master bahan baku oleh Staff Gudang.
 */
class IngredientManagementTest extends TestCase
{
    use RefreshDatabase;

    private function staffGudang(): User
    {
        return User::factory()->role(Role::StaffGudang)->create();
    }

    private function unit(): Unit
    {
        return Unit::create(['name' => 'Gram', 'symbol' => 'g']);
    }

    private function ingredientCategory(): Category
    {
        return Category::create(['type' => 'ingredient', 'name' => 'Bahan Minuman']);
    }

    public function test_staff_gudang_can_create_ingredient_with_initial_stock(): void
    {
        $staff = $this->staffGudang();
        $unit = $this->unit();
        $category = $this->ingredientCategory();

        $response = $this->actingAs($staff)->post(route('warehouse.ingredients.store'), [
            'name' => 'Bubuk Matcha',
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'current_stock' => 1000,
            'minimum_stock' => 200,
            'expiry_date' => null,
        ]);

        $response->assertRedirect(route('warehouse.ingredients.index'));
        $this->assertDatabaseHas('ingredients', [
            'name' => 'Bubuk Matcha',
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'current_stock' => 1000,
            'minimum_stock' => 200,
            'is_active' => true,
        ]);
    }

    public function test_ingredient_name_must_be_unique(): void
    {
        $staff = $this->staffGudang();
        $unit = $this->unit();
        Ingredient::factory()->create(['name' => 'Susu Segar', 'unit_id' => $unit->id]);

        $response = $this->actingAs($staff)->post(route('warehouse.ingredients.store'), [
            'name' => 'Susu Segar',
            'unit_id' => $unit->id,
            'current_stock' => 10,
            'minimum_stock' => 1,
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_category_id_must_be_ingredient_type_category(): void
    {
        $staff = $this->staffGudang();
        $unit = $this->unit();
        $productCategory = Category::create(['type' => 'product', 'name' => 'Minuman']);

        $response = $this->actingAs($staff)->post(route('warehouse.ingredients.store'), [
            'name' => 'Sirup Vanilla',
            'category_id' => $productCategory->id,
            'unit_id' => $unit->id,
            'current_stock' => 10,
            'minimum_stock' => 1,
        ]);

        $response->assertSessionHasErrors('category_id');
        $this->assertDatabaseMissing('ingredients', ['name' => 'Sirup Vanilla']);
    }

    public function test_update_does_not_allow_changing_current_stock(): void
    {
        $staff = $this->staffGudang();
        $unit = $this->unit();
        $ingredient = Ingredient::factory()->create([
            'unit_id' => $unit->id,
            'current_stock' => 500,
            'minimum_stock' => 50,
        ]);

        $response = $this->actingAs($staff)->put(route('warehouse.ingredients.update', $ingredient), [
            'name' => $ingredient->name,
            'unit_id' => $unit->id,
            'current_stock' => 999999,
            'minimum_stock' => 75,
        ]);

        $response->assertRedirect(route('warehouse.ingredients.index'));
        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'current_stock' => 500,
            'minimum_stock' => 75,
        ]);
    }

    public function test_staff_gudang_can_toggle_ingredient_active_status(): void
    {
        $staff = $this->staffGudang();
        $unit = $this->unit();
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'is_active' => true]);

        $response = $this->actingAs($staff)->patch(route('warehouse.ingredients.toggle-active', $ingredient));

        $response->assertRedirect(route('warehouse.ingredients.index'));
        $this->assertDatabaseHas('ingredients', ['id' => $ingredient->id, 'is_active' => false]);
    }

    #[DataProvider('nonWarehouseRoleProvider')]
    public function test_non_warehouse_role_is_forbidden_from_creating_ingredient(Role $role): void
    {
        $user = User::factory()->role($role)->create();
        $unit = $this->unit();

        $response = $this->actingAs($user)->post(route('warehouse.ingredients.store'), [
            'name' => 'Bahan Terlarang',
            'unit_id' => $unit->id,
            'current_stock' => 10,
            'minimum_stock' => 1,
        ]);

        $response->assertForbidden();
    }

    public static function nonWarehouseRoleProvider(): array
    {
        return [
            'owner' => [Role::Owner],
            'admin_kasir' => [Role::AdminKasir],
            'staff_produksi' => [Role::StaffProduksi],
        ];
    }
}