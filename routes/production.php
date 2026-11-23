<?php

use App\Http\Controllers\Production\RecipeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staff_produksi'])
    ->prefix('produksi')
    ->name('production.')
    ->group(function () {
        Route::get('recipes', [RecipeController::class, 'index'])->name('recipes.index');
        Route::get('recipes/{product}/create', [RecipeController::class, 'create'])->name('recipes.create');
        Route::post('recipes/{product}', [RecipeController::class, 'store'])->name('recipes.store');
        Route::get('recipes/{product}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
        Route::put('recipes/{product}', [RecipeController::class, 'update'])->name('recipes.update');

        // Route modul Produksi lain (Rencana, Hasil, Waste) ditambahkan di tahap modul masing-masing.
    });