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
// app/Http/Controllers/Auth/*). Owner sudah punya dashboard sendiri di
// routes/owner.php (struktur-folder §2 & §5); role lain menyusul di
// langkah Tahap 5 berikutnya dan untuk sementara tetap memakai tampilan
// generik ini supaya tidak ada regresi.
Route::get('/dashboard', function () {
    if (auth()->user()->role === Role::Owner) {
        return redirect()->route('owner.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
