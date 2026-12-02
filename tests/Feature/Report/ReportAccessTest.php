<?php

namespace Tests\Feature\Report;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * FR-38-FR-42, ALUR §13: laporan lintas-modul hanya untuk Owner/Manager.
 * View belum dibuat (fokus backend) - test ini hanya menguji otorisasi.
 */
class ReportAccessTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('reportAndRoleCombinationProvider')]
    public function test_non_owner_role_is_forbidden_from_report(string $routeName, Role $role): void
    {
        $user = User::factory()->role($role)->create();

        $response = $this->actingAs($user)->get(route($routeName));

        $response->assertForbidden();
    }

    public static function reportAndRoleCombinationProvider(): array
    {
        $routes = ['owner.reports.sales', 'owner.reports.inventory', 'owner.reports.production', 'owner.reports.reconciliation'];
        $roles = [Role::StaffProduksi, Role::StaffGudang];

        $combinations = [];
        foreach ($routes as $routeName) {
            foreach ($roles as $role) {
                $combinations["{$routeName}-{$role->value}"] = [$routeName, $role];
            }
        }

        return $combinations;
    }
}