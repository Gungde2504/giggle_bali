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
 * FR-14: Owner/Manager melihat daftar dan detail transaksi dummy.
 * View belum dibuat (fokus backend dulu) - test ini hanya menguji
 * otorisasi role, bukan hasil render halaman.
 */
class TransactionViewingTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('nonOwnerRoleProvider')]
    public function test_non_owner_role_is_forbidden_from_viewing_transaction_list(Role $role): void
    {
        $user = User::factory()->role($role)->create();

        $response = $this->actingAs($user)->get(route('owner.transactions.index'));

        $response->assertForbidden();
    }

    #[DataProvider('nonOwnerRoleProvider')]
    public function test_non_owner_role_is_forbidden_from_viewing_transaction_detail(Role $role): void
    {
        $user = User::factory()->role($role)->create();
        Product::factory()->count(2)->create(['is_active' => true]);
        (new TransactionSimulatorService)->run();
        $transaction = Transaction::first();

        $response = $this->actingAs($user)->get(route('owner.transactions.show', $transaction));

        $response->assertForbidden();
    }

    public static function nonOwnerRoleProvider(): array
    {
        return [
            'staff_produksi' => [Role::StaffProduksi],
            'staff_gudang' => [Role::StaffGudang],
        ];
    }
}
