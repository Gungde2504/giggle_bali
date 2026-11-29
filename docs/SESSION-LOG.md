# Session Log — Penyesuaian TA

Catatan ringkas progres pengerjaan `docs/PENYESUAIAN-TA.md` per sesi. Diisi manual
di akhir sesi yang mengerjakan satu atau lebih bagian dari checklist tersebut.

---

## 2026-11-29 — Bagian 1 & Bagian 2

**Bagian 1.1 + 1.2** (commit `f0db4d6`): Pindahkan tanggung jawab Admin/Kasir ke
Owner/Manager, lalu hapus role Admin/Kasir.

- Master Menu, Kategori, dan viewing Transaksi (FR-05 s/d FR-08, FR-14) dipindah
  dari Admin/Kasir ke Owner/Manager: controller, view, dan route disesuaikan
  namespace/nama tanpa ubah logic bisnis.
- Role `admin_kasir` dihapus total setelah 1.1 hijau: `routes/admin.php`, folder
  controller/view `Admin/`, `case AdminKasir` di enum `Role`, entri seeder,
  cabang sidebar, dan aksen warna "admin" (hijau) di 8 komponen Blade dibersihkan
  jadi satu bahasa visual (brand).
- 7 test lain yang masih mereferensikan `Role::AdminKasir` (di luar 4 yang
  didaftar di checklist) ikut diperbaiki agar suite tidak patah.
- Hasil: `php artisan test` → **128 passed, 0 failed**.

**Bagian 2** (commit `a073c5c`): Hapus modul Rencana Produksi (Production Plan).

- Controller, model, request, view, route, dan test `ProductionPlan` dihapus.
- Migration baru (`2026_11_29_085643_drop_production_plans_table.php`) men-drop
  kolom `production_plan_id` dari `production_records` lalu tabel
  `production_plans` — migration lama tidak diubah.
- Sisa referensi dibersihkan: `ProductionRecordController`,
  `StoreProductionRecordRequest`, view hasil produksi, item nav sidebar, dan
  highlight `SidebarComposer` untuk Staff Produksi (diganti dari "Rencana Hari
  Ini" jadi "Hasil Produksi Hari Ini").
- Verifikasi migration: `php artisan migrate:fresh --seed` diblokir permission
  classifier karena destruktif ke DB dev — dipakai `php artisan migrate` biasa
  sebagai gantinya (non-destruktif, hanya menjalankan migration baru). Migration
  jalan tanpa error FK.
- Hasil: `php artisan test` → **124 passed, 0 failed** (turun 4 karena
  `ProductionPlanManagementTest` dihapus).

**Checklist**: Bagian 1.1, 1.2, dan 2 di `docs/PENYESUAIAN-TA.md` sudah
dicentang `[x]` lengkap dengan catatan tambahan di tempat yang menyimpang dari
daftar awal (file test tambahan, cara verifikasi migration).

**Belum dikerjakan** (menunggu instruksi lanjutan):

- Bagian 3 (kolom `is_semi_finished` di `products`) dan Bagian 4 (laporan
  rekonsiliasi estimasi vs aktual) — menurut `PENYESUAIAN-TA.md` §6, perlu
  didiskusikan dulu dengan dosen pembimbing sebelum dikerjakan (penambahan
  scope, bukan sekadar beres-beres).

---

## 2026-11-30 — Bagian 5

Selaraskan `docs/prd.md` dan `docs/alur-proses.md` dengan keputusan final
di `CLAUDE.md` (3 role, tanpa Rencana Produksi formal). Tidak ada perubahan
kode, hanya dokumentasi.

- `docs/prd.md` §5: dihapus "5.2 Admin/Kasir", tanggung jawabnya digabung ke
  §5.1 Owner/Manager; seksi direnumber jadi 5.1 Owner/Manager, 5.2 Staff
  Produksi (poin rencana produksi dihapus), 5.3 Staff Gudang.
- `docs/prd.md` FR-05, FR-06, FR-14: wording "Admin" diganti "Owner/Manager"
  agar konsisten dengan §5 (tidak eksplisit di checklist, tapi perlu supaya
  tidak ada rujukan ke role yang sudah dihapus).
- `docs/prd.md` §7.4 FR-20: ditandai "Dihapus - di luar scope coffee shop
  (keputusan final)" alih-alih dihapus barisnya, supaya nomor FR lain tidak
  bergeser.
- `docs/prd.md` §8: tambah butir 13 — penegasan bahwa pengurangan stok bukan
  otomatis dari estimasi resep×penjualan, melainkan dari pemakaian aktual.
- `docs/prd.md` §10: `production_plans` dihapus dari daftar entitas (tabel
  sudah di-drop di Bagian 2).
- `docs/alur-proses.md` §2, §4, §13: referensi "Admin/Kasir" dihapus/diganti
  "Owner/Manager"; subbagian Admin/Kasir di §13 digabung ke Owner/Manager.
- `docs/alur-proses.md` §7: judul diganti "Alur Pencatatan Produksi", langkah
  "Staff membuat rencana produksi" dihapus, langkah lain direnumber.
- `docs/alur-proses.md` §15: diagram teks "Perencanaan Produksi" diganti
  "Pencatatan Produksi" agar konsisten.
- `CLAUDE.md` bagian "Status Saat Ini" diperbarui — sebelumnya masih bilang
  "Tahap 3 selesai, Tahap 5 belum mulai" padahal riwayat commit menunjukkan
  Tahap 5 (Frontend semua modul) sudah selesai dan Penyesuaian TA Bagian 1 &
  2 sudah berjalan. Sekarang mencerminkan status aktual + ringkasan progres
  Penyesuaian TA.

**Checklist**: Bagian 5 di `docs/PENYESUAIAN-TA.md` sudah dicentang `[x]`
lengkap dengan catatan penyimpangan kecil dari daftar awal.

**Belum dikerjakan** (menunggu instruksi lanjutan):

- Bagian 3 dan Bagian 4 — sama seperti catatan sesi sebelumnya, menunggu
  diskusi dengan dosen pembimbing.
