import Alpine from 'alpinejs';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);
window.Chart = Chart;

window.Alpine = Alpine;

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

window.prefersReducedMotion = prefersReducedMotion;

// Count-up angka pada KPI card (DESIGN_GUIDELINE §2 "Prinsip Gradient
// Primary & Animasi"). Elemen ditandai `data-count-up` + `data-count-to`;
// animasi dilewati (langsung tampilkan nilai akhir) kalau pengguna
// mengaktifkan prefers-reduced-motion.
function formatCount(value, { decimals, prefix, suffix }) {
    const formatted = new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(value);

    return `${prefix}${formatted}${suffix}`;
}

function animateCountUp(el) {
    const target = parseFloat(el.dataset.countTo ?? '0');
    const decimals = parseInt(el.dataset.decimals ?? '0', 10);
    const prefix = el.dataset.prefix ?? '';
    const suffix = el.dataset.suffix ?? '';
    const options = { decimals, prefix, suffix };

    if (prefersReducedMotion()) {
        el.textContent = formatCount(target, options);
        return;
    }

    const duration = 900;
    const start = performance.now();

    function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = formatCount(target * eased, options);

        if (progress < 1) {
            requestAnimationFrame(tick);
        }
    }

    requestAnimationFrame(tick);
}

function initCountUpObservers() {
    const elements = document.querySelectorAll('[data-count-up]');

    if (elements.length === 0) {
        return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animateCountUp(entry.target);
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    elements.forEach((el) => observer.observe(el));
}

document.addEventListener('DOMContentLoaded', initCountUpObservers);

// Helper line chart (tren penjualan dkk.) dengan gradient primary & tooltip,
// dipakai lintas dashboard role. Animasi masuk dilewati kalau
// prefers-reduced-motion aktif.
window.initGiggleLineChart = function initGiggleLineChart(canvas, { labels, data, label, valuePrefix = '' }) {
    const ctx = canvas.getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height || 240);
    gradient.addColorStop(0, 'rgba(99, 102, 241, 0.25)');
    gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

    return new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label,
                data,
                borderColor: '#6366F1',
                backgroundColor: gradient,
                borderWidth: 2,
                pointBackgroundColor: '#6366F1',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.35,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: prefersReducedMotion() ? false : { duration: 700, easing: 'easeOutQuart' },
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0F172A',
                    padding: 10,
                    cornerRadius: 8,
                    titleFont: { weight: '600' },
                    callbacks: {
                        label: (item) => `${valuePrefix}${new Intl.NumberFormat('id-ID').format(item.parsed.y)}`,
                    },
                },
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#64748B' } },
                y: {
                    grid: { color: '#E2E8F0' },
                    ticks: {
                        color: '#64748B',
                        callback: (value) => `${valuePrefix}${new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value)}`,
                    },
                },
            },
        },
    });
};

// State loading global: nonaktifkan tombol submit & ubah labelnya saat form
// dikirim, supaya tiap halaman (create/update/delete/filter) punya state
// loading tanpa perlu diatur manual di tiap view (DESIGN_GUIDELINE §11).
document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || event.defaultPrevented) {
        return;
    }

    form.querySelectorAll('button[type="submit"]').forEach((button) => {
        button.disabled = true;
        button.dataset.loadingLabel ??= button.innerHTML;
        button.innerHTML = 'Memproses...';
    });
});

// Alpine dimulai paling akhir supaya semua helper global (count-up, chart,
// dll.) di atas sudah terpasang sebelum x-init di halaman dievaluasi.
Alpine.start();
