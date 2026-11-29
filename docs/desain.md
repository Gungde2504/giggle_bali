# DESIGN GUIDELINE

## Integrated Coffee Shop Management System -- Giggle Bali

**Versi:** 1.0\
**Arah Visual:** Modern Minimalist, Clean UI, White Primary, Glow Accent

------------------------------------------------------------------------

## 1. Konsep Desain

Antarmuka menggunakan pendekatan modern minimalis dengan tampilan
bersih, ringan, dan profesional. Warna putih menjadi warna utama untuk
menjaga keterbacaan dan memberikan ruang visual yang lega. Warna
sekunder digunakan sebagai aksen glow effect secara terukur pada elemen
penting seperti tombol utama, indikator aktif, grafik, ikon, dan
highlight.

Desain tidak menggunakan glow secara berlebihan. Efek cahaya berfungsi
sebagai aksen visual, bukan sebagai latar dominan atau pengganti kontras
yang jelas.

**Kata kunci desain:** - Modern minimalist - Clean dashboard - White
space - Soft shadow - Subtle glow - Rounded interface - Clear data
visualization - Responsive layout

## 2. Palet Warna

Warna berikut merupakan rekomendasi awal dan dapat disesuaikan saat
pembuatan prototype.

  -------------------------------------------------------------------------------
  Token             Warna             Kode                      Penggunaan
  ----------------- ----------------- ------------------------- -----------------
  Primary           White             `#FFFFFF`                 Latar kartu dan
                                                                area konten

  Page Background   Soft White        `#F8FAFC`                 Latar utama
                                                                halaman

  Secondary         Electric Blue     `#3B82F6`                 Aksen utama,
                                                                tombol, link
                                                                aktif

  Secondary Glow    Blue Glow         `rgba(59,130,246,0.22)`   Bayangan glow
                                                                lembut

  Accent            Violet            `#8B5CF6`                 Aksen tambahan
                                                                untuk grafik atau
                                                                highlight

  Text Primary      Slate 900         `#0F172A`                 Judul dan teks
                                                                utama

  Text Secondary    Slate 500         `#64748B`                 Deskripsi dan
                                                                metadata

  Border            Slate 200         `#E2E8F0`                 Garis pemisah dan
                                                                border

  Success           Green             `#16A34A`                 Status berhasil

  Warning           Amber             `#D97706`                 Peringatan stok

  Danger            Red               `#DC2626`                 Error atau stok
                                                                kritis
  -------------------------------------------------------------------------------

### Prinsip Penggunaan Glow

**Token "Soft Glow Shadow"** (redesain elevation, berlaku untuk seluruh
button, card, dan form -- bukan cuma tombol seperti versi sebelumnya):

-   Warna shadow mengikuti warna elemen itu sendiri, **bukan abu-abu
    polos**: Electric Blue `#3B82F6` untuk elemen primary/brand, hijau
    Admin `#059669` untuk aksen role Admin/Kasir, merah `#DC2626` untuk
    aksen danger -- dengan opacity rendah (kira-kira 15--25%, tombol
    boleh sedikit di atas itu saat hover/fokus karena memang dibuat
    paling menonjol) supaya shadow terasa menyatu dengan warna elemen,
    bukan sekadar bayangan abu-abu biasa.
-   Blur besar, spread kecil/none, offset vertikal positif -- soft,
    menyebar, bukan tajam/kontras tinggi. Efeknya elemen terlihat
    sedikit melayang dari background terang `#F8FAFC`/`#FFFFFF`,
    **bukan** efek neon seperti referensi tombol dark/neon yang pernah
    dibuat sebelumnya -- itu tetap khusus percobaan lain, bukan arah
    final tema terang ini (lihat §12).
-   Diterapkan **berjenjang**, bukan sama rata di semua elemen (lihat
    tabel token di bawah): tombol paling kuat, lalu Modal/Popup, lalu
    Card/Form, lalu Dropdown/Kalender paling tipis.
-   Input field individual (text/select/dsb) **tidak** memakai glow
    shadow sama sekali -- cukup border fokus warna secondary sesuai
    §5.3, shadow bukan pengganti indikator fokus itu.
-   Tetap wajib menghormati aturan kontras teks (§10) -- shadow ini
    dekorasi elevation, bukan pengganti kontras atau pembeda status.

| Tingkat | Dipakai pada | Token Tailwind | Nilai (contoh warna brand biru) |
|---|---|---|---|
| 1. Button (paling kuat) | Primary/secondary/danger button, icon chip KPI aktif | `shadow-glow-sm` (diam) / `shadow-glow-md` (hover/fokus) | `0 8px 24px rgba(59,130,246,.18)` / `0 10px 30px rgba(59,130,246,.28)` |
| 2. Modal/Popup | Modal konfirmasi, dialog | `shadow-modal` | `0 24px 48px -12px rgba(59,130,246,.16), 0 8px 20px -8px rgba(15,23,42,.12)` |
| 3. Card/Form | KPI card, card konten, wrapper form | `shadow-card` | `0 2px 4px rgba(15,23,42,.03), 0 12px 28px -10px rgba(59,130,246,.14), inset 0 1px 0 rgba(255,255,255,.6)` |
| 4. Dropdown/Kalender (paling tipis) | Dropdown menu, select kustom, date picker/kalender | `shadow-dropdown` | `0 8px 16px -6px rgba(59,130,246,.12), 0 2px 6px -2px rgba(15,23,42,.06)` |
| 5. Input field | Text/select/dsb | *(tidak ada token)* | `shadow-none` + `focus:ring-1 focus:ring-brand` |

Alasan teknis tiap tingkat memakai kombinasi dua lapis shadow (bukan
satu): satu lapis besar bertint warna brand (identitas "glow"-nya) +
satu lapis kecil netral `rgba(15,23,42,...)` untuk "contact shadow"
tipis yang menjaga elemen tetap terasa berpijak di atas permukaan,
bukan sekadar melayang dalam kabut biru. Pola dua lapis ini mengikuti
prinsip "Dimensional Layering" (elevation berjenjang, blur & offset
membesar tiap tingkat) dikombinasikan dengan "Soft UI Evolution" (shadow
multi-layer yang lebih lembut dari neumorphism, radius 8--12px, transisi
200--300ms) -- dicari lewat `ui-ux-pro-max --domain style`, bukan
ditebak manual. Warna tetap mengikuti ketentuan opacity 15--25% di atas
(bukan abu-abu polos ala kedua referensi tersebut), konsisten dengan
arah visual "Subtle Glow" yang sudah final di §12.

Role Admin/Kasir memakai rumus dan tingkat blur/offset yang sama persis,
hanya warnanya diganti hijau Admin `#059669` (lihat token
`shadow-glow-admin-sm`/`shadow-glow-admin-md` untuk tingkat Button).
Tingkat Modal/Card/Dropdown tidak dibedakan per role (tetap tint biru
netral) karena komponennya sendiri (modal, dropdown generik, kalender)
tidak berubah warna menurut role.

Contoh CSS konseptual (menggantikan contoh lama yang hanya mencakup
tombol):

``` css
.glow-button        { box-shadow: 0 8px 24px rgba(59, 130, 246, 0.18); }
.glow-button:hover,
.glow-button:focus-visible {
  box-shadow: 0 10px 30px rgba(59, 130, 246, 0.28);
}

.glow-modal {
  box-shadow: 0 24px 48px -12px rgba(59, 130, 246, 0.16),
              0 8px 20px -8px rgba(15, 23, 42, 0.12);
}

.glow-card {
  box-shadow: 0 2px 4px rgba(15, 23, 42, 0.03),
              0 12px 28px -10px rgba(59, 130, 246, 0.14),
              inset 0 1px 0 rgba(255, 255, 255, 0.6);
}

.glow-dropdown {
  box-shadow: 0 8px 16px -6px rgba(59, 130, 246, 0.12),
              0 2px 6px -2px rgba(15, 23, 42, 0.06);
}
```

-   Gradient biru ke violet dapat digunakan pada grafik atau elemen
    dekoratif terbatas (tidak berubah).
-   **Diperbarui (redesain shadow):** sebelumnya seluruh card/tabel/teks
    "dihindarkan" dari glow sama sekali. Sekarang Card dan Form
    container boleh memakai tingkat paling tipis di tabel di atas
    (bukan nol) -- tapi tabel data (baris/sel) dan teks tetap **tidak**
    memakai glow sama sekali, hanya card/form pembungkusnya.
-   Pastikan teks tetap memiliki kontras tinggi dan mudah dibaca.
-   Status berhasil, peringatan, dan error tetap memakai warna status
    yang konsisten, bukan semuanya diberi warna biru.

### Prinsip Gradient Primary & Animasi

**Gradient primary** memakai 3 titik warna: Electric Blue `#3B82F6` →
Indigo `#6366F1` → Violet `#8B5CF6`.

Dipakai terbatas pada:

-   Item sidebar yang sedang aktif.
-   Tombol primary.
-   Icon chip pada KPI card.
-   Elemen highlight/aksen pada grafik (garis tren, area fill tipis,
    titik data yang disorot).

**Bukan** dipakai pada seluruh card, tabel, atau background halaman --
tetap ikuti aturan "Hindari glow pada seluruh card, tabel, dan teks" di
atas serta ketentuan kontras pada §10. Badge status tetap memakai warna
status yang sudah ada (hijau/amber/merah), bukan gradient.

Contoh CSS konseptual:

``` css
.gradient-primary {
  background-image: linear-gradient(135deg, #3B82F6 0%, #6366F1 50%, #8B5CF6 100%);
}
```

**Animasi modern** dipakai secukupnya untuk memperjelas interaksi, bukan
sebagai hiasan:

-   Transisi hover/focus: 150--200ms, easing `ease`/`ease-out`.
-   Expand/collapse sidebar: transisi lebar/transform halus.
-   Count-up angka pada KPI card saat halaman pertama dimuat.
-   Fade/slide saat data grafik mulai digambar.
-   Skeleton loading state untuk konten yang masih dimuat (pengganti
    state loading polos).
-   Micro-interaction tombol: scale atau opacity halus saat
    hover/press.

Semua animasi di atas **wajib menghormati** `prefers-reduced-motion`:
untuk pengguna yang mengaktifkan pengaturan tersebut di OS-nya, animasi
non-esensial (count-up, fade/slide, shimmer, micro-interaction)
dinonaktifkan atau dipercepat menjadi instan. Transisi yang menunjang
fungsi dasar (mis. sidebar expand/collapse) boleh tetap ada tetapi
durasinya dipersingkat drastis.

``` css
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}
```

### Gradient Hero (Latar Panel Besar / Hero Section)

Untuk latar panel besar/hero pada umumnya (bukan aksen kecil seperti tombol
atau item sidebar), tersedia token terpisah **Gradient Hero**: dua-nada
biru (tanpa violet), diagonal gelap ke terang, dengan glow lembut di area
kiri-atas.

-   Base: `linear-gradient(135deg, #1E3A8A 0%, #2563EB 55%, #38BDF8 100%)`
    (Indigo 900 -> Blue 600 -> Sky 400).
-   Glow overlay: radial lembut warna biru muda di sekitar 20% dari kiri,
    25% dari atas, memudar ke transparan.
-   Tersedia untuk latar panel besar/hero lain di luar halaman login (mis.
    banner promosi atau section marketing internal) kalau dibutuhkan.

**Pengecualian: panel kiri halaman login memakai Gradient Primary**, persis
sama dengan tombol primary di panel kanannya (lihat §6.1) -- bukan Gradient
Hero di atas. Ini supaya satu halaman yang sama (banner + tombol "Masuk")
terlihat sebagai satu skema warna yang konsisten, bukan dua gradient biru
yang mirip tapi berbeda. Gradient Primary di konteks ini tetap dipakai
sebagai latar satu panel penuh (pengecualian dari batasan "bukan dipakai
pada seluruh card/background" di atas, berlaku khusus untuk kasus ini).

Contoh CSS konseptual:

``` css
.gradient-hero {
  background-image:
    radial-gradient(120% 120% at 20% 25%, rgba(191, 219, 254, 0.55) 0%, rgba(191, 219, 254, 0) 45%),
    linear-gradient(135deg, #1E3A8A 0%, #2563EB 55%, #38BDF8 100%);
}
```

## 3. Tipografi

Gunakan satu keluarga font sans-serif yang mudah dibaca.

Rekomendasi: - **Inter** untuk seluruh antarmuka. - Alternatif: Plus
Jakarta Sans.

Skala tipografi: - Page title: 24--30 px, semibold. - Section title:
16--20 px, semibold. - Card value: 24--28 px, bold/semibold. - Body:
14--16 px, regular. - Label dan metadata: 12--13 px, medium.

Gunakan hierarki ukuran dan ketebalan secara konsisten. Hindari terlalu
banyak variasi font.

## 4. Layout Utama

### 4.1 Struktur Dashboard Desktop

-   Sidebar di sisi kiri.
-   Topbar di bagian atas area konten.
-   Konten utama menggunakan grid yang fleksibel.
-   Sidebar dapat dibuat collapsible.
-   Area konten menggunakan latar `#F8FAFC`.
-   Card dan tabel menggunakan putih dengan border tipis.

Contoh struktur:

``` text
+------------------+------------------------------------------+
| LOGO             | Topbar: Search | Notification | Profile |
+------------------+------------------------------------------+
| Dashboard        | Page Title                               |
| Penjualan        | Deskripsi halaman                       |
| Produksi         |                                          |
| Persediaan       | +----------+ +----------+ +----------+  |
| Pembelian        | | KPI Card | | KPI Card | | KPI Card |  |
| Laporan          | +----------+ +----------+ +----------+  |
| Pengguna         |                                          |
|                  | +--------------------+ +-------------+ |
|                  | | Sales Chart        | | Stock Alert | |
|                  | +--------------------+ +-------------+ |
|                  |                                          |
|                  | +--------------------------------------+ |
|                  | | Recent Transactions                  | |
|                  | +--------------------------------------+ |
+------------------+------------------------------------------+
```

### 4.2 Sidebar

Menu sidebar disesuaikan dengan role:

**Owner / Manager** - Dashboard - Penjualan - Produksi - Persediaan -
Pembelian - Pemasok - Laporan - Pengguna (jika memiliki kewenangan)

**Admin / Kasir** - Dashboard - Menu - Transaksi - Riwayat Penjualan

**Staff Produksi** - Dashboard - Resep / BOM - Estimasi Kebutuhan
Bahan - Rencana Produksi - Hasil Produksi - Pemakaian Bahan - Waste

**Staff Gudang** - Dashboard - Bahan Baku - Pemasok - Pembelian -
Penerimaan Barang - Stok Masuk/Keluar - Kartu Stok - Stock Opname -
Peringatan Stok

Menu yang tampil harus mengikuti hak akses pengguna.

## 5. Komponen UI

### 5.1 KPI Cards

Digunakan untuk ringkasan: - Total penjualan. - Jumlah transaksi. -
Produk terjual. - Jumlah bahan stok rendah. - Aktivitas produksi. -
Total waste.

Ketentuan: - Background putih. - Border tipis. - Radius 12--16 px. -
Shadow lembut. - Ikon dalam container kecil dengan aksen warna. - Angka
utama lebih menonjol daripada label. - Glow hanya pada aksen ikon atau
elemen tertentu.

### 5.2 Tabel Data

Gunakan tabel clean dengan: - Header berwarna soft gray. - Baris dengan
jarak vertikal cukup. - Border horizontal tipis. - Search dan filter di
atas tabel. - Pagination di bawah tabel. - Badge status dengan warna
yang konsisten. - Aksi edit/detail menggunakan ikon yang jelas.

Tabel harus tetap dapat digunakan pada layar kecil melalui horizontal
scroll atau tampilan alternatif yang sesuai.

### 5.3 Form

-   Label berada di atas input.
-   Input memiliki border netral dan fokus berwarna secondary. Input
    individual **tidak** memakai glow shadow (lihat §2 "Prinsip
    Penggunaan Glow") -- cukup border/ring fokus.
-   Validasi error ditampilkan dekat field terkait.
-   Tombol simpan menjadi primary action.
-   Tombol batal menjadi secondary action.
-   Field wajib diberi penanda yang jelas.
-   Form container (wrapper card yang membungkus field-field) memakai
    tingkat shadow "Card/Form" di §2, bukan shadow tombol.

### 5.4 Button

-   Primary: biru dengan teks putih, memakai tingkat shadow "Button"
    (paling kuat) di §2 -- `shadow-glow-sm` diam, `shadow-glow-md` saat
    hover/fokus.
-   Secondary: putih dengan border slate, diam tanpa glow (tingkat
    "Card/Form"), tapi hover/fokus tetap naik ke `shadow-glow-sm`
    supaya terasa satu keluarga interaksi dengan primary.
-   Danger: merah untuk tindakan destruktif, memakai rumus shadow yang
    sama (blur besar, spread kecil/none, opacity 15--25%) tapi dengan
    warna merah `#DC2626`, bukan biru.
-   Disabled: warna netral dengan kontras yang tetap memadai, tanpa
    glow shadow.
-   Gunakan label tindakan yang jelas, misalnya Simpan, Tambah Menu,
    atau Catat Penerimaan.

### 5.5 Status Badge

Contoh: - Berhasil: hijau. - Menunggu: amber. - Gagal: merah. -
Simulasi: biru dengan label "Dummy/Simulasi". - Aktif: hijau atau biru
sesuai konteks.

Jangan hanya mengandalkan warna; sertakan teks status.

## 6. Rekomendasi Halaman

### 6.1 Login

Layout split-panel di dalam satu "mega card" mengambang, bukan form polos
di tengah layar kosong:

-   Latar halaman (di luar card) memakai warna `page` (soft white, bukan
    gelap) supaya card terlihat mengambang lewat kontras + shadow, tetap
    konsisten dengan palet yang ada -- bukan warna baru.
-   Satu card besar `rounded-2xl`/`rounded-[28px]` (radius lebih besar dari
    radius card standar §8, pengecualian yang disengaja untuk kesan hero)
    dengan shadow lembut (`shadow-2xl` bertint `ink/10`), membungkus dua
    panel jadi satu kesatuan visual.
-   Panel kiri (disembunyikan di mobile, lihat §9): latar **Gradient
    Primary** bergerak halus (`animate-aurora`, background-position
    bergeser pelan -- dihormati `prefers-reduced-motion` lewat override CSS
    global), berisi logo + nama sistem, badge kecil, judul + tagline ajakan
    masuk ke sistem (bukan alur bertahap/step indicator), lalu **cuplikan
    nyata komponen `x-stat-card` dashboard** (bukan tiga ikon dekoratif
    generik) yang mengambang pelan -- supaya panel terasa seperti produk
    sungguhan, bukan template AI generik -- dan satu baris teks kecil
    daftar modul, serta orb blur mengambang halus.
-   Panel kanan: latar putih (`bg-surface`), judul "Masuk ke Akun Anda",
    input email dan kata sandi saja (tanpa nomor HP/nama lengkap/username
    terpisah -- itu bukan field login, lihat ALUR_PROSES §2), checkbox
    "Ingat saya", link lupa kata sandi (underline draw-in saat hover), dan
    satu tombol primary bergradasi **Gradient Primary yang sama persis**
    dengan panel kiri supaya satu halaman terasa satu skema warna --
    tombol ini juga naik tipis + shine sweep saat hover dan menyusut
    sedikit saat ditekan (micro-interaction, pola ini boleh dipakai ulang
    untuk tombol primary di halaman lain). Tidak ada tombol "Sign up with
    Google" atau sejenisnya -- tidak ada di PRD.
-   Ikon di dalam input email/kata sandi berubah warna ke `brand` saat
    field fokus (`group-focus-within`); ikon toggle tampilkan/sembunyikan
    kata sandi bertransisi scale+fade (bukan langsung berganti).
-   Seluruh mega card beserta isinya masuk dengan animasi scale+fade sekali
    saat halaman dimuat (`data-card-reveal`), baru disusul reveal
    staggered konten panel kiri dan fade-slide form kanan.
-   Hindari dekorasi berlebihan di luar pola di atas.

### 6.2 Dashboard Owner / Manager

Komponen: - Sapaan dan judul dashboard. - Filter periode. - KPI
penjualan dan transaksi. - Grafik tren penjualan. - Produk terlaris. -
Ringkasan stok minimum. - Ringkasan produksi dan waste. - Aktivitas
terbaru.

Transaksi simulasi harus memiliki penanda yang jelas agar tidak
disalahartikan sebagai data penjualan aktual.

### 6.3 Dashboard Admin / Kasir

Komponen: - Ringkasan transaksi. - Total penjualan berdasarkan
periode. - Tabel transaksi terbaru. - Filter tanggal dan sumber
transaksi. - Detail transaksi.

### 6.4 Dashboard Staff Produksi

Komponen: - Estimasi kebutuhan bahan. - Daftar produk dengan permintaan
tertinggi. - Rencana produksi. - Status produksi. - Form pencatatan
hasil produksi. - Form pemakaian aktual dan waste.

Bedakan secara visual antara estimasi kebutuhan bahan dan pemakaian
aktual.

### 6.5 Dashboard Staff Gudang

Komponen: - Total jenis bahan. - Bahan stok rendah. - Bahan mendekati
kedaluwarsa. - Ringkasan stok masuk dan keluar. - Aktivitas penerimaan
terbaru. - Akses cepat ke stock opname.

### 6.6 Halaman Transaksi

-   Tabel transaksi.
-   Nomor transaksi.
-   Waktu transaksi.
-   Jumlah item.
-   Total transaksi.
-   Sumber data: Simulasi.
-   Status pemrosesan.
-   Tombol lihat detail.

Detail transaksi menampilkan daftar produk, kuantitas, harga, subtotal,
dan total.

### 6.7 Halaman Resep / BOM

-   Daftar produk.
-   Nama resep.
-   Daftar bahan.
-   Kuantitas per produk.
-   Satuan.
-   Status resep.
-   Riwayat atau versi resep jika diimplementasikan.

### 6.8 Halaman Persediaan

-   Tabel bahan.
-   Saldo stok.
-   Satuan.
-   Batas minimum.
-   Status stok.
-   Tanggal kedaluwarsa bila relevan.
-   Aksi detail, edit, stok masuk, dan stok keluar.

### 6.9 Halaman Laporan

-   Filter periode.
-   Ringkasan metrik.
-   Grafik atau tabel.
-   Detail data.
-   Tombol ekspor jika tersedia.

## 7. Visualisasi Data

Gunakan visualisasi sederhana dan mudah dipahami: - Line chart untuk
tren penjualan. - Bar chart untuk produk terlaris. - Bar chart untuk
pemakaian bahan. - Donut chart untuk komposisi kategori jika benar-benar
membantu. - Tabel untuk detail transaksi dan pergerakan stok.

Jangan memenuhi dashboard dengan terlalu banyak grafik. Prioritaskan
informasi yang membantu tindakan operasional.

## 8. Spacing, Radius, dan Elevation

Rekomendasi: - Spacing dasar mengikuti kelipatan 4 px. - Padding card:
16--24 px. - Jarak antar section: 24--32 px. - Radius input: 8--10 px. -
Radius card: 12--16 px. - Radius tombol: 8--10 px. - Shadow: sangat
lembut, gunakan border sebagai pembatas utama.

## 9. Responsiveness

### Desktop

-   Sidebar tetap terlihat.
-   Dashboard menggunakan beberapa kolom.
-   Tabel menampilkan kolom utama secara lengkap.

### Tablet

-   Sidebar dapat diperkecil atau menjadi drawer.
-   KPI card menggunakan dua kolom.
-   Grafik disusun ulang agar tetap terbaca.

### Mobile

-   Sidebar menjadi navigation drawer.
-   KPI card satu atau dua kolom sesuai lebar.
-   Form menggunakan satu kolom.
-   Tabel menggunakan horizontal scroll atau card list.
-   Tombol utama mudah dijangkau.

## 10. Aksesibilitas dan Konsistensi

-   Kontras teks dan latar harus memadai.
-   Jangan menyampaikan status hanya dengan warna.
-   Semua input memiliki label.
-   Tombol dan ikon aksi memiliki nama atau tooltip yang jelas.
-   Fokus keyboard terlihat.
-   Ukuran area klik nyaman digunakan.
-   Komponen memiliki pola yang konsisten antarhalaman.

## 11. Implementasi dengan Blade dan Tailwind CSS

Struktur tampilan yang disarankan:

``` text
resources/
└── views/
    ├── layouts/
    │   ├── app.blade.php
    │   └── guest.blade.php
    ├── components/
    │   ├── sidebar.blade.php
    │   ├── topbar.blade.php
    │   ├── stat-card.blade.php
    │   ├── status-badge.blade.php
    │   └── data-table.blade.php
    ├── owner/
    ├── admin/
    ├── production/
    ├── inventory/
    └── auth/
```

Prinsip implementasi: - Gunakan layout Blade bersama agar sidebar dan
topbar konsisten. - Buat komponen Blade untuk elemen yang digunakan
berulang. - Gunakan Tailwind CSS untuk utility styling. - Simpan warna
dan token desain sebagai konfigurasi atau CSS variables yang
konsisten. - Pisahkan tampilan berdasarkan role tanpa menggandakan
komponen yang sama. - Pastikan tampilan memiliki state loading, empty,
error, dan success.

## 12. Design Direction Final

**Arah visual yang dipilih:** - Primary: putih dan soft white. -
Secondary: electric blue. - Accent: violet untuk glow gradient
secukupnya. - Text: slate gelap. - Komponen: rounded, clean, dan
memiliki ruang kosong yang cukup. - Elevation: soft shadow dan border
tipis. - Glow: subtle, hanya pada elemen interaktif atau highlight. -
Layout: sidebar dashboard dengan konten modular. - UX: ringkas,
konsisten, responsif, dan berorientasi pada pekerjaan operasional.

**Pembaruan arah visual (dashboard modern):** - Gradient primary 3-stop
(Electric Blue → Indigo → Violet) dipakai terbatas pada item sidebar
aktif, tombol primary, icon chip KPI card, dan aksen grafik -- lihat
"Prinsip Gradient Primary & Animasi" di §2. - Sidebar memakai pola
icon-rail + panel menu berkelompok, collapsible, dengan dropdown profil
mengambang di bagian bawah. - KPI card memakai count-up angka dan
indikator tren naik/turun. - Grafik memakai tooltip interaktif dan
animasi fade/slide saat digambar. - Skeleton loading state menggantikan
state loading polos di komponen yang memuat data. - Semua animasi
tunduk pada prinsip `prefers-reduced-motion` di §2 -- gradient dan
animasi adalah aksen, bukan pengganti kontras, hierarki, atau
keterbacaan yang sudah ditetapkan di §10.

Desain akhir perlu diuji bersama calon pengguna agar informasi penting
mudah ditemukan dan alur kerja tidak menjadi lebih rumit.
