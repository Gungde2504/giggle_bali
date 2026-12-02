<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Route generik "dashboard" (dipakai sebagai target redirect pasca-login
 * bawaan Breeze) harus meneruskan tiap role ke dashboard miliknya sendiri.
 */
class DashboardRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_is_redirected_to_owner_dashboard(): void
    {
        $owner = User::factory()->role(Role::Owner)->create();

        $this->actingAs($owner)->get(route('dashboard'))->assertRedirect(route('owner.dashboard'));
    }

    public function test_staff_produksi_is_redirected_to_production_dashboard(): void
    {
        $staff = User::factory()->role(Role::StaffProduksi)->create();

        $this->actingAs($staff)->get(route('dashboard'))->assertRedirect(route('production.dashboard'));
    }

    public function test_staff_gudang_is_redirected_to_warehouse_dashboard(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();

        $this->actingAs($staff)->get(route('dashboard'))->assertRedirect(route('warehouse.dashboard'));
    }
}
