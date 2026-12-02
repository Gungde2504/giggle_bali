<?php

namespace Tests\Feature\Production;

use App\Enums\Role;
use App\Models\Product;
use App\Models\User;
use App\Models\WasteRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WasteExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_produksi_can_export_waste_as_excel(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();
        $product = Product::factory()->create();
        WasteRecord::create([
            'product_id' => $product->id,
            'quantity' => 1.5,
            'reason' => 'Gosong',
            'recorded_by' => $staff->id,
            'wasted_at' => now(),
        ]);

        $response = $this->actingAs($staff)->get(route('production.waste.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_non_production_role_is_forbidden_from_exporting_waste(): void
    {
        $user = User::factory()->role(Role::StaffGudang)->create();

        $this->actingAs($user)->get(route('production.waste.export.excel'))->assertForbidden();
    }
}
