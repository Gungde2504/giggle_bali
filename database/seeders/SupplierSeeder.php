<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

/**
 * SEEDER-STAFF-GUDANG.md Bagian 1: master pemasok. Kolom "Kategori Bahan
 * yang Dipasok" di dokumen hanya dokumentasi (tidak ada kolom untuk itu di
 * tabel suppliers) - tidak disimpan ke database.
 */
class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['name' => 'CV Kopi Nusantara Bali', 'contact_person' => 'Pak Wayan', 'phone' => '081234500001'],
            ['name' => 'UD Dairy Segar Denpasar', 'contact_person' => 'Bu Komang', 'phone' => '081234500002'],
            ['name' => 'Toko Sirup & Perasa Giggle', 'contact_person' => 'Pak Made', 'phone' => '081234500003'],
            ['name' => 'Pasar Buah Segar Badung', 'contact_person' => 'Bu Ayu', 'phone' => '081234500004'],
            ['name' => 'Distributor Gelato Paste Bali', 'contact_person' => 'Pak Putu', 'phone' => '081234500005'],
            ['name' => 'CV Kemasan Praktis', 'contact_person' => 'Bu Sri', 'phone' => '081234500006'],
            // SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian A.5: dulu dicatat sebagai
            // pemasok "Adonan Croissant/Cinnamon Roll/Cookies Beku" - sekarang adonan
            // dibuat sendiri (lihat LegacyIngredientCleanupSeeder), jadi pemasok ini
            // seharusnya memasok bahan dasar baking (Tepung Terigu Protein Tinggi,
            // Mentega Tawar, Ragi Instan, dst) + Biscof Spread/Choco Chip yang masih dibeli jadi.
            ['name' => 'Bakery Supply Denpasar', 'contact_person' => 'Pak Agus', 'phone' => '081234500007'],
            ['name' => 'Depo Air Mineral Giggle', 'contact_person' => 'Pak Nyoman', 'phone' => '081234500008'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(
                ['name' => $supplier['name']],
                [
                    'contact_person' => $supplier['contact_person'],
                    'phone' => $supplier['phone'],
                ],
            );
        }
    }
}
