<?php

use App\Http\Controllers\Warehouse\DashboardController;
use App\Http\Controllers\Warehouse\GoodsReceiptController;
use App\Http\Controllers\Warehouse\IngredientController;
use App\Http\Controllers\Warehouse\PurchaseOrderController;
use App\Http\Controllers\Warehouse\StockCardController;
use App\Http\Controllers\Warehouse\StockMovementController;
use App\Http\Controllers\Warehouse\StockOpnameController;
use App\Http\Controllers\Warehouse\SupplierController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staff_gudang'])
    ->prefix('gudang')
    ->name('warehouse.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('ingredients', IngredientController::class)->except(['destroy', 'show']);
        Route::patch('ingredients/{ingredient}/toggle-active', [IngredientController::class, 'toggleActive'])->name('ingredients.toggle-active');
        Route::get('ingredients/export/excel', [IngredientController::class, 'exportExcel'])->name('ingredients.export.excel');

        Route::get('stock-movements', [StockMovementController::class, 'index'])->name('stock-movements.index');
        Route::get('stock-movements/export/pdf', [StockMovementController::class, 'exportPdf'])->name('stock-movements.export.pdf');
        Route::get('stock-movements/export/excel', [StockMovementController::class, 'exportExcel'])->name('stock-movements.export.excel');

        Route::get('stock-cards', [StockCardController::class, 'index'])->name('stock-cards.index');
        Route::get('stock-cards/{ingredient}', [StockCardController::class, 'show'])->name('stock-cards.show');
        Route::get('stock-cards/{ingredient}/export/pdf', [StockCardController::class, 'exportPdf'])->name('stock-cards.export.pdf');
        Route::get('stock-cards/{ingredient}/export/excel', [StockCardController::class, 'exportExcel'])->name('stock-cards.export.excel');

        Route::resource('stock-opnames', StockOpnameController::class)->only(['index', 'create', 'store']);
        Route::get('stock-opnames/export/pdf', [StockOpnameController::class, 'exportPdf'])->name('stock-opnames.export.pdf');
        Route::get('stock-opnames/export/excel', [StockOpnameController::class, 'exportExcel'])->name('stock-opnames.export.excel');

        Route::resource('suppliers', SupplierController::class)->except(['show']);
        Route::get('suppliers/export/excel', [SupplierController::class, 'exportExcel'])->name('suppliers.export.excel');

        Route::resource('purchase-orders', PurchaseOrderController::class)
            ->parameters(['purchase-orders' => 'purchaseOrder'])
            ->only(['index', 'create', 'store', 'show']);
        Route::get('purchase-orders/export/excel', [PurchaseOrderController::class, 'exportExcel'])->name('purchase-orders.export.excel');
        Route::get('purchase-orders/{purchaseOrder}/export/pdf', [PurchaseOrderController::class, 'exportPdf'])->name('purchase-orders.export.pdf');
        Route::patch('purchase-orders/{purchaseOrder}/mark-ordered', [PurchaseOrderController::class, 'markAsOrdered'])->name('purchase-orders.mark-ordered');
        Route::patch('purchase-orders/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->name('purchase-orders.cancel');

        Route::get('purchase-orders/{purchaseOrder}/goods-receipts/create', [GoodsReceiptController::class, 'create'])->name('goods-receipts.create');
        Route::post('purchase-orders/{purchaseOrder}/goods-receipts', [GoodsReceiptController::class, 'store'])->name('goods-receipts.store');
    });