# CLAUDE.md â€” Giggle Bali Coffee Shop Management System

Baca file ini di setiap sesi sebelum mengerjakan apa pun di project ini.

## Tentang Project

Integrated Coffee Shop Management System untuk Giggle Bali. Stack: **Laravel + Blade + Tailwind CSS + MySQL + Docker**. Menghubungkan 4 kelompok aktivitas: penjualan (simulasi transaksi dummy via Laravel Scheduler), produksi, persediaan, dan pembelian.

Dokumen acuan lengkap ada di `docs/` (atau root project):
- `PRD.md` â€” requirement fungsional lengkap (FR-01 s/d FR-44), role & hak akses, aturan bisnis (Â§8), entitas data (Â§10).
- `DESIGN_GUIDELINE.md` â€” arah visual, palet warna, komponen UI, tipografi, responsiveness.
- `ALUR_PROSES.md` â€” alur detail tiap proses (login, simulasi POS, resep, produksi, stok, pembelian, dashboard).
- `struktur-folder-giggle-bali.md` â€” **struktur folder final yang wajib diikuti** (app/database/routes/tests) dan urutan pengerjaan Tahap 0â€“5.

Sebelum mengerjakan modul apa pun, baca bagian relevan di dokumen di atas. Jangan menebak requirement â€” kalau PRD Â§15 atau ALUR Â§16 menandai sesuatu sebagai "perlu divalidasi", tanyakan ke user dulu sebelum mengambil keputusan desain yang sulit dibalik (misal: titik pengurangan stok, apakah butuh approval PO).

## Aturan Struktur Folder (WAJIB)

Ikuti struktur di `struktur-folder-giggle-bali.md` Bagian 2â€“6 persis sesuai nama dan lokasi folder. Jangan membuat struktur baru atau menaruh file di luar pola ini:

- `app/Http/Controllers/{Auth,Owner,Admin,Production,Warehouse,Report}/` â€” controller dikelompokkan per modul/role, bukan rata di satu folder.
- `app/Services/{Simulation,Sales,Recipe,Production,Inventory,Purchasing}/` â€” **semua logika bisnis wajib di Service**, bukan di controller. Khusus `StockService` (satu titik pengurangan stok), `IngredientRequirementService` (estimasi kebutuhan bahan), dan `TransactionSimulatorService` (simulasi POS) â€” jangan duplikasi logika ini di tempat lain.
- `app/Enums/` â€” Role, TransactionSource, StockMovementType, PurchaseOrderStatus. Jangan pakai string bebas untuk status/role.
- `app/Console/Commands/Simulation/` â€” command scheduler terpisah dari HTTP layer.
- `routes/{auth,owner,admin,production,warehouse}.php` â€” routes dipecah per role, masing-masing dengan middleware `EnsureUserHasRole`.
- `resources/views/{auth,owner,admin,production,warehouse,reports}/` â€” view per role, pakai `components/` (sidebar, topbar, stat-card, status-badge, data-table) untuk elemen berulang.
- Model = 1:1 dengan tabel di PRD Â§10. Jangan bikin Model baru di luar daftar itu tanpa alasan jelas.

Kalau ragu struktur sebuah file baru, cek dulu `struktur-folder-giggle-bali.md` sebelum membuatnya di tempat yang terasa "masuk akal" sendiri.

## Urutan Pengerjaan (WAJIB diikuti, jangan loncat tahap)

Detail lengkap ada di `struktur-folder-giggle-bali.md` Bagian 8. Ringkasan:

0. **Instalasi** â€” Laravel, Tailwind, Breeze, Docker.
1. **Setup Folder** â€” buat seluruh folder kosong sesuai struktur di atas (boleh `.gitkeep`), commit sebagai base sebelum menulis logika.
2. **Database** â€” migration dari tabel independen â†’ relasi â†’ transaksi â†’ produksi â†’ stok, lalu Model + relasi, lalu Seeder/Factory (minimal 1 user per role + data contoh).
3. **Backend per modul**, urutannya: Auth & Role â†’ Master Menu â†’ Resep/BOM â†’ Master Bahan Baku â†’ Simulasi Transaksi POS â†’ Estimasi Kebutuhan Bahan â†’ Produksi â†’ Persediaan & Stok â†’ Pembelian & Penerimaan â†’ Dashboard & Laporan.
4. **Testing Backend** menyusul tiap modul selesai (bukan ditumpuk di akhir): unit test Service berisiko tinggi dulu (`StockService`, `IngredientRequirementService`), lalu idempotensi simulasi, lalu feature test per modul, baru scenario test lintas modul.
5. **Frontend** terakhir, setelah backend+test tiap modul hijau: layout/komponen dasar â†’ login â†’ view per role (urutan sama seperti Tahap 3) â†’ state loading/empty/error/success â†’ responsive check (desktopâ†’tabletâ†’mobile) â†’ UAT.

Jangan mulai Tahap N+1 untuk suatu modul sebelum Tahap N modul itu selesai dan (untuk backend) teruji. Jangan mengerjakan Frontend untuk modul yang backend-nya belum selesai.

### Status Saat Ini

**Tahap 3 (Backend) dan Tahap 5 (Frontend) SELESAI untuk semua modul.** Urutan modul FR-01-FR-44 semuanya sudah dikerjakan & teruji, lalu layout/komponen dasar + view per role (termasuk arah visual gradient & animasi, Dashboard Owner) sudah dibuat (lihat riwayat commit). Dashboard & Laporan (FR-38-FR-44): SalesReportService (FR-38-40), InventoryReportService (FR-41), ProductionReportService (FR-42), filter via ReportPeriodRequest (FR-43). FR-44 (ekspor laporan): backend-nya sudah dikerjakan (2026-12-01) — package `barryvdh/laravel-dompdf` + `maatwebsite/excel`, kelas di `app/Exports/`, view PDF di `resources/views/exports/pdf/`, route `*.export.pdf`/`*.export.excel` untuk 7 halaman (owner.reports.sales/inventory/production, owner.transactions, warehouse.stock-movements, warehouse.stock-cards, warehouse.stock-opnames). Frontend-nya (2026-12-01) sudah menyusul: komponen `x-export-buttons` (`resources/views/components/export-buttons.blade.php`, pakai ikon baru `document-text`/`table-cells` di `components/icon.blade.php`) dipasang di ke-7 halaman tersebut, link export pada 4 halaman berperiode (sales/inventory/production/transactions) membawa query string `from`/`to` yang aktif. FR-44 selesai penuh (backend+frontend) untuk 7 halaman laporan utama tersebut.

**Export tambahan (backend-only, 2026-12-02)**: Excel-only untuk 7 halaman master data (`owner.menu.index` → `MenuExport`, `production.records.index` → `ProductionRecordExport`, `production.ingredient-usages.index` → `IngredientUsageExport`, `production.waste.index` → `WasteExport`, `warehouse.ingredients.index` → `IngredientExport`, `warehouse.suppliers.index` → `SupplierExport`, `warehouse.purchase-orders.index` → `PurchaseOrderExport`), dan PDF-only untuk `warehouse.purchase-orders.show` (`resources/views/exports/pdf/purchase-order.blade.php`). Route `*.export.excel`/`.export.pdf` ditambahkan di `routes/{owner,production,warehouse}.php`. Tombol UI (2026-12-02) sudah menyusul: `x-export-buttons` dibuat agar `pdf-url`/`excel-url` opsional (bisa salah satu saja), dipasang di ke-7 halaman Excel-only dan 1 halaman PDF-only (`warehouse.purchase-orders.show`). `php artisan test` → 189 passed (termasuk `ExportButtonsRenderTest` baru - smoke test render 8 halaman ini yang sebelumnya belum punya test GET index/show sama sekali). StockService LENGKAP (reduce/increase/adjust) sejak modul Pembelian.

**Sedang berjalan: Penyesuaian TA (`docs/PENYESUAIAN-TA.md`)** — menyamakan kode dengan arah final laporan TA (persediaan sebagai inti sistem, 3 role, tanpa Rencana Produksi formal). Lihat `docs/SESSION-LOG.md` untuk detail progres per sesi.

- **Bagian 1** (hapus role Admin/Kasir, tanggung jawabnya pindah ke Owner/Manager): **selesai**. `php artisan test` → 128 passed.
- **Bagian 2** (hapus modul Rencana Produksi/`production_plans`): **selesai**. `php artisan test` → 124 passed.
- **Bagian 5** (selaraskan `docs/prd.md` & `docs/alur-proses.md` dengan keputusan final): **selesai**.
- **Bagian 3** (kolom `is_semi_finished` di `products`): **selesai**. `php artisan test` → 127 passed. `Product::scopeSellable()` (aktif + bukan semi-finished) dipakai `TransactionSimulatorService` supaya bahan batch internal (sirup, cold brew, gelato base) tidak pernah "terjual" di simulasi. Toggle tersedia di form Owner (create/edit menu, termasuk modal di `owner/menu/index.blade.php`).
- **Bagian 4** (laporan rekonsiliasi estimasi vs aktual): **selesai** (2026-12-02) — `app/Services/Inventory/ReconciliationReportService.php` (bandingkan `IngredientRequirementService::estimate()` vs total `IngredientUsage` per bahan per periode), `app/Http/Controllers/Report/ReconciliationReportController.php`, view `resources/views/reports/reconciliation.blade.php`, route `owner.reports.reconciliation`, link sidebar Owner "Rekonsiliasi Bahan". Export PDF+Excel (`ReconciliationReportExport`, view `exports/pdf/reconciliation-report.blade.php`, tombol `x-export-buttons`) ditambahkan langsung menyusul halamannya — jadi halaman ini genap 4 laporan Owner yang semuanya punya export PDF+Excel. `php artisan test` → 199 passed.
- **Seeder BOM/Resep (`docs/SEEDER-BOM-PRODUKSI.md`)**: Bagian 1-5 (tahap pengerjaan 1-3) **selesai** — `UnitSeeder`, bahan baku Bagian 2 (termasuk pemindahan kategori "Bubuk Matcha"), 4 produk semi-finished (`SemiFinishedProductSeeder`), dan `RecipeSeeder` (seluruh menu jual + resep produk semi-finished). `php artisan migrate:fresh --seed` → 68 products (64 sellable + 4 semi-finished), 67 `product_recipes`, 224 `recipe_items`. `php artisan test` → 127 passed. **Bagian 6** (migration kolom `source` + `ProductionSimulatorService` + command + scheduler) **BELUM dikerjakan** — sengaja ditahan untuk sesi berikutnya menunggu review resep ini.
- **Seeder Staff Gudang (`docs/SEEDER-STAFF-GUDANG.md`)**: **selesai semua** (Bagian 1-5) — `SupplierSeeder` (8 pemasok), `IngredientStockSeeder` (stok awal seluruh bahan), urutan `RoleUserSeeder` diperbaiki ke awal, `PurchaseOrderSeeder` (4 PO contoh via `GoodsReceiptService`), dan `StockOpnameSeeder` (1 opname contoh, 2 dari 4 bahan punya selisih, via `StockOpnameService`). `php artisan test` → 158 passed. Semua 4 seeder baru wajib lewat Service (`GoodsReceiptService::receive()`/`StockOpnameService::record()`), bukan insert langsung, supaya `stock_movements`/`current_stock` konsisten.
- **Seeder Bahan Pendukung & Adonan (`docs/SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md`)**: **selesai semua (Bagian A, B, D)** (2026-12-02).
  - **Bagian A** — adonan pastry (Croissant/Cinnamon Roll/Cookies) diubah dari beli jadi menjadi dibuat sendiri. 11 bahan dasar baru (kategori "Bahan Pastry & Cookies") + 3 ingredient hasil ("Lembaran Adonan Croissant", "Gulungan Adonan Cinnamon", "Adonan Cookies Siap Panggang", kategori "Bahan Produksi Batch", `current_stock=0` — pola sama seperti Cold Brew/Gelato Base, Bagian 6 belum dikerjakan) di `IngredientSeeder`; 3 Product semi-finished baru ("...Batch Pagi") di `SemiFinishedProductSeeder`; resep produksinya + revisi 8 resep produk jual (referensi ke ingredient baru, bukan lagi ke `...Beku`) di `RecipeSeeder`. `LegacyIngredientCleanupSeeder` baru dibuat (belum ada sebelumnya) untuk menonaktifkan (bukan menghapus) 3 ingredient `...Beku` lama setelah cek referensi di 4 tabel — jalan terakhir di `DatabaseSeeder`. Deskripsi pemasok "Bakery Supply Denpasar" diperbarui (sekarang bahan dasar baking, bukan adonan beku) di `SupplierSeeder` + `docs/SEEDER-STAFF-GUDANG.md`, data supplier tidak dihapus.
  - **Bagian B.2** — perbaikan 2 resep yang salah secara definisi: `Affogato` diganti total (espresso + gelato vanilla, bukan espresso+susu) pakai 2 ingredient baru ("Krim Kastanye (Chestnut Cream)", "Krim Kocok (Whipped Cream)", kategori "Sirup & Rasa"); `Mont Blanc`/`Matcha Cloud` dapat topping krim. `Dirty Latte` sengaja TIDAK diubah (ditandai opsional untuk Owner).
  - **Bagian B.3** — ingredient baru "Sirup Gula Dasar (Simple Syrup)" (ml), +15ml ke 7 resep soda/smoothie; sengaja TIDAK ditambahkan ke resep kopi dasar (sudah punya Palm Sugar/Vanilla Syrup sebagai Add On berbayar).
  - **Bagian B.1** — 4 ingredient kemasan baru (Tisu, Kantong Kertas Pastry, Sendok Gelato, Stiker Label Cup, kategori "Kemasan/Topping"). "Stiker Label Cup" ditambahkan di level template (templateA-F) di `RecipeSeeder` supaya cascade otomatis ke semua minuman berbasis Cup Minuman 16oz/22oz, termasuk ke resep custom (Affogato, Matcha Cloud) yang dibangun literal di luar template. Keputusan kemasan `Pistachio [1 Scoop]` (ditandai "jangan ditebak" di dokumen) dikonfirmasi user: diperlakukan seperti gelato dalam cup (Cup Kecil + Sendok Gelato).
  - **Bagian C** — tidak ada tindakan (temuan riset: tidak ada kebutuhan bubuk minuman tambahan di luar yang sudah ada).
  - **Bagian D** — `tests/Feature/Recipe/RecipeSeederTest.php` baru (15 test): jumlah `recipe_items` 3 resep produksi adonan, 11 produk pastry/cookies mengarah ke ingredient baru (bukan `...Beku`), Affogato mengandung Vanilla, Mont Blanc/Matcha Cloud mengandung Krim Kocok, 3 ingredient `...Beku` lama `is_active=false`. Dokumen menyebut "6 ingredient `...Beku`" tapi di repo ini cuma ada 3 (referensi ke `SEEDER-RESEP-RASA-LENGKAP.md` yang tidak ditemukan) — test menegaskan 3 yang memang ada.
  - `php artisan migrate:fresh --seed` → tanpa warning. `php artisan test` → **214 passed**, tidak ada regresi.

- **Dashboard per role (`docs/desain.md` §6.4-6.5)**: **selesai** (2026-12-01) — `production.dashboard` (`app/Http/Controllers/Production/DashboardController.php`, view `resources/views/production/dashboard.blade.php`: ringkasan produksi hari ini, estimasi kebutuhan bahan & produk permintaan tertinggi 7 hari terakhir via `IngredientRequirementService`/`SalesReportService`, aktivitas produksi & waste terbaru) dan `warehouse.dashboard` (`app/Http/Controllers/Warehouse/DashboardController.php`, view `resources/views/warehouse/dashboard.blade.php`: total bahan aktif, stok rendah, mendekati kedaluwarsa, ringkasan stok masuk/keluar hari ini, aktivitas penerimaan terbaru). Route generik `dashboard` di `routes/web.php` sekarang redirect ke dashboard masing-masing role (Owner/StaffProduksi/StaffGudang) - `resources/views/dashboard.blade.php` (statis, hardcoded) jadi fallback mati yang tidak lagi tercapai oleh role manapun. `php artisan test` → 165 passed.

Sistem sekarang pakai **3 role**: Owner/Manager, Staff Produksi, Staff Gudang. Role `admin_kasir` sudah dihapus total dari enum, seeder, route, controller, dan view.

## Konvensi Kode

- Semua aturan bisnis di PRD Â§8 (anti-duplikasi transaksi, satu titik pengurangan stok, estimasi â‰  pemakaian aktual, konversi satuan eksplisit) harus tercermin di Service, dan punya test yang menegaskannya â€” bukan cuma komentar.
- Transaksi simulasi selalu bertanda `source = simulation` (FR-16); jangan sampai tampil seolah data penjualan aktual di view manapun.
- Validasi di `app/Http/Requests/`, bukan di controller.
- Tulis migration, Model, dan Service dengan nama yang konsisten dengan entitas di PRD Â§10 â€” jangan menyingkat atau mengganti nama sendiri.
- Setiap halaman punya state loading, empty, error, dan success (DESIGN_GUIDELINE Â§11) â€” bukan ditambahkan belakangan.

## Keputusan Desain yang Sudah Divalidasi (jangan tanya ulang)

Hasil validasi untuk ambiguitas di PRD Â§15 / ALUR Â§16 yang berdampak ke skema database (Tahap 2):

1. **Lokasi:** Giggle Bali satu lokasi/outlet. Tidak ada tabel `locations`, tidak ada dimensi lokasi di `ingredients`/`stock_movements`/dll.
2. **Titik potong stok:** stok bahan baku dikurangi **saat pemakaian aktual dicatat** (`ingredient_usages`/`waste_records` â†’ trigger `StockService`), bukan saat transaksi tercatat atau saat rencana produksi dibuat. Estimasi dari transaksi (Â§8.6-8.7) dan rencana produksi hanya referensi, tidak memotong stok.
3. **Approval PO:** **tidak perlu** approval Owner/Manager. `PurchaseOrderStatus`: `draft â†’ ordered â†’ partially_received â†’ received`, atau `cancelled`.
4. **Approval Stock Opname:** **tidak perlu** approval Owner/Manager. Staff Gudang langsung menyimpan penyesuaian (alasan & user tetap wajib dicatat, Â§8.10).

Keputusan desain skema lain yang mengikuti dari struktur-folder-giggle-bali.md Â§2-Â§3 (bukan ditanyakan ke user, tapi perlu diingat supaya konsisten):

- **Tidak ada tabel `goods_receipts`** (tidak tercantum di struktur-folder Â§3). Penerimaan barang (FR-35/36) direkam lewat kolom `quantity_received` di `purchase_order_items` + baris `stock_movements` (type `in`), bukan tabel terpisah.
- **Satu tabel `categories` dipakai bersama** untuk kategori menu (FR-06) dan kategori bahan (FR-26), dibedakan lewat kolom `type` (`product`/`ingredient`) â€” karena struktur-folder Â§2 hanya mendaftarkan satu Model `Category`.
- **Konversi satuan (Â§8.12):** tidak ada tabel konversi (tidak ada di Â§10 PRD). `recipe_items.unit_id` wajib eksplisit; validasi di Tahap 3 harus menolak jika satuan resep tidak sama dengan `unit_id` dasar ingredient-nya, bukan mengonversi otomatis.
- **`stock_movements`** adalah satu-satunya ledger pergerakan stok (kolom `reference_type`/`reference_id` polymorphic ke `ingredient_usages`/`waste_records`/`purchase_order_items`/`stock_opname_items`), sesuai prinsip `StockService` = satu titik pengurangan/penambahan stok.
- **Registrasi publik (`/register`) dinonaktifkan (keputusan final, Tahap 3).** Route, `RegisteredUserController`, dan view `auth/register.blade.php` sudah dihapus â€” `/register` sekarang 404. Tidak ada self-signup. Kolom `users.role` di migration sudah tidak punya default (`staff_gudang` dihapus); role wajib diisi eksplisit saat akun dibuat.
- **Akun pengguna dibuat lewat User Management milik Owner (FR-03).** `app/Http/Controllers/Owner/UserManagementController.php` (resource: index/create/store/edit/update/destroy) + `app/Http/Requests/User/{StoreUserRequest,UpdateUserRequest}.php` + `app/Policies/UserPolicy.php` (hanya role `owner` yang boleh viewAny/create/update/delete; owner tidak bisa menghapus akunnya sendiri). Route di `routes/owner.php` (`owner.users.*`). View di `resources/views/owner/users/{index,create,edit}.blade.php` masih tampilan minimal (pakai komponen Breeze apa adanya) â€” akan dipercantik sesuai DESIGN_GUIDELINE di Tahap 5 Frontend, bukan ditulis ulang strukturnya.
- `app/Http/Controllers/Controller.php` sudah ditambah trait `AuthorizesRequests` (skeleton Laravel 11 tidak menyertakannya secara default) supaya `$this->authorize()` di controller bisa dipakai di seluruh modul berikutnya.

## Catatan Operasional: Performa Dev Server Docker (ditambahkan 2026-11-25)

Container `giggle_bali_app` sempat sangat lambat saat reload karena kombinasi: bind-mount seluruh project dari Windows (NTFS) ke Docker Desktop (lambat untuk ribuan file kecil di `vendor/`), dan OPCache nonaktif untuk CLI SAPI (padahal `php artisan serve` jalan sebagai proses CLI long-running). Perbaikan yang sudah diterapkan di `Dockerfile` dan `docker-compose.yml`:

- `vendor/` dipindah ke named volume `giggle_bali_vendor`, bukan lagi ikut bind-mount dari host Windows - supaya autoload Composer tidak lewat translasi filesystem yang lambat.
- `opcache.enable_cli=1` (plus `validate_timestamps=1`, `revalidate_freq=0`) diaktifkan di `Dockerfile` supaya opcode cache dipakai oleh proses `artisan serve`.
- `docker/entrypoint.sh` menjalankan `php artisan config:cache` dan `route:cache` setiap container start, baru menjalankan `artisan serve`.

Konsekuensi penting untuk sesi berikutnya (jangan lupa, ini sering bikin bingung kalau tidak diingat):

- Setelah menambah atau mengubah route/controller/config PHP, container HARUS direstart (`docker-compose restart app`) agar cache ter-refresh. Kalau route baru "tidak muncul" atau config lama masih terbaca, cek ini dulu sebelum curiga bug.
- Perubahan Blade view, CSS, atau JS TIDAK perlu restart container - cukup refresh browser. CSS/JS perlu `npm run dev` jalan di host (bukan di dalam container, Node/Vite tidak ada di image) untuk hot-reload, atau `npm run build` ulang kalau tidak pakai dev server.
- Kalau `Dockerfile` atau `docker-compose.yml` diubah lagi, jalankan `docker-compose build app` sebelum `docker-compose up -d app`.

## Cara Kerja di Sesi Ini

- Kerjakan satu tahap/modul per permintaan. Kalau user hanya bilang "lanjut", tanyakan tahap/modul apa yang dimaksud jika tidak jelas dari histori sesi.
- Sebelum mulai satu tahap, buat task list singkat dari rencana tahap tersebut, lalu kerjakan satu per satu.
- Kalau ada ambiguitas requirement (lihat daftar di PRD Â§15 dan ALUR Â§16), tanyakan ke user sebelum mengambil keputusan yang sulit dibalik.