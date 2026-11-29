import { reveal, revealStagger, settlingLoop } from '../lib/motion.js';

/**
 * Halaman login: scale-fade mega card saat load, reveal panel hero (kiri)
 * secara staggered, kartu statistik yang mengambang sesaat lalu diam, dan
 * fade-slide form (kanan). Semua ditulis pakai vanilla JavaScript murni
 * (requestAnimationFrame, lihat resources/js/lib/motion.js), tanpa library
 * animasi eksternal - konsisten dengan pola count-up di resources/js/app.js.
 */
document.addEventListener('DOMContentLoaded', () => {
    reveal(document.querySelector('[data-card-reveal]'), { duration: 500, translateY: 14, scale: 0.97 });
    revealStagger('[data-hero-reveal]');
    reveal(document.querySelector('[data-form-reveal]'), { duration: 500, delay: 100, translateY: 10 });

    const statCard = document.querySelector('[data-stat-float]');
    if (statCard) {
        settlingLoop((wave) => {
            statCard.style.transform = wave === 0 ? '' : `translateY(${wave * -6}px)`;
        }, 2200, 3, 700);
    }
});
