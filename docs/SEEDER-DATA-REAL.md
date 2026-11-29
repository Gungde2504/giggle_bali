# Seeder Master Menu & Simulasi Transaksi Berbasis Data Real Giggle Bali

Dokumen ini jadi acuan untuk membangun seeder `Category`, `Product`, dan
menyesuaikan `TransactionSimulatorService` supaya transaksi dummy yang
dihasilkan **tidak lagi seragam/acak rata**, tapi mengikuti pola nyata
dari data penjualan Giggle Bali (laporan Moka POS, Brand Sales, 1 hari
sampel) + menu resmi (PDF `A4 - 25` Coffee, `A4 - 26` Gelato & Pastry).

Kerjakan **per tahap** sesuai Bagian 5 — jangan loncat, test tiap tahap.

---

## 0. Sumber Data & Catatan Penting

- Harga & nama resmi: 2 PDF menu (Coffee, Gelato & Pastry).
- Pola popularitas: screenshot laporan Moka POS "Brand Sales" (Items Sold)
  dan "Gross Profit" (1 hari sampel, total 939 item terjual).
- **Penting — jangan diabaikan:** di laporan Gross Profit, kolom **COGS
  bernilai Rp 0 untuk SEMUA item** — bukti bahwa Giggle Bali saat ini sama
  sekali belum menghitung biaya bahan baku per item di sistem kasir mereka.
  Ini bukti lapangan yang memperkuat Latar Belakang TA (boleh disitasi
  sebagai data observasi, mis. "dokumentasi laporan Moka POS Giggle Bali").
- **Penting — ketidaksesuaian nama**: beberapa nama di laporan Moka POS
  tidak identik dengan nama di PDF menu resmi (lihat tabel di Bagian 2,
  kolom "Catatan"). Ini kemungkinan karena katalog lama di Moka belum
  di-update mengikuti menu cetak terbaru. **Jangan menebak** — kalau mau
  akurat 100%, konfirmasi ke Owner Giggle Bali nama mana yang benar untuk
  baris yang ditandai "⚠ perlu konfirmasi". Untuk seeder, dokumen ini
  memakai asumsi pemetaan paling masuk akal (dicatat di kolom "Catatan")
  supaya pengerjaan tidak terhenti menunggu konfirmasi.
- **Keterbatasan yang disengaja**: 14 rasa gelato (Vanilla, Strawberry
  Yoghurt Honey, Seasalt Caramel, Lemon, Pistachio, Bubble Gum, Nutella,
  Cookies, Lotus Biscof, Tiramisu, Wildberry Cheese Cheesecake, Mango,
  Hazelnut, Chocomint) **tidak** disimulasikan sebagai pilihan per
  transaksi, karena laporan Moka POS sendiri tidak mencatat rasa yang
  dipilih pelanggan per baris transaksi (hanya format cup/cone-nya,
  misal "By Cup - Pistachio"). Rasa dimodelkan sebagai **bahan baku**
  (ingredient) yang dipakai lewat resep rata-rata, bukan sebagai
  pembeda SKU/produk — konsisten dengan keterbatasan sistem POS asli.

---

## 1. Daftar Kategori (`categories`, `type = 'product'`)

- [x] Classic Coffee
- [x] Signature Coffee
- [x] Add On Coffee
- [x] Matcha
- [x] Refreshing Soda
- [x] Special Smoothies
- [x] Chocolate
- [x] Giggle Gelato
- [x] Add On Gelato
- [x] Premium Soft Cookies (With Gelato)
- [x] Premium Soft Cookies
- [x] Pastry

---

## 2. Daftar Produk + Harga + Bobot Popularitas (`products`)

Kolom **Qty Observasi** = jumlah terjual di laporan Moka POS (1 hari
sampel, 5/7/2026). Kolom ini jadi dasar `popularity_weight` (lihat
Bagian 3). Produk yang tidak muncul di laporan (belum laku hari itu,
bukan berarti tidak laku) diberi weight default `5`.

### Classic Coffee

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Espresso | 26000 | 3 | 3 | |
| Americano Hot | 27000 | 4 | 4 | |
| Americano Ice | 28000 | 36 | 36 | |
| Piccolo | 32000 | - | 5 | tidak muncul di sampel |
| Cappuccino Hot | 32000 | 3 | 3 | map dari "Cappucino - Hot" |
| Cappuccino Ice | 34000 | 24 | 24 | map dari "Cappucino - Ice" |
| Latte Hot | 33000 | 6 | 6 | ⚠ map dari "Cafe Latte - Hot" (nama beda) |
| Latte Ice | 35000 | 24 | 24 | ⚠ map dari "Cafe Latte - Ice" (nama beda) |
| Flat White | 33000 | - | 5 | tidak muncul di sampel |

### Signature Coffee

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Giggle Kopi | 33000 | 115 | 115 | ⚠ map dari "Giggle Coffe - Ice" (nama beda) |
| Vanila Latte | 34000 | 39 | 39 | map dari "Vanilla Latte - Ice" |
| Berry Latte | 34000 | 10 | 10 | map dari "Berry Latte - Ice" |
| Orange Americano | 33000 | 3 | 3 | map dari "Orange Americano - Ice" |
| Blueberry Americano | 33000 | 4 | 4 | map dari "Blueberry Americano - Ice" |
| Strawberry Americano | 33000 | 1 | 1 | |
| Americano Coco | 32000 | - | 5 | tidak muncul di sampel |
| Mocca Ice | 35000 | 1 | 1 | map dari "Mocca - Ice" |
| Mocca Hot | 34000 | - | 5 | tidak muncul di sampel |
| Dirty Latte | 38000 | 1 | 1 | map dari "Dirty Latte - Ice" |
| Affogato | 37000 | - | 5 | tidak muncul di sampel |
| Mont Blanc | 43000 | - | 5 | tidak muncul di sampel |
| Butterscotch | 43000 | - | 5 | tidak muncul di sampel (PDF salah ketik "Butterscooth") |
| Hazelnut | 35000 | - | 5 | tidak muncul di sampel |
| Seasalt Caramel | 43000 | - | 5 | tidak muncul di sampel |

### Add On Coffee

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Oat Milk | 10000 | 4 | 4 | |
| Extra Shot - Espresso | 15000 | - | 5 | diberi nama beda dari "Espresso" (Classic Coffee) supaya tidak bentrok nama produk |
| Vanilla Syrup | 10000 | - | 5 | tidak muncul di sampel |
| Palm Sugar | 10000 | - | 5 | tidak muncul di sampel |
| Caramel Sauce | 9000 | - | 5 | tidak muncul di sampel |
| Aqua | 8000 | 2 | 2 | |

### Matcha

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Matcha Latte Ice | 35000 | 104 | 104 | map dari "Matcha Latte - Ice" |
| Matcha Latte Hot | 34000 | 4 | 4 | ⚠ PDF menulis "Matcha Hot", POS "Matcha Latte - Hot" |
| Matcha Strawberry | 36000 | 51 | 51 | map dari "Matcha Strawberry - Ice" |
| Matcha Cloud | 35000 | - | 5 | tidak muncul di sampel |

### Refreshing Soda

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Blue Berry Soda | 33000 | 6 | 6 | map dari "Blueberry Soda - Ice" |
| Strawberry Soda | 33000 | 3 | 3 | |

### Special Smoothies

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Banana Strawberry Smoothie | 37000 | - | 5 | tidak muncul di sampel |
| Dragon Strawberry Smoothie | 37000 | - | 5 | tidak muncul di sampel |
| Banana Smoothie | 37000 | - | 5 | tidak muncul di sampel |
| Mango Smoothie | 37000 | - | 5 | tidak muncul di sampel |
| Dragon Banana | 37000 | - | 5 | tidak muncul di sampel |

> ⚠ Laporan Moka mencatat "Strawberry Smoothie" qty 1 — nama ini tidak
> ada persis di menu (menu hanya punya "Banana Strawberry Smoothie" /
> "Dragon Strawberry Smoothie"). Tidak dipetakan ke salah satu, biarkan
> jadi catatan untuk dikonfirmasi ke Owner.

### Chocolate

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Chocolate Ice | 35000 | 54 | 54 | map dari "Chocholate - Ice" (typo POS) |
| Chocolate Hot | 34000 | 3 | 3 | map dari "Chocholate - Hot" (typo POS) |
| Blue Berry Choco | 36000 | 8 | 8 | map dari "Blueberry Choco - Ice" |

### Giggle Gelato

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Small Cup [2 Flavor] | 33000 | 197 | 197 | ⚠ map dari "By Cup - Baby" |
| Large Cup [4 Flavor] | 60000 | 9 | 9 | map dari "By Cup - Large" |
| Sugar Cone [2 Flavor] | 33000 | 29 | 29 | map dari "By Cone - Sugar Cone" |
| Maxy Cone [2 Flavor] | 38000 | 3 | 3 | map dari "By Cone - Maxy Cone" |
| Pistachio [1 Scoop] | 22000 | 42 | 42 | ⚠ map dari "By Cup - Pistachio" (bisa juga ini scoop pistachio di cup biasa, bukan menu "Pistachio [1 Scoop]" — perlu verifikasi) |

> ⚠ "By Cone - Pistachio" (qty 10) dan "Allflavour" (qty 33) di laporan
> Moka tidak punya padanan jelas di menu cetak — kemungkinan
> "By Cone - Pistachio" adalah Sugar/Maxy Cone dengan scoop pistachio,
> dan "Allflavour" adalah semacam paket campur rasa. **Tidak dipetakan**
> ke produk manapun di tabel ini — perlu konfirmasi Owner sebelum
> dimasukkan ke seeder, supaya tidak membuat produk fiktif yang tidak
> jelas definisinya.

### Add On Gelato

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Extra Flavor | 17000 | - | 5 | tidak muncul di sampel |
| Extra Sugar Cone | 5000 | 2 | 2 | map dari "Extra Cone - Sugar Cone" |
| Extra Maxy Cone | 8000 | - | 5 | tidak muncul di sampel |
| Extra Small Cup | 5000 | 1 | 1 | ⚠ map dari "Extra Cup - Baby Cup" |

### Premium Soft Cookies (With Gelato)

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Biscof Cookies (With Gelato) | 43000 | - | 5 | tidak muncul di sampel |
| Double Choco Cookies (With Gelato) | 43000 | - | 5 | tidak muncul di sampel |
| Matcha White Chocolate (With Gelato) | 43000 | - | 5 | tidak muncul di sampel |

### Premium Soft Cookies

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Biscof Cookies | 34000 | - | 5 | tidak muncul di sampel |
| Double Choco Cookies | 34000 | - | 5 | tidak muncul di sampel |
| Matcha White Chocolate | 34000 | - | 5 | tidak muncul di sampel |

### Pastry

| Produk | Harga | Qty Observasi | Weight | Catatan |
|---|---:|---:|---:|---|
| Almond Croissant | 37000 | 15 | 15 | |
| Pain Au Chocolate | 34000 | 32 | 32 | ⚠ map dari "Pain Au Croissant" (nama beda) |
| Cinnamon Roll | 34000 | 31 | 31 | map dari "Cinamon Roll" (typo POS) |
| Plain Butter Croissant | 32000 | 21 | 21 | map dari "Plain Croissant" |
| Plain Butter Croissant (With Gelato) | 43000 | - | 5 | tidak muncul di sampel |

---

## 3. Bahan Baku Tambahan: 14 Rasa Gelato (sebagai `ingredients`, bukan `products`)

Seed sebagai bahan baku kategori "Rasa Gelato" (pakai `categories`
dengan `type = 'ingredient'`), satuan dasar gram/ml sesuai kebutuhan
dapur (default `gram` kalau belum ada data pasti dari Staff Produksi):

- [x] Vanilla
- [x] Strawberry Yoghurt Honey
- [x] Seasalt Caramel
- [x] Lemon
- [x] Pistachio
- [x] Bubble Gum
- [x] Nutella
- [x] Cookies
- [x] Lotus Biscof
- [x] Tiramisu
- [x] Wildberry Cheese Cheesecake
- [x] Mango
- [x] Hazelnut
- [x] Chocomint

Resep (`product_recipes`) untuk tiap produk Giggle Gelato dibuat
**rata-rata/generik** (bukan per kombinasi rasa) — misal "Small Cup"
pakai asumsi rata-rata 2 scoop @ 1 rasa generik "Base Gelato Mix" atau
dipecah proporsional ke beberapa rasa populer. Detail resep aktualnya
harus divalidasi ke Staff Produksi — bagian ini di luar scope seeder,
cukup siapkan baris `ingredients`-nya dulu.

---

## 4. Migration: Tambah Kolom `popularity_weight`

- [x] Migration baru (jangan edit migration lama):
  ```php
  Schema::table('products', function (Blueprint $table) {
      $table->unsignedInteger('popularity_weight')->default(5)->after('is_active');
  });
  ```
  (`database/migrations/2026_11_29_184900_add_popularity_weight_to_products_table.php`.)
- [x] Update `app/Models/Product.php`: tambahkan `popularity_weight` ke
  `#[Fillable(...)]` dan `casts()` (`'integer'`).
- [ ] Tambahkan scope baru di `Product.php` kalau perlu — **belum
  dikerjakan sesi ini**: `is_semi_finished` belum ada (PENYESUAIAN-TA.md
  Bagian 3 belum dikerjakan) dan `scopeSellable` belum dipakai di mana
  pun sampai tahap 3 (weighted random pick) dikerjakan, jadi ditunda
  supaya tidak ada kode menganggur.

---

## 5. Seeder: `CategorySeeder` & `ProductSeeder`

- [x] Buat `database/seeders/CategorySeeder.php` — insert 12 kategori di
  Bagian 1 (`type = 'product'`) + kategori bahan baku dari Bagian 3
  (`type = 'ingredient'`, nama "Rasa Gelato" atau sesuai kategori bahan
  yang sudah ada).
  (File ini sudah ada sebelumnya dengan data dummy — ditimpa penuh dengan
  data real. 3 kategori ingredient dummy lama — Bahan Minuman, Bahan
  Makanan, Kemasan — dipertahankan karena masih dipakai `IngredientSeeder`
  yang ada, di luar scope dokumen ini.)
- [x] Buat `database/seeders/ProductSeeder.php` — insert seluruh baris di
  Bagian 2 (kecuali baris yang ditandai belum dipetakan/perlu konfirmasi),
  dengan `price`, `category_id` (relasi ke `CategorySeeder`), dan
  `popularity_weight` sesuai kolom Weight.
  (File ini juga sudah ada sebelumnya dengan 5 produk dummy — ditimpa
  penuh, jadi 64 produk real. Catatan: tidak ada baris tabel yang perlu
  dilewati — baris "tidak dipetakan" di dokumen ini (By Cone - Pistachio,
  Allflavour, Strawberry Smoothie) adalah catatan laporan Moka POS tanpa
  padanan menu, bukan baris di tabel Bagian 2, jadi otomatis sudah tidak
  ada di seeder.)
- [x] Buat `database/seeders/GelatoFlavorIngredientSeeder.php` — insert 14
  bahan baku rasa gelato dari Bagian 3.
- [x] Daftarkan ketiga seeder ini di `database/seeders/DatabaseSeeder.php`,
  urutan: `CategorySeeder` → `ProductSeeder` →
  `GelatoFlavorIngredientSeeder` → (seeder lain yang sudah ada, termasuk
  `RoleUserSeeder`).
- [x] Jalankan `php artisan migrate:fresh --seed`, cek lewat tinker atau
  view Master Menu bahwa jumlah produk & kategori sesuai.
  (16 kategori total — 12 product + 4 ingredient —, 64 produk, 21
  ingredient total [7 dummy lama + 14 Rasa Gelato baru]. Produk dengan
  weight tertinggi: "Small Cup [2 Flavor]" = 197, sesuai dokumen.)

---

## 6. Ubah `TransactionSimulatorService` agar Pilih Produk Berbobot (Weighted Random)

Saat ini (`$products->random($itemCount)`) memilih produk **seragam**
(semua produk punya peluang sama) — ini yang bikin hasil simulasi tidak
mirip pola nyata. Ganti dengan pemilihan berbobot berdasar
`popularity_weight`:

- [x] Tambah method privat di `TransactionSimulatorService`:
  ```php
  /**
   * Weighted random pick tanpa duplikat, berdasarkan popularity_weight.
   * ALUR §3: supaya distribusi produk terjual mendekati pola nyata
   * (observasi laporan Moka POS Giggle Bali), bukan seragam.
   *
   * @param \Illuminate\Support\Collection<int, Product> $products
   * @return \Illuminate\Support\Collection<int, Product>
   */
  private function weightedRandomPick($products, int $count)
  {
      $pool = $products->all();
      $picked = [];

      for ($i = 0; $i < $count && count($pool) > 0; $i++) {
          $totalWeight = array_sum(array_map(
              fn ($p) => max(1, $p->popularity_weight),
              $pool
          ));
          $rand = random_int(1, $totalWeight);
          $cumulative = 0;

          foreach ($pool as $index => $product) {
              $cumulative += max(1, $product->popularity_weight);
              if ($rand <= $cumulative) {
                  $picked[] = $product;
                  unset($pool[$index]);
                  $pool = array_values($pool);
                  break;
              }
          }
      }

      return collect($picked);
  }
  ```
- [x] Ganti baris:
  ```php
  $selectedProducts = $products->random($itemCount);
  ```
  menjadi:
  ```php
  $selectedProducts = $this->weightedRandomPick($products, $itemCount);
  ```
- [x] Tambah test baru `tests/Unit/Simulation/WeightedRandomPickTest.php`:
  jalankan `run()` ratusan kali dengan data seed di atas, lalu assert
  secara statistik produk dengan weight tinggi (mis. "Giggle Kopi",
  "Small Cup [2 Flavor]") muncul jauh lebih sering daripada produk
  dengan weight default 5 (mis. "Affogato"). Tidak perlu assert angka
  presisi — cukup assert `count` produk populer > produk jarang dengan
  margin signifikan (mis. 3x lipat) dari jumlah sampel yang cukup besar
  (≥500 run).
  (Dipakai 2 produk sintetis via factory — weight 115 vs weight 5, bukan
  nama produk asli "Giggle Kopi"/"Affogato" — supaya test tidak bergantung
  pada data seeder yang bisa berubah. `min`/`max_items_per_transaction`
  dikunci ke 1 di config supaya setiap run murni 1 pick weighted, bukan
  tercampur beberapa pick per transaksi. Hasil: 500 run, popular ≈ 85%
  terpilih vs rare ≈ 4% — margin jauh lebih dari 3x.)
- [x] Jalankan `php artisan test` penuh — pastikan test lama
  (`TransactionSimulatorServiceTest`, idempotensi, dsb) masih lulus,
  karena perubahan ini murni di bagian pemilihan produk, bukan di
  logika penyimpanan transaksi.
  (125 passed, 0 failed — 124 test lama + 1 test baru.)

---

## 7. Hal yang SENGAJA Tidak Diubah

- `config/simulation.php` (jumlah item per transaksi, kuantitas per
  item) tetap dipakai apa adanya — laporan Moka tidak memberi data
  jumlah item per struk, jadi tidak ada dasar nyata untuk mengubah
  rentang ini. Kalau nanti dapat data struk individual (bukan agregat
  harian), rentang ini bisa dikalibrasi ulang.
- Titik potong stok, role, dan keputusan di `PENYESUAIAN-TA.md` tidak
  berubah oleh seeder ini — dokumen ini murni soal data master &
  pola simulasi, bukan arsitektur.

---

## 8. Urutan Pengerjaan

1. Migration `popularity_weight` (Bagian 4).
2. `CategorySeeder` + `ProductSeeder` + `GelatoFlavorIngredientSeeder`
   (Bagian 5) — jalankan `migrate:fresh --seed`, cek manual.
3. Weighted random pick di `TransactionSimulatorService` (Bagian 6) +
   test statistik.
4. Baru setelah semua di atas hijau: diskusikan baris yang ditandai
   "⚠ perlu konfirmasi" / "tidak dipetakan" (Giggle Kopi vs Giggle
   Coffe, By Cone - Pistachio, Allflavour, Strawberry Smoothie) ke
   Owner Giggle Bali, lalu perbaiki data seeder kalau perlu.
