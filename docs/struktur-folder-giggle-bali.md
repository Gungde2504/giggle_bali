# STRUKTUR FOLDER APLIKASI

## Integrated Coffee Shop Management System — Giggle Bali

**Versi:** 1.0
**Referensi:** PRD.md (§6 Teknologi, §10 Rancangan Data Utama), DESIGN_GUIDELINE.md (§11 Implementasi dengan Blade dan Tailwind CSS), ALUR_PROSES.md

Struktur pada DESIGN_GUIDELINE.md §11 hanya mencakup bagian `resources/views`. Dokumen ini melengkapi seluruh struktur `app/`, `database/`, `routes/`, dan `tests/` berdasarkan ruang lingkup PRD (§4.1) — autentikasi, master menu, simulasi transaksi POS, resep/BOM, produksi, persediaan, pembelian/pemasok, dan dashboard/laporan — supaya tiap modul terpisah rapi dan mudah dirawat ketika tim bertambah atau fitur baru ditambahkan.

---

## 1. Prinsip Penataan

1. **Pisahkan per modul, bukan per jenis file.** Controller, Request, dan Service untuk modul yang sama dikelompokkan dalam sub-folder bernama modul tersebut (bukan ditumpuk rata di `app/Http/Controllers`).
2. **Logika bisnis dipindah ke Service**, bukan ditulis di controller. Ini penting karena beberapa aturan bisnis PRD §8 (pengurangan stok satu titik, estimasi kebutuhan bahan, anti-duplikasi transaksi) dipakai di lebih dari satu tempat.
3. **Role menentukan struktur routes & views**, sesuai §4 dan §5 PRD (Owner/Manager, Admin/Kasir, Staff Produksi, Staff Gudang) — bukan hak akses yang dicek manual di tiap controller.
4. **Command simulasi (Scheduler) dipisah dari controller biasa**, karena jadwalnya berjalan otomatis tanpa HTTP request (ALUR_PROSES §3 & §14).
5. **Satu Model = satu tabel di §10 PRD.** Jangan membuat Model baru di luar daftar tanpa alasan, dan jangan menggabungkan dua entitas ke satu Model.

---

## 2. Struktur Folder `app/`

```text
app/
├── Console/
│   └── Commands/
│       └── Simulation/
│           └── GenerateDummyTransaction.php      # FR-09–FR-13, ALUR §3
│
├── Enums/
│   ├── Role.php                                  # owner, admin_kasir, staff_produksi, staff_gudang
│   ├── TransactionSource.php                     # simulation | actual (FR-16)
│   ├── StockMovementType.php                     # in, out, adjustment, waste
│   └── PurchaseOrderStatus.php
│
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── LoginController.php
│   │   │   └── PasswordController.php            # FR-01, FR-04
│   │   ├── Owner/
│   │   │   ├── DashboardController.php           # §6.2
│   │   │   ├── UserManagementController.php       # FR-03
│   │   │   └── ApprovalController.php             # approval stok/PO jika dibutuhkan
│   │   ├── Admin/
│   │   │   ├── MenuController.php                 # FR-05–FR-08
│   │   │   ├── CategoryController.php              # FR-06
│   │   │   ├── DashboardController.php             # §6.3
│   │   │   └── TransactionController.php           # FR-14, §6.6
│   │   ├── Production/
│   │   │   ├── DashboardController.php             # §6.4
│   │   │   ├── RecipeController.php                 # FR-17–FR-18, §6.7
│   │   │   ├── ProductionPlanController.php         # FR-20
│   │   │   ├── ProductionRecordController.php       # FR-21
│   │   │   ├── IngredientUsageController.php        # FR-22
│   │   │   └── WasteController.php                  # FR-23
│   │   ├── Warehouse/
│   │   │   ├── DashboardController.php              # §6.5
│   │   │   ├── IngredientController.php             # FR-25–FR-26, §6.8
│   │   │   ├── SupplierController.php               # FR-33
│   │   │   ├── PurchaseOrderController.php          # FR-34
│   │   │   ├── GoodsReceiptController.php           # FR-35–FR-36
│   │   │   ├── StockMovementController.php          # FR-27
│   │   │   ├── StockCardController.php              # FR-28
│   │   │   └── StockOpnameController.php            # FR-29
│   │   └── Report/
│   │       ├── SalesReportController.php            # FR-38–FR-40
│   │       ├── InventoryReportController.php        # FR-41
│   │       └── ProductionReportController.php       # FR-42
│   │
│   ├── Requests/
│   │   ├── Menu/{StoreMenuRequest,UpdateMenuRequest}.php
│   │   ├── Recipe/{StoreRecipeRequest,UpdateRecipeRequest}.php
│   │   ├── Inventory/{StockMovementRequest,StockOpnameRequest}.php
│   │   ├── Purchasing/{StorePurchaseOrderRequest,GoodsReceiptRequest}.php
│   │   └── Production/{ProductionRecordRequest,WasteRequest}.php
│   │
│   └── Middleware/
│       ├── EnsureUserHasRole.php                   # FR-02
│       └── LogUserAction.php                       # jejak audit §8.10
│
├── Models/
│   ├── User.php
│   ├── Category.php
│   ├── Product.php
│   ├── Ingredient.php
│   ├── Unit.php
│   ├── ProductRecipe.php
│   ├── RecipeItem.php
│   ├── Transaction.php
│   ├── TransactionItem.php
│   ├── ProductionPlan.php
│   ├── ProductionRecord.php
│   ├── IngredientUsage.php
│   ├── WasteRecord.php
│   ├── Supplier.php
│   ├── PurchaseOrder.php
│   ├── PurchaseOrderItem.php
│   ├── StockMovement.php
│   ├── StockOpname.php
│   ├── StockOpnameItem.php
│   └── SimulationLog.php                           # scheduler_runs, ALUR §14
│
├── Services/
│   ├── Simulation/
│   │   └── TransactionSimulatorService.php          # ALUR §3 langkah 2–10
│   ├── Sales/
│   │   └── SalesReportService.php
│   ├── Recipe/
│   │   └── IngredientRequirementService.php         # ALUR §6, aturan bisnis §8.6
│   ├── Production/
│   │   └── ProductionService.php                     # catat hasil + pemakaian + waste
│   ├── Inventory/
│   │   ├── StockService.php                          # satu titik pengurangan stok, §8.8
│   │   ├── StockCardService.php
│   │   └── StockOpnameService.php
│   └── Purchasing/
│       └── GoodsReceiptService.php                   # stok bertambah sesuai diterima, §8.9
│
├── Policies/
│   ├── UserPolicy.php
│   ├── RecipePolicy.php
│   ├── StockAdjustmentPolicy.php                      # siapa boleh approve opname
│   └── PurchaseOrderPolicy.php
│
├── Observers/
│   └── TransactionObserver.php                        # trigger estimasi kebutuhan bahan
│
└── Providers/
    └── (default Laravel, tidak berubah)
```

---

## 3. Struktur Folder `database/`

```text
database/
├── migrations/
│   ├── 2026_xx_xx_create_users_table.php
│   ├── 2026_xx_xx_create_categories_table.php
│   ├── 2026_xx_xx_create_products_table.php
│   ├── 2026_xx_xx_create_units_table.php
│   ├── 2026_xx_xx_create_ingredients_table.php
│   ├── 2026_xx_xx_create_product_recipes_table.php
│   ├── 2026_xx_xx_create_recipe_items_table.php
│   ├── 2026_xx_xx_create_transactions_table.php
│   ├── 2026_xx_xx_create_transaction_items_table.php
│   ├── 2026_xx_xx_create_production_plans_table.php
│   ├── 2026_xx_xx_create_production_records_table.php
│   ├── 2026_xx_xx_create_ingredient_usages_table.php
│   ├── 2026_xx_xx_create_waste_records_table.php
│   ├── 2026_xx_xx_create_suppliers_table.php
│   ├── 2026_xx_xx_create_purchase_orders_table.php
│   ├── 2026_xx_xx_create_purchase_order_items_table.php
│   ├── 2026_xx_xx_create_stock_movements_table.php
│   ├── 2026_xx_xx_create_stock_opnames_table.php
│   ├── 2026_xx_xx_create_stock_opname_items_table.php
│   └── 2026_xx_xx_create_simulation_logs_table.php
│
├── seeders/   (snapshot Tahap 0 - daftar aktual sudah berkembang, lihat
│   │           SEEDER-DATA-REAL.md & SEEDER-BOM-PRODUKSI.md untuk yang final)
│   ├── DatabaseSeeder.php
│   ├── RoleUserSeeder.php          # 3 role: owner, produksi, gudang (admin dihapus - PENYESUAIAN-TA.md Bagian 1)
│   ├── UnitSeeder.php
│   ├── CategorySeeder.php
│   ├── IngredientSeeder.php
│   ├── GelatoFlavorIngredientSeeder.php
│   ├── ProductSeeder.php
│   ├── SemiFinishedProductSeeder.php
│   └── RecipeSeeder.php            # resep seluruh menu jual + produk semi-finished, SEEDER-BOM-PRODUKSI.md §4-5
│
└── factories/
    ├── ProductFactory.php
    ├── IngredientFactory.php
    └── TransactionFactory.php      # dipakai juga oleh generator simulasi saat testing
```

---

## 4. Struktur Folder `routes/`

Dipecah per role agar tidak ada satu `web.php` raksasa, selaras dengan FR-02 (batasan halaman per role):

```text
routes/
├── web.php              # hanya daftar require + redirect root
├── auth.php             # login, logout, password
├── owner.php            # prefix: /owner, middleware: role:owner
├── admin.php            # prefix: /admin, middleware: role:admin_kasir
├── production.php       # prefix: /produksi, middleware: role:staff_produksi
├── warehouse.php        # prefix: /gudang, middleware: role:staff_gudang
└── console.php          # default Laravel + registrasi schedule simulasi (ALUR §14)
```

---

## 5. Struktur Folder `resources/views/` (pelengkap §11 Design Guideline)

```text
resources/views/
├── layouts/
│   ├── app.blade.php
│   └── guest.blade.php
├── components/
│   ├── sidebar.blade.php
│   ├── topbar.blade.php
│   ├── stat-card.blade.php
│   ├── status-badge.blade.php
│   ├── data-table.blade.php
│   └── empty-state.blade.php        # state empty/error/loading, §11 prinsip terakhir
├── auth/
│   └── login.blade.php
├── owner/
│   ├── dashboard.blade.php
│   └── users/{index,create,edit}.blade.php
├── admin/
│   ├── dashboard.blade.php
│   ├── menu/{index,create,edit}.blade.php
│   └── transactions/{index,show}.blade.php
├── production/
│   ├── dashboard.blade.php
│   ├── recipes/{index,create,edit}.blade.php
│   ├── plans/{index,create}.blade.php
│   ├── records/create.blade.php
│   └── waste/create.blade.php
├── warehouse/
│   ├── dashboard.blade.php
│   ├── ingredients/{index,create,edit}.blade.php
│   ├── suppliers/{index,create,edit}.blade.php
│   ├── purchase-orders/{index,create,show}.blade.php
│   ├── goods-receipts/create.blade.php
│   ├── stock-cards/index.blade.php
│   └── stock-opnames/{index,create}.blade.php
└── reports/
    ├── sales.blade.php
    ├── inventory.blade.php
    └── production.blade.php
```

---

## 6. Modul Pendukung Lain

```text
config/
└── simulation.php        # interval scheduler, batas kuantitas acak (ALUR §3, §16)

tests/
├── Feature/
│   ├── Auth/
│   ├── Menu/
│   ├── Simulation/        # idempotensi transaksi dummy (aturan bisnis §8.3)
│   ├── Recipe/
│   ├── Production/
│   ├── Inventory/
│   └── Purchasing/
└── Unit/
    ├── Services/
    │   ├── IngredientRequirementServiceTest.php
    │   └── StockServiceTest.php
    └── Enums/
```

---

## 7. Mengapa Struktur Ini Mudah Dirawat

- **Satu modul = satu folder** di `Controllers/`, `Requests/`, `Services/`, dan `views/` — menambah fitur baru (misal ekspor laporan, FR-44) tinggal menambah file di folder yang sudah ada, tanpa menyentuh modul lain.
- **Service terpisah dari Controller** membuat aturan bisnis kritis (satu titik pengurangan stok, anti-duplikasi transaksi simulasi, perhitungan estimasi bahan) hanya ditulis sekali dan dites secara terpisah (`tests/Unit/Services`), sesuai kebutuhan nonfungsional *Maintainability* dan *Reliability* di PRD §9.
- **Routes per role** membuat audit hak akses (FR-02) tinggal membuka satu file, bukan menyisir seluruh `web.php`.
- **Console/Commands/Simulation** terisolasi dari HTTP layer, sehingga perubahan logika scheduler (ALUR §3, §14) tidak berisiko merusak controller lain.
- **Enums** untuk status dan sumber data (role, transaction source, stock movement type) mencegah penulisan string bebas yang mudah typo dan sulit dilacak saat sistem berkembang.

Struktur ini masih bisa diperkecil jika beberapa modul (misalnya Purchasing) belum diimplementasikan di tahap awal — cukup kosongkan foldernya dulu, kerangka nama tetap konsisten untuk tahap berikutnya.

---

## 8. Struktur Pengerjaan (Development Workflow)

Urutan kerja berikut mengikuti alur: **Instalasi → Setup Folder → Database → Backend → Testing Backend → Frontend**. Tiap tahap dirancang agar tahap berikutnya tidak perlu bongkar ulang tahap sebelumnya — database dan service selesai & teruji dulu sebelum tampilan dibangun di atasnya.

### Tahap 0 — Instalasi

1. Install Laravel baru (`laravel new giggle-bali` atau `composer create-project laravel/laravel`).
2. Install dependency wajib sesuai PRD §6: Tailwind CSS, Laravel Breeze/UI dasar (untuk Auth FR-01–FR-04), dan paket testing (`phpunit` sudah bawaan Laravel).
3. Siapkan `Dockerfile` + `docker-compose.yml` (app, MySQL, dan opsional queue/scheduler container) sesuai kebutuhan nonfungsional *Deployment consistency* (PRD §9).
4. Siapkan `.env`, generate `APP_KEY`, sambungkan ke MySQL, lalu pastikan `php artisan serve` / container jalan sebelum lanjut.

### Tahap 1 — Setup Folder

1. Buat seluruh folder kosong sesuai struktur di §2–§6 dokumen ini (`app/Enums`, `app/Services/*`, `app/Console/Commands/Simulation`, `routes/{owner,admin,production,warehouse}.php`, dst). Folder kosong dulu, isi belakangan — tujuannya supaya penamaan konsisten sejak awal dan tidak ada modul yang "nyasar" ke folder lain saat tim/waktu bertambah.
2. Daftarkan file route baru (§4) ke `bootstrap/app.php` / `RouteServiceProvider` beserta middleware role (§2, `EnsureUserHasRole`).
3. Commit struktur kosong ini sebagai base commit, sebelum mulai menulis logika — supaya histori git jelas memisahkan "scaffolding" dari "fitur".

### Tahap 2 — Database

Urutan ini penting karena beberapa tabel bergantung pada tabel lain (relasi FK):

1. Migration tabel independen dulu: `users`, `categories`, `units`, `suppliers`.
2. Migration tabel master yang bergantung pada tabel di atas: `products`, `ingredients`.
3. Migration tabel relasi resep: `product_recipes`, `recipe_items` (ALUR §5).
4. Migration transaksi: `transactions`, `transaction_items` (FR-13).
5. Migration produksi: `production_plans`, `production_records`, `ingredient_usages`, `waste_records`.
6. Migration pembelian & stok: `purchase_orders`, `purchase_order_items`, `stock_movements`, `stock_opnames`, `stock_opname_items`.
7. Migration pendukung: `simulation_logs` (ALUR §14).
8. Tulis Model Eloquent + relasi (`belongsTo`/`hasMany`) untuk setiap tabel di atas, lalu jalankan `php artisan migrate`.
9. Isi Seeder & Factory (§3) — minimal 1 user per role, beberapa produk + resep contoh, supaya tahap backend berikutnya punya data untuk dites, bukan database kosong.

### Tahap 3 — Backend

Kerjakan **per modul, dari yang paling mendasar ke yang bergantung padanya**, bukan dari halaman yang paling terlihat:

1. **Auth & Role** (FR-01–FR-04) — login, logout, middleware role. Semua modul berikutnya butuh ini.
2. **Master Menu** (FR-05–FR-08) — Admin bisa kelola produk/kategori, karena resep & simulasi butuh data produk aktif.
3. **Resep/BOM** (FR-17–FR-18) — bergantung pada Master Menu & Ingredient.
4. **Master Bahan Baku** (FR-25–FR-26) — bisa dikerjakan paralel dengan Resep, karena resep butuh daftar bahan.
5. **Simulasi Transaksi POS** (FR-09–FR-16, ALUR §3) — `TransactionSimulatorService` + `GenerateDummyTransaction` command, baru bisa jalan setelah Master Menu siap. Uji idempotensi (aturan bisnis §8.3) di tahap ini juga.
6. **Estimasi Kebutuhan Bahan** (FR-19, ALUR §6) — `IngredientRequirementService`, bergantung pada Transaksi + Resep yang sudah ada.
7. **Produksi** (FR-20–FR-24) — rencana, hasil produksi, pemakaian aktual, waste.
8. **Persediaan & Stok** (FR-27–FR-32) — `StockService` sebagai satu titik pengurangan stok (aturan bisnis §8.8); modul ini yang dipanggil dari Produksi dan/atau Transaksi sesuai keputusan yang perlu divalidasi di PRD §15.
9. **Pembelian & Penerimaan** (FR-33–FR-37) — PO, goods receipt, menambah stok (aturan bisnis §8.9).
10. **Dashboard & Laporan** (FR-38–FR-44) — dikerjakan terakhir karena hanya membaca data dari modul-modul di atas.

### Tahap 4 — Testing Backend

Tes ditulis **menyusul tiap modul selesai di Tahap 3**, bukan ditumpuk di akhir semua modul:

1. Unit test untuk Service berisiko tinggi dulu: `IngredientRequirementServiceTest`, `StockServiceTest` — ini yang paling sering dipakai ulang antar modul.
2. Feature test idempotensi simulasi: jalankan command simulasi dua kali dengan kondisi sama, pastikan tidak ada transaksi ganda (ALUR §3 Kondisi Khusus, aturan bisnis §8.3).
3. Feature test per modul sesuai urutan Tahap 3 (Auth → Menu → Resep → Produksi → Persediaan → Pembelian).
4. Scenario test alur lintas modul (Integration Testing, PRD §13): transaksi → estimasi kebutuhan bahan → produksi → stok berkurang satu kali saja.
5. Baru lanjut ke modul/tahap berikutnya setelah test modul sebelumnya hijau — supaya bug di fondasi (misalnya Stok) tidak terbawa ke modul yang bergantung padanya (Laporan).

### Tahap 5 — Frontend

Frontend dikerjakan **terakhir**, setelah backend + testing tiap modul selesai, supaya tampilan dibangun di atas data dan endpoint yang sudah benar — bukan sebaliknya:

1. `layouts/` dan `components/` dasar dulu (sidebar, topbar, stat-card, status-badge, data-table) sesuai DESIGN_GUIDELINE §5, karena semua halaman role memakainya.
2. Halaman `auth/login.blade.php`.
3. View per role mengikuti urutan modul backend yang sudah jadi: Admin (Menu & Transaksi) → Production (Resep, Rencana, Hasil, Waste) → Warehouse (Bahan, Supplier, PO, Stok) → Owner (Dashboard & User Management) → Reports.
4. Terapkan state loading/empty/error/success di tiap halaman (DESIGN_GUIDELINE §11), bukan ditambahkan belakangan.
5. Responsive check terakhir: desktop → tablet → mobile (DESIGN_GUIDELINE §9), setelah semua halaman fungsional selesai di desktop.
6. Scenario-Based UAT (PRD §13) dijalankan di tahap ini, per role, menggunakan kriteria keberhasilan PRD §12.

> Catatan penerapan: kerjakan tiap tahap/modul dengan standar kode yang konsisten dan rapi (penamaan, struktur, validasi, dan error handling yang jelas di setiap lapisan) — bukan sekadar "yang penting jalan" — karena struktur ini dirancang untuk dirawat jangka panjang, bukan sekali pakai untuk demo.
