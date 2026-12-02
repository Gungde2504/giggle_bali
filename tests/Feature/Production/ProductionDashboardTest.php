<?php

namespace Tests\Feature\Production;

use App\Enums\Role;
use App\Models\Product;
use App\Models\ProductionRecord;
use App\Models\User;
use App\Models\WasteRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_produksi_can_view_dashboard(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $product = Product::factory()->create();

        ProductionRecord::create([
            'product_id' => $product->id,
            'quantity_produced' => 10,
            'produced_at' => now(),
            'recorded_by' => $staff->id,
        ]);

        WasteRecord::create([
            'product_id' => $product->id,
            'quantity' => 1.5,
            'reason' => 'Gosong',
            'recorded_by' => $staff->id,
            'wasted_at' => now(),
        ]);

        $response = $this->actingAs($staff)->get(route('production.dashboard'));

        $response->assertOk();
        $response->assertSee($product->name);
    }

    public function test_non_production_role_is_forbidden(): void
    {
        $user = User::factory()->role(Role::StaffGudang)->create();

        $this->actingAs($user)->get(route('production.dashboard'))->assertForbidden();
    }
}
