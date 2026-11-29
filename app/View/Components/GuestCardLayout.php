<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Layout kartu tunggal untuk halaman auth sekunder (lupa kata sandi). Dibuat
 * terpisah dari GuestLayout (dipakai reset-password/verify-email/confirm-
 * password) supaya redesign halaman ini tidak mengubah tampilan 3 halaman
 * lain yang tidak diminta.
 */
class GuestCardLayout extends Component
{
    public function __construct(
        public string $icon = 'key',
        public string $title = 'Lupa Kata Sandi?',
        public string $description = 'Tidak masalah. Masukkan email akun Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi. Tautan berlaku 60 menit.',
    ) {
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.guest-card');
    }
}
