<?php

namespace App\View\Composers;

use App\Enums\PurchaseOrderStatus;
use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\ProductionRecord;
use App\Models\PurchaseOrder;
use Illuminate\View\View;

/**
 * Menyuplai badge angka & info card sidebar per role (FR tidak berubah,
 * murni agregasi tampilan) - query ringan, read-only, bukan aturan bisnis.
 */
class SidebarComposer
{
    public function compose(View $view): void
    {
        $role = auth()->user()?->role;

        [$badges, $highlight] = match ($role) {
            Role::StaffGudang => $this->forStaffGudang(),
            Role::StaffProduksi => $this->forStaffProduksi(),
            Role::Owner => $this->forOwner(),
            default => [[], null],
        };

        $view->with('sidebarBadges', $badges);
        $view->with('sidebarHighlight', $highlight);
    }

    private function forStaffGudang(): array
    {
        $lowStock = Ingredient::active()->lowStock()->count();
        $pendingPo = PurchaseOrder::whereIn('status', [
            PurchaseOrderStatus::Ordered,
            PurchaseOrderStatus::PartiallyReceived,
        ])->count();

        return [
            [
                'warehouse.ingredients.index' => $lowStock,
                'warehouse.purchase-orders.index' => $pendingPo,
            ],
            [
                'label' => 'Stok Menipis',
                'value' => $lowStock,
                'description' => 'Bahan baku yang sudah di/bawah batas minimum.',
                'route' => 'warehouse.ingredients.index',
                'cta' => 'Lihat Bahan Baku',
            ],
        ];
    }

    private function forStaffProduksi(): array
    {
        $todayRecords = ProductionRecord::whereDate('produced_at', today())->count();

        return [
            ['production.records.index' => $todayRecords],
            [
                'label' => 'Hasil Produksi Hari Ini',
                'value' => $todayRecords,
                'description' => 'Catatan hasil produksi yang sudah dibuat hari ini.',
                'route' => 'production.records.index',
                'cta' => 'Lihat Hasil Produksi',
            ],
        ];
    }

    private function forOwner(): array
    {
        $lowStock = Ingredient::active()->lowStock()->count();

        return [
            [],
            [
                'label' => 'Stok Menipis',
                'value' => $lowStock,
                'description' => 'Pantau bahan baku yang perlu segera dipesan ulang.',
                'route' => 'owner.reports.inventory',
                'cta' => 'Lihat Laporan',
            ],
        ];
    }
}
