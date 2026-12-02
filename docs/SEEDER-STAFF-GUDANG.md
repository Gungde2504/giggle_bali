# Seeder Data Staff Gudang: Pemasok, Stok Awal, Pembelian, Stock Opname

Lanjutan dari `SEEDER-DATA-REAL.md` dan `SEEDER-BOM-PRODUKSI.md`.
Dokumen ini mengisi data untuk peran **Staff Gudang**: master pemasok,
stok awal bahan baku, riwayat pembelian (termasuk penerimaan barang),
dan contoh stock opname.

**Koreksi dari `SEEDER-BOM-PRODUKSI.md`**: "Sirup Vanilla (Batch Pagi)"
dan "Sirup Caramel (Batch Pagi)" sebagai produk semi-finished **dibatalkan**
— sirup dianggap bahan baku yang dibeli jadi dari pemasok (lihat Bagian
0.1). Yang tetap berstatus semi-finished/diproduksi pagi hanya **Cold
Brew Concentrate** dan **Gelato Base Mix**. Kalau belum sempat eksekusi
2 produk sirup itu, tidak masalah — kalau sudah terlanjur dibuat,
hapus saja dari `ProductSeeder`/`RecipeSeeder`.

Semua angka stok/harga di dokumen ini **placeholder untuk
seeding/demo**, bukan data pembelian aktual — tandai di laporan TA
kalau dipakai sebagai contoh, bukan fakta operasional.

---

## 0. Keputusan Desain

### 0.1 Sirup = bahan baku, bukan produksi batch
Direvisi dari dokumen sebelumnya (lihat catatan di atas).

### 0.2 Seeder HARUS lewat Service, bukan insert langsung
`PurchaseOrderSeeder` dan `StockOpnameSeeder` **wajib memanggil**
`GoodsReceiptService::receive()` dan `StockOpnameService::record()` —
bukan `Model::create()` langsung ke tabel. Alasannya: dua service ini
yang bertanggung jawab membuat `StockMovement` dan memperbarui
`current_stock` di `ingredients` secara konsisten (aturan bisnis
§8.9–8.10). Kalau seeder insert langsung ke `purchase_order_items`/
`stock_opnames`, stok di `ingredients` tidak ikut ter-update dan data
jadi tidak sinkron dengan `stock_movements`.

### 0.3 Es Batu tidak dibeli dari pemasok
"Es Batu" tidak dikasih pemasok (dibuat sendiri dari air, bukan
dibeli) — stoknya diisi langsung lewat seeder (set `current_stock`
manual), tidak melalui alur Purchase Order.

---

## 1. Master Pemasok (`suppliers`)

| Nama | Kontak | Telepon | Kategori Bahan yang Dipasok |
|---|---|---|---|
| CV Kopi Nusantara Bali | Pak Wayan | 081234500001 | Biji Kopi |
| UD Dairy Segar Denpasar | Bu Komang | 081234500002 | Susu UHT Full Cream, Susu Oat |
| Toko Sirup & Perasa Giggle | Pak Made | 081234500003 | Sirup Vanilla/Caramel/Blueberry/Strawberry/Berry Mix/Orange/Hazelnut/Butterscotch, Gula Aren, Bubuk Matcha, Bubuk Cokelat, Garam |
| Pasar Buah Segar Badung | Bu Ayu | 081234500004 | Buah Pisang, Mangga, Dragon Fruit |
| Distributor Gelato Paste Bali | Pak Putu | 081234500005 | 14 Rasa Gelato (Vanilla, Pistachio, Nutella, dst) |
| CV Kemasan Praktis | Bu Sri | 081234500006 | Cup, Tutup, Sedotan, Sugar Cone, Maxy Cone |
| Bakery Supply Denpasar | Pak Agus | 081234500007 | Bahan dasar baking (Tepung Terigu Protein Tinggi, Mentega Tawar, Ragi Instan, dst - lihat SEEDER-BAHAN-PENDUKUNG-DAN-ADONAN.md Bagian A), Biscof Spread, Choco Chip |
| Depo Air Mineral Giggle | Pak Nyoman | 081234500008 | Air Mineral galon |

- [x] Buat `database/seeders/SupplierSeeder.php` — insert 8 pemasok di atas.

---

## 2. Stok Awal Bahan Baku (`ingredients`)

Update kolom `current_stock`, `minimum_stock`, `expiry_date` pada
seluruh bahan dari `SEEDER-BOM-PRODUKSI.md` Bagian 2. Yang **tidak**
disebut `expiry_date` di tabel berarti `null` (bahan kering, tahan lama).

### Kopi & Susu Dasar
| Bahan | Stok Awal | Min. Stok | Expiry |
|---|---:|---:|---|
| Biji Kopi (Espresso Base) | 15000 g | 3000 g | - |
| Susu UHT Full Cream | 40000 ml | 8000 ml | +14 hari dari seed |
| Susu Oat | 10000 ml | 2000 ml | +20 hari dari seed |
| Es Batu | 50000 g | 10000 g | - |
| Air Mineral | 60000 ml | 10000 ml | - |

### Sirup & Rasa
| Bahan | Stok Awal | Min. Stok | Expiry |
|---|---:|---:|---|
| Sirup Vanilla | 5000 ml | 1000 ml | +180 hari |
| Sirup Caramel | 5000 ml | 1000 ml | +180 hari |
| Gula Aren/Palm Sugar | 5000 ml | 1000 ml | - |
| Bubuk Matcha | 3000 g | 500 g | +365 hari |
| Bubuk Cokelat | 4000 g | 800 g | +365 hari |
| Sirup Blueberry | 4000 ml | 800 ml | +180 hari |
| Sirup Strawberry | 4000 ml | 800 ml | +180 hari |
| Sirup Berry Mix | 3000 ml | 600 ml | +180 hari |
| Sirup Orange | 3000 ml | 600 ml | +180 hari |
| Sirup Hazelnut | 3000 ml | 600 ml | +180 hari |
| Sirup Butterscotch | 3000 ml | 600 ml | +180 hari |
| Garam (Seasalt Caramel) | 2000 g | 300 g | - |
| Buah Pisang | 3000 g | 500 g | +5 hari |
| Buah Mangga | 3000 g | 500 g | +5 hari |
| Buah Naga/Dragon Fruit | 3000 g | 500 g | +5 hari |

### Rasa Gelato (14 item, semua satuan gram)
| Bahan | Stok Awal | Min. Stok | Expiry |
|---|---:|---:|---|
| Vanilla | 2000 g | 400 g | +90 hari |
| Strawberry Yoghurt Honey | 2000 g | 400 g | +90 hari |
| Seasalt Caramel | 2000 g | 400 g | +90 hari |
| Lemon | 2000 g | 400 g | +90 hari |
| Pistachio | 2500 g | 400 g | +90 hari |
| Bubble Gum | 1500 g | 300 g | +90 hari |
| Nutella | 2500 g | 400 g | +90 hari |
| Cookies | 2000 g | 400 g | +90 hari |
| Lotus Biscof | 2000 g | 400 g | +90 hari |
| Tiramisu | 1500 g | 300 g | +90 hari |
| Wildberry Cheese Cheesecake | 1500 g | 300 g | +90 hari |
| Mango | 2000 g | 400 g | +90 hari |
| Hazelnut | 2000 g | 400 g | +90 hari |
| Chocomint | 1500 g | 300 g | +90 hari |

### Kemasan/Topping
| Bahan | Stok Awal | Min. Stok | Expiry |
|---|---:|---:|---|
| Cup Kecil (Small Cup) | 300 pcs | 50 pcs | - |
| Cup Besar (Large Cup) | 150 pcs | 30 pcs | - |
| Sugar Cone | 200 pcs | 40 pcs | - |
| Maxy Cone | 150 pcs | 30 pcs | - |
| Cup Minuman 16oz | 500 pcs | 100 pcs | - |
| Cup Minuman 22oz | 200 pcs | 40 pcs | - |
| Tutup Cup | 700 pcs | 100 pcs | - |
| Sedotan | 700 pcs | 100 pcs | - |

### Bahan Pastry & Cookies
| Bahan | Stok Awal | Min. Stok | Expiry |
|---|---:|---:|---|
| Adonan Croissant Beku | 150 pcs | 30 pcs | +60 hari |
| Cokelat Batang (Pain au Chocolate) | 2000 g | 400 g | +180 hari |
| Adonan Cinnamon Roll Beku | 100 pcs | 20 pcs | +60 hari |
| Adonan Cookies Beku | 150 pcs | 30 pcs | +60 hari |
| Biscof Spread | 2000 g | 400 g | +180 hari |
| Double Choco Chip | 2000 g | 400 g | +180 hari |
| White Chocolate Chip | 2000 g | 400 g | +180 hari |

- [x] Buat `database/seeders/IngredientStockSeeder.php` — jalankan
  SETELAH `IngredientSeeder`/`GelatoFlavorIngredientSeeder` (sudah ada
  dari dokumen sebelumnya), cukup `update()` kolom `current_stock`,
  `minimum_stock`, `expiry_date` berdasar `name`. Expiry dihitung dari
  `now()->addDays(n)` saat seeding, bukan tanggal statis, supaya tidak
  basi setiap kali `migrate:fresh --seed` dijalankan ulang. "Buah
  Pisang"/"Buah Mangga"/"Buah Naga/Dragon Fruit" di tabel atas dipetakan
  ke ingredient "...(Smoothie)" (dikonfirmasi user: bahan yang sama,
  beda suffix nama saja).

---

## 3. Riwayat Pembelian (`purchase_orders` + `purchase_order_items`)

Buat 4 PO contoh dengan status berbeda, supaya fitur dashboard/laporan
(status PO, stok masuk) punya variasi data untuk didemokan:

| PO # | Pemasok | Tanggal | Status Target | Item |
|---|---|---|---|---|
| PO-0001 | UD Dairy Segar Denpasar | H-10 | `received` (lunas diterima) | Susu UHT Full Cream 20000 ml @ Rp 18.000/l; Susu Oat 5000 ml @ Rp 35.000/l |
| PO-0002 | Toko Sirup & Perasa Giggle | H-7 | `received` | Sirup Vanilla 3000 ml @ Rp 45.000/l; Sirup Caramel 3000 ml @ Rp 45.000/l; Bubuk Matcha 1000 g @ Rp 180.000/kg |
| PO-0003 | Distributor Gelato Paste Bali | H-5 | `partially_received` (baru sebagian bahan datang) | Pistachio 1000 g, Nutella 1000 g, Vanilla 1000 g @ Rp 95.000/kg — Pistachio diterima penuh, Nutella baru diterima separuh (500 g), Vanilla belum diterima sama sekali (dikonfirmasi user - versi ini yang benar, bukan kalimat ringkasan versi sebelumnya yang bertentangan dengan instruksi detail di bawah) |
| PO-0004 | CV Kemasan Praktis | H-2 | `ordered` (belum ada barang diterima sama sekali) | Cup Minuman 16oz 500 pcs @ Rp 850/pcs; Tutup Cup 500 pcs @ Rp 300/pcs |

- [x] Buat `database/seeders/PurchaseOrderSeeder.php`:
  1. Buat `PurchaseOrder` + `PurchaseOrderItem` (status awal `ordered`
     untuk semua, `quantity_received = 0`) lewat `Model::create()` —
     ini tahap "pemesanan", belum menyentuh stok, jadi aman insert
     langsung.
  2. Untuk PO-0001 dan PO-0002: panggil
     `app(GoodsReceiptService::class)->receive($po, [...items dengan
     quantity_received penuh...], $recordedBy)` — `$recordedBy` = user
     Staff Gudang hasil seed. Ini otomatis mengubah status jadi
     `received` dan menambah `current_stock` + membuat `StockMovement`.
  3. Untuk PO-0003: panggil `GoodsReceiptService::receive()` HANYA
     untuk Pistachio (full) dan Nutella (separuh dari
     `quantity_ordered`) — Vanilla **tidak** dipanggil servicenya
     sama sekali supaya masih ada sisa belum diterima dan status
     otomatis jadi `partially_received`.
  4. PO-0004: tidak dipanggil service sama sekali — biarkan status
     `ordered`.

---

## 4. Stock Opname Contoh (`stock_opnames` + `stock_opname_items`)

Satu opname mingguan dengan 2 baris selisih (supaya fitur
"penyesuaian stok" ada datanya), sisanya pas:

| Bahan | Stok Sistem (sebelum opname) | Stok Fisik (hasil hitung) | Alasan |
|---|---:|---:|---|
| Biji Kopi (Espresso Base) | (ambil dari `current_stock` saat ini) | sistem − 300 g | Penyusutan saat roasting/penyimpanan |
| Sirup Blueberry | (ambil dari `current_stock` saat ini) | sistem − 150 ml | Tumpah saat pemindahan wadah |
| Cup Minuman 16oz | (ambil dari `current_stock` saat ini) | sama persis | - |
| Sugar Cone | (ambil dari `current_stock` saat ini) | sama persis | - |

- [x] Buat `database/seeders/StockOpnameSeeder.php` — panggil
  `app(StockOpnameService::class)->record($items, $performedBy,
  'Stock opname mingguan rutin')`, `$performedBy` = user Staff Gudang.
  `$items` ambil `physical_quantity` dari `current_stock` ingredient
  terkini dikurangi selisih di tabel atas (ambil nilai `current_stock`
  via query di dalam seeder, bukan angka statis, supaya tetap valid
  berapa pun urutan seeder sebelumnya dijalankan).

---

## 5. Urutan Load Seeder di `DatabaseSeeder.php`

Urutan final gabungan dari 3 dokumen (`SEEDER-DATA-REAL.md`,
`SEEDER-BOM-PRODUKSI.md`, dokumen ini):

1. `RoleUserSeeder` (atau taruh di awal supaya `$recordedBy`/
   `$performedBy` di seeder gudang & produksi bisa pakai user yang
   sudah ada — **pastikan ini jalan duluan**, beda dari urutan di
   dokumen sebelumnya yang naruh di akhir).
2. `CategorySeeder`
3. `UnitSeeder`
4. `IngredientSeeder` + `GelatoFlavorIngredientSeeder`
5. `SupplierSeeder` *(baru)*
6. `IngredientStockSeeder` *(baru — isi stok awal setelah ingredient & supplier ada)*
7. `ProductSeeder` (+ 2 produk semi-finished yang tersisa: Cold Brew
   Concentrate, Gelato Base Mix — bukan 4 seperti versi sebelumnya)
8. `RecipeSeeder`
9. `PurchaseOrderSeeder` *(baru)*
10. `StockOpnameSeeder` *(baru)*

- [x] Perbaiki urutan `RoleUserSeeder` di `DatabaseSeeder.php` kalau
  posisinya masih di akhir dari pengerjaan sebelumnya.

---

## 6. Test yang Perlu Ditambahkan

- [x] `tests/Feature/Purchasing/PurchaseOrderSeederTest.php` — assert
  setelah `DatabaseSeeder` jalan: PO-0001 & PO-0002 berstatus
  `received`, PO-0003 `partially_received`, PO-0004 `ordered`;
  `quantity_received` tiap item PO-0003/0004 sesuai target; ada baris
  `stock_movements` type `in` untuk tiap penerimaan (termasuk pastikan
  "Vanilla" di PO-0003 TIDAK punya movement karena belum diterima).
- [x] Assert stock opname menghasilkan baris `stock_movements` type
  `adjustment` hanya untuk 2 bahan yang punya selisih, bukan ke-4
  bahan yang dicek. (`tests/Feature/Inventory/StockOpnameSeederTest.php`)

---

## 7. Urutan Pengerjaan

1. `SupplierSeeder` (Bagian 1) + `IngredientStockSeeder` (Bagian 2) —
   jalankan, cek manual stok & pemasok masuk benar.
2. Perbaiki urutan seeder di `DatabaseSeeder.php` (Bagian 5) sebelum
   lanjut — kalau `RoleUserSeeder` masih di akhir, pindahkan dulu.
3. Revisi `SEEDER-BOM-PRODUKSI.md`: hapus 2 produk semi-finished sirup
   (Bagian 0.1) dari `ProductSeeder`/`RecipeSeeder` kalau sudah
   terlanjur dibuat di sesi sebelumnya.
4. `PurchaseOrderSeeder` (Bagian 3) — jalankan test, pastikan status
   PO & stok ter-update benar lewat `GoodsReceiptService`.
5. `StockOpnameSeeder` (Bagian 4) — jalankan test, pastikan selisih
   tercatat benar lewat `StockOpnameService`.
