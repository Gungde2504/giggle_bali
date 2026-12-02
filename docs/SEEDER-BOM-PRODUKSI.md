# Seeder BOM/Resep per Menu & Simulasi Produksi Harian (Scheduler Pagi)

Lanjutan dari `SEEDER-DATA-REAL.md` (Category/Product/weight) dan
`PENYESUAIAN-TA.md` (role & arsitektur). Dokumen ini menambahkan:

1. Master bahan baku (`ingredients`) + satuan (`units`).
2. Resep/BOM (`product_recipes` + `recipe_items`) untuk setiap menu.
3. Simulasi **produksi bahan setengah jadi (pre-batch)** yang berjalan
   otomatis tiap pagi lewat Laravel Scheduler — paralel dengan
   `TransactionSimulatorService` yang sudah ada untuk penjualan.

**Prasyarat**: Bagian 3 di `PENYESUAIAN-TA.md` (kolom `is_semi_finished`
pada `products`) **harus sudah dikerjakan** sebelum bagian 3 dokumen ini
dikerjakan — produksi harian di sini khusus mem-produksi item
"setengah jadi" (sirup, cold brew, gelato base), bukan minuman jadi
yang dibuat per pesanan.

Semua angka kuantitas resep di dokumen ini **PLACEHOLDER untuk
keperluan seeding/demo**, bukan resep final dapur — tandai di laporan
TA (BAB III/Keterbatasan) bahwa resep aktual perlu divalidasi ke Staff
Produksi/Owner sebelum dipakai operasional nyata.

---

## 1. Master Satuan (`units`)

- [x] `UnitSeeder` — isi minimal:

| name | symbol |
|---|---|
| Gram | g |
| Mililiter | ml |
| Liter | l |
| Kilogram | kg |
| Buah/Pcs | pcs |
| Sendok Teh | tsp |
| Sendok Makan | tbsp |

---

## 2. Master Bahan Baku (`ingredients`)

> Status: selesai (lihat `database/seeders/IngredientSeeder.php` method
> `seedRecipeIngredients()` + 5 kategori baru di `CategorySeeder.php`).
> Keputusan bentrok nama yang dikonfirmasi ke user:
> - **Bubuk Matcha** sudah ada dari `IngredientSeeder` lama (kategori
>   "Bahan Minuman") - baris lama DIPERTAHANKAN (stok tidak diubah), hanya
>   `category_id`-nya dipindah ke kategori baru "Sirup & Rasa".
> - **Biji Kopi (Espresso Base)** dibuat sebagai ingredient BARU, terpisah
>   dari "Biji Kopi" lama (nama tidak identik) - "Biji Kopi" lama jadi tidak
>   terpakai lagi oleh resep manapun (dead data, tidak mengganggu).
> - Kategori "Kemasan/Topping" dibuat baru, terpisah dari kategori "Kemasan"
>   lama (nama tidak identik, kebijakan sama seperti Biji Kopi di atas).

Kelompokkan lewat `categories` (`type = 'ingredient'`):

### Kategori: Kopi & Susu Dasar
| Bahan | Satuan | Catatan |
|---|---|---|
| Biji Kopi (Espresso Base) | g | dipakai hampir semua produk Classic/Signature Coffee |
| Susu UHT Full Cream | ml | |
| Susu Oat | ml | untuk Oat Milk add-on & opsi susu |
| Es Batu | g | |
| Air Mineral | ml | |

### Kategori: Sirup & Rasa (Coffee/Soda/Smoothie)
| Bahan | Satuan |
|---|---|
| Sirup Vanilla | ml |
| Sirup Caramel | ml |
| Gula Aren/Palm Sugar | ml |
| Bubuk Matcha | g |
| Bubuk Cokelat | g |
| Sirup Blueberry | ml |
| Sirup Strawberry | ml |
| Sirup Berry Mix | ml |
| Sirup Orange | ml |
| Sirup Hazelnut | ml |
| Sirup Butterscotch | ml |
| Garam (Seasalt Caramel) | g |
| Buah Pisang (Smoothie) | g |
| Buah Mangga (Smoothie) | g |
| Buah Naga/Dragon Fruit (Smoothie) | g |

### Kategori: Rasa Gelato (14 item — sudah ada di SEEDER-DATA-REAL.md Bagian 3)
Vanilla, Strawberry Yoghurt Honey, Seasalt Caramel, Lemon, Pistachio,
Bubble Gum, Nutella, Cookies, Lotus Biscof, Tiramisu, Wildberry Cheese
Cheesecake, Mango, Hazelnut, Chocomint — satuan `g`.

### Kategori: Kemasan/Topping
| Bahan | Satuan |
|---|---|
| Cup Kecil (Small Cup) | pcs |
| Cup Besar (Large Cup) | pcs |
| Sugar Cone | pcs |
| Maxy Cone | pcs |
| Cup Minuman 16oz | pcs |
| Cup Minuman 22oz | pcs |
| Tutup Cup | pcs |
| Sedotan | pcs |

### Kategori: Bahan Pastry & Cookies
| Bahan | Satuan |
|---|---|
| Adonan Croissant Beku | pcs |
| Cokelat Batang (Pain au Chocolate) | g |
| Adonan Cinnamon Roll Beku | pcs |
| Adonan Cookies Beku | pcs |
| Biscof Spread | g |
| Double Choco Chip | g |
| White Chocolate Chip | g |

### Kategori: Bahan Produksi Batch (Semi-Finished)
| Bahan | Satuan | Catatan |
|---|---|---|
| Kopi Seduh Dingin (Cold Brew Concentrate) | ml | dipakai sebagai output batch, bukan dijual langsung |
| Basis Gelato Netral (Gelato Base Mix) | ml | dicampur rasa saat scooping |

---

## 3. Produk Semi-Finished (Batch Pagi) — Tambahan `products`

Supaya narasi "pre-batch" punya objek konkret yang diproduksi tiap
pagi, tambahkan 4 produk baru dengan `is_semi_finished = true`,
`is_active = false` (tidak muncul di menu jual/simulasi transaksi,
hanya dipakai internal produksi):

| Produk (semi-finished) | Kategori | `is_semi_finished` |
|---|---|---|
| Sirup Vanilla (Batch Pagi) | Add On Coffee | true |
| Sirup Caramel (Batch Pagi) | Add On Coffee | true |
| Cold Brew Concentrate (Batch Pagi) | Classic Coffee | true |
| Gelato Base Mix (Batch Pagi) | Giggle Gelato | true |

- [x] Tambahkan 4 baris ini ke `ProductSeeder` (atau seeder baru
  `SemiFinishedProductSeeder`), dengan `price = 0` (tidak dijual).
  (Dibuat sebagai seeder baru `database/seeders/SemiFinishedProductSeeder.php`
  - dipisah dari `ProductSeeder` karena bentuk datanya beda: field tambahan
  `is_active=false`/`is_semi_finished=true`, bukan loop kategori->item biasa.)

---

## 4. Resep/BOM per Menu (`product_recipes` + `recipe_items`)

Pola resep dikelompokkan per **template dasar** supaya tidak
mengulang angka yang sama 70+ kali — tiap produk jual mewarisi
template kategorinya lalu ditambah bahan spesifik rasanya.

### Template A — Kopi Susu Dasar (dipakai: Latte Hot/Ice, Cappuccino,
Flat White, Piccolo, Giggle Kopi, Vanila Latte, Berry Latte, Orange/
Blueberry/Strawberry Americano, Americano Coco, Mocca, Dirty Latte,
Affogato, Mont Blanc, Butterscotch, Hazelnut, Seasalt Caramel)

| Bahan | Qty per 1 cup |
|---|---|
| Biji Kopi (Espresso Base) | 18 g |
| Susu UHT Full Cream | 150 ml |
| Es Batu (khusus varian Ice) | 100 g |
| Cup Minuman 16oz | 1 pcs |
| Tutup Cup | 1 pcs |
| Sedotan (khusus varian Ice) | 1 pcs |

Tambahan bahan spesifik per rasa (ditambahkan ke Template A):
- Vanila Latte → Sirup Vanilla 15 ml
- Berry Latte → Sirup Berry Mix 15 ml
- Orange Americano → Sirup Orange 15 ml
- Blueberry Americano → Sirup Blueberry 15 ml
- Strawberry Americano → Sirup Strawberry 15 ml
- Mocca → Bubuk Cokelat 10 g
- Dirty Latte → Bubuk Cokelat 10 g + Sirup Caramel 10 ml
- Hazelnut → Sirup Hazelnut 15 ml
- Butterscotch → Sirup Butterscotch 15 ml
- Seasalt Caramel → Sirup Caramel 15 ml + Garam 1 g
- Giggle Kopi → (tanpa tambahan, signature house blend)
- Americano Coco → Bubuk Cokelat 5 g

### Template B — Americano/Espresso Murni (Espresso, Americano Hot/Ice)
| Bahan | Qty per 1 cup |
|---|---|
| Biji Kopi (Espresso Base) | 18 g |
| Air Mineral | 120 ml |
| Es Batu (khusus Ice) | 100 g |
| Cup Minuman 16oz | 1 pcs |

### Template C — Matcha
| Bahan | Qty per 1 cup |
|---|---|
| Bubuk Matcha | 8 g |
| Susu UHT Full Cream | 150 ml |
| Es Batu (khusus varian Ice) | 100 g |
| Cup Minuman 16oz | 1 pcs |

Tambahan: Matcha Strawberry → + Sirup Strawberry 15 ml.
Matcha Cloud → + Susu UHT tambahan 50 ml (varian creamy).

### Template D — Soda
| Bahan | Qty per 1 cup |
|---|---|
| Air Mineral | 150 ml |
| Es Batu | 120 g |
| Sirup Blueberry (Blue Berry Soda) / Sirup Strawberry (Strawberry Soda) | 30 ml |
| Cup Minuman 16oz | 1 pcs |

### Template E — Smoothies
| Bahan | Qty per 1 cup |
|---|---|
| Susu UHT Full Cream | 100 ml |
| Es Batu | 150 g |
| Buah sesuai nama (Pisang/Mangga/Dragon Fruit) | 100 g |
| Cup Minuman 22oz | 1 pcs |

- Banana Strawberry Smoothie → Buah Pisang 60 g + Sirup Strawberry 40 g
- Dragon Strawberry Smoothie → Buah Naga 60 g + Sirup Strawberry 40 g
- Dragon Banana → Buah Naga 60 g + Buah Pisang 40 g

### Template F — Chocolate
| Bahan | Qty per 1 cup |
|---|---|
| Bubuk Cokelat | 25 g |
| Susu UHT Full Cream | 150 ml |
| Es Batu (khusus Ice) | 100 g |
| Cup Minuman 16oz | 1 pcs |

Blue Berry Choco → + Sirup Blueberry 15 ml.

### Template G — Giggle Gelato
| Produk | Bahan | Qty |
|---|---|---|
| Small Cup [2 Flavor] | Gelato Base Mix (Batch Pagi) | 80 ml |
| | Cup Kecil (Small Cup) | 1 pcs |
| Large Cup [4 Flavor] | Gelato Base Mix (Batch Pagi) | 160 ml |
| | Cup Besar (Large Cup) | 1 pcs |
| Sugar Cone [2 Flavor] | Gelato Base Mix (Batch Pagi) | 80 ml |
| | Sugar Cone | 1 pcs |
| Maxy Cone [2 Flavor] | Gelato Base Mix (Batch Pagi) | 100 ml |
| | Maxy Cone | 1 pcs |
| Pistachio [1 Scoop] | Gelato Base Mix (Batch Pagi) | 50 ml |
| | Rasa Gelato: Pistachio | 15 g |

> Catatan: rasa gelato yang dipilih pelanggan **tidak** dikurangi
> otomatis dari stok per cup (lihat keterbatasan di
> `SEEDER-DATA-REAL.md` Bagian 0) — hanya "Gelato Base Mix" yang
> dikurangi dari resep. Pemakaian rasa spesifik dicatat manual oleh
> Staff Produksi lewat `IngredientUsage` langsung ke bahan rasa
> terkait, bukan lewat resep per cup.

### Template H — Pastry & Cookies
| Produk | Bahan | Qty |
|---|---|---|
| Almond Croissant | Adonan Croissant Beku | 1 pcs |
| Pain Au Chocolate | Adonan Croissant Beku 1 pcs + Cokelat Batang | 20 g |
| Cinnamon Roll | Adonan Cinnamon Roll Beku | 1 pcs |
| Plain Butter Croissant | Adonan Croissant Beku | 1 pcs |
| Plain Butter Croissant (With Gelato) | Adonan Croissant Beku 1 pcs + Gelato Base Mix | 50 ml |
| Biscof Cookies (+varian With Gelato) | Adonan Cookies Beku 1 pcs + Biscof Spread | 20 g |
| Double Choco Cookies (+varian) | Adonan Cookies Beku 1 pcs + Double Choco Chip | 20 g |
| Matcha White Chocolate (+varian) | Adonan Cookies Beku 1 pcs + White Chocolate Chip 15 g + Bubuk Matcha | 5 g |

Varian "(With Gelato)" tambahkan + Gelato Base Mix 50 ml ke resep di atas.

### Template I — Add On (Add-on langsung = bahan itu sendiri, qty 1:1)
Oat Milk → Susu Oat 150 ml. Extra Shot - Espresso → Biji Kopi 18 g.
Vanilla Syrup → Sirup Vanilla 15 ml. Palm Sugar → Gula Aren 15 ml.
Caramel Sauce → Sirup Caramel 15 ml. Aqua → Air Mineral 600 ml (1 botol).
Extra Flavor (Gelato) → bahan rasa gelato sesuai pilihan, 15 g
(dicatat manual, tidak lewat resep otomatis). Extra Sugar Cone/Maxy
Cone/Small Cup → langsung bahan kemasan terkait, 1 pcs.

- [x] Implementasikan seluruh template di atas sebagai
  `database/seeders/RecipeSeeder.php` — satu `ProductRecipe` aktif
  (`effective_date = today`, `is_active = true`) per produk, dengan
  `RecipeItem` sesuai tabel.
  (Mencakup Bagian 5 sekaligus - 1 `RecipeSeeder.php`, dipanggil setelah
  `ProductSeeder`+`SemiFinishedProductSeeder`. Hasil `migrate:fresh --seed`:
  68 products [64 sellable + 4 semi-finished], 67 `product_recipes`, 224
  `recipe_items`. Satu-satunya produk jual tanpa resep: "Extra Flavor"
  -memang disengaja, dicatat manual per dokumen, bukan terlewat. Dua koreksi
  yang dikonfirmasi ke user sebelum ditulis: (1) "Sirup Strawberry 40 g" di
  Template E dikoreksi jadi 40 ml - salah ketik dokumen, satuan dasar
  ingredient-nya ml; (2) referensi "Gelato Base Mix (Batch Pagi)" di
  Template G/H diarahkan ke ingredient "Basis Gelato Netral (Gelato Base
  Mix)" [Bagian 2], bukan ke produk semi-finished bernama mirip, karena
  `recipe_items` cuma bisa merujuk tabel `ingredients`.)

---

## 5. Resep Produk Semi-Finished Itu Sendiri (Bahan Mentah → Batch)

Supaya `ProductionRecord` untuk 4 produk semi-finished di Bagian 3
juga punya resep (dipakai simulator untuk hitung `IngredientUsage`):

| Produk Semi-Finished | Bahan Baku | Qty per 1000 ml output |
|---|---|---|
| Sirup Vanilla (Batch Pagi) | Gula Aren/Palm Sugar | 600 ml |
| | Air Mineral | 400 ml |
| Sirup Caramel (Batch Pagi) | Gula Aren/Palm Sugar | 700 ml |
| | Air Mineral | 300 ml |
| Cold Brew Concentrate (Batch Pagi) | Biji Kopi (Espresso Base) | 250 g |
| | Air Mineral | 1000 ml |
| Gelato Base Mix (Batch Pagi) | Susu UHT Full Cream | 700 ml |
| | Gula Aren/Palm Sugar | 300 ml |

---

## 6. Simulasi Produksi Harian (Scheduler Pagi)

Paralel dengan `TransactionSimulatorService` + `GenerateDummyTransaction`
yang sudah ada untuk penjualan (`routes/console.php`,
`app/Services/Simulation/`).

### 6.1 Migration

- [ ] Tambah kolom `source` (reuse `App\Enums\TransactionSource`:
  `simulation` / `actual`) pada tabel:
  ```php
  Schema::table('production_records', function (Blueprint $table) {
      $table->string('source')->default('actual')->after('recorded_by');
  });
  Schema::table('ingredient_usages', function (Blueprint $table) {
      $table->string('source')->default('actual')->after('recorded_by');
  });
  Schema::table('waste_records', function (Blueprint $table) {
      $table->string('source')->default('actual')->after('recorded_by');
  });
  ```
  Tujuannya sama seperti FR-16 pada data transaksi: data produksi hasil
  simulasi **tidak boleh tampil seolah pencatatan aktual Staff Produksi**
  di laporan/dashboard manapun.
- [ ] Update `ProductionRecord`, `IngredientUsage`, `WasteRecord` model:
  tambahkan `source` ke `#[Fillable(...)]` dan cast ke
  `TransactionSource::class`.
- [ ] Migration baru untuk log terpisah:
  ```php
  Schema::create('production_simulation_logs', function (Blueprint $table) {
      $table->id();
      $table->dateTime('run_at');
      $table->string('status');
      $table->unsignedInteger('records_generated')->default(0);
      $table->text('message')->nullable();
      $table->timestamps();
  });
  ```
  + Model `ProductionSimulationLog`.

### 6.2 Config `config/production_simulation.php`

```php
return [
    'enabled' => env('PRODUCTION_SIMULATION_ENABLED', true),
    // Nama produk semi-finished yang diproduksi tiap pagi (Bagian 3).
    'batch_product_names' => [
        'Sirup Vanilla (Batch Pagi)',
        'Sirup Caramel (Batch Pagi)',
        'Cold Brew Concentrate (Batch Pagi)',
        'Gelato Base Mix (Batch Pagi)',
    ],
    'min_quantity_produced' => env('PRODUCTION_SIM_MIN_QTY', 800),  // ml
    'max_quantity_produced' => env('PRODUCTION_SIM_MAX_QTY', 1500), // ml
    // Variasi acak pemakaian bahan aktual vs resep, supaya ada selisih
    // yang bisa direkonsiliasi (lihat PENYESUAIAN-TA.md Bagian 4).
    'usage_variance_percent' => env('PRODUCTION_SIM_VARIANCE', 10), // ±10%
    // Peluang munculnya waste tiap batch (0-100).
    'waste_probability_percent' => env('PRODUCTION_SIM_WASTE_CHANCE', 15),
    'waste_min_percent_of_batch' => 2,
    'waste_max_percent_of_batch' => 8,
    'waste_reasons' => ['Tumpah saat penyiapan', 'Gagal takaran', 'Kadaluwarsa sebelum terpakai'],
];
```

### 6.3 Service `app/Services/Simulation/ProductionSimulatorService.php`

- [ ] Buat service baru, pola mirip `TransactionSimulatorService`:
  1. Ambil produk dari `Product::where('is_semi_finished', true)
     ->whereIn('name', config('production_simulation.batch_product_names'))
     ->active()->get()`.
  2. Untuk tiap produk: tentukan `quantity_produced` acak
     (`min_quantity_produced`–`max_quantity_produced`).
  3. Buat `ProductionRecord` (`source = simulation`, `recorded_by` =
     user Staff Produksi hasil seed, `produced_at = now()`).
  4. Ambil resep aktif produk (Bagian 5), hitung kebutuhan bahan =
     resep × (`quantity_produced` / basis resep), lalu **tambahkan
     variance acak** `±usage_variance_percent` supaya pemakaian aktual
     tidak identik dengan estimasi resep (ini yang bikin fitur
     rekonsiliasi di `PENYESUAIAN-TA.md` Bagian 4 punya data nyata
     untuk dibandingkan).
  5. Panggil `StockService::reduce()` untuk tiap bahan (sama seperti
     pencatatan manual — **satu titik pengurangan stok, tidak
     dilangkahi**), buat baris `IngredientUsage` (`source = simulation`).
  6. Dengan peluang `waste_probability_percent`, buat 1 `WasteRecord`
     (`source = simulation`) untuk salah satu bahan yang dipakai,
     kuantitas acak `waste_min_percent_of_batch`–
     `waste_max_percent_of_batch` dari total pemakaian, alasan diambil
     acak dari `waste_reasons`.
  7. Return `ProductionSimulationLog` (status success/skipped/failed),
     pola sama seperti `SimulationLog` pada transaksi.
- [ ] Pastikan idempoten: command tidak boleh dobel-jalan kalau
  overlap (pakai `withoutOverlapping()` di scheduler, sama seperti
  transaksi) — tidak perlu mekanisme unique code seperti transaksi,
  karena produksi pagi cukup 1x per produk per hari: tambahkan guard
  "skip kalau sudah ada ProductionRecord `source=simulation` untuk
  produk ini dengan `produced_at` di tanggal hari ini".

### 6.4 Command `app/Console/Commands/Simulation/GenerateDailyProduction.php`

```php
<?php

namespace App\Console\Commands\Simulation;

use App\Services\Simulation\ProductionSimulatorService;
use Illuminate\Console\Command;

class GenerateDailyProduction extends Command
{
    protected $signature = 'simulation:generate-production';

    protected $description = 'Menghasilkan produksi batch pagi (bahan setengah jadi) jika simulasi aktif.';

    public function handle(ProductionSimulatorService $simulator): int
    {
        if (! config('production_simulation.enabled')) {
            $this->info('Simulasi produksi harian sedang nonaktif.');

            return self::SUCCESS;
        }

        $log = $simulator->run();

        match ($log->status) {
            'success' => $this->info("Berhasil: {$log->message}"),
            'skipped' => $this->warn("Dilewati: {$log->message}"),
            default => $this->error("Gagal: {$log->message}"),
        };

        return self::SUCCESS;
    }
}
```

### 6.5 Scheduler — `routes/console.php`

- [ ] Tambahkan di bawah jadwal transaksi yang sudah ada:
  ```php
  use App\Console\Commands\Simulation\GenerateDailyProduction;

  // Produksi batch pagi (sirup, cold brew, gelato base) — sekali
  // sehari jam 07:00, selaras dengan jam buka Giggle Bali.
  Schedule::command(GenerateDailyProduction::class)
      ->dailyAt('07:00')
      ->withoutOverlapping();
  ```
- [ ] Kalau mau diuji tanpa menunggu jam 7 pagi, jalankan manual:
  `php artisan simulation:generate-production`.

---

## 7. Test yang Perlu Ditambahkan

- [ ] `tests/Unit/Simulation/ProductionSimulatorServiceTest.php` —
  pastikan: (a) `ProductionRecord` + `IngredientUsage` + stok berkurang
  benar via `StockService`; (b) kuantitas aktual berbeda dari estimasi
  resep murni sebesar variance yang dikonfigurasi; (c) tidak membuat
  record dobel kalau dijalankan 2x di hari yang sama; (d) kolom
  `source` selalu `simulation` untuk data hasil generator ini.
- [ ] `tests/Feature/Report/ReconciliationReportServiceTest.php` (dari
  `PENYESUAIAN-TA.md` Bagian 4) — update supaya pakai data dari
  simulator ini sebagai fixture, bukan data manual buatan tangan.

---

## 8. Urutan Pengerjaan

1. `UnitSeeder` (Bagian 1) + `IngredientSeeder`/`CategorySeeder` bahan
   baku (Bagian 2) — jalankan, cek manual.
2. 4 produk semi-finished (Bagian 3) — **pastikan kolom
   `is_semi_finished` dari `PENYESUAIAN-TA.md` sudah ada** sebelum ini.
3. `RecipeSeeder` untuk seluruh menu jual (Bagian 4) + resep produk
   semi-finished (Bagian 5).
4. Migration `source` + `production_simulation_logs` (Bagian 6.1).
5. `ProductionSimulatorService` + command + config (Bagian 6.2–6.4) +
   test (Bagian 7).
6. Daftarkan scheduler di `routes/console.php` (Bagian 6.5) — baru di
   tahap ini fitur benar-benar "berjalan tiap pagi otomatis".
