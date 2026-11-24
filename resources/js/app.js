

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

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
