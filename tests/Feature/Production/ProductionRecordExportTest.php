<?php

namespace Tests\Feature\Production;

use App\Enums\Role;
use App\Models\Product;
use App\Models\ProductionRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionRecordExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_produksi_can_export_production_records_as_excel(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $product = Product::factory()->create();
        ProductionRecord::create([
            'product_id' => $product->id,
            'quantity_produced' => 10,
            'produced_at' => now(),
            'recorded_by' => $staff->id,
        ]);

        $response = $this->actingAs($staff)->get(route('production.records.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_non_production_role_is_forbidden_from_exporting_production_records(): void
    {
        $user = User::factory()->role(Role::StaffGudang)->create();

        $this->actingAs($user)->get(route('production.records.export.excel'))->assertForbidden();
    }
}
