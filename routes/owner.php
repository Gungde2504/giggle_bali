<?php

use App\Http\Controllers\Owner\CategoryController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\MenuController;
use App\Http\Controllers\Owner\TransactionController;
use App\Http\Controllers\Owner\UserManagementController;
use App\Http\Controllers\Report\InventoryReportController;
use App\Http\Controllers\Report\ProductionReportController;
use App\Http\Controllers\Report\SalesReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', UserManagementController::class)->except(['show']);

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

        Route::get('reports/sales', [SalesReportController::class, 'index'])->name('reports.sales');
        Route::get('reports/inventory', [InventoryReportController::class, 'index'])->name('reports.inventory');
        Route::get('reports/production', [ProductionReportController::class, 'index'])->name('reports.production');
    });