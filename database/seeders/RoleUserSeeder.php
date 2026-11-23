<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleUserSeeder extends Seeder
{
    /**
     * Seed satu user dummy per role agar tiap role bisa langsung login untuk pengujian.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Owner Giggle Bali', 'email' => 'owner@gigglebali.test', 'role' => Role::Owner],
            ['name' => 'Admin Kasir', 'email' => 'admin@gigglebali.test', 'role' => Role::AdminKasir],
            ['name' => 'Staff Produksi', 'email' => 'produksi@gigglebali.test', 'role' => Role::StaffProduksi],
            ['name' => 'Staff Gudang', 'email' => 'gudang@gigglebali.test', 'role' => Role::StaffGudang],
        ];

        foreach ($users as $user) {
            User::factory()->role($user['role'])->create([
                'name' => $user['name'],
                'email' => $user['email'],
            ]);
        }
    }
}
