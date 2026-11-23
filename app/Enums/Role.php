<?php

namespace App\Enums;

enum Role: string
{
    case Owner = 'owner';
    case AdminKasir = 'admin_kasir';
    case StaffProduksi = 'staff_produksi';
    case StaffGudang = 'staff_gudang';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Owner / Manager',
            self::AdminKasir => 'Admin / Kasir',
            self::StaffProduksi => 'Staff Produksi',
            self::StaffGudang => 'Staff Gudang',
        };
    }
}
