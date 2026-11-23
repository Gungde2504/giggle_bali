<?php

use App\Http\Controllers\Owner\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::resource('users', UserManagementController::class)->except(['show']);

        // Route modul Owner lain (Dashboard, dsb.) ditambahkan di tahap modul masing-masing.
    });
