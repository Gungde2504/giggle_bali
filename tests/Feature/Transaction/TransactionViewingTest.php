<?php

namespace Tests\Feature\Transaction;

use App\Enums\Role;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Simulation\TransactionSimulatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * FR-14: Admin/Kasir melihat daftar dan detail transaksi dummy.
 * View belum dibuat (fokus backend dulu) - test ini hanya menguji
 * otorisasi role, bukan hasil render halaman.
 */
class TransactionViewingTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('nonAdminRoleProvider')]
    public function test_non_admin_kasir_role_is_forbidden_from_viewing_transaction_list(Role $role): void
    {
        $user = User::factory()->role($role)->create();

        $response = $this->actingAs($user)->get(route('admin.transactions.index'));

        $response->assertForbidden();
    }

    #[DataProvider('nonAdminRoleProvider')]
    public function test_non_admin_kasir_role_is_forbidden_from_viewing_transaction_detail(Role $role): void
    {
        $user = User::factory()->role($role)->create();
        Product::factory()->count(2)->create(['is_active' => true]);
        (new TransactionSimulatorService)->run();
        $transaction = Transaction::first();

        $response = $this->actingAs($user)->get(route('admin.transactions.show', $transaction));

        $response->assertForbidden();
    }

    public static function nonAdminRoleProvider(): array
    {
        return [
            'owner' => [Role::Owner],
            'staff_produksi' => [Role::StaffProduksi],
            'staff_gudang' => [Role::StaffGudang],
        ];
    }
}