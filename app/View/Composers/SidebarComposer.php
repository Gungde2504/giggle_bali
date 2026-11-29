<?php

namespace App\View\Composers;

use App\Enums\PurchaseOrderStatus;
use App\Enums\Role;
use App\Models\Ingredient;
use App\Models\ProductionPlan;
use App\Models\PurchaseOrder;
use App\Models\Transaction;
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
            Role::AdminKasir => $this->forAdminKasir(),
            Role::StaffGudang => $this->forStaffGudang(),
            Role::StaffProduksi => $this->forStaffProduksi(),
            Role::Owner => $this->forOwner(),
            default => [[], null],
        };

        $view->with('sidebarBadges', $badges);
        $view->with('sidebarHighlight', $highlight);
    }

    private function forAdminKasir(): array
    {
        $todayTransactions = Transaction::whereDate('transacted_at', today())->count();

        return [
            ['admin.transactions.index' => $todayTransactions],
            [
                'label' => 'Transaksi Hari Ini',
                'value' => $todayTransactions,
                'description' => 'Simulasi transaksi POS berjalan otomatis lewat scheduler.',
                'route' => 'admin.transactions.index',
                'cta' => 'Lihat Transaksi',
            ],
        ];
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
        $todayPlans = ProductionPlan::whereDate('planned_date', today())->count();

        return [
            ['production.plans.index' => $todayPlans],
            [
                'label' => 'Rencana Hari Ini',
                'value' => $todayPlans,
                'description' => 'Rencana produksi yang dijadwalkan untuk hari ini.',
                'route' => 'production.plans.index',
                'cta' => 'Lihat Rencana',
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
