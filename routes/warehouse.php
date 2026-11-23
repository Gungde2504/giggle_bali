<?php

use App\Http\Controllers\Warehouse\IngredientController;
use App\Http\Controllers\Warehouse\StockCardController;
use App\Http\Controllers\Warehouse\StockMovementController;
use App\Http\Controllers\Warehouse\StockOpnameController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staff_gudang'])
    ->prefix('gudang')
    ->name('warehouse.')
    ->group(function () {
        Route::resource('ingredients', IngredientController::class)->except(['destroy', 'show']);
        Route::patch('ingredients/{ingredient}/toggle-active', [IngredientController::class, 'toggleActive'])->name('ingredients.toggle-active');

        Route::get('stock-movements', [StockMovementController::class, 'index'])->name('stock-movements.index');

        Route::get('stock-cards', [StockCardController::class, 'index'])->name('stock-cards.index');
        Route::get('stock-cards/{ingredient}', [StockCardController::class, 'show'])->name('stock-cards.show');

        Route::resource('stock-opnames', StockOpnameController::class)->only(['index', 'create', 'store']);

        // Route modul Gudang lain (Supplier, PO, Penerimaan) ditambahkan di tahap modul masing-masing.
    });