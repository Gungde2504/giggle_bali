<?php

use App\Enums\Role;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Giggle Bali adalah tool internal (bukan produk publik) - tidak perlu
// landing page marketing terpisah di "/". Arahkan ke dashboard kalau sudah
// login, atau ke halaman login kalau belum - jangan tampilkan scaffold
// Laravel bawaan (welcome.blade.php).
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Titik landing generik pasca-login (dipakai oleh alur Breeze bawaan di
// app/Http/Controllers/Auth/*, selalu lewat nama route "dashboard" ini -
// jangan dihapus walau tiap role sudah punya dashboard sendiri). Semua
// role kini punya dashboard masing-masing di routes/{owner,production,
// warehouse}.php; route ini hanya meneruskan ke dashboard role yang benar.
Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        Role::Owner => redirect()->route('owner.dashboard'),
        Role::StaffProduksi => redirect()->route('production.dashboard'),
        Role::StaffGudang => redirect()->route('warehouse.dashboard'),
        default => view('dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
