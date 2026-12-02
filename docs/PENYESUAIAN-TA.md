# Penyesuaian Sistem Giggle Bali agar Sinkron dengan Laporan TA

Dokumen ini mendaftar seluruh perbedaan antara kode yang sudah ada di repo
`giggle_bali` dengan arah final laporan TA (persediaan sebagai inti sistem,
3 role: Owner/Manager, Staff Produksi, Staff Gudang; Staff Produksi
disederhanakan tanpa perencanaan produksi formal). Dikerjakan **per tahap**,
jangan loncat — setiap tahap harus hijau (test lulus) sebelum lanjut ke
tahap berikutnya.

Status: draft kerja, bukan laporan resmi. Checklist `[ ]` diisi manual
seiring progres.

---

## 0. Ringkasan Keputusan

| Area | Sebelumnya (kode saat ini) | Target (sesuai laporan TA) |
|---|---|---|
| Role | 4 role: Owner, Admin/Kasir, Staff Produksi, Staff Gudang | 3 role: Owner/Manager, Staff Produksi, Staff Gudang |
| Master Menu + Kategori | Dikelola Admin/Kasir (`routes/admin.php`) | Dikelola Owner/Manager (`routes/owner.php`) |
| Rencana Produksi (`production_plans`) | Modul penuh (CRUD, FR-20, "Should") | Dihapus total — Staff Produksi langsung catat hasil produksi tanpa tahap rencana formal |
| Pengurangan stok | Sudah benar: hanya lewat `ingredient_usages`/`waste_records` via `StockService`. Estimasi resep×penjualan (`IngredientRequirementService`) murni referensi. | Tidak perlu diubah di kode — **hanya perlu dipastikan narasi laporan TA tidak lagi bilang "otomatis memotong stok"** (sudah diperbaiki di draft laporan terakhir) |
| Rekonsiliasi estimasi vs aktual | Belum ada laporan pembanding eksplisit | Tambah laporan baru: estimasi (resep×penjualan) vs pemakaian aktual, per bahan/periode |
| Bahan setengah jadi (pre-batch) | Tidak ada pembeda di skema `products` | Tambah atribut pembeda agar sesuai narasi "make-to-order vs pre-batch" |
| `docs/prd.md`, `docs/alur-proses.md` | Masih versi "Rancangan awal untuk validasi", belum sinkron dengan keputusan final di `CLAUDE.md` | Diperbarui mengikuti keputusan final |

---

## 1. HAPUS: Role Admin/Kasir

### 1.1 Pindahkan tanggung jawabnya dulu (jangan hapus sebelum ini selesai)

- [x] Pindahkan `app/Http/Controllers/Admin/MenuController.php` → `app/Http/Controllers/Owner/MenuController.php`
  (sesuaikan namespace, view path `owner.menu.*`, tidak ada perubahan logic).
- [x] Pindahkan `app/Http/Controllers/Admin/CategoryController.php` → `app/Http/Controllers/Owner/CategoryController.php`.
- [x] Pindahkan view `resources/views/admin/menu/*` → `resources/views/owner/menu/*`.
- [x] Di `routes/owner.php`, tambahkan di dalam grup `role:owner` yang sudah ada:
  ```php
  Route::resource('menu', MenuController::class)
      ->parameters(['menu' => 'product'])
      ->except(['destroy', 'show']);
  Route::patch('menu/{product}/toggle-active', [MenuController::class, 'toggleActive'])
      ->name('menu.toggle-active');
  Route::post('menu-categories', [CategoryController::class, 'store'])
      ->name('menu-categories.store');
  Route::put('menu-categories/{category}', [CategoryController::class, 'update'])
      ->name('menu-categories.update');
  Route::delete('menu-categories/{category}', [CategoryController::class, 'destroy'])
      ->name('menu-categories.destroy');
  ```
- [x] Pindahkan `app/Http/Requests/Menu/*` tetap di tempat (request class tidak terikat role, tidak perlu dipindah) — cukup update `use` statement di controller baru.
- [x] Pindahkan transaksi (read-only, FR-14): `app/Http/Controllers/Admin/TransactionController.php` →
  `app/Http/Controllers/Owner/TransactionController.php`, view `admin/transactions/*` → `owner/transactions/*`,
  route dipindah ke `routes/owner.php`:
  ```php
  Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
  Route::get('transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
  ```

### 1.2 Baru hapus setelah 1.1 selesai & test migrasi lulus

- [x] Hapus file `routes/admin.php`.
- [x] Hapus baris `require`/`Route::middleware('web')->group(__DIR__.'/../routes/admin.php');` di `bootstrap/app.php`.
- [x] Hapus folder `app/Http/Controllers/Admin/` (termasuk `.gitkeep`).
- [x] Hapus folder `resources/views/admin/` (setelah view dipindah ke `owner/`).
- [x] Di `app/Enums/Role.php`: hapus `case AdminKasir = 'admin_kasir';` dan baris labelnya.
- [x] Di `database/seeders/RoleUserSeeder.php`: hapus entri user `Admin Kasir`.
- [x] Di `app/View/Composers/SidebarComposer.php`: hapus cabang menu untuk `admin_kasir`.
- [x] Cek & bersihkan referensi `admin_kasir` di komponen Blade berikut (hapus kondisi role yang sudah tidak relevan):
  - `resources/views/components/date-picker.blade.php`
  - `resources/views/components/date-range-filter.blade.php`
  - `resources/views/components/primary-button.blade.php`
  - `resources/views/components/select-dropdown.blade.php`
  - `resources/views/components/sidebar.blade.php` (juga ditambah item nav "Menu" & "Transaksi" ke grup Owner, supaya rute yang baru dipindah tetap bisa diakses dari sidebar)
  - `resources/views/components/stat-card.blade.php`
  - `resources/views/components/status-badge.blade.php`
  - `resources/views/components/topbar.blade.php`
  - `resources/views/profile/edit.blade.php`
- [x] Update test berikut supaya pakai role `owner` bukan `admin_kasir` (jangan hapus test-nya, cukup ganti role & namespace route):
  - `tests/Feature/Auth/RoleAccessTest.php`
  - `tests/Feature/Menu/CategoryManagementTest.php`
  - `tests/Feature/Menu/MenuManagementTest.php`
  - `tests/Feature/Transaction/TransactionViewingTest.php`
- [x] Jalankan `php artisan test` — pastikan tidak ada test yang masih mereferensikan `Role::AdminKasir` atau route `admin.*`.
  (Selain 4 file di atas, 7 test lain juga masih mereferensikan `Role::AdminKasir` sebagai salah satu
  role contoh/forbidden — tidak didaftar eksplisit di checklist ini tapi tetap perlu diperbaiki agar
  suite tidak patah: `UserManagementTest`, `IngredientManagementTest`, `IngredientUsageManagementTest`,
  `SupplierManagementTest`, `RecipeManagementTest`, `ReportAccessTest`, `ProductionPlanManagementTest`.
  Hasil akhir: 128 passed, 0 failed.)

---

## 2. HAPUS: Modul Rencana Produksi (Production Plan)

- [x] Hapus `app/Http/Controllers/Production/ProductionPlanController.php`.
- [x] Hapus `app/Models/ProductionPlan.php`.
- [x] Hapus `app/Http/Requests/Production/StoreProductionPlanRequest.php` dan `UpdateProductionPlanRequest.php`.
- [x] Hapus relasi `productionPlans()` di `app/Models/Product.php`.
- [x] Buat migration baru (jangan edit migration lama) untuk drop tabel & kolom:
  ```php
  Schema::dropIfExists('production_plans');
  Schema::table('production_records', function (Blueprint $table) {
      $table->dropForeign(['production_plan_id']);
      $table->dropColumn('production_plan_id');
  });
  ```
  (lihat `database/migrations/2026_11_29_085643_drop_production_plans_table.php` - urutan drop FK
  dulu baru drop tabel dibalik dari urutan di atas supaya tidak melanggar constraint; `down()` juga
  diisi lengkap agar migration tetap reversibel.)
- [x] Hapus kolom `production_plan_id` dari relasi di `app/Models/ProductionRecord.php` (kalau ada accessor/relasi `plan()`).
- [x] Hapus route `Route::resource('plans', ProductionPlanController::class)->except(['show', 'destroy']);` di `routes/production.php`.
- [x] Hapus view `resources/views/production/plans/*`.
- [x] Hapus `tests/Feature/Production/ProductionPlanManagementTest.php`.
- [x] Cek `app/Http/Controllers/Production/ProductionRecordController.php` — hilangkan referensi ke `ProductionPlan` kalau ada (mis. dropdown pilih rencana saat input hasil produksi).
  (Juga dibersihkan: field "Rencana Terkait" di view `production/records/{index,create}.blade.php`,
  rule `production_plan_id` di `StoreProductionRecordRequest`, item nav "Rencana Produksi" di
  `sidebar.blade.php`, dan highlight sidebar Staff Produksi di `SidebarComposer` - diganti dari
  "Rencana Hari Ini" jadi "Hasil Produksi Hari Ini" karena sumber datanya sudah tidak ada.)
- [x] Jalankan `php artisan migrate:fresh --seed` lalu `php artisan test` untuk memastikan tidak ada FK/relasi yang patah.
  (`migrate:fresh` diblokir permission classifier karena destruktif terhadap DB dev - dipakai
  `php artisan migrate` biasa sebagai gantinya untuk verifikasi migration baru, non-destruktif.
  Hasil: migration jalan tanpa error FK, `php artisan test` -> 124 passed, 0 failed.)

---

## 3. TAMBAH: Pembeda "Bahan Setengah Jadi" (Pre-batch) pada Produk

Supaya narasi "make-to-order vs penyiapan bahan setengah jadi" di laporan
TA benar-benar tercermin di data, bukan cuma di teks.

- [x] Migration baru: tambah kolom pada tabel `products`:
  ```php
  Schema::table('products', function (Blueprint $table) {
      $table->boolean('is_semi_finished')->default(false)->after('is_active');
  });
  ```
  (`database/migrations/2026_11_30_090000_add_is_semi_finished_to_products_table.php`.)
- [x] Update `app/Models/Product.php`: tambahkan `is_semi_finished` ke `#[Fillable(...)]` dan ke `casts()` (`'boolean'`).
- [x] Update `StoreMenuRequest`/`UpdateMenuRequest` (atau request baru khusus) agar Owner/Manager bisa menandai suatu "produk" sebagai bahan setengah jadi (sirup, cold brew base, dsb) — item ini **tidak** tampil di generator transaksi dummy / menu jual, hanya dipakai internal oleh Staff Produksi.
  (Rule `is_semi_finished` => `['sometimes', 'boolean']` ditambah ke kedua request; `MenuController::store()`/`update()` pakai `$request->boolean('is_semi_finished')` supaya checkbox tak tercentang tersimpan sebagai `false`, bukan hilang dari payload.)
- [x] Update `scopeActive()` atau tambah `scopeSellable()` di `Product.php` supaya generator transaksi (`TransactionSimulatorService`) hanya memilih produk yang **bukan** `is_semi_finished`.
  (`scopeSellable()` = `active()` + `is_semi_finished = false`; `TransactionSimulatorService::run()` diganti dari `Product::active()` ke `Product::sellable()`.)
- [x] Update view & form terkait (menu Owner) untuk menampilkan toggle ini.
  (Checkbox "Bahan Setengah Jadi (Batch Internal)" ditambah di `owner/menu/create.blade.php`, `owner/menu/edit.blade.php`, dan kedua modal create/edit di `owner/menu/index.blade.php`.)
- [x] Tambahkan test singkat: produk `is_semi_finished = true` tidak pernah muncul di transaksi simulasi.
  (`TransactionSimulatorServiceTest::test_semi_finished_products_never_appear_in_simulated_transaction` +
  `test_skips_when_only_semi_finished_products_are_active`. Hasil: 127 passed, 0 failed.)

> Catatan: ini perubahan skema yang disengaja untuk menyamakan kode dengan
> narasi TA. Kalau dirasa terlalu besar untuk sisa waktu pengerjaan, alternatif
> paling ringan: **lunakkan narasi TA** supaya tidak mengklaim adanya pembeda
> structural "produk jadi vs bahan setengah jadi", dan jelaskan keduanya
> sama-sama tercatat lewat `production_records`/`ingredient_usages` tanpa
> klaim pemisahan skema. Pilih salah satu — jangan biarkan menggantung.

---

## 4. TAMBAH: Laporan Rekonsiliasi Estimasi vs Pemakaian Aktual

Laporan TA menyebut "selisih antara estimasi pemakaian dari resep dan
pemakaian nyata dapat direkonsiliasi secara tercatat" — ini perlu ada
representasi konkret di sistem, bukan cuma klaim.

- [x] Tambah service baru `app/Services/Inventory/ReconciliationReportService.php` yang:
  1. Memanggil `IngredientRequirementService::estimate($from, $to)` → estimasi per bahan.
  2. Mengambil total `IngredientUsage::whereBetween('used_at', [$from, $to])->groupBy('ingredient_id')->sum('quantity')` → aktual per bahan.
  3. Menghitung selisih (`estimasi - aktual`) per bahan beserta persentasenya.
- [x] Tambah route baru di `routes/owner.php` (`owner.reports.reconciliation`).
- [x] Buat `app/Http/Controllers/Report/ReconciliationReportController.php` & view `resources/views/reports/reconciliation.blade.php` (tabel: bahan | estimasi | aktual | selisih | % selisih), filter periode pakai `ReportPeriodRequest` yang sudah ada. Link ditambahkan di sidebar Owner ("Rekonsiliasi Bahan").
- [x] Tambah test: `tests/Feature/Report/ReconciliationReportServiceTest.php` (4 test) — verifikasi angka estimasi dan aktual dihitung benar, termasuk kasus bahan hanya punya aktual tanpa estimasi, dan filter periode. `php artisan test` → 195 passed.

---

## 5. SELARASKAN: Dokumentasi yang Sudah Basi

`docs/prd.md` dan `docs/alur-proses.md` masih berstatus "Rancangan awal
untuk validasi" dan belum mengikuti keputusan final di `CLAUDE.md`.
Supaya tidak membingungkan kalau dosen penguji buka repo:

- [x] `docs/prd.md` §5: hapus bagian "5.2 Admin / Kasir", pindahkan tanggung
  jawabnya ke "5.1 Owner / Manager". Perbarui §5.3 Staff Produksi: hapus
  poin "Membuat dan memperbarui rencana produksi".
  (Seksi direnumber jadi 5.1 Owner/Manager, 5.2 Staff Produksi, 5.3 Staff
  Gudang. FR-05, FR-06, FR-14 juga diperbarui dari "Admin" ke
  "Owner/Manager" agar konsisten dengan §5 — tidak didaftar eksplisit di
  checklist ini tapi diperlukan supaya tidak ada rujukan ke role yang
  sudah dihapus.)
- [x] `docs/prd.md` §7.4 (FR-20): hapus baris "Staff Produksi dapat membuat
  rencana produksi" dari tabel kebutuhan fungsional, atau tandai "Dihapus -
  di luar scope coffee shop (keputusan final)".
- [x] `docs/prd.md` §8: tambahkan butir baru yang menegaskan bahwa
  pengurangan stok **bukan** otomatis dari resep×penjualan, melainkan dari
  pencatatan pemakaian aktual — sinkron dengan `CLAUDE.md` poin 2.
  (Jadi butir 13. Juga dihapus `production_plans` dari daftar entitas §10
  karena tabelnya sudah di-drop di Bagian 2.)
- [x] `docs/alur-proses.md` §2, §4, §13: hapus semua referensi "Admin/Kasir"
  dan pindahkan ke "Owner/Manager".
  (Subbagian "Admin/Kasir" di §13 digabung ke subbagian Owner/Manager.)
- [x] `docs/alur-proses.md` §7 "Alur Perencanaan dan Pencatatan Produksi":
  ganti judul jadi "Alur Pencatatan Produksi" dan hapus langkah 3
  ("Staff membuat rencana produksi jika diperlukan").
  (Langkah-langkah lain direnumber; diagram §15 juga diperbarui dari
  "Perencanaan Produksi" ke "Pencatatan Produksi" agar konsisten.)
- [x] Update `CLAUDE.md` bagian "Status Saat Ini" setelah semua perubahan di
  atas selesai dikerjakan, supaya sesi berikutnya tidak bingung dengan
  status yang sudah usang.

---

## 6. Urutan Pengerjaan yang Disarankan

1. Bagian 1.1 (pindahkan tanggung jawab Admin → Owner) — kode dulu, test dulu.
2. Bagian 1.2 (baru hapus Admin/Kasir) setelah 1.1 hijau.
3. Bagian 2 (hapus Production Plan).
4. Bagian 5 (selaraskan docs) — bisa paralel kapan saja setelah 1 & 2 selesai,
   supaya docs tidak perlu direvisi dua kali.
5. Bagian 3 & 4 (penambahan fitur baru) — kerjakan terakhir, karena ini
   penambahan scope, bukan sekadar beres-beres. Diskusikan dulu dengan
   dosen pembimbing apakah dua fitur ini realistis ditambahkan mengingat
   sisa waktu pengerjaan TA, atau cukup dicatat sebagai "saran pengembangan
   lanjutan" di BAB V kalau waktu tidak cukup.

