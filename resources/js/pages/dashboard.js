import { revealStagger } from '../lib/motion.js';

/**
 * Micro-interaction dashboard: stat card & baris tabel masuk secara staggered
 * (vanilla JS murni, lihat resources/js/lib/motion.js - pola yang sama dipakai
 * di halaman login). Query selector dibuat aman di-load di halaman lain lewat
 * layouts/app.blade.php (no-op kalau elemen targetnya tidak ada).
 */
document.addEventListener('DOMContentLoaded', () => {
    revealStagger('[data-stat-reveal]', { duration: 450, translateY: 12, step: 60 });
    revealStagger('[data-row-reveal]', { duration: 350, translateY: 8, step: 40 });
});
