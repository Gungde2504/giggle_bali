<?php

namespace Tests\Feature\Production;

use App\Enums\Role;
use App\Models\Product;
use App\Models\ProductionPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductionPlanManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_produksi_can_create_production_plan(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($staff)->post(route('production.plans.store'), [
            'product_id' => $product->id,
            'planned_quantity' => 20,
            'planned_date' => now()->addDay()->toDateString(),
            'notes' => 'Untuk weekend',
        ]);

        $response->assertRedirect(route('production.plans.index'));
        $this->assertDatabaseHas('production_plans', ['product_id' => $product->id, 'planned_quantity' => 20]);
    }

    public function test_staff_produksi_can_update_production_plan(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $product = Product::factory()->create();
        $plan = ProductionPlan::create([
            'product_id' => $product->id,
            'planned_quantity' => 10,
            'planned_date' => now()->addDay()->toDateString(),
            'created_by' => $staff->id,
        ]);

        $response = $this->actingAs($staff)->put(route('production.plans.update', $plan), [
            'product_id' => $product->id,
            'planned_quantity' => 15,
            'planned_date' => $plan->planned_date->toDateString(),
        ]);

        $response->assertRedirect(route('production.plans.index'));
        $this->assertDatabaseHas('production_plans', ['id' => $plan->id, 'planned_quantity' => 15]);
    }

    #[DataProvider('nonProductionRoleProvider')]
    public function test_non_production_role_is_forbidden(Role $role): void
    {
        $user = User::factory()->role($role)->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->post(route('production.plans.store'), [
            'product_id' => $product->id,
            'planned_quantity' => 5,
            'planned_date' => now()->toDateString(),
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