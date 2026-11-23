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

- Auth & Role (FR-01-FR-04): **selesai**, teruji (30 test, 15d71ae).
- Master Menu (FR-05-FR-08): **selesai**, teruji (53 test total, 59f3d75). View ditunda (fokus backend dulu).
- Resep/BOM (FR-17-FR-18): **selesai**, teruji (62 test total, 174ed3b). View ditunda.
- Master Bahan Baku (FR-25-FR-26): **selesai**, teruji (74 test total). Stok hanya diisi saat bahan dibuat (baseline); form ubah bahan TIDAK bisa mengubah current_stock. View ditunda.
- Simulasi Transaksi POS (FR-09-FR-16): **selesai**, teruji (81 test total, 02473d8). Konfigurasi via config/simulation.php + .env. Anti-duplikasi via transaction_code opsional di TransactionSimulatorService::run(). Scheduler di routes/console.php (everyMinute + withoutOverlapping). Admin TransactionController (FR-14) read-only. View ditunda.
- Estimasi Kebutuhan Bahan (FR-19): **selesai**, teruji (86 test total). IngredientRequirementService::estimate() murni hitung, TIDAK menyentuh stok (§8.7). Belum ada Controller/route - dipakai modul Produksi/Persediaan nanti.
- Produksi (FR-20-FR-24): **selesai**, teruji (105 test total). StockService::reduce() dibangun di sini (versi minimal, satu titik pengurangan stok §8.8) - method increase()/adjust() ditambahkan nanti di modul Persediaan & Stok, JANGAN dibangun ulang. Plan (FR-20) bisa diedit; Record/IngredientUsage/Waste (FR-21-23) append-only (audit trail). Waste wajib pilih salah satu ingredient_id ATAU product_id. View ditunda.
- Modul berikutnya: **Persediaan & Stok (FR-27-FR-32)** - lanjutkan StockService (tambah increase() untuk pembelian, adjust() untuk stock opname), StockMovementController, StockCardController, StockOpnameController.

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

## Cara Kerja di Sesi Ini

- Kerjakan satu tahap/modul per permintaan. Kalau user hanya bilang "lanjut", tanyakan tahap/modul apa yang dimaksud jika tidak jelas dari histori sesi.
- Sebelum mulai satu tahap, buat task list singkat dari rencana tahap tersebut, lalu kerjakan satu per satu.
- Kalau ada ambiguitas requirement (lihat daftar di PRD Â§15 dan ALUR Â§16), tanyakan ke user sebelum mengambil keputusan yang sulit dibalik.