import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                // Inter diganti Plus Jakarta Sans di semua role (bukan cuma halaman login) -
                // Inter terasa kaku/korporat untuk brand coffee shop, Plus Jakarta Sans lebih
                // hangat tanpa kehilangan keterbacaan (rekomendasi ui-ux-pro-max: "modern
                // alternative to Inter" untuk admin dashboard/SaaS).
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                brand: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                surface: '#FFFFFF',
                page: '#F8FAFC',
                brand: {
                    DEFAULT: '#3B82F6',
                    glow: 'rgba(59, 130, 246, 0.22)',
                    strong: '#1D4ED8',
                },
                indigo: '#6366F1',
                accent: '#8B5CF6',
                ink: '#0F172A',
                subtle: '#64748B',
                line: '#E2E8F0',
                success: '#16A34A',
                warning: '#D97706',
                danger: '#DC2626',
                // Aksen khusus role Admin/Kasir (bukan brand global) - dipakai kondisional
                // berdasarkan role user yang login, lihat komponen sidebar/topbar/stat-card/
                // primary-button. Role lain tetap pakai `brand` biru-ungu seperti biasa.
                admin: {
                    DEFAULT: '#059669',
                    strong: '#047857',
                },
            },
            backgroundImage: {
                // 2 titik warna biru yang berdekatan (bukan 3-stop gelap->terang) supaya
                // transisinya halus/subtle, bukan kontras tinggi.
                'gradient-primary': 'linear-gradient(135deg, #2563EB 0%, #3B82F6 100%)',
                'gradient-hero': 'radial-gradient(120% 120% at 20% 25%, rgba(191, 219, 254, 0.55) 0%, rgba(191, 219, 254, 0) 45%), linear-gradient(135deg, #1E3A8A 0%, #2563EB 55%, #60A5FA 100%)',
                // 3 gradient hijau role Admin/Kasir, pengganti gradient-primary biru-ungu
                // khusus untuk chrome & aksi utama di halaman role ini.
                'gradient-admin': 'linear-gradient(135deg, #10B981 0%, #059669 50%, #047857 100%)',
                // Gradient 2 warna per jenis aksi tabel (tambah/edit/aktifkan = hijau,
                // edit/lihat = biru, nonaktifkan = kuning, hapus = merah) - dipakai di
                // tombol aksi ikon pada tabel Menu & Transaksi role Admin.
                // Stop gradient sengaja dipakai yang cukup gelap di kedua ujung (bukan
                // mulai dari warna pastel terang) supaya teks putih di atasnya tetap
                // kontras AA, baik di tombol aksi maupun status-badge yang memakainya.
                'gradient-add': 'linear-gradient(135deg, #10B981 0%, #047857 100%)',
                'gradient-edit': 'linear-gradient(135deg, #3B82F6 0%, #2563EB 100%)',
                'gradient-warn': 'linear-gradient(135deg, #F59E0B 0%, #B45309 100%)',
                'gradient-danger': 'linear-gradient(135deg, #EF4444 0%, #B91C1C 100%)',
            },
            boxShadow: {
                // Soft Glow Shadow, berjenjang 4 tingkat (lihat docs/desain.md §2
                // "Prinsip Penggunaan Glow"). Tiap tingkat 2 lapis - lapis besar bertint
                // warna brand (identitas glow) + lapis kecil netral rgba(15,23,42,...)
                // sebagai "contact shadow" supaya elemen tetap terasa berpijak, bukan
                // melayang dalam kabut biru. Blur & offset mengikuti skala "Dimensional
                // Layering", opacity 15-25% mengikuti "Soft UI Evolution" (ui-ux-pro-max
                // --domain style), bukan ditebak manual.

                // Tingkat 3: Card/Form (KPI card, card konten, wrapper form).
                card: '0 2px 4px rgba(15, 23, 42, 0.03), 0 12px 28px -10px rgba(59, 130, 246, 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.6)',

                // Tingkat 2: Modal/Popup - paling terlihat di antara grup non-button
                // karena harus "mengambang" jelas di atas overlay gelap.
                modal: '0 24px 48px -12px rgba(59, 130, 246, 0.16), 0 8px 20px -8px rgba(15, 23, 42, 0.12)',

                // Tingkat 4: Dropdown/Kalender - paling tipis, karena ukurannya kecil
                // dan sering muncul-hilang cepat.
                dropdown: '0 8px 16px -6px rgba(59, 130, 246, 0.12), 0 2px 6px -2px rgba(15, 23, 42, 0.06)',

                // Tingkat 1: Button - paling kuat, makin kuat saat hover/fokus.
                'glow-sm': '0 8px 24px rgba(59, 130, 246, 0.18)',
                'glow-md': '0 10px 30px rgba(59, 130, 246, 0.28)',
                'glow-admin-sm': '0 8px 24px rgba(5, 150, 105, 0.20)',
                'glow-admin-md': '0 10px 30px rgba(5, 150, 105, 0.32)',
            },
            keyframes: {
                shimmer: {
                    '100%': { transform: 'translateX(100%)' },
                },
                'fade-slide-up': {
                    '0%': { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                shimmer: 'shimmer 1.5s infinite',
                'fade-slide-up': 'fade-slide-up 300ms ease-out both',
            },
        },
    },

    plugins: [forms],
};
