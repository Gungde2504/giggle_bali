<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staff_produksi'])
    ->prefix('produksi')
    ->name('production.')
    ->group(function () {
        // Route modul Produksi ditambahkan di Tahap 3 (Resep, Rencana, Hasil, Waste).
    });
