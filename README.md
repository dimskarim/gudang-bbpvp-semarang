# GudangHUB — BBPVP Semarang

**GudangHUB** adalah aplikasi web untuk mengelola persediaan barang gudang dan pengeluaran bahan kegiatan pelatihan di **BBPVP Semarang** — mulai dari barang masuk dari penyedia, perencanaan kebutuhan bahan pelatihan, pengajuan permintaan, pengambilan barang (termasuk pengambilan bertahap), hingga arsip dokumen dan laporan.

> **Status Proyek:** Antarmuka (Frontend UI) seluruh 11 modul sudah tersedia dalam mode preview. Integrasi logika backend dan database dikerjakan bertahap mengacu pada [prd.md](prd.md).

---

## Alur Kerja Utama Aplikasi

Secara sederhana, alur barang di **GudangHUB** berjalan seperti berikut:

```text
[1. Master Data] ──▶ [2. Penerimaan Barang] ──(Diposting)──▶ [Stok Gudang Bertambah]
                                                                       │
[3. Kegiatan & Rencana Bahan] ──▶ [4. Permintaan Barang] ──▶ [5. Pengambilan Barang] ──(Diposting)──▶ [Stok Berkurang]
                                                                       │
                                            [6. Checklist Dokumen, Laporan & Audit Trail]
```

**Prinsip penting:**
- **Penerimaan** hanya menambah stok setelah transaksi **Diposting** (status *Draft* belum mengubah stok).
- **Perencanaan bahan pelatihan** & **Permintaan barang** tidak memotong stok fisik.
- **Pengambilan barang** adalah transaksi yang benar-benar mengurangi stok gudang setelah **Diposting**, dan stok tidak boleh minus.

---

## Penjelasan Fitur di Dalam Aplikasi

### 1. Login & Keamanan Akun
- Pengguna masuk menggunakan **`username` dan `password`** (bukan email).
- Tersedia fitur **Ubah Password** melalui menu profil di pojok kanan atas.
- Menu dan aksi di halaman otomatis menyesuaikan **role** pengguna.

### 2. Dashboard
Halaman ringkasan cepat untuk memantau kondisi gudang pada periode tertentu (*Hari Ini, 7 Hari Terakhir, Bulan Ini, Tahun Berjalan*):
- Ringkasan jumlah jenis barang, total stok, transaksi penerimaan, permintaan, pengambilan, dan kegiatan pelatihan aktif.
- Daftar **Permintaan Perlu Ditindaklanjuti** (termasuk yang baru diambil sebagian).
- Daftar **Dokumen Transaksi Belum Lengkap** yang perlu segera diunggah.
- Tabel aktivitas transaksi terbaru dan progres pemakaian bahan kegiatan pelatihan.

### 3. Master Data
Pusat data referensi sebelum transaksi dilakukan:
- **Data Barang:** kode barang unik, nama, kategori, satuan, spesifikasi, dan status aktif/nonaktif (barang yang sudah dipakai transaksi hanya dinonaktifkan, bukan dihapus permanen). Mendukung import/export Excel.
- **Kategori & Satuan:** pengelompokan jenis barang dan satuan hitung (`unit`, `buah`, `meter`, `kg`, `liter`, `set`, `paket`, dll.).
- **Penyedia:** data rekanan/supplier beserta kontak dan alamat.
- **Pegawai:** data petugas gudang, penanggung jawab kegiatan, dan penerima barang.
- **Lokasi Gudang:** daftar gudang, ruangan, atau rak penyimpanan.
- **Kegiatan Pelatihan:** jadwal pelatihan, kejuruan penyelenggara, lokasi, penanggung jawab, dan akses langsung ke Kartu Bahan.

### 4. Penerimaan Barang
Mencatat barang masuk dari penyedia atau pengadaan:
- Satu transaksi bisa berisi beberapa jenis barang sekaligus.
- Mendukung status **Draft** (masih bisa diubah) dan **Diposting** (mengunci transaksi dan menambah stok gudang).
- Dilengkapi cetak **Bukti Penerimaan** serta unggah dokumen pendukung.
- Transaksi yang sudah diposting tidak dapat dihapus sembarangan — perubahan dilakukan lewat mekanisme **Koreksi**.

### 5. Kegiatan Pelatihan & Kartu Bahan
Mengelola rencana kebutuhan bahan untuk setiap pelatihan:
- **Daftar Bahan Kegiatan:** mencatat berapa banyak bahan yang dibutuhkan suatu pelatihan (bisa terdiri dari banyak barang, dan 1 barang bisa dipakai di banyak pelatihan).
- **Kartu Bahan per Kegiatan:** membandingkan *Jumlah Kebutuhan* vs *Jumlah Aktual Diambil* untuk menghitung **Sisa Kebutuhan** (`Kebutuhan - Diambil`).
- **Kartu Bahan per Barang:** melihat stok gudang saat ini sekaligus daftar pelatihan mana saja yang memakai barang tersebut.

### 6. Permintaan Barang
Mengajukan permintaan bahan ke gudang, baik untuk **Kegiatan Pelatihan** maupun **Keperluan Umum**:
- Dapat dibuat oleh **Panitia/Petugas** maupun **Admin Gudang**.
- Menampilkan informasi **stok tersedia** secara langsung saat memilih barang.
- Mengikuti alur status yang jelas: `Draft` → `Diajukan` → `Diproses` → `Sebagian Diambil` → `Selesai` (atau `Dibatalkan`).
- Jika permintaan sudah memiliki pengambilan parsial, pembatalan sisa dilakukan melalui prosedur **Pembatalan Terkendali**.

### 7. Pengambilan Barang (Mendukung Pengambilan Bertahap)
Mencatat pengeluaran fisik barang dari gudang berdasarkan permintaan asal:
- **Mendukung pemenuhan sebagian (*Partial Fulfillment*):** misalnya diminta `100 kg` tetapi stok baru tersedia `70 kg`, petugas dapat mengeluarkan `70 kg` terlebih dahulu dan sisa `30 kg` tetap tercatat untuk transaksi pengambilan berikutnya.
- Satu permintaan dapat memiliki beberapa kali transaksi pengambilan.
- Validasi otomatis: jumlah yang diambil tidak bisa melebihi sisa permintaan maupun stok yang tersedia.
- Dilengkapi cetak **Berita Acara Pengambilan** siap tanda tangan.

### 8. Manajemen Stok & Kartu Stok
Memantau posisi persediaan barang secara akurat:
- **Rumus Stok:** `Stok Akhir = Stok Awal + Barang Masuk (Diposting) - Barang Keluar (Diposting) + Penyesuaian`.
- **Input Saldo Awal & Penyesuaian Stok:** untuk mencatat stok awal saat mulai pakai sistem atau hasil *stock opname*.
- **Kartu Stok:** riwayat keluar-masuk per barang lengkap dengan saldo setelah setiap transaksi dan nama petugasnya.

### 9. Dokumen & Checklist Administrasi
Memastikan berkas administrasi tiap transaksi lengkap dan tertib:
- Mencakup **8 jenis dokumen utama**: *Surat Pesanan, Faktur Pengiriman, Dokumentasi Pengiriman, BAHP Gudang, Permohonan Pengambilan, Daftar Bahan, Berita Acara Pengambilan, dan Dokumentasi Pengambilan*.
- Indikator status dokumen (**Tersedia**, **Belum Tersedia**, **Tidak Wajib**) dan persentase kelengkapan per transaksi.
- Mendukung upload, ganti file, preview, dan download format `PDF`, `JPG`, `JPEG`, `PNG`, dan `XLSX`.

### 10. Laporan
Menyediakan rekap siap cetak dan ekspor (**Print, PDF, Excel**) untuk 6 kelompok laporan:
- Laporan Master Data, Penerimaan, Kegiatan Pelatihan (termasuk Sisa Bahan), Permintaan, Pengambilan (termasuk Berita Acara), dan Laporan Stok / Kartu Stok.
- Dilengkapi filter tanggal, barang, kategori, penyedia, kegiatan, dan status.

### 11. Pengguna, Hak Akses & Audit Trail *(Khusus Super Admin)*
- **Pengguna & Hak Akses:** membuat akun, reset password, dan mengatur matriks izin per role.
- **Audit Trail:** mencatat aktivitas penting (login/logout, tambah/ubah/nonaktif data, posting, koreksi, upload dokumen, ubah status) lengkap dengan perbandingan nilai **Sebelum vs Sesudah**.

---

## Perbedaan Akses Tiap Role

| Role | Yang Bisa Dilakukan |
|---|---|
| **Super Admin** | Mengakses semua modul, mengelola akun pengguna & hak akses, dan melihat Audit Trail |
| **Admin Gudang** | Menjalankan operasional harian: master data, penerimaan, kebutuhan bahan, memproses permintaan, mencatat pengambilan, kelola stok, dokumen, dan laporan |
| **Panitia / Petugas** | Membuat permintaan barang untuk kegiatannya dan memantau status/riwayat permintaan serta daftar bahan kegiatan terkait |

---

## Cara Menjalankan di Lokal

**Kebutuhan:** PHP 8.2+, Composer, Node.js & npm, MySQL/MariaDB.

1. **Install dependency backend & frontend**
   ```bash
   composer install
   npm install
   ```

2. **Siapkan `.env` & database**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`.

   > **Catatan MariaDB (XAMPP/Laragon):** Jika saat migrasi muncul error `Unknown collation: 'utf8mb4_0900_ai_ci'`, tambahkan baris ini di `.env`:
   > ```env
   > DB_COLLATION=utf8mb4_unicode_ci
   > ```

3. **Jalankan migrasi & build asset**
   ```bash
   php artisan migrate
   npm run build
   ```

4. **Jalankan server**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000/login` atau `http://127.0.0.1:8000/dashboard` di browser.  
   Gunakan dropdown **Preview Role** di pojok kanan atas untuk melihat perbedaan tampilan **Super Admin**, **Admin Gudang**, dan **Panitia / Petugas**.

---

## Struktur Proyek Singkat

- `prd.md` — Spesifikasi lengkap kebutuhan produk (PRD v1.1).
- `routes/web.php` — Daftar route aplikasi.
- `app/Http/Controllers/FrontendPreviewController.php` — Controller preview tampilan modul.
- `resources/views/` — Seluruh halaman Blade (`auth/`, `dashboard/`, `master/`, `receipts/`, `training-materials/`, `requests/`, `issues/`, `stocks/`, `documents/`, `reports/`, `admin/`).
- `resources/css/app.css` & `resources/js/app.js` — Styling Tailwind CSS dan skrip interaksi UI.
