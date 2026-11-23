# ALUR PROSES SISTEM

## Integrated Coffee Shop Management System -- Giggle Bali

**Versi:** 1.0\
**Status:** Rancangan awal untuk validasi

------------------------------------------------------------------------

## 1. Gambaran Umum

Sistem menghubungkan empat kelompok aktivitas: pengelolaan master data,
penjualan, produksi, dan persediaan. Data transaksi penjualan pada versi
pengembangan ini berasal dari simulasi transaksi dummy yang dibuat
secara otomatis oleh Laravel Scheduler. Data tersebut bukan transaksi
aktual dari POS Giggle Bali.

## 2. Alur Login dan Hak Akses

1.  Pengguna membuka aplikasi.
2.  Pengguna memasukkan email/username dan kata sandi.
3.  Sistem memvalidasi kredensial.
4.  Sistem membaca role pengguna.
5.  Sistem mengarahkan pengguna ke dashboard sesuai role:
    -   Owner/Manager
    -   Admin/Kasir
    -   Staff Produksi
    -   Staff Gudang
6.  Pengguna hanya dapat membuka menu dan melakukan tindakan yang
    diizinkan role.
7.  Pengguna dapat logout untuk mengakhiri sesi.

## 3. Alur Simulasi Transaksi POS

### Tujuan

Membuat transaksi dummy secara berkala agar modul penjualan, produksi,
dan persediaan dapat diuji dengan aliran data yang berulang.

### Alur

1.  Laravel Scheduler memicu command simulasi sesuai jadwal, misalnya
    setiap satu menit.
2.  Command memeriksa apakah simulasi sedang aktif.
3.  Sistem mengambil daftar produk aktif beserta harga dari master menu.
4.  Generator memilih produk secara acak.
5.  Generator menentukan kuantitas berdasarkan batas yang ditentukan.
6.  Sistem membentuk header transaksi dan detail item.
7.  Sistem menghitung subtotal dan total transaksi.
8.  Sistem memberikan ID transaksi unik dan menandai sumber data sebagai
    `simulation`.
9.  Sistem memvalidasi data dan menyimpan transaksi beserta detailnya.
10. Sistem mencatat log keberhasilan atau kegagalan.
11. Transaksi yang tersimpan muncul pada halaman daftar transaksi dan
    laporan penjualan.

### Kondisi Khusus

-   Jika tidak ada produk aktif, proses tidak membuat transaksi dan
    mencatat alasan.
-   Jika transaksi dengan ID yang sama sudah ada, transaksi tidak
    disimpan ulang.
-   Jika proses gagal, sistem mencatat error agar dapat diperiksa.
-   Jika proses sebelumnya masih berjalan, proses berikutnya tidak boleh
    menumpuk.
-   Simulasi harus dapat dinonaktifkan melalui konfigurasi.

## 4. Alur Pengelolaan Menu

1.  Admin/Kasir membuka menu Master Menu.
2.  Sistem menampilkan daftar menu.
3.  Admin memilih tambah, ubah, atau nonaktifkan menu.
4.  Admin mengisi nama produk, kategori, harga, dan status.
5.  Sistem memvalidasi data.
6.  Sistem menyimpan perubahan.
7.  Produk aktif dapat digunakan pada generator transaksi dummy dan
    resep produksi.

## 5. Alur Pengelolaan Resep / BOM

1.  Staff Produksi membuka menu Resep.
2.  Staff memilih produk.
3.  Sistem menampilkan daftar bahan baku.
4.  Staff menambahkan bahan dan kuantitas standar yang dibutuhkan per
    satu produk.
5.  Staff menentukan satuan bahan.
6.  Sistem memvalidasi agar bahan dan kuantitas sesuai.
7.  Sistem menyimpan resep.
8.  Resep aktif digunakan untuk menghitung estimasi kebutuhan bahan dari
    jumlah produk terjual.

Contoh ilustrasi: - Resep satu Matcha Latte membutuhkan 10 gram matcha
dan 150 ml susu. - Jika terdapat 10 Matcha Latte terjual, estimasi
kebutuhan adalah 100 gram matcha dan 1.500 ml susu.

Angka tersebut hanya contoh. Nilai resep harus mengikuti data yang
divalidasi.

## 6. Alur Perhitungan Estimasi Kebutuhan Bahan

1.  Sistem membaca transaksi yang telah tersimpan.
2.  Sistem mengambil detail produk dan kuantitas terjual.
3.  Sistem mencari resep yang berlaku untuk produk tersebut.
4.  Sistem mengalikan kuantitas terjual dengan kuantitas bahan pada
    resep.
5.  Sistem mengakumulasi kebutuhan bahan dari seluruh item transaksi.
6.  Sistem menampilkan estimasi kebutuhan bahan pada modul
    produksi/persediaan.

**Penting:** hasil perhitungan ini adalah estimasi teoritis berdasarkan
penjualan dan resep. Nilai tersebut tidak otomatis sama dengan pemakaian
aktual. Pemakaian aktual perlu dicatat melalui proses produksi atau
pencatatan bahan keluar sesuai kebijakan operasional.

## 7. Alur Perencanaan dan Pencatatan Produksi

1.  Staff Produksi membuka dashboard produksi.
2.  Staff melihat produk terjual dan estimasi kebutuhan bahan.
3.  Staff membuat rencana produksi jika diperlukan.
4.  Staff menentukan produk dan jumlah yang akan diproduksi.
5.  Sistem menampilkan kebutuhan bahan berdasarkan resep.
6.  Staff melaksanakan proses produksi.
7.  Staff mencatat hasil produksi.
8.  Staff mencatat pemakaian bahan aktual.
9.  Staff mencatat waste jika terdapat bahan terbuang atau produk gagal.
10. Sistem menyimpan catatan produksi dan pergerakan bahan sesuai aturan
    stok yang ditetapkan.

## 8. Alur Pengelolaan Bahan Baku

1.  Staff Gudang membuka Master Bahan.
2.  Staff menambahkan atau mengubah data bahan.
3.  Data meliputi nama bahan, kategori, satuan dasar, stok, batas
    minimum, dan informasi kedaluwarsa jika relevan.
4.  Sistem memvalidasi data.
5.  Sistem menyimpan data bahan.
6.  Bahan tersedia untuk digunakan dalam resep, pembelian, dan
    pencatatan stok.

## 9. Alur Pembelian dan Penerimaan Barang

1.  Staff Gudang memilih pemasok.
2.  Staff membuat data pembelian atau Purchase Order (jika fitur PO
    digunakan).
3.  Staff mengisi daftar bahan dan jumlah yang dipesan.
4.  Dokumen pembelian disimpan dan diproses sesuai kebijakan
    persetujuan.
5.  Ketika barang datang, Staff Gudang membuka proses penerimaan.
6.  Staff mencatat jumlah barang yang benar-benar diterima.
7.  Sistem memvalidasi jumlah dan item penerimaan.
8.  Sistem menyimpan penerimaan.
9.  Stok bertambah berdasarkan jumlah yang diterima, bukan semata-mata
    jumlah yang dipesan.
10. Sistem mencatat pergerakan stok dan memperbarui kartu stok.

## 10. Alur Stok Keluar dan Pemakaian Bahan

1.  Staff yang berwenang membuka pencatatan stok keluar atau pemakaian
    produksi.
2.  Staff memilih bahan dan mengisi kuantitas.
3.  Staff menentukan alasan atau referensi aktivitas.
4.  Sistem memvalidasi ketersediaan stok.
5.  Sistem menyimpan pergerakan stok.
6.  Sistem memperbarui saldo stok.
7.  Sistem mencatat pengguna dan waktu tindakan.

Aturan penting: tentukan satu titik pengurangan stok agar transaksi
penjualan, rencana produksi, dan pemakaian aktual tidak menyebabkan stok
berkurang dua kali.

## 11. Alur Stock Opname

1.  Staff Gudang membuka menu Stock Opname.
2.  Sistem menampilkan saldo stok sistem.
3.  Staff menghitung stok fisik.
4.  Staff memasukkan hasil hitung.
5.  Sistem membandingkan stok sistem dengan stok fisik.
6.  Sistem menampilkan selisih.
7.  Staff memasukkan alasan selisih.
8.  Penyesuaian disimpan atau diajukan untuk persetujuan Owner/Manager
    sesuai kebijakan.
9.  Sistem mencatat penyesuaian pada kartu stok.

## 12. Alur Peringatan Stok Minimum dan Kedaluwarsa

1.  Sistem memeriksa saldo stok bahan.
2.  Sistem membandingkan saldo dengan batas minimum.
3.  Jika saldo sama dengan atau di bawah batas minimum, sistem
    menampilkan peringatan.
4.  Sistem memeriksa tanggal kedaluwarsa bahan yang memiliki data
    tersebut.
5.  Bahan yang mendekati atau melewati tanggal kedaluwarsa ditandai.
6.  Staff Gudang dan Owner/Manager dapat melihat daftar peringatan untuk
    ditindaklanjuti.

## 13. Alur Dashboard dan Laporan

### Owner/Manager

1.  Membuka dashboard.
2.  Memilih rentang tanggal.
3.  Sistem menampilkan ringkasan penjualan, produk terlaris, status
    stok, kebutuhan bahan, produksi, dan waste sesuai data yang
    tersedia.
4.  Owner/Manager membuka detail laporan bila diperlukan.
5.  Laporan dapat difilter dan diekspor jika fitur ekspor
    diimplementasikan.

### Admin/Kasir

-   Melihat transaksi, detail transaksi, dan ringkasan penjualan.

### Staff Produksi

-   Melihat estimasi kebutuhan bahan, rencana produksi, hasil produksi,
    pemakaian aktual, dan waste.

### Staff Gudang

-   Melihat saldo stok, kartu stok, pembelian, penerimaan, stok opname,
    dan peringatan.

## 14. Alur Penanganan Kegagalan Scheduler

1.  Scheduler memicu command simulasi.
2.  Command memulai pencatatan log proses.
3.  Jika berhasil, sistem menyimpan transaksi dan menandai proses
    sukses.
4.  Jika gagal, sistem mencatat waktu, pesan error, dan status gagal.
5.  Data yang gagal tidak boleh menghasilkan transaksi setengah jadi.
6.  Pengguna teknis atau pengelola yang berwenang memeriksa log.
7.  Proses dapat dijalankan ulang setelah penyebab kegagalan diperbaiki.
8.  Mekanisme ID unik memastikan proses ulang tidak menggandakan
    transaksi yang telah berhasil disimpan.

## 15. Ringkasan Hubungan Antar Modul

``` text
Master Menu ───────────────┐
                           v
Laravel Scheduler -> Generator Transaksi Dummy
                           |
                           v
                    Data Transaksi
                           |
              +------------+------------+
              |                         |
              v                         v
        Laporan Penjualan        Detail Produk Terjual
                                          |
                                          v
                                    Resep / BOM
                                          |
                                          v
                              Estimasi Kebutuhan Bahan
                                          |
                         +----------------+----------------+
                         |                                 |
                         v                                 v
                  Perencanaan Produksi              Pemantauan Stok
                         |                                 |
                         v                                 v
                Pemakaian Aktual / Waste          Pembelian / Penerimaan
                         |                                 |
                         +----------------+----------------+
                                          |
                                          v
                                    Kartu Stok
                                          |
                                          v
                                  Dashboard / Laporan
```

## 16. Hal yang Perlu Dipastikan Sebelum Implementasi

-   Apakah produk dibuat setelah dipesan atau diproduksi dalam batch?
-   Apakah semua produk memiliki resep bahan yang terukur?
-   Pada tahap mana stok benar-benar dikurangi?
-   Apakah pencatatan produksi dan stok keluar dilakukan oleh orang yang
    sama?
-   Siapa yang menyetujui penyesuaian stok?
-   Apakah pembelian membutuhkan PO dan persetujuan?
-   Berapa interval dan volume data dummy yang realistis untuk
    pengujian?
