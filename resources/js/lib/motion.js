/**
 * Helper animasi vanilla JS (requestAnimationFrame, tanpa library eksternal)
 * yang dipakai bersama oleh halaman-halaman auth (login, lupa kata sandi).
 * Dipisah di sini supaya tidak ada duplikasi antar file resources/js/pages/*.
 */
export function reducedMotion() {
    return typeof window.prefersReducedMotion === 'function'
        ? window.prefersReducedMotion()
        : window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function easeOutExpo(t) {
    return t >= 1 ? 1 : 1 - Math.pow(2, -10 * t);
}

export function lerp(from, to, t) {
    return from + (to - from) * t;
}

/**
 * Tween generik: menjalankan onUpdate(progressTereduksi) tiap frame selama
 * `duration` ms, dimulai setelah `delay` ms.
 */
export function tween(duration, delay, onUpdate, onComplete) {
    const start = performance.now() + delay;

    function frame(now) {
        if (now < start) {
            requestAnimationFrame(frame);
            return;
        }

        const progress = Math.min((now - start) / duration, 1);
        onUpdate(easeOutExpo(progress));

        if (progress < 1) {
            requestAnimationFrame(frame);
        } else if (onComplete) {
            onComplete();
        }
    }

    requestAnimationFrame(frame);
}

/**
 * Reveal generik: elemen disembunyikan lewat JS tepat sebelum animasi mulai
 * (bukan lewat class opacity-0 di markup), supaya kalau script gagal dimuat
 * kontennya tetap tampil penuh sejak awal (checker "hidden-content" / WCAG
 * progressive enhancement).
 */
export function reveal(el, { duration = 500, delay = 0, translateY = 14, scale = null } = {}) {
    if (!el || reducedMotion()) {
        return;
    }

    el.style.opacity = '0';
    el.style.transform = scale !== null
        ? `scale(${scale}) translateY(${translateY}px)`
        : `translateY(${translateY}px)`;

    tween(duration, delay, (p) => {
        el.style.opacity = String(lerp(0, 1, p));
        el.style.transform = scale !== null
            ? `scale(${lerp(scale, 1, p)}) translateY(${lerp(translateY, 0, p)}px)`
            : `translateY(${lerp(translateY, 0, p)}px)`;
    }, () => {
        el.style.opacity = '';
        el.style.transform = '';
    });
}

export function revealStagger(selector, { duration = 600, translateY = 16, step = 80 } = {}) {
    const items = document.querySelectorAll(selector);

    if (items.length === 0 || reducedMotion()) {
        return;
    }

    items.forEach((el, index) => reveal(el, { duration, delay: index * step, translateY }));
}

/**
 * Gerak ambient yang berhenti dengan sendirinya: `cycles` putaran sinus
 * penuh (tiap putaran berakhir pas di titik 0, jadi berhentinya mulus,
 * tanpa lompatan), lalu diam di posisi netral. Dipakai untuk float/sway
 * kecil yang terasa "hidup" tanpa jadi loop tanpa akhir (house rule: gerakan
 * >5s butuh tombol pause - WCAG 2.2.2).
 */
export function settlingLoop(onFrame, periodMs, cycles, delayMs = 0) {
    if (reducedMotion()) {
        return;
    }

    const totalDuration = periodMs * cycles;

    tween(totalDuration, delayMs, (p) => {
        const phase = p * cycles;
        onFrame(Math.sin(phase * Math.PI * 2) * (1 - p * 0.15));
    }, () => {
        onFrame(0);
    });
}
