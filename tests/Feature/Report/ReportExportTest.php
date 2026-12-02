<?php

namespace Tests\Feature\Report;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Export PDF & Excel untuk Laporan Penjualan/Persediaan/Produksi
 * (FR-38-FR-42) - sama-sama hanya untuk Owner/Manager seperti halaman
 * laporannya sendiri (lihat ReportAccessTest).
 */
class ReportExportTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('reportRouteProvider')]
    public function test_owner_can_export_report_as_pdf(string $routeName): void
    {
        $owner = User::factory()->role(Role::Owner)->create();

        $response = $this->actingAs($owner)->get(route($routeName.'.export.pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    #[DataProvider('reportRouteProvider')]
    public function test_owner_can_export_report_as_excel(string $routeName): void
    {
        $owner = User::factory()->role(Role::Owner)->create();

        $response = $this->actingAs($owner)->get(route($routeName.'.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    #[DataProvider('reportAndRoleCombinationProvider')]
    public function test_non_owner_role_is_forbidden_from_exporting_report(string $routeName, Role $role): void
    {
        $user = User::factory()->role($role)->create();

        $pdfResponse = $this->actingAs($user)->get(route($routeName.'.export.pdf'));
        $excelResponse = $this->actingAs($user)->get(route($routeName.'.export.excel'));

        $pdfResponse->assertForbidden();
        $excelResponse->assertForbidden();
    }

    public static function reportRouteProvider(): array
    {
        return [
            'sales' => ['owner.reports.sales'],
            'inventory' => ['owner.reports.inventory'],
            'production' => ['owner.reports.production'],
            'reconciliation' => ['owner.reports.reconciliation'],
        ];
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
