<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * FR-02: sistem membatasi halaman dan tindakan berdasarkan role.
 * Dites lewat route owner.users.index karena ini satu-satunya route
 * per-role yang sudah terisi pada modul Auth & Role.
 */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('owner.users.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_owner_can_access_owner_route(): void
    {
        $owner = User::factory()->role(Role::Owner)->create();

        $response = $this->actingAs($owner)->get(route('owner.users.index'));

        $response->assertOk();
    }

    #[DataProvider('nonOwnerRoleProvider')]
    public function test_non_owner_role_is_forbidden_from_owner_route(Role $role): void
    {
        $user = User::factory()->role($role)->create();

        $response = $this->actingAs($user)->get(route('owner.users.index'));

        $response->assertForbidden();
    }

    public static function nonOwnerRoleProvider(): array
    {
        return [
            'admin_kasir' => [Role::AdminKasir],
            'staff_produksi' => [Role::StaffProduksi],
            'staff_gudang' => [Role::StaffGudang],
        ];
    }
}
