<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staff_gudang'])
    ->prefix('gudang')
    ->name('warehouse.')
    ->group(function () {
        // Route modul Gudang ditambahkan di Tahap 3 (Bahan, Supplier, PO, Stok).
    });
