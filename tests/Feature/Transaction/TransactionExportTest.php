<?php

namespace Tests\Feature\Transaction;

use App\Enums\Role;
use App\Models\Product;
use App\Models\User;
use App\Services\Simulation\TransactionSimulatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * FR-14: export PDF & Excel daftar transaksi - hanya untuk Owner/Manager
 * seperti halaman listnya sendiri (lihat TransactionViewingTest).
 */
class TransactionExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_export_transactions_as_pdf(): void
    {
        $owner = User::factory()->role(Role::Owner)->create();
        Product::factory()->count(2)->create(['is_active' => true]);
        (new TransactionSimulatorService)->run();

        $response = $this->actingAs($owner)->get(route('owner.transactions.export.pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_owner_can_export_transactions_as_excel(): void
    {
        $owner = User::factory()->role(Role::Owner)->create();
        Product::factory()->count(2)->create(['is_active' => true]);
        (new TransactionSimulatorService)->run();

        $response = $this->actingAs($owner)->get(route('owner.transactions.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    #[DataProvider('nonOwnerRoleProvider')]
    public function test_non_owner_role_is_forbidden_from_exporting_transactions(Role $role): void
    {
        $user = User::factory()->role($role)->create();

        $this->actingAs($user)->get(route('owner.transactions.export.pdf'))->assertForbidden();
        $this->actingAs($user)->get(route('owner.transactions.export.excel'))->assertForbidden();
    }

    public static function nonOwnerRoleProvider(): array
    {
        return [
            'staff_produksi' => [Role::StaffProduksi],
            'staff_gudang' => [Role::StaffGudang],
        ];
    }
}
