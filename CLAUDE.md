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

**Tahap 3 (Backend) dan Tahap 5 (Frontend) SELESAI untuk semua modul.** Urutan modul FR-01-FR-44 semuanya sudah dikerjakan & teruji, lalu layout/komponen dasar + view per role (termasuk arah visual gradient & animasi, Dashboard Owner) sudah dibuat (lihat riwayat commit). Dashboard & Laporan (FR-38-FR-44): SalesReportService (FR-38-40), InventoryReportService (FR-41), ProductionReportService (FR-42), filter via ReportPeriodRequest (FR-43). FR-44 (ekspor laporan) TIDAK dikerjakan — prioritas Could, format belum ditentukan PRD. StockService LENGKAP (reduce/increase/adjust) sejak modul Pembelian.

**Sedang berjalan: Penyesuaian TA (`docs/PENYESUAIAN-TA.md`)** — menyamakan kode dengan arah final laporan TA (persediaan sebagai inti sistem, 3 role, tanpa Rencana Produksi formal). Lihat `docs/SESSION-LOG.md` untuk detail progres per sesi.

- **Bagian 1** (hapus role Admin/Kasir, tanggung jawabnya pindah ke Owner/Manager): **selesai**. `php artisan test` → 128 passed.
- **Bagian 2** (hapus modul Rencana Produksi/`production_plans`): **selesai**. `php artisan test` → 124 passed.
- **Bagian 5** (selaraskan `docs/prd.md` & `docs/alur-proses.md` dengan keputusan final): **selesai**.
- **Bagian 3** (kolom `is_semi_finished` di `products`) dan **Bagian 4** (laporan rekonsiliasi estimasi vs aktual): **BELUM dikerjakan** — ini penambahan scope baru, menunggu diskusi dengan dosen pembimbing (lihat `docs/PENYESUAIAN-TA.md` §6) sebelum dikerjakan atau dicatat sebagai saran pengembangan lanjutan.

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