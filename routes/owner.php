<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        // Route modul Owner ditambahkan di Tahap 3 (Dashboard, User Management).
    });
