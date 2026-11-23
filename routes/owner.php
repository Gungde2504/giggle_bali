<?php

use App\Http\Controllers\Owner\UserManagementController;
use App\Http\Controllers\Report\InventoryReportController;
use App\Http\Controllers\Report\ProductionReportController;
use App\Http\Controllers\Report\SalesReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::resource('users', UserManagementController::class)->except(['show']);

        Route::get('reports/sales', [SalesReportController::class, 'index'])->name('reports.sales');
        Route::get('reports/inventory', [InventoryReportController::class, 'index'])->name('reports.inventory');
        Route::get('reports/production', [ProductionReportController::class, 'index'])->name('reports.production');

        // Route modul Owner lain (Dashboard ringkasan) ditambahkan di tahap Frontend.
    });