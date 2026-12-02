<?php

use App\Http\Controllers\Production\DashboardController;
use App\Http\Controllers\Production\IngredientUsageController;
use App\Http\Controllers\Production\ProductionRecordController;
use App\Http\Controllers\Production\RecipeController;
use App\Http\Controllers\Production\WasteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staff_produksi'])
    ->prefix('produksi')
    ->name('production.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('recipes', [RecipeController::class, 'index'])->name('recipes.index');
        Route::get('recipes/{product}/create', [RecipeController::class, 'create'])->name('recipes.create');
        Route::post('recipes/{product}', [RecipeController::class, 'store'])->name('recipes.store');
        Route::get('recipes/{product}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
        Route::put('recipes/{product}', [RecipeController::class, 'update'])->name('recipes.update');

        Route::resource('records', ProductionRecordController::class)->only(['index', 'create', 'store']);
        Route::get('records/export/excel', [ProductionRecordController::class, 'exportExcel'])->name('records.export.excel');

        Route::resource('ingredient-usages', IngredientUsageController::class)->only(['index', 'create', 'store']);
        Route::get('ingredient-usages/export/excel', [IngredientUsageController::class, 'exportExcel'])->name('ingredient-usages.export.excel');

        Route::resource('waste', WasteController::class)->only(['index', 'create', 'store']);
        Route::get('waste/export/excel', [WasteController::class, 'exportExcel'])->name('waste.export.excel');
    });