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
        // Ganti isi tombol dengan spinner + label terpusat (bukan teks polos) -
        // supaya tombol gradient/icon-chip (Simpan, Hapus, Keluar, dst.) tidak
        // kehilangan bentuk & warnanya saat diganti isinya, cukup isinya yang
        // berubah jadi "memuat". currentColor otomatis ikut warna teks tombol
        // aslinya (putih di tombol gradient, merah di tombol danger-text, dst.)
        button.innerHTML = '<span class="inline-flex w-full items-center justify-center gap-2"><svg class="h-4 w-4 shrink-0 motion-safe:animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-75" d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path></svg>Memproses...</span>';
    });
});

// Kalender kustom untuk filter tanggal (pengganti kalender native OS/browser
// yang tidak bisa diatur gayanya) - murni vanilla JS lewat Alpine.data, bukan
// library date-picker eksternal. Dipakai oleh components/date-picker.blade.php.
const MONTH_NAMES_ID = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const WEEKDAY_NAMES_ID = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

function toDateStr(year, month, day) {
    return `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
}

Alpine.data('datePicker', (initialValue) => ({
    open: false,
    dropUp: false,
    selected: initialValue || null,
    viewYear: initialValue ? parseInt(initialValue.slice(0, 4), 10) : new Date().getFullYear(),
    viewMonth: initialValue ? parseInt(initialValue.slice(5, 7), 10) - 1 : new Date().getMonth(),
    weekDays: WEEKDAY_NAMES_ID,

    get monthLabel() {
        return `${MONTH_NAMES_ID[this.viewMonth]} ${this.viewYear}`;
    },

    get days() {
        const firstWeekday = new Date(this.viewYear, this.viewMonth, 1).getDay();
        const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
        const daysInPrevMonth = new Date(this.viewYear, this.viewMonth, 0).getDate();
        const cells = [];

        for (let i = firstWeekday - 1; i >= 0; i--) {
            cells.push({ day: daysInPrevMonth - i, dateStr: null });
        }
        for (let d = 1; d <= daysInMonth; d++) {
            cells.push({ day: d, dateStr: toDateStr(this.viewYear, this.viewMonth, d) });
        }
        let nextDay = 1;
        while (cells.length < 42) {
            cells.push({ day: nextDay++, dateStr: null });
        }

        return cells;
    },

    prevMonth() {
        this.viewMonth -= 1;
        if (this.viewMonth < 0) {
            this.viewMonth = 11;
            this.viewYear -= 1;
        }
    },

    nextMonth() {
        this.viewMonth += 1;
        if (this.viewMonth > 11) {
            this.viewMonth = 0;
            this.viewYear += 1;
        }
    },

    select(dateStr) {
        if (!dateStr) {
            return;
        }
        this.selected = dateStr;
        this.open = false;
    },

    clear() {
        this.selected = null;
    },

    goToday() {
        const today = new Date();
        this.viewYear = today.getFullYear();
        this.viewMonth = today.getMonth();
        this.selected = toDateStr(today.getFullYear(), today.getMonth(), today.getDate());
        this.open = false;
    },

    isToday(dateStr) {
        if (!dateStr) {
            return false;
        }
        const today = new Date();
        return dateStr === toDateStr(today.getFullYear(), today.getMonth(), today.getDate());
    },

    formatSelected() {
        if (!this.selected) {
            return 'Pilih tanggal';
        }
        const [y, m, d] = this.selected.split('-').map(Number);
        return `${d} ${MONTH_NAMES_ID[m - 1]} ${y}`;
    },
}));

// Alpine dimulai paling akhir supaya semua helper global (count-up, chart,
// dll.) di atas sudah terpasang sebelum x-init di halaman dievaluasi.
Alpine.start();
