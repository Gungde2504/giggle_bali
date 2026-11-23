<?php

use App\Http\Controllers\Warehouse\IngredientController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staff_gudang'])
    ->prefix('gudang')
    ->name('warehouse.')
    ->group(function () {
        Route::resource('ingredients', IngredientController::class)->except(['destroy', 'show']);
        Route::patch('ingredients/{ingredient}/toggle-active', [IngredientController::class, 'toggleActive'])->name('ingredients.toggle-active');

        // Route modul Gudang lain (Supplier, PO, Penerimaan, Stok) ditambahkan di tahap modul masing-masing.
    });