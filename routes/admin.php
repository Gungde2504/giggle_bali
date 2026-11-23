<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin_kasir'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Route modul Admin ditambahkan di Tahap 3 (Menu, Kategori, Transaksi).
    });
