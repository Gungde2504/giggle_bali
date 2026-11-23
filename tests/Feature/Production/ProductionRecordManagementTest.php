<?php

namespace Tests\Feature\Production;

use App\Enums\Role;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionRecordManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_produksi_can_record_production_result(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($staff)->post(route('production.records.store'), [
            'product_id' => $product->id,
            'quantity_produced' => 12,
            'notes' => 'Batch pagi',
        ]);

        $response->assertRedirect(route('production.records.index'));
        $this->assertDatabaseHas('production_records', [
            'product_id' => $product->id,
            'quantity_produced' => 12,
            'recorded_by' => $staff->id,
        ]);
    }

    public function test_non_production_role_is_forbidden(): void
    {
        $user = User::factory()->role(Role::StaffGudang)->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)->post(route('production.records.store'), [
            'product_id' => $product->id,
            'quantity_produced' => 5,
        ]);

        $response->assertForbidden();
    }
}