import { reveal, revealStagger, settlingLoop } from '../lib/motion.js';

/**
 * Halaman lupa kata sandi: scale-fade kartu saat load, reveal logo/ikon/
 * judul/body/form secara staggered, dan ikon kunci mengambang sesaat lalu
 * diam. Semua ditulis pakai vanilla JavaScript murni (requestAnimationFrame,
 * lihat resources/js/lib/motion.js), tanpa library animasi eksternal.
 */
document.addEventListener('DOMContentLoaded', () => {
    reveal(document.querySelector('[data-card-reveal]'), { duration: 500, translateY: 14, scale: 0.97 });
    revealStagger('[data-hero-reveal]');

    const icon = document.querySelector('[data-icon-float]');
    if (icon) {
        settlingLoop((wave) => {
            icon.style.transform = wave === 0 ? '' : `translateY(${wave * -4}px)`;
        }, 1800, 3, 650);
    }
});
