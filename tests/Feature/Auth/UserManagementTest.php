<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-03: Owner/Manager mengelola akun pengguna. Tidak ada self-signup
 * (lihat RegistrationDisabledTest), akun hanya dibuat lewat modul ini.
 */
class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::factory()->role(Role::Owner)->create();
    }

    public function test_owner_can_view_user_list(): void
    {
        $owner = $this->owner();
        User::factory()->role(Role::StaffGudang)->create(['name' => 'Gudang Satu']);

        $response = $this->actingAs($owner)->get(route('owner.users.index'));

        $response->assertOk();
        $response->assertSee('Gudang Satu');
    }

    public function test_owner_can_create_user(): void
    {
        $owner = $this->owner();

        $response = $this->actingAs($owner)->post(route('owner.users.store'), [
            'name' => 'Gudang Baru',
            'email' => 'gudang.baru@gigglebali.test',
            'role' => Role::StaffGudang->value,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('owner.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'gudang.baru@gigglebali.test',
            'role' => Role::StaffGudang->value,
        ]);
    }

    public function test_creating_user_requires_valid_role(): void
    {
        $owner = $this->owner();

        $response = $this->actingAs($owner)->post(route('owner.users.store'), [
            'name' => 'Role Salah',
            'email' => 'role.salah@gigglebali.test',
            'role' => 'manager_umum',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'role.salah@gigglebali.test']);
    }

    public function test_owner_can_update_user_role(): void
    {
        $owner = $this->owner();
        $staff = User::factory()->role(Role::StaffGudang)->create();

        $response = $this->actingAs($owner)->put(route('owner.users.update', $staff), [
            'name' => $staff->name,
            'email' => $staff->email,
            'role' => Role::StaffProduksi->value,
        ]);

        $response->assertRedirect(route('owner.users.index'));
        $this->assertSame(Role::StaffProduksi, $staff->fresh()->role);
    }

    public function test_owner_can_delete_another_user(): void
    {
        $owner = $this->owner();
        $staff = User::factory()->role(Role::StaffGudang)->create();

        $response = $this->actingAs($owner)->delete(route('owner.users.destroy', $staff));

        $response->assertRedirect(route('owner.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
    }

    public function test_owner_cannot_delete_own_account(): void
    {
        $owner = $this->owner();

        $response = $this->actingAs($owner)->delete(route('owner.users.destroy', $owner));

        $response->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $owner->id]);
    }

    public function test_non_owner_cannot_create_user(): void
    {
        $staff = User::factory()->role(Role::StaffGudang)->create();

        $response = $this->actingAs($staff)->post(route('owner.users.store'), [
            'name' => 'Percobaan',
            'email' => 'percobaan@gigglebali.test',
            'role' => Role::StaffGudang->value,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'percobaan@gigglebali.test']);
    }
}
