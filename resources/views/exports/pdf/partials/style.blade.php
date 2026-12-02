{{--
    Dompdf hanya mendukung subset CSS 2.1 (tidak ada flexbox/grid/custom
    property Tailwind) - jadi view export PDF pakai tabel HTML polos +
    inline style sederhana, bukan komponen Blade aplikasi (x-data-table dkk).
--}}
<style>
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1f2937; }
    h1 { font-size: 16px; margin: 0 0 2px; }
    p.subtitle { font-size: 10px; color: #6b7280; margin: 0 0 16px; }
    h2.section { font-size: 12px; margin: 18px 0 6px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
    th, td { border: 1px solid #d1d5db; padding: 4px 6px; text-align: left; }
    th { background-color: #f3f4f6; font-weight: bold; }
    .text-right { text-align: right; }
    .empty-note { color: #9ca3af; font-style: italic; }
</style>
