# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Integrated Coffee Shop Management System -- Giggle Bali

**Versi:** 1.0\
**Status:** Draft untuk validasi kebutuhan\
**Jenis Sistem:** Aplikasi web internal\
**Objek:** Giggle Bali

------------------------------------------------------------------------

## 1. Ringkasan Proyek

Integrated Coffee Shop Management System merupakan aplikasi berbasis web
untuk membantu pengelolaan penjualan, produksi, dan persediaan bahan
baku dalam satu sistem terintegrasi. Sistem dirancang agar data
transaksi, kebutuhan bahan baku, aktivitas produksi, dan kondisi
persediaan dapat dikelola serta dipantau melalui satu aplikasi.

Untuk kebutuhan pengembangan dan pengujian, sistem menggunakan simulasi
data transaksi POS. Data dummy dibuat secara acak berdasarkan master
menu dan harga produk, kemudian diproses secara otomatis menggunakan
Laravel Scheduler. Dengan demikian, sistem dapat mendemonstrasikan alur
penerimaan data transaksi berkala tanpa mengakses API internal POS
Giggle Bali.

Dokumen ini merupakan rancangan awal. Proses operasional, hak akses,
resep, satuan bahan, dan aturan persediaan perlu dikonfirmasi melalui
observasi atau wawancara dengan pihak Giggle Bali.

## 2. Latar Belakang

Operasional coffee shop melibatkan beberapa proses yang saling
berkaitan, seperti pencatatan penjualan, pengolahan produk, dan
pengendalian persediaan bahan baku. Apabila data setiap proses dikelola
secara terpisah, pemantauan hubungan antara produk terjual, kebutuhan
bahan, dan stok yang tersedia dapat menjadi kurang praktis.

Sistem yang dirancang mengintegrasikan ketiga proses tersebut. Data
transaksi digunakan sebagai salah satu dasar untuk menghitung estimasi
kebutuhan bahan baku berdasarkan resep produk. Pengelola juga dapat
mencatat pembelian, penerimaan bahan, pemakaian aktual, stok opname, dan
bahan terbuang agar informasi persediaan lebih terkontrol.

## 3. Tujuan Sistem

1.  Mengintegrasikan pengelolaan penjualan, produksi, dan persediaan.
2.  Menyediakan pencatatan serta rekap transaksi penjualan.
3.  Membantu menghitung estimasi kebutuhan bahan berdasarkan resep dan
    jumlah produk terjual.
4.  Memantau stok bahan baku, barang masuk, barang keluar, dan
    penyesuaian stok.
5.  Menyediakan informasi untuk membantu pengambilan keputusan
    operasional.
6.  Menyediakan simulasi penerimaan transaksi POS secara berkala untuk
    kebutuhan pengembangan dan pengujian.

## 4. Ruang Lingkup

### 4.1 Dalam Ruang Lingkup

-   Autentikasi dan pengelolaan akun pengguna.
-   Pengelolaan role dan hak akses.
-   Pengelolaan menu, kategori, harga, dan status produk.
-   Pengelolaan bahan baku, kategori, dan satuan.
-   Pengelolaan resep atau Bill of Materials (BOM).
-   Simulasi data transaksi POS menggunakan data dummy.
-   Penjadwalan pembentukan dan pemrosesan data transaksi.
-   Riwayat transaksi dan laporan penjualan.
-   Perencanaan serta pencatatan produksi.
-   Pencatatan pemakaian bahan aktual dan waste.
-   Pengelolaan pemasok dan pembelian bahan.
-   Penerimaan barang dan pencatatan stok masuk.
-   Stok keluar, kartu stok, stok opname, dan penyesuaian.
-   Peringatan stok minimum dan pemantauan kedaluwarsa.
-   Dashboard dan laporan operasional.

### 4.2 Di Luar Ruang Lingkup

-   Integrasi langsung dengan API internal POS Giggle Bali.
-   Pembayaran online atau payment gateway.
-   Akuntansi dan pembukuan keuangan menyeluruh.
-   Integrasi dengan layanan pengiriman pihak ketiga.
-   Aplikasi mobile native.
-   Prediksi permintaan berbasis machine learning.
-   Pengelolaan banyak cabang, kecuali kebutuhan tersebut dikonfirmasi.

## 5. Pengguna dan Role

Sistem tidak menggunakan role Super Admin maupun role Admin/Kasir
terpisah. Pengelolaan pengguna dan kewenangan sistem dibagi menjadi tiga
role operasional: Owner/Manager, Staff Produksi, dan Staff Gudang.

### 5.1 Owner / Manager

Tanggung jawab: - Melihat dashboard ringkasan operasional. - Melihat
laporan penjualan dan produk terlaris. - Memantau stok dan bahan yang
mendekati batas minimum. - Melihat laporan produksi, pemakaian bahan,
dan waste. - Melihat laporan pembelian dan pemasok. - Melakukan
persetujuan transaksi atau penyesuaian tertentu apabila kebijakan
operasional membutuhkannya. - Mengelola akun pengguna jika kewenangan
tersebut diberikan. - Mengelola data menu, kategori, dan harga. -
Melihat data transaksi yang masuk dari simulasi POS, termasuk detail dan
riwayat transaksi, serta memantau ringkasan penjualan.

### 5.2 Staff Produksi

Tanggung jawab: - Melihat daftar menu dan resep. - Mengelola resep/BOM
sesuai hak akses. - Melihat estimasi kebutuhan bahan berdasarkan
transaksi. - Mencatat hasil produksi. - Mencatat pemakaian bahan aktual.
- Mencatat bahan rusak atau terbuang (waste).

### 5.3 Staff Gudang

Tanggung jawab: - Mengelola data bahan baku, kategori, dan satuan. -
Mengelola data pemasok. - Membuat dan memproses pembelian bahan. -
Mencatat penerimaan barang. - Mencatat stok masuk dan stok keluar. -
Melakukan stok opname dan mengajukan atau mencatat penyesuaian. -
Memantau stok minimum dan tanggal kedaluwarsa.

> Catatan: satu orang dapat memiliki lebih dari satu tanggung jawab jika
> kondisi operasional Giggle Bali mengharuskannya.

## 6. Teknologi yang Digunakan

  Komponen                Teknologi
  ----------------------- -------------------
  Backend                 Laravel
  Frontend / Templating   Blade
  CSS Framework           Tailwind CSS
  Database                MySQL
  Containerization        Docker
  Penjadwalan proses      Laravel Scheduler
  Bahasa pemrograman      PHP
  Version control         Git

### 6.1 Peran Teknologi

-   **Laravel:** menangani logika bisnis, autentikasi, validasi,
    routing, dan pemrosesan data.
-   **Blade:** membangun halaman dan komponen antarmuka.
-   **Tailwind CSS:** membangun tampilan responsif dan konsisten.
-   **MySQL:** menyimpan data pengguna, menu, transaksi, resep, bahan,
    stok, pembelian, dan laporan.
-   **Docker:** menyediakan lingkungan aplikasi dan database dalam
    container yang konsisten.
-   **Laravel Scheduler:** menjalankan proses pembentukan dan pemrosesan
    transaksi dummy secara otomatis berdasarkan jadwal.

## 7. Kebutuhan Fungsional

Prioritas: **Must** = kebutuhan utama, **Should** = disarankan,
**Could** = tambahan.

### 7.1 Autentikasi dan Pengguna

  -----------------------------------------------------------------------
  ID                      Kebutuhan               Prioritas
  ----------------------- ----------------------- -----------------------
  FR-01                   Pengguna dapat login    Must
                          dan logout.             

  FR-02                   Sistem membatasi        Must
                          halaman dan tindakan    
                          berdasarkan role.       

  FR-03                   Owner/Manager atau      Should
                          pengguna yang diberi    
                          kewenangan dapat        
                          mengelola akun          
                          pengguna.               

  FR-04                   Sistem menyediakan      Must
                          penggantian kata sandi. 
  -----------------------------------------------------------------------

### 7.2 Master Menu dan Produk

  -----------------------------------------------------------------------
  ID                      Kebutuhan               Prioritas
  ----------------------- ----------------------- -----------------------
  FR-05                   Owner/Manager dapat     Must
                          menambah, melihat,      
                          mengubah, dan           
                          menonaktifkan menu.     

  FR-06                   Owner/Manager dapat     Must
                          mengelola kategori      
                          menu.                   

  FR-07                   Sistem menyimpan nama,  Must
                          harga, kategori, dan    
                          status produk.          

  FR-08                   Sistem menyediakan data Must
                          menu sebagai referensi  
                          generator transaksi     
                          dummy.                  
  -----------------------------------------------------------------------

### 7.3 Simulasi Transaksi POS

  -----------------------------------------------------------------------
  ID                      Kebutuhan               Prioritas
  ----------------------- ----------------------- -----------------------
  FR-09                   Sistem dapat            Must
                          menghasilkan data       
                          transaksi dummy         
                          berdasarkan master      
                          menu.                   

  FR-10                   Sistem dapat            Must
                          menghasilkan jumlah     
                          item dan kuantitas      
                          secara acak dalam batas 
                          konfigurasi.            

  FR-11                   Laravel Scheduler       Must
                          menjalankan proses      
                          simulasi sesuai         
                          interval yang           
                          ditentukan.             

  FR-12                   Sistem menyimpan ID     Must
                          transaksi unik untuk    
                          mencegah duplikasi.     

  FR-13                   Sistem menyimpan waktu  Must
                          transaksi, detail item, 
                          kuantitas, harga,       
                          subtotal, dan total.    

  FR-14                   Owner/Manager dapat     Must
                          melihat daftar dan      
                          detail transaksi dummy. 

  FR-15                   Sistem mencatat waktu   Should
                          proses, status, dan     
                          pesan kesalahan         
                          sinkronisasi.           

  FR-16                   Sistem membedakan       Must
                          transaksi simulasi dari 
                          transaksi aktual        
                          menggunakan penanda     
                          sumber data.            
  -----------------------------------------------------------------------

### 7.4 Produksi dan Resep

  -----------------------------------------------------------------------
  ID                      Kebutuhan               Prioritas
  ----------------------- ----------------------- -----------------------
  FR-17                   Staff Produksi dapat    Must
                          mengelola resep/BOM     
                          setiap produk.          

  FR-18                   Resep menyimpan bahan   Must
                          dan kuantitas standar   
                          per produk.             

  FR-19                   Sistem menghitung       Must
                          estimasi kebutuhan      
                          bahan dari kuantitas    
                          produk terjual dan      
                          resep aktif.            

  FR-20                   Dihapus - rencana       -
                          produksi formal di luar 
                          scope coffee shop       
                          (keputusan final).      

  FR-21                   Staff Produksi dapat    Must
                          mencatat jumlah hasil   
                          produksi.               

  FR-22                   Staff Produksi dapat    Must
                          mencatat pemakaian      
                          bahan aktual.           

  FR-23                   Staff Produksi dapat    Should
                          mencatat waste beserta  
                          alasan dan              
                          kuantitasnya.           

  FR-24                   Sistem menyimpan        Should
                          riwayat perubahan resep 
                          agar perhitungan        
                          historis tidak berubah  
                          tanpa jejak.            
  -----------------------------------------------------------------------

### 7.5 Persediaan

  -----------------------------------------------------------------------
  ID                      Kebutuhan               Prioritas
  ----------------------- ----------------------- -----------------------
  FR-25                   Staff Gudang dapat      Must
                          mengelola data bahan    
                          baku.                   

  FR-26                   Sistem mendukung        Must
                          kategori dan satuan     
                          bahan.                  

  FR-27                   Sistem mencatat stok    Must
                          masuk dan stok keluar.  

  FR-28                   Sistem menyediakan      Must
                          kartu stok per bahan.   

  FR-29                   Sistem mendukung stok   Must
                          opname dan penyesuaian  
                          dengan alasan.          

  FR-30                   Sistem menampilkan      Must
                          peringatan stok         
                          minimum.                

  FR-31                   Sistem mencatat tanggal Should
                          kedaluwarsa untuk bahan 
                          yang relevan.           

  FR-32                   Sistem mencegah stok    Must
                          menjadi negatif kecuali 
                          aturan khusus           
                          mengizinkannya.         
  -----------------------------------------------------------------------

### 7.6 Pemasok dan Pembelian

  -----------------------------------------------------------------------
  ID                      Kebutuhan               Prioritas
  ----------------------- ----------------------- -----------------------
  FR-33                   Staff Gudang dapat      Should
                          mengelola data pemasok. 

  FR-34                   Staff Gudang dapat      Should
                          membuat data            
                          pembelian/PO.           

  FR-35                   Sistem mencatat         Should
                          penerimaan barang       
                          berdasarkan pembelian.  

  FR-36                   Penerimaan barang       Must
                          menambah stok sesuai    
                          jumlah yang benar-benar 
                          diterima.               

  FR-37                   Sistem menyimpan        Should
                          riwayat pembelian dan   
                          pemasok.                
  -----------------------------------------------------------------------

### 7.7 Dashboard dan Laporan

  -----------------------------------------------------------------------
  ID                      Kebutuhan               Prioritas
  ----------------------- ----------------------- -----------------------
  FR-38                   Owner/Manager dapat     Must
                          melihat ringkasan       
                          penjualan.              

  FR-39                   Sistem menyediakan      Must
                          laporan penjualan       
                          berdasarkan periode.    

  FR-40                   Sistem menampilkan      Should
                          produk terlaris.        

  FR-41                   Sistem menyediakan      Must
                          laporan stok dan        
                          pergerakan bahan.       

  FR-42                   Sistem menyediakan      Should
                          laporan produksi,       
                          pemakaian bahan, dan    
                          waste.                  

  FR-43                   Sistem menyediakan      Should
                          filter periode dan      
                          pencarian pada tabel    
                          yang relevan.           

  FR-44                   Sistem dapat mengekspor Could
                          laporan ke format yang  
                          ditentukan pada tahap   
                          implementasi.           
  -----------------------------------------------------------------------

## 8. Aturan Bisnis

1.  Transaksi dummy hanya dibuat dari menu yang aktif dan memiliki harga
    valid.
2.  Setiap transaksi harus memiliki identifier unik.
3.  Proses Scheduler harus idempotent: menjalankan ulang proses yang
    sama tidak boleh menggandakan transaksi yang telah berhasil dibuat.
4.  Transaksi dummy wajib memiliki penanda sumber, misalnya
    `source = simulation`.
5.  Data simulasi tidak boleh ditampilkan sebagai transaksi aktual tanpa
    label yang jelas.
6.  Estimasi kebutuhan bahan dihitung dari kuantitas produk terjual
    dikalikan kuantitas bahan dalam resep yang berlaku.
7.  Estimasi pemakaian berdasarkan penjualan tidak otomatis membuktikan
    pemakaian aktual di dapur.
8.  Pengurangan stok aktual harus mengikuti kebijakan yang ditetapkan.
    Pilih dan dokumentasikan apakah stok dikurangi berdasarkan
    transaksi, pencatatan produksi, atau pemakaian aktual agar tidak
    terjadi pengurangan ganda.
9.  Pembelian menambah stok hanya setelah barang diterima dan jumlah
    penerimaan dicatat.
10. Penyesuaian stok harus memiliki alasan dan pengguna yang melakukan
    tindakan.
11. Perubahan resep perlu memiliki riwayat atau tanggal berlaku agar
    laporan historis tetap dapat dijelaskan.
12. Konversi satuan harus didefinisikan secara eksplisit; sistem tidak
    boleh menganggap semua satuan dapat dikonversi langsung.
13. Pengurangan stok **bukan** otomatis dari estimasi resep dikalikan
    penjualan. Stok bahan baku dikurangi hanya saat pemakaian aktual
    dicatat (pencatatan hasil produksi/pemakaian bahan atau waste).
    Estimasi dari transaksi (butir 6-7) dan pencatatan produksi hanya
    bersifat referensi dan tidak memotong stok secara langsung.

## 9. Kebutuhan Nonfungsional

-   **Usability:** antarmuka mudah dipahami oleh pengguna operasional.
-   **Responsive:** halaman dapat digunakan pada desktop, tablet, dan
    perangkat mobile.
-   **Security:** autentikasi, otorisasi berbasis role, validasi input,
    dan perlindungan terhadap akses tidak sah.
-   **Data integrity:** transaksi, detail transaksi, dan pergerakan stok
    tersimpan konsisten menggunakan transaksi database jika diperlukan.
-   **Maintainability:** kode Laravel disusun modular dan mudah dirawat.
-   **Reliability:** proses Scheduler mencatat keberhasilan dan
    kegagalan serta dapat dijalankan kembali dengan aman.
-   **Performance:** tabel dan laporan mendukung pagination dan filter
    untuk mengurangi beban pemrosesan.
-   **Deployment consistency:** aplikasi dan layanan pendukung dapat
    dijalankan melalui Docker.

## 10. Rancangan Data Utama

Entitas berikut merupakan rancangan awal dan perlu disempurnakan saat
desain database:

-   users
-   roles / permissions (atau struktur role sederhana sesuai kebutuhan)
-   categories
-   products
-   ingredients
-   units
-   product_recipes
-   recipe_items
-   transactions
-   transaction_items
-   production_records
-   ingredient_usages
-   waste_records
-   suppliers
-   purchase_orders
-   purchase_order_items
-   stock_movements
-   stock_opnames
-   stock_opname_items
-   scheduler_runs / simulation_logs

Relasi dan atribut final ditentukan setelah aturan operasional dan
kebutuhan laporan divalidasi.

## 11. Simulasi Transaksi dengan Laravel Scheduler

### 11.1 Tujuan

Menyimulasikan aliran data transaksi POS yang masuk secara berkala untuk
menguji keterhubungan modul penjualan, produksi, dan persediaan.
Simulasi ini bukan integrasi POS aktual.

### 11.2 Mekanisme

1.  Sistem membaca daftar produk aktif dan harga dari database.
2.  Generator memilih satu atau beberapa produk secara acak.
3.  Generator menentukan kuantitas dalam rentang yang dikonfigurasi.
4.  Sistem membentuk transaksi dengan ID unik, waktu transaksi, detail
    item, dan total.
5.  Data divalidasi dan disimpan ke database.
6.  Sistem mencatat log proses.
7.  Data transaksi tersedia pada halaman penjualan dan menjadi input
    perhitungan estimasi kebutuhan bahan.

### 11.3 Jadwal

Interval awal yang disarankan untuk pengembangan adalah setiap satu
menit. Interval dan jumlah transaksi per proses harus dapat
dikonfigurasi agar tidak menghasilkan data berlebihan.

### 11.4 Ketentuan Teknis

-   Laravel Scheduler menjalankan command simulasi.
-   Scheduler dipicu oleh proses `schedule:run` setiap menit, misalnya
    melalui cron pada container aplikasi.
-   Gunakan `withoutOverlapping()` atau mekanisme penguncian untuk
    mencegah proses bertumpuk.
-   Gunakan unique transaction identifier dan database constraint untuk
    mencegah duplikasi.
-   Catat status sukses/gagal, waktu eksekusi, dan jumlah transaksi yang
    dihasilkan.
-   Sediakan cara menonaktifkan simulasi pada environment yang tidak
    membutuhkan data dummy.
-   Tandai seluruh data dengan sumber `simulation`.
-   Jangan mengklaim data simulasi sebagai data penjualan nyata Giggle
    Bali.

## 12. Kriteria Keberhasilan

1.  Pengguna dapat login dan mengakses fitur sesuai role.
2.  Master menu, bahan, dan resep dapat dikelola.
3.  Scheduler dapat menghasilkan transaksi dummy secara berkala.
4.  Transaksi tidak terduplikasi ketika proses dijalankan ulang.
5.  Data transaksi tampil pada daftar dan laporan penjualan.
6.  Sistem dapat menghitung estimasi kebutuhan bahan berdasarkan resep.
7.  Pergerakan stok dapat ditelusuri melalui kartu stok.
8.  Pencatatan pembelian, penerimaan, produksi, dan waste berjalan
    sesuai aturan yang ditetapkan.
9.  Dashboard dan laporan menampilkan data sesuai filter.
10. Aplikasi dapat dijalankan pada lingkungan Docker.

## 13. Rencana Pengujian

-   **Black Box Testing:** menguji input, proses, dan output setiap
    fitur.
-   **Integration Testing:** menguji aliran transaksi → detail transaksi
    → perhitungan kebutuhan bahan → proses persediaan dan laporan.
-   **Scenario-Based UAT:** pengguna menjalankan skenario sesuai role
    dan menilai hasil berdasarkan kriteria penerimaan.
-   **Scheduler Testing:** menguji pembentukan transaksi, interval,
    duplikasi, kegagalan, dan proses ulang.
-   **Responsive UI Testing:** memeriksa tampilan pada ukuran layar yang
    berbeda.

Untuk UAT, status hasil dapat berupa Diterima, Diterima dengan Catatan,
atau Ditolak. Jika menghitung persentase keberhasilan skenario, definisi
status yang dianggap berhasil harus ditetapkan terlebih dahulu.
Persentase tersebut mengukur keberhasilan skenario yang diuji, bukan
kepuasan seluruh pengguna.

## 14. Risiko dan Ketergantungan

  -----------------------------------------------------------------------
  Risiko / Ketergantungan             Mitigasi
  ----------------------------------- -----------------------------------
  Proses operasional aktual belum     Lakukan observasi dan wawancara
  tervalidasi                         sebelum menetapkan aturan final.

  Data transaksi hanya simulasi       Beri label sumber data dan jelaskan
                                      batasan pada laporan tugas akhir.

  Resep atau takaran bahan belum      Gunakan data yang disetujui
  tersedia                            narasumber atau data contoh yang
                                      diberi label.

  Satuan bahan berbeda                Tentukan satuan dasar dan aturan
                                      konversi.

  Stok berkurang dua kali             Tetapkan satu kebijakan pengurangan
                                      stok dan uji alurnya.

  Scheduler berjalan bersamaan        Gunakan lock, `withoutOverlapping`,
                                      dan constraint unik.

  Data dummy terlalu banyak           Atur interval, batas transaksi, dan
                                      mekanisme pembersihan data uji.
  -----------------------------------------------------------------------

## 15. Hal yang Harus Divalidasi

-   Apakah Giggle Bali menggunakan satu lokasi atau lebih?
-   Siapa yang bertanggung jawab atas menu, resep, produksi, dan stok?
-   Apakah produk dibuat setelah dipesan atau diproduksi dalam batch?
-   Bagaimana proses pencatatan bahan keluar dan waste saat ini?
-   Apakah pembelian perlu persetujuan Owner/Manager?
-   Apakah stok dikurangi saat transaksi, saat produksi, atau setelah
    pemakaian aktual dicatat?
-   Laporan apa yang paling dibutuhkan Owner/Manager?
-   Apakah data dummy akan digunakan hanya untuk demonstrasi/pengujian
    atau juga untuk skenario evaluasi?
