# Pelengkapan Bahan Baku: Adonan Pastry, Bahan Pendukung, Topping

Lanjutan dari `SEEDER-RESEP-RASA-LENGKAP.md`. Dokumen itu menutup celah
rasa gelato; dokumen ini menutup 3 celah lain yang ditemukan setelah
riset referensi resep asli tiap minuman/pastry di menu Giggle Bali:

1. **Adonan pastry** masih dimodelkan sebagai barang jadi beli dari
   pemasok (`Adonan Croissant/Cinnamon Roll/Cookies Beku`) - diubah jadi
   **dibuat sendiri dari bahan dasar** (keputusan eksplisit Owner).
2. **Bahan pendukung** (kemasan tambahan, topping/garnish, sirup gula
   dasar) belum ada.
3. **2 resep minuman salah secara resep** - ditemukan saat riset
   referensi: `Affogato` seharusnya pakai gelato (bukan susu), dan
   `Mont Blanc`/`Matcha Cloud` butuh bahan topping khusus yang belum ada.

**Catatan skala perubahan**: Bagian A (adonan dari bahan dasar) adalah
penambahan scope paling besar di seluruh rangkaian dokumen seeder sesi
ini - menyentuh pemasok, ingredient, 3 produk semi-finished baru, dan
revisi 9 resep pastry/cookies. Baca dulu sebelum eksekusi, jangan
langsung dijalankan sekaligus dengan bagian lain.

---

## A. Adonan Pastry Dibuat Sendiri (Dari Bahan Dasar)

### A.1 Bahan Dasar Baru (semua `category_id` = "Bahan Pastry & Cookies")

| Nama | Satuan | Keterangan |
|---|---|---|
| Tepung Terigu Protein Tinggi | g | Untuk adonan beragi (croissant, cinnamon roll) |
| Mentega Tawar (Unsalted Butter) | g | Dough + laminating (roll-in) |
| Ragi Instan | g | Pengembang adonan beragi |
| Gula Pasir | g | Pemanis dasar - **berbeda** dari `Gula Aren/Palm Sugar` yang sudah ada (itu untuk minuman) |
| Gula Coklat/Brown Sugar | g | Isian cinnamon roll + cookies (beda dari Gula Pasir - kelembapan & rasa karamel) |
| Garam | g | Garam masak biasa - **berbeda** dari `Garam (Seasalt Caramel)` yang sudah ada (itu topping finishing, bukan bahan adonan) |
| Telur Ayam (Kocok Lepas) | g | ±50 g/butir, dikonversi ke gram supaya konsisten dengan bahan lain |
| Baking Soda | g | Pengembang cookies (bukan adonan beragi) |
| Baking Powder | g | Pengembang cookies, dipakai bersama baking soda |
| Bubuk Vanili | g | Perasa adonan cookies - **berbeda** dari `Sirup Vanilla` (itu sirup cair untuk minuman) |
| Bubuk Kayu Manis | g | Isian cinnamon roll |

Reuse ingredient yang sudah ada (jangan dibuat ulang): `Susu UHT Full
Cream` (ml), `Air Mineral` (ml).

### A.2 3 Produk Semi-Finished Baru (pola sama seperti Cold Brew/Gelato Base)

Sama seperti `Cold Brew Concentrate (Batch Pagi)` dan `Gelato Base Mix
(Batch Pagi)`: satu **Product** (`is_semi_finished=true`, untuk Staff
Produksi mencatat `ProductionRecord` batch pagi) + satu **Ingredient**
terpisah dengan nama berbeda (untuk dikonsumsi resep lain lewat
`recipe_items`, karena `recipe_items` hanya bisa merujuk ke ingredient,
bukan product - alasan sama seperti di dokumen-dokumen sebelumnya).

| Product (semi-finished) | Ingredient hasil (dikonsumsi resep lain) | Satuan ingredient |
|---|---|---|
| Adonan Croissant (Batch Pagi) | Lembaran Adonan Croissant | pcs |
| Adonan Cinnamon Roll (Batch Pagi) | Gulungan Adonan Cinnamon | pcs |
| Adonan Cookies (Batch Pagi) | Adonan Cookies Siap Panggang | pcs |

**Catatan penting**: sama seperti Cold Brew/Gelato Base, **belum ada
mekanisme otomatis yang menambah stok ingredient hasil saat
`ProductionRecord` produk semi-finished-nya dicatat** - itu memang
pekerjaan `SEEDER-BOM-PRODUKSI.md` Bagian 6 (scheduler produksi harian)
yang sudah sengaja ditahan. 3 ingredient baru di atas ikut pola yang
sama: `current_stock = 0` dulu, nanti diisi otomatis bareng Cold
Brew/Gelato Base saat Bagian 6 dikerjakan - **jangan buat mekanisme
terpisah khusus untuk adonan**, supaya semuanya selesai dalam satu
pengerjaan Bagian 6 nanti, bukan 3 cara berbeda.

### A.3 Resep Produksi 3 Adonan (konsumsi bahan dasar A.1)

Asumsi 1 batch menghasilkan jumlah potongan bulat - **placeholder,
wajib divalidasi Staff Produksi**, sama seperti semua angka resep di
seeder ini.

**Adonan Croissant (Batch Pagi)** - 1 batch = 25 pcs @ ~80 g:
| Bahan | Jumlah |
|---|---:|
| Tepung Terigu Protein Tinggi | 1000 g |
| Mentega Tawar | 600 g |
| Gula Pasir | 100 g |
| Ragi Instan | 15 g |
| Garam | 15 g |
| Susu UHT Full Cream | 300 ml |
| Air Mineral | 200 ml |
| Telur Ayam (Kocok Lepas) | 100 g |

**Adonan Cinnamon Roll (Batch Pagi)** - 1 batch = 20 pcs @ ~90 g:
| Bahan | Jumlah |
|---|---:|
| Tepung Terigu Protein Tinggi | 900 g |
| Mentega Tawar | 300 g |
| Gula Pasir | 150 g |
| Gula Coklat/Brown Sugar | 150 g |
| Ragi Instan | 12 g |
| Garam | 10 g |
| Susu UHT Full Cream | 350 ml |
| Telur Ayam (Kocok Lepas) | 100 g |
| Bubuk Kayu Manis | 30 g |

**Adonan Cookies (Batch Pagi)** - 1 batch = 30 pcs @ ~50 g:
| Bahan | Jumlah |
|---|---:|
| Tepung Terigu Protein Tinggi | 750 g |
| Mentega Tawar | 450 g |
| Gula Pasir | 300 g |
| Gula Coklat/Brown Sugar | 200 g |
| Telur Ayam (Kocok Lepas) | 100 g |
| Baking Soda | 5 g |
| Baking Powder | 5 g |
| Garam | 8 g |
| Bubuk Vanili | 10 g |

### A.4 Ganti Referensi di Resep Produk Jual

Di `RecipeSeeder`, ganti ingredient yang dipakai (nama lama → nama baru,
quantity tidak berubah kecuali disebutkan lain):

| Produk | Ingredient lama | Ingredient baru |
|---|---|---|
| Almond Croissant | `Adonan Croissant Beku` | `Lembaran Adonan Croissant` |
| Pain Au Chocolate | `Adonan Croissant Beku` | `Lembaran Adonan Croissant` |
| Plain Butter Croissant | `Adonan Croissant Beku` | `Lembaran Adonan Croissant` |
| Plain Butter Croissant (With Gelato) | `Adonan Croissant Beku` | `Lembaran Adonan Croissant` |
| Cinnamon Roll | `Adonan Cinnamon Roll Beku` | `Gulungan Adonan Cinnamon` |
| Biscof Cookies (+varian With Gelato) | `Adonan Cookies Beku` | `Adonan Cookies Siap Panggang` |
| Double Choco Cookies (+varian With Gelato) | `Adonan Cookies Beku` | `Adonan Cookies Siap Panggang` |
| Matcha White Chocolate (+varian With Gelato) | `Adonan Cookies Beku` | `Adonan Cookies Siap Panggang` |

### A.5 Nonaktifkan Ingredient Lama + Sesuaikan Seeder Lain

- [x] Cek referensi `Adonan Croissant Beku`, `Adonan Cinnamon Roll Beku`,
  `Adonan Cookies Beku` di `recipe_items`/`purchase_order_items`/
  `stock_movements`/`stock_opname_items` (pola sama seperti pengecekan
  6 ingredient lama di `SEEDER-RESEP-RASA-LENGKAP.md` Bagian 5) -
  nonaktifkan (`is_active = false`) kalau aman, gabung ke seeder
  pembersihan yang sama (`LegacyIngredientCleanupSeeder`) kalau seeder
  itu sudah dibuat di pengerjaan sebelumnya. **Selesai** (2026-12-02) -
  `LegacyIngredientCleanupSeeder` belum ada sebelumnya jadi dibuat baru
  (cek 4 tabel via relasi `Ingredient`, nonaktifkan hanya kalau tidak
  ada referensi tersisa). Setelah `migrate:fresh --seed`: ketiganya jadi
  `is_active = false`, tidak ada warning "masih punya referensi".
- [x] `IngredientStockSeeder`: hapus 3 baris stok untuk nama lama
  (`Adonan Croissant Beku`, `Adonan Cinnamon Roll Beku`, `Adonan Cookies
  Beku`), ganti dengan 3 baris baru untuk ingredient hasil (`Lembaran
  Adonan Croissant`, `Gulungan Adonan Cinnamon`, `Adonan Cookies Siap
  Panggang`) dengan `current_stock = 0` (pola sama seperti Cold Brew/
  Gelato Base - lihat A.2). **Selesai**, diverifikasi via tinker.
- [x] **Dampak ke pemasok** (`SupplierSeeder`/`SEEDER-STAFF-GUDANG.md`):
  deskripsi "Bakery Supply Denpasar" di dokumen itu bilang memasok
  "Adonan Croissant/Cinnamon Roll/Cookies Beku" - sekarang jadi tidak
  relevan (itu cuma dokumentasi di komentar kode, bukan kolom database,
  jadi tidak perlu migration, tapi perlu update komentar supaya tidak
  menyesatkan pembaca berikutnya). Pemasok ini sekarang **seharusnya
  memasok bahan dasar baking** (Tepung Terigu Protein Tinggi, Mentega
  Tawar, Ragi Instan, dst) - tidak perlu bikin seeder PO baru untuk ini
  sekarang, cukup perbarui komentarnya saja. **Jangan hapus** data
  `Supplier` "Bakery Supply Denpasar" itu sendiri. **Selesai** - komentar
  diperbarui di `SupplierSeeder.php` dan deskripsi di
  `SEEDER-STAFF-GUDANG.md`, data supplier tidak disentuh.

---

## B. Bahan Pendukung

### B.1 Kemasan/Consumable Tambahan

| Ingredient baru | Satuan | Dipakai di |
|---|---|---|
| Tisu | pcs | Semua Premium Soft Cookies (6 varian, dengan/tanpa gelato), semua Sugar Cone/Maxy Cone gelato (dimakan tangan) |
| Kantong Kertas Pastry | pcs | Semua Pastry (Almond Croissant, Pain Au Chocolate, Cinnamon Roll, Plain Butter Croissant ±gelato) |
| Sendok Gelato | pcs | Small Cup, Large Cup (gelato dalam cup, bukan cone) |
| Stiker Label Cup | pcs | **Semua** minuman yang pakai `Cup Minuman 16oz`/`22oz` (branding standar coffee shop) |

**Item yang MASIH belum jelas kemasannya** (jangan ditebak, tandai
untuk Owner): `Pistachio [1 Scoop]` tidak pernah dapat baris kemasan
sama sekali sejak `SEEDER-BOM-PRODUKSI.md` (sudah ditandai di situ juga)
- apakah dia pakai Small Cup, Sugar Cone, atau wadah lain? Putuskan ini
  dulu sebelum menambah kemasan ke produk ini.

### B.2 Topping/Garnish + Perbaikan 2 Resep yang Salah

Riset referensi resep asli menemukan 2 ketidaksesuaian:

**Affogato** - definisi asli: espresso dituang di atas gelato vanilla
(BUKAN espresso+susu seperti sekarang). Resep saat ini (`templateA`:
Biji Kopi + Susu UHT + Cup + Tutup) **salah secara resep**, ganti total
jadi:
```
Affogato:
- Biji Kopi (Espresso Base): 18 g
- Basis Gelato Netral (Gelato Base Mix): 28 g
- Vanilla (ingredient rasa gelato): 12 g
- Sendok Gelato: 1 pcs
- Cup Minuman 16oz: 1 pcs
```
(Hapus Susu UHT Full Cream dan Tutup Cup dari resep ini - affogato
tidak pakai susu, dan biasanya disajikan terbuka karena dimakan pakai
sendok selagi gelato meleleh.)

**Mont Blanc** - nama ini di dunia kopi biasanya berarti kopi + krim
kastanye (chestnut cream) + whipped cream, bukan sekadar latte biasa.
Tambah 2 ingredient baru (kategori "Sirup & Rasa"):

| Ingredient baru | Satuan |
|---|---|
| Krim Kastanye (Chestnut Cream) | g |
| Krim Kocok (Whipped Cream) | g |

Revisi resep `Mont Blanc` (tetap pakai `templateA` sebagai dasar):
```
Mont Blanc:
- (templateA: Biji Kopi 18g, Susu UHT 150ml, Cup Minuman 16oz, Tutup Cup)
- Krim Kastanye: 20 g
- Krim Kocok: 15 g
```

**Matcha Cloud** - nama "cloud" secara umum berarti ada lapisan foam/
krim di atas, resep saat ini tidak punya bahan topping apa pun. Tambah:
```
Matcha Cloud (revisi, base sama seperti sekarang + tambahan):
- Bubuk Matcha: 8 g
- Susu UHT Full Cream: 200 ml
- Cup Minuman 16oz: 1 pcs
- Krim Kocok: 20 g   <- BARU
```

**Dirty Latte** - opsional (tidak wajib, tapi umum untuk kategori
"indulgent drink" yang sama seperti Mont Blanc/Butterscotch): boleh
ditambah `Krim Kocok: 15 g`, tandai sebagai opsional untuk Owner
putuskan, jangan dipaksakan kalau tidak yakin.

### B.3 Sirup Gula Dasar (Simple Syrup)

Satu ingredient baru: `Sirup Gula Dasar (Simple Syrup)` (ml, kategori
"Sirup & Rasa"). Tambahkan **15 ml** ke resep berikut (base pemanis
netral, terpisah dari sirup rasa yang sudah ada):
- Blue Berry Soda, Strawberry Soda (2 resep)
- Banana Smoothie, Mango Smoothie, Banana Strawberry Smoothie, Dragon
  Strawberry Smoothie, Dragon Banana (5 resep)

**Catatan yang perlu diperhatikan**: minuman kopi dasar (Americano Ice,
dll) **sengaja TIDAK** ditambah simple syrup - menu punya "Palm Sugar"
dan "Vanilla Syrup" sebagai Add On berbayar terpisah, yang berarti kopi
dasar memang didesain tawar/tidak manis secara default. Jangan tambah
simple syrup ke resep kopi dasar supaya konsisten dengan logika harga
menu ini.

## C. Bahan Bubuk Minuman - Temuan Riset

Dicari referensi resep untuk pola "dirty latte" (biasanya pakai bumbu
chai) dan minuman sejenis lain - **tidak ditemukan kebutuhan bubuk
minuman tambahan** di luar yang sudah ada (`Bubuk Matcha`, `Bubuk
Cokelat`) karena menu Giggle Bali tidak punya varian chai/rempah.
Kebutuhan "bubuk" yang sebenarnya ada justru di sisi **adonan** (Baking
Soda, Baking Powder, Bubuk Vanili - sudah masuk Bagian A.1), bukan sisi
minuman. Kalau yang dimaksud bubuk minuman lain secara spesifik (mis.
creamer bubuk), tolong sebutkan nama produk ter kait di menu supaya
tidak menambah ingredient yang tidak akan terpakai di resep manapun.

---

## D. Test yang Perlu Ditambah

- [x] 3 resep produksi adonan (Bagian A.3) ter-seed dengan benar - assert
  jumlah `recipe_items` per resep sesuai tabel. **Selesai** -
  `tests/Feature/Recipe/RecipeSeederTest.php::test_dough_production_recipes_have_correct_item_count`.
- [x] 8 produk pastry/cookies (Bagian A.4) resepnya mengarah ke
  ingredient BARU (`Lembaran Adonan Croissant` dst), bukan lagi ke
  `...Beku`. **Selesai** - test di-perluas ke 11 produk (8 dari Bagian A.4
  + 2 varian "(With Gelato)" yang juga kena dampak + 1 lagi), lihat
  `::test_pastry_and_cookie_recipes_point_to_new_dough_ingredient`
  (data provider).
- [x] `Affogato` resepnya mengandung `Vanilla` (bukan `Susu UHT Full
  Cream`) setelah revisi. **Selesai** - `::test_affogato_uses_vanilla_gelato_not_milk`.
- [x] `Mont Blanc` dan `Matcha Cloud` resepnya mengandung `Krim Kocok`.
  **Selesai** - `::test_mont_blanc_and_matcha_cloud_contain_whipped_cream`.
- [x] Ke-6 ingredient `...Beku` lama (jadi orphan) berstatus
  `is_active = false` setelah `migrate:fresh --seed`. **Catatan**: di
  codebase ini cuma ada 3 ingredient `...Beku` (`Adonan Croissant/
  Cinnamon Roll/Cookies Beku`) - dokumen `SEEDER-RESEP-RASA-LENGKAP.md`
  yang disebut di komentar `LegacyIngredientCleanupSeeder` tidak ada di
  repo, jadi "6" kemungkinan referensi ke dokumen lain yang tidak
  ditemukan. Test menegaskan 3 ingredient yang memang ada -
  `::test_legacy_frozen_dough_ingredients_are_deactivated`.
- [x] `php artisan test` penuh - tidak ada regresi. **Selesai** - 214
  passed (199 sebelumnya + 15 test baru di atas), 0 gagal.

## E. Urutan Pengerjaan (WAJIB bertahap, jangan sekaligus)

1. **Tahap 1**: Bagian A (adonan dari bahan dasar) - paling besar,
   kerjakan sendiri dulu, verifikasi `migrate:fresh --seed` + test hijau
   sebelum lanjut.
2. **Tahap 2**: Bagian B.2 (perbaikan Affogato/Mont Blanc/Matcha Cloud +
   2 ingredient topping baru) - prioritas kedua karena ini perbaikan
   kesalahan resep, bukan sekadar pelengkap.
3. **Tahap 3**: Bagian B.3 (simple syrup untuk soda/smoothie).
4. **Tahap 4**: Bagian B.1 (kemasan tambahan) - paling banyak menyentuh
   baris resep (hampir semua resep dapat +1 baris stiker label), kerjakan
   terakhir supaya kalau ada masalah tidak tercampur dengan perubahan
   lain yang lebih penting.
