<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin_kasir'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('menu', MenuController::class)
            ->parameters(['menu' => 'product'])
            ->except(['destroy', 'show']);

        Route::patch('menu/{product}/toggle-active', [MenuController::class, 'toggleActive'])
            ->name('menu.toggle-active');

        Route::post('menu-categories', [CategoryController::class, 'store'])
            ->name('menu-categories.store');

        Route::put('menu-categories/{category}', [CategoryController::class, 'update'])
            ->name('menu-categories.update');

        Route::delete('menu-categories/{category}', [CategoryController::class, 'destroy'])
            ->name('menu-categories.destroy');

        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

        // Route modul Admin lain (Dashboard) ditambahkan di tahap modul masing-masing.
    });