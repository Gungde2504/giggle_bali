<?php

namespace Tests\Feature\Production;

use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WasteManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_recording_ingredient_waste_reduces_stock(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $unit = Unit::create(['name' => 'Mililiter', 'symbol' => 'ml']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id, 'current_stock' => 500]);

        $response = $this->actingAs($staff)->post(route('production.waste.store'), [
            'ingredient_id' => $ingredient->id,
            'quantity' => 200,
            'reason' => 'Susu tumpah',
        ]);

        $response->assertRedirect(route('production.waste.index'));
        $this->assertEquals(300, $ingredient->refresh()->current_stock);
        $this->assertDatabaseHas('waste_records', ['ingredient_id' => $ingredient->id, 'quantity' => 200, 'reason' => 'Susu tumpah']);
        $this->assertDatabaseHas('stock_movements', ['ingredient_id' => $ingredient->id, 'type' => 'waste', 'balance_after' => 300]);
    }

    public function test_recording_product_waste_does_not_touch_ingredient_stock(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($staff)->post(route('production.waste.store'), [
            'product_id' => $product->id,
            'quantity' => 3,
            'reason' => 'Croissant gosong',
        ]);

        $response->assertRedirect(route('production.waste.index'));
        $this->assertDatabaseHas('waste_records', ['product_id' => $product->id, 'quantity' => 3]);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_waste_must_specify_exactly_one_of_ingredient_or_product(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $unit = Unit::create(['name' => 'Gram', 'symbol' => 'g']);
        $ingredient = Ingredient::factory()->create(['unit_id' => $unit->id]);
        $product = Product::factory()->create();

        $bothResponse = $this->actingAs($staff)->post(route('production.waste.store'), [
            'ingredient_id' => $ingredient->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'reason' => 'Test dua-duanya',
        ]);
        $bothResponse->assertSessionHasErrors('ingredient_id');

        $neitherResponse = $this->actingAs($staff)->post(route('production.waste.store'), [
            'quantity' => 1,
            'reason' => 'Test kosong',
        ]);
        $neitherResponse->assertSessionHasErrors('ingredient_id');

        $this->assertDatabaseCount('waste_records', 0);
    }

    public function test_non_production_role_is_forbidden(): void
    {
        $user = User::factory()->role(Role::StaffGudang)->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->post(route('production.waste.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
            'reason' => 'Test',
        ]);

        $response->assertForbidden();
    }
}