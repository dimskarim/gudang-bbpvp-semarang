# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# GUDANGHUB
## Sistem Informasi Manajemen Persediaan dan Pengeluaran Bahan Gudang

**Versi:** 1.2 (Penyelarasan Alur Kerja Manual Excel BBPVP Semarang & Panduan Pengguna)  
**Status:** Draft kebutuhan produk (Terintegrasi dengan referensi workbook Excel gudang)  
**Platform:** Web Application  
**Backend:** Laravel 11  
**Frontend:** Laravel Blade + Tailwind CSS + Vite  
**Bahasa aplikasi:** Bahasa Indonesia

---

# 1. PENDAHULUAN

## 1.1 Latar Belakang

GudangHUB merupakan aplikasi berbasis web yang dirancang untuk membantu pengelolaan persediaan barang atau bahan gudang, khususnya dalam mendukung kegiatan pelatihan.

Pengelolaan persediaan mencakup proses pendataan barang, penerimaan barang dari penyedia, perencanaan kebutuhan bahan pelatihan, permintaan barang, pengambilan barang, pencatatan stok, serta pembuatan dokumen administrasi dan laporan.

Melalui GudangHUB, seluruh aktivitas tersebut dapat dikelola secara terintegrasi sehingga data persediaan lebih terstruktur, transaksi dapat ditelusuri, dan dokumen administrasi dapat disimpan secara digital.

## 1.2 Tujuan Aplikasi

1. Mengelola data master barang dan informasi pendukung gudang.
2. Mencatat seluruh transaksi penerimaan barang.
3. Mengelola kebutuhan bahan untuk setiap kegiatan pelatihan.
4. Mengelola permintaan dan pengambilan barang.
5. Memantau persediaan barang berdasarkan transaksi masuk dan keluar.
6. Mendokumentasikan dokumen administrasi setiap proses.
7. Menghasilkan laporan persediaan dan aktivitas gudang.
8. Menyediakan riwayat transaksi yang dapat ditelusuri.

## 1.3 Sasaran Pengguna

- **Super Admin:** Mengelola user, hak akses, konfigurasi sistem, dan memantau Audit Trail serta seluruh operasional gudang.
- **Admin Gudang (Petugas Gudang / Tim Pendukung PPK / Operator BMN):** Mengelola data master, mencatat barang masuk (penerimaan), memproses permintaan, menyerahkan barang keluar (pengambilan & cetak Berita Acara), mengunggah dokumen, dan memantau stok serta laporan.
- **Panitia / Kejuruan / Bagian (Pemohon / Kajur / Instruktur):** Mengajukan rencana kebutuhan bahan kegiatan, membuat permintaan barang ke gudang, dan memantau status pemenuhan permintaannya.

Nama dan hak akses akhir setiap profil pengguna dapat disesuaikan pada tahap desain sistem.

## 1.4 Ringkasan Alur Penggunaan untuk User (Dari Excel Manual ke Web App)

Sebelumnya, pengelolaan gudang dilakukan dengan membuat **1 file Excel (12 sheet)** untuk setiap **1 Nomor Surat Pesanan (SP)** (seperti sheet `Nomi per bidang per januari`, `Master`, `Form 1`-`Form 4`, `BA`, `Daftar Bahan`, `Ceklis kelengkapan`, dan `DOKUMENTASI`). Di GudangHUB, proses tersebut disederhanakan menjadi **1 alur terpusat** agar pengguna tidak perlu menyalin data berulang kali:

```text
[0. Data Master] --> [1. Rencana Bahan (Form 1)] --> [2. Barang Masuk / Penerimaan]
   Isi 1x untuk         Susun kebutuhan bahan          Catat barang dari penyedia
   Pegawai, Barang,     per kegiatan/kejuruan          (bisa paste dari Excel) + foto
   Penyedia, Kejuruan                                  (+ Stok Gudang bertambah)
                                                               |
                                                               v
[5. Stok, Dokumen & Laporan] <-- [4. Pengambilan & BA] <-- [3. Permintaan Barang (Form 3)]
   Kartu Stok (Form 2),             Serah terima barang,       Kejuruan/Bagian ajukan
   Sisa Bahan (Form 4),             cetak BA + Daftar Bahan,   permintaan, gudang cek stok
   Ceklis 8 Berkas Wajib            + foto pengambilan         & tentukan jumlah dipenuhi
                                    (- Stok Gudang berkurang)
```

### Panduan Singkat Langkah demi Langkah untuk Pengguna

1. **Siapkan Data Referensi di `Data Master` (cukup sekali di awal):**
   Admin memastikan daftar **Barang**, **Penyedia**, **Pegawai** (data nominatif pegawai beserta NIP, jabatan, pangkat/golongan, dan unit/kejuruan), serta **Kegiatan Pelatihan** sudah tersedia. Saat membuat transaksi baru, pengguna tinggal memilih dari daftar tanpa mengetik ulang.
2. **Catat Rencana Kebutuhan di `Rencana Bahan Pelatihan` (pengganti `Form 1`):**
   Kejuruan/Panitia atau Admin mencatat daftar bahan yang dibutuhkan untuk suatu kegiatan pelatihan. *Langkah ini hanya perencanaan dan belum mengurangi stok gudang.*
3. **Catat Barang Datang di `Penerimaan Barang` (pengganti input `Master` + `DOKUMENTASI PENERIMAAN`):**
   Saat barang dari penyedia tiba membawa Nomor SP dan faktur, Admin Gudang membuat transaksi penerimaan. Daftar barang dapat diketik atau langsung di-*copy paste* dari Excel/Google Sheet, lalu melampirkan foto penerimaan. Setelah diposting, **stok gudang otomatis bertambah**.
4. **Ajukan Permintaan di `Permintaan Barang` (pengganti `Form 3`):**
   Bagian/Kejuruan membuat permintaan barang ke gudang. Sistem langsung menampilkan apakah stok tersedia cukup atau hanya bisa dipenuhi sebagian (*partial*). *Permintaan ini juga belum mengurangi stok.*
5. **Serahkan Barang di `Pengambilan Barang` (pengganti `BA` + `Daftar Bahan` + `DOKUMENTASI PENGAMBILAN`):**
   Saat barang fisik diambil oleh perwakilan Bagian/Kejuruan (`PIHAK PERTAMA`), Admin Gudang mencatat jumlah aktual yang diserahkan oleh petugas (`PIHAK KEDUA`), mengunggah foto pengambilan, lalu mencetak **Berita Acara Pengambilan + Lampiran Daftar Bahan** secara otomatis. Setelah diposting, **stok gudang otomatis berkurang**.
6. **Pantau Kontrol & Laporan di `Stok`, `Kelengkapan Dokumen`, dan `Laporan`:**
   - **Kartu Stok (`Form 2`)** tercatat otomatis setiap ada barang masuk dan keluar.
   - **Kelengkapan Dokumen (`Ceklis kelengkapan`)** menampilkan status 8 berkas wajib per transaksi sehingga mudah melihat berkas mana yang sudah diunggah atau masih kurang.
   - **Laporan (`Form 4` & rekap lainnya)** merekap mutasi stok hingga laporan sisa bahan pelatihan (Baik, Rusak, Usang).

### Peta Padanan Sheet Excel ke Menu GudangHUB

| Sheet pada Excel Lama | Menu / Fitur di GudangHUB | Manfaat bagi Pengguna |
|---|---|---|
| `Nomi per bidang per januari` | **Data Master / Pegawai** | Data 170+ pegawai, NIP, jabatan, pangkat/golongan, & unit tersimpan terpusat. |
| `Master` (Kiri: Petugas, Kajur, SP) | **Data Master** & Header Transaksi | Tidak perlu copy-paste ulang nama penanda tangan atau metadata SP di setiap file baru. |
| `Master` (Kanan: Daftar Bahan) | **Penerimaan Barang** (fitur *paste* Excel) & **Rencana Bahan** | Daftar barang per SP langsung masuk ke sistem dan terhubung ke stok. |
| `Form 1` (Usulan Kebutuhan Bahan) | **Rencana Bahan Pelatihan** | Judul kegiatan otomatis sesuai master (mencegah salah ketik akibat duplikasi file). |
| `Form 3` (Bukti Permintaan Barang) | **Permintaan Barang** | Status permintaan jelas (Diajukan, Diproses, Sebagian Diambil, Selesai) + bisa dicetak. |
| `BA` & `Daftar Bahan` | **Pengambilan Barang** (Cetak BA) | Berita Acara & tanggal terbilang terbentuk otomatis beserta lampiran daftar barang. |
| `DOKUMENTASI PENERIMAAN` & `PENGAMBILAN` | Upload Foto di Transaksi & **Kelengkapan Dokumen** | Foto bukti tersimpan rapi per nomor transaksi, tidak membuat ukuran file membengkak. |
| `Form 2` (Kartu Bahan Pelatihan) | **Stok Gudang / Kartu Stok** & **Kartu Kegiatan/Barang** | Stok Awal, Masuk, Keluar, dan Stok Akhir terhitung otomatis tanpa rumus manual. |
| `Form 4` (Laporan Sisa Bahan) | **Kegiatan & Bahan / Laporan Sisa Bahan** | Mencatat sisa bahan selesai pelatihan beserta kondisi (**Baik**, **Rusak**, **Usang**). |
| `Ceklis kelengkapan` | **Kelengkapan Dokumen** | 8 jenis berkas wajib per transaksi langsung terlihat persentase kelengkapannya. |

---

# 2. RUANG LINGKUP SISTEM

## 2.1 Ruang Lingkup Utama

GudangHUB mencakup modul:

1. Login dan manajemen pengguna.
2. Dashboard.
3. Master Data.
4. Penerimaan Barang.
5. Kegiatan Pelatihan dan Bahan.
6. Permintaan Barang.
7. Pengambilan Barang.
8. Manajemen Stok.
9. Dokumen dan Checklist Administrasi.
10. Laporan.
11. Audit Trail.

## 2.2 Di Luar Ruang Lingkup Awal

Fitur berikut belum menjadi bagian dari ruang lingkup versi awal, kecuali ditetapkan kemudian:

- Integrasi dengan sistem keuangan.
- Integrasi dengan sistem pengadaan eksternal.
- Integrasi dengan aplikasi pihak ketiga.
- Aplikasi mobile native Android/iOS.
- Persetujuan berjenjang untuk permintaan barang.
- Manajemen akuntansi dan pembayaran penyedia.

---

# 3. PLATFORM DAN TEKNOLOGI

## 3.1 Platform

GudangHUB merupakan aplikasi web yang diakses menggunakan browser melalui:

- Komputer desktop.
- Laptop.
- Tablet.
- Smartphone.

## 3.2 Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 11 |
| Bahasa backend | PHP |
| Frontend | Laravel Blade |
| CSS Framework | Tailwind CSS |
| Bahasa antarmuka | HTML, CSS, JavaScript |
| Arsitektur | Monolithic Web Application |
| Rendering | Server-Side Rendering |
| Database | Relational Database |
| Kandidat database | MySQL / MariaDB |
| Asset frontend | Vite |
| Autentikasi | Laravel Authentication |
| File storage | Laravel Filesystem |

Styling utama menggunakan Tailwind CSS dengan komponen antarmuka yang ringkas dan responsif.

## 3.3 Arsitektur Aplikasi

Aplikasi menggunakan pendekatan monolithic Laravel.

Seluruh proses aplikasi dikelola dalam satu proyek Laravel, meliputi:

- Routing.
- Controller.
- Model.
- Validasi.
- Pengelolaan database.
- Autentikasi dan otorisasi.
- Rendering halaman menggunakan Blade.
- Pengelolaan dokumen dan file.

Tidak diperlukan aplikasi frontend terpisah seperti React atau Vue.

---

# 4. PENGGUNA DAN HAK AKSES

## 4.1 Super Admin

Super Admin memiliki akses penuh terhadap sistem.

Hak akses:

- Mengakses seluruh modul operasional gudang.
- Mengelola pengguna.
- Mengelola role dan hak akses.
- Mengelola konfigurasi sistem.
- Mengakses seluruh data transaksi.
- Melihat laporan.
- Melihat audit trail.
- Mengelola master data.

## 4.2 Admin Gudang

Admin Gudang memiliki akses operasional gudang.

Hak akses:

- Mengakses dashboard.
- Mengelola data master sesuai kewenangan.
- Mencatat penerimaan barang.
- Mengelola kegiatan pelatihan dan kebutuhan bahan.
- Membuat dan memproses permintaan barang.
- Mencatat pengambilan barang.
- Mengelola dokumen transaksi.
- Melihat dan memantau stok.
- Mengakses laporan operasional.

## 4.3 Panitia/Petugas

Profil ini merupakan pengguna dengan akses terbatas.

Hak akses yang direncanakan:

- Login ke aplikasi.
- Melihat informasi yang relevan dengan kegiatannya.
- Membuat permintaan barang.
- Melihat status permintaan yang dibuat.
- Melihat riwayat permintaan miliknya.

Hak akses detail perlu dikonfirmasi pada tahap desain otorisasi.

## 4.4 Ketentuan Hak Akses

1. Pengguna wajib login sebelum mengakses aplikasi.
2. Setiap pengguna memiliki role.
3. Akses menu dan tindakan dibatasi berdasarkan role.
4. Pengguna tidak dapat menjalankan tindakan yang tidak diizinkan.
5. Perubahan data penting harus tercatat dalam audit trail.

---

# 5. MODUL LOGIN DAN AUTENTIKASI

## 5.1 Deskripsi

Modul autentikasi digunakan untuk mengidentifikasi pengguna sebelum mengakses sistem.

## 5.2 Fitur

- Login menggunakan username dan password.
- Validasi kredensial.
- Logout.
- Pengelolaan sesi pengguna.
- Pembatasan akses berdasarkan role.
- Pengelolaan akun pengguna oleh Super Admin.
- Fitur perubahan password.

## 5.3 Alur

1. Pengguna membuka halaman login.
2. Pengguna mengisi username dan password.
3. Sistem melakukan validasi.
4. Jika tidak valid, sistem menampilkan pesan kesalahan.
5. Jika valid, sistem memeriksa role pengguna.
6. Sistem mengarahkan pengguna ke dashboard sesuai hak akses.

---

# 6. MODUL DASHBOARD

## 6.1 Deskripsi

Dashboard menampilkan ringkasan informasi operasional gudang.

## 6.2 Informasi yang Ditampilkan

- Total jenis barang.
- Total stok barang.
- Jumlah transaksi penerimaan.
- Jumlah permintaan barang.
- Jumlah pengambilan barang.
- Permintaan yang belum selesai.
- Permintaan yang dipenuhi sebagian.
- Kegiatan pelatihan aktif.
- Dokumen transaksi yang belum lengkap.
- Aktivitas transaksi terbaru.

## 6.3 Fitur

- Ringkasan statistik.
- Daftar transaksi terbaru.
- Informasi permintaan yang perlu ditindaklanjuti.
- Informasi dokumen belum lengkap.
- Filter periode jika diperlukan.

Data dashboard menyesuaikan hak akses pengguna.

---

# 7. MODUL MASTER DATA

## 7.1 Deskripsi

Master Data merupakan pusat pengelolaan data referensi yang digunakan dalam seluruh proses operasional.

## 7.2 Data Barang

Informasi barang meliputi:

- Kode barang.
- Nama barang.
- Kategori.
- Satuan.
- Spesifikasi atau deskripsi.
- Status aktif/nonaktif.
- Keterangan tambahan.

Fitur:

- Tambah barang.
- Ubah barang.
- Lihat detail barang.
- Pencarian.
- Filter kategori.
- Filter status.
- Import data Excel jika diperlukan.
- Export data.

Ketentuan:

- Kode barang harus unik.
- Barang yang telah digunakan dalam transaksi tidak boleh dihapus secara permanen.
- Barang yang tidak digunakan lagi dapat dinonaktifkan.

## 7.3 Data Kategori

Informasi:

- Kode kategori.
- Nama kategori.
- Deskripsi.
- Status.

Fitur CRUD kategori.

## 7.4 Data Satuan

Informasi:

- Kode satuan.
- Nama satuan.
- Simbol satuan.
- Status.

Contoh: unit, buah, meter, kilogram, liter, set, dan paket.

## 7.5 Data Penyedia

Informasi:

- Kode penyedia.
- Nama penyedia.
- Alamat.
- Nomor telepon.
- Email.
- Nama kontak.
- Keterangan.

## 7.6 Data Pegawai

Data pegawai mengacu pada daftar nominatif pegawai BBPVP Semarang (seperti pada referensi sheet `Nomi per bidang per januari` dan penanda tangan di sheet `Master`).

Informasi:

- NIP / identitas pegawai.
- Nama pegawai (termasuk gelar).
- Jabatan.
- Pangkat / Golongan (opsional sesuai daftar nominatif).
- Bagian / Subkelompok / Kejuruan / Unit (misalnya Bagian Umum, Bidang Penyelenggaraan, Bidang Pemberdayaan, Kejuruan Fashion Technology, Bisnis & Manajemen, Bahasa, TIK, Tata Kecantikan, Pariwisata, Las, Refrigeration, Pertanian, dan LSP).
- Peran penanda tangan dokumen (jika relevan: Petugas Gudang / Tim Pendukung PPK, Kajur / Instruktur, Subkoor, Operator BMN, Kabag Umum).
- Nomor telepon.
- Status aktif/nonaktif.

Fitur pendukung: Import data nominatif pegawai dari Excel/CSV agar tidak perlu input manual satu per satu.

## 7.7 Data Lokasi Gudang

Informasi:

- Kode lokasi.
- Nama lokasi.
- Deskripsi.
- Keterangan.
- Status.

Struktur lokasi dapat dikembangkan menjadi gudang, ruangan, rak, atau area penyimpanan.

## 7.8 Data Kegiatan Pelatihan

Informasi:

- Kode kegiatan.
- Nama kegiatan / pekerjaan pengadaan (contoh: `Pengadaan ATK LSP`, `Pelatihan Bahasa Jepang`).
- Tahun anggaran.
- Jenis pelatihan / kategori kegiatan.
- Bagian / kejuruan penyelenggara (contoh: `LSP`, `TIK`, `LAS`, `FASHION`, `BAHASA`, dll.).
- Unit kerja (default: `BBPVP Semarang`).
- Tanggal mulai.
- Tanggal selesai.
- Lokasi kegiatan.
- Penanggung jawab / Ketua Jurusan (Kajur) / Instruktur.
- Deskripsi.
- Status kegiatan.

## 7.9 Daftar Bahan

Sistem menyediakan fitur untuk menghasilkan **Daftar Bahan** (pengganti sheet `Daftar Bahan` dan lampiran kebutuhan/pengambilan) secara otomatis dari data barang pada transaksi atau perencanaan kegiatan tanpa perlu rumus antar-sheet manual.

---

# 8. MODUL PENERIMAAN BARANG

## 8.1 Deskripsi

Modul ini digunakan untuk mencatat barang yang diterima gudang dari penyedia atau sumber penerimaan lainnya.

## 8.2 Data Penerimaan

Informasi transaksi (selaras dengan metadata pada sheet `Master` dan `DOKUMENTASI PENERIMAAN`):

- Nomor penerimaan sistem (otomatis & unik, contoh: `RCV-2026-0024`).
- Nomor Surat Pesanan (Nomor SP, contoh: `EP-01KHAHWBYSMGB6ZNNQAJN3NY4Z`).
- Tanggal Surat Pesanan (`Tanggal Pesanan`).
- Tanggal penerimaan barang fisik.
- Nama pekerjaan / peruntukan pengadaan (contoh: `Pengadaan ATK LSP`).
- Bagian / Kejuruan tujuan atau kegiatan terkait.
- Penyedia / Supplier (contoh: `CV. Setia`).
- Petugas penerima (Petugas Gudang).
- Lokasi gudang penyimpanan.
- Keterangan / catatan transaksi.
- Daftar barang yang diterima.

Detail barang:

- Barang (terhubung ke Master Barang; apabila item baru dari SP, tersedia bantuan pemilihan/penambahan cepat).
- Spesifikasi (contoh: `70/A4 SIDU`, `GP-265 Joyko warna hitam`).
- Satuan (contoh: `pcs`, `rim`, `dos`, `pack`, `roll`, `tub`).
- Jumlah diterima.
- Harga jika diperlukan.
- Keterangan kondisi barang.

## 8.3 Fitur

- Membuat transaksi penerimaan secara ringkas dalam satu formulir terpadu.
- Menambahkan beberapa jenis barang dalam satu transaksi.
- **Input cepat salin-tempel (copy-paste) dari Excel atau Google Sheet** untuk tabel *Daftar Barang Diterima* (kolom `Nama Barang`, `Spesifikasi`, `Jumlah`, `Satuan`, dan keterangan/kondisi).
- Mengubah transaksi sebelum diposting (status *Draft*).
- Melihat detail penerimaan.
- Mencetak bukti penerimaan (BAHP Gudang).
- Mengunggah dokumen & foto dokumentasi penerimaan (`Surat Pesanan`, `Faktur Pengiriman`, `Dokumentasi Pengiriman`, `BAHP Gudang`).
- Melihat riwayat penerimaan.
- Import data dari file Excel jika diperlukan.

## 8.4 Proses Penerimaan

1. Admin membuka menu Penerimaan Barang.
2. Admin membuat transaksi baru.
3. Admin memilih penyedia.
4. Admin memasukkan barang dan jumlah yang diterima.
5. Admin melengkapi informasi transaksi.
6. Admin mengunggah dokumen pendukung.
7. Admin menyimpan transaksi.
8. Setelah transaksi diposting, stok bertambah sesuai jumlah aktual yang diterima.

## 8.5 Aturan Bisnis

- Barang harus sudah terdaftar pada Master Data.
- Jumlah penerimaan harus lebih besar dari nol.
- Stok bertambah saat transaksi diposting.
- Transaksi yang belum diposting tidak memengaruhi stok.
- Koreksi transaksi yang sudah diposting harus melalui mekanisme koreksi.
- Transaksi tidak boleh dihapus langsung jika sudah memengaruhi stok.

## 8.6 Dokumen

- Surat Pesanan.
- Faktur Pengiriman.
- Dokumentasi Pengiriman.
- BAHP Gudang.

Kelengkapan dokumen mengikuti checklist administrasi yang ditetapkan.

---

# 9. MODUL KEGIATAN PELATIHAN DAN BAHAN

## 9.1 Deskripsi

Modul ini digunakan untuk mengelola perencanaan kebutuhan bahan, pemantauan pemakaian, serta pencatatan sisa bahan berdasarkan kegiatan pelatihan. Modul ini menggantikan alur **Form 1 (Usulan Kebutuhan Bahan)**, **Form 2 (Kartu Bahan Pelatihan)**, **Daftar Bahan**, dan **Form 4 (Laporan Sisa Bahan Pelatihan)** pada pencatatan Excel manual.

Sistem menyediakan dua sudut pandang Kartu Bahan:

1. Kartu Bahan per kegiatan pelatihan (kebutuhan vs realisasi pengambilan pada 1 kegiatan/SP).
2. Kartu Bahan per barang yang menampilkan riwayat penggunaan pada berbagai kegiatan.

## 9.2 Kebutuhan Bahan Kegiatan (`Form 1`)

Informasi:

- Kegiatan pelatihan / Program pelatihan & Tahun Anggaran.
- Kejuruan / Bagian penyelenggara & Unit Kerja (`BBPVP Semarang`).
- UAKPB / Kode UAKPB (opsional untuk keperluan cetak formulir).
- Barang dan spesifikasi.
- Jumlah kebutuhan.
- Satuan.
- Keterangan.
- Penanggung jawab & pihak pengesahan formulir (Yang Mengajukan / Kajur atau Instruktur, Mengetahui / Subkoor, Menyetujui / Kabag Umum).
- Tanggal pencatatan.

Satu kegiatan dapat memiliki banyak jenis bahan, dan satu jenis barang dapat digunakan pada banyak kegiatan.

## 9.3 Kartu Bahan per Kegiatan (`Form 2` & `Daftar Bahan`)

Menampilkan:

- Identitas kegiatan (Kejuruan/Bagian, Program/Kegiatan, Unit Kerja, Nomor SP referensi).
- Daftar barang yang dibutuhkan beserta spesifikasi dan satuan.
- Jumlah Stok Awal / Rencana kebutuhan.
- Jumlah barang masuk (jika terkait pengadaan SP khusus kegiatan).
- Jumlah yang telah diambil (barang keluar aktual).
- Sisa kebutuhan / sisa bahan yang belum diambil.
- Riwayat transaksi pengambilan terkait.
- Penanda tangan **Operator BMN** pada tampilan/ekspor cetak `Form 2`.

## 9.4 Kartu Bahan per Barang

Menampilkan:

- Identitas barang dan spesifikasi.
- Stok gudang saat ini.
- Daftar kegiatan yang menggunakan barang.
- Jumlah kebutuhan per kegiatan.
- Jumlah aktual yang telah diambil.
- Riwayat transaksi keluar.

## 9.5 Perhitungan Sisa Kebutuhan dan Pencatatan Sisa Bahan (`Form 4`)

Terdapat dua jenis pemantauan sisa bahan agar akurat secara operasional maupun pelaporan:

1. **Sisa Kebutuhan Pengambilan (otomatis):**
   `Sisa kebutuhan = Jumlah kebutuhan kegiatan - Jumlah aktual yang telah diambil untuk kegiatan.`
   Sisa kebutuhan ini tidak sama dengan stok fisik gudang. Stok fisik gudang dihitung secara terpisah berdasarkan penerimaan dan pengeluaran aktual.

2. **Laporan Sisa Bahan Pelatihan setelah Kegiatan (`Form 4`):**
   Setelah kegiatan pelatihan selesai, sisa bahan fisik di lapangan/kejuruan dicatat kondisinya untuk keperluan pelaporan kepada Operator BMN dan Kajur/Instruktur, meliputi:
   - Kode barang, nama barang, spesifikasi, dan satuan unit persediaan.
   - Jumlah sisa bahan dengan rincian kondisi: **Baik**, **Rusak**, dan **Usang**.
   - Penanda tangan: **Ketua Jurusan / Instruktur** dan **Operator BMN**.

## 9.6 Laporan

Sistem dapat menghasilkan dan mencetak:

- Formulir Usulan Kebutuhan Bahan Pelatihan (`Form 1`).
- Kartu Bahan Pelatihan (`Form 2`).
- Daftar Bahan Pelatihan (`Daftar Bahan`).
- Laporan Sisa Bahan Pelatihan beserta kondisi Baik/Rusak/Usang (`Form 4`).

## 9.7 Aturan Bisnis

- Kegiatan harus terdaftar pada Master Data.
- Barang harus terdaftar pada Master Data.
- Pencatatan kebutuhan tidak mengurangi stok.
- Pengambilan aktual mengurangi stok.
- Sisa kebutuhan dihitung berdasarkan jumlah aktual yang telah diambil.
- Perubahan kebutuhan harus tercatat.

---

# 10. MODUL PERMINTAAN BARANG

## 10.1 Deskripsi

Modul ini digunakan untuk mencatat permintaan barang dari bagian/kejuruan kepada gudang (menggantikan **Form 3: Formulir Bukti Permintaan Barang**).

Permintaan dapat dibuat oleh Panitia/Petugas (Kejuruan/Bagian) maupun Admin Gudang.

## 10.2 Jenis Permintaan

Terdapat dua jenis permintaan:

1. Permintaan untuk kegiatan pelatihan (terhubung dengan Kegiatan Pelatihan / Nomor SP terkait).
2. Permintaan umum / operasional bagian di luar kegiatan pelatihan.

## 10.3 Data Permintaan

- Nomor permintaan (unik).
- Tanggal permintaan.
- Pemohon (pegawai yang mengajukan).
- Bagian / kejuruan (contoh: `LSP`, `TIK`, `Bagian Umum`, dll.) dan Unit Kerja (`BBPVP Semarang`).
- Jenis permintaan & referensi kegiatan pelatihan / Nomor SP jika terkait.
- Keperluan.
- Daftar barang, spesifikasi, **Jumlah Yang Diminta**, **Jumlah Yang Dipenuhi**, dan satuan.
- Pihak pengesahan pada dokumen cetak `Form 3` (`Yang Mengajukan`, `Mengetahui`, `Yang Menyerahkan`, `Menyetujui`).
- Keterangan.

## 10.4 Fitur

- Membuat permintaan.
- Mengubah permintaan sesuai status dan kewenangan.
- Melihat detail permintaan.
- Melihat status permintaan.
- Melihat ketersediaan barang.
- Memproses permintaan.
- Melihat riwayat pengambilan.
- Mencetak dokumen permintaan.

## 10.5 Pemeriksaan Stok

Saat permintaan diproses, sistem memeriksa ketersediaan barang berdasarkan stok fisik gudang.

Rumus:

Stok tersedia = Total penerimaan yang telah diposting - Total pengeluaran aktual yang telah diposting +/- penyesuaian stok yang sah.

Permintaan tidak mengurangi stok.

## 10.6 Permintaan dengan Stok Tidak Mencukupi

Sistem mendukung pemenuhan sebagian (partial fulfillment).

Contoh:

- Jumlah diminta: 100 unit.
- Stok tersedia: 70 unit.
- Jumlah yang dapat diambil: 70 unit.
- Sisa permintaan: 30 unit.

Sisa permintaan tetap tercatat sebagai outstanding dan dapat dipenuhi melalui transaksi pengambilan berikutnya.

## 10.7 Status Permintaan

Status yang direncanakan:

- Draft: permintaan masih disusun.
- Diajukan: permintaan sudah dikirim.
- Diproses: permintaan sedang ditangani gudang.
- Sebagian Diambil: sebagian jumlah sudah dikeluarkan.
- Selesai: seluruh jumlah permintaan sudah dipenuhi.
- Dibatalkan: permintaan dibatalkan.

## 10.8 Aturan Bisnis

- Tidak diperlukan persetujuan tambahan sebelum Admin Gudang memproses permintaan.
- Permintaan tidak mengurangi stok.
- Pengeluaran aktual mengurangi stok.
- Satu permintaan dapat memiliki beberapa transaksi pengambilan.
- Setiap transaksi pengambilan harus terhubung dengan permintaan asal.
- Jumlah pengeluaran kumulatif tidak boleh melebihi jumlah permintaan, kecuali ada perubahan permintaan yang sah.
- Stok tidak boleh menjadi negatif.
- Permintaan yang sudah memiliki pengambilan harus melalui prosedur khusus jika dibatalkan.

---

# 11. MODUL PENGAMBILAN BARANG

## 11.1 Deskripsi

Modul ini digunakan untuk mencatat proses pengeluaran atau pengambilan barang fisik dari gudang berdasarkan permintaan, sekaligus menghasilkan **Berita Acara Pengambilan Barang (`BA`)**, lampiran **`Daftar Bahan`**, dan menyimpan foto **`DOKUMENTASI PENGAMBILAN`**.

## 11.2 Data Pengambilan

- Nomor pengambilan (unik, contoh: `ISS-2026-0031`) dan Nomor Berita Acara.
- Tanggal pengambilan (sistem otomatis membentuk format hari, tanggal terbilang, bulan, dan tahun untuk Berita Acara).
- Nomor permintaan & referensi Nomor SP / Nama Kegiatan / Bagian/Kejuruan terkait.
- Pemohon.
- **PIHAK KEDUA (Yang Menyerahkan):** Petugas Gudang / Tim Pendukung PPK (Nama, NIP, Jabatan dari Master Pegawai).
- **PIHAK PERTAMA (Penerima Barang):** Perwakilan Bagian/Kejuruan / Kajur / Instruktur (Nama, NIP, Jabatan dari Master Pegawai).
- Daftar barang & spesifikasi.
- Jumlah diminta.
- Jumlah diambil saat ini.
- Total jumlah yang telah diambil sebelumnya.
- Sisa permintaan.
- Keterangan & lampiran foto dokumentasi pengambilan.

## 11.3 Fitur

- Membuat transaksi pengambilan.
- Memilih permintaan.
- Menampilkan detail barang yang diminta.
- Menginput jumlah aktual yang dikeluarkan.
- Memeriksa ketersediaan stok.
- Menyimpan transaksi.
- Mencetak Berita Acara Pengambilan.
- Mengunggah Dokumentasi Pengambilan.
- Melihat riwayat pengambilan.

## 11.4 Proses Pengambilan

1. Admin membuka permintaan.
2. Sistem menampilkan barang dan jumlah yang diminta.
3. Sistem menampilkan stok tersedia.
4. Admin menginput jumlah aktual yang akan dikeluarkan.
5. Sistem memvalidasi jumlah dan stok.
6. Admin menyimpan dan memposting transaksi.
7. Stok berkurang sesuai jumlah aktual.
8. Status permintaan diperbarui.
9. Sistem menyimpan riwayat transaksi.

## 11.5 Aturan Bisnis

- Pengambilan harus terkait dengan permintaan.
- Pengambilan dapat dilakukan lebih dari satu kali.
- Jumlah pengambilan tidak boleh melebihi sisa permintaan.
- Jumlah pengambilan tidak boleh melebihi stok tersedia.
- Stok berkurang hanya setelah transaksi diposting.
- Koreksi transaksi yang telah diposting harus tercatat.
- Setiap pengambilan memiliki nomor transaksi unik.

## 11.6 Dokumen

- Permohonan Pengambilan (Bagian/Kejuruan).
- Berita Acara Pengambilan.
- Dokumentasi Pengambilan.

---

# 12. MODUL MANAJEMEN STOK

## 12.1 Deskripsi

Modul ini digunakan untuk memantau stok fisik barang di gudang.

Stok dihitung berdasarkan transaksi yang benar-benar memengaruhi persediaan.

## 12.2 Informasi Stok

- Kode barang.
- Nama barang.
- Kategori.
- Satuan.
- Lokasi gudang.
- Total barang masuk.
- Total barang keluar.
- Saldo stok.
- Riwayat transaksi.

## 12.3 Rumus Stok

Stok akhir = Stok awal + Total barang masuk - Total barang keluar + Penyesuaian stok.

Stok awal ditentukan berdasarkan saldo awal yang sah ketika sistem mulai digunakan.

## 12.4 Kartu Stok

Kartu stok menampilkan:

- Tanggal transaksi.
- Nomor transaksi.
- Jenis transaksi.
- Barang masuk.
- Barang keluar.
- Saldo setelah transaksi.
- Keterangan.
- Pengguna yang melakukan transaksi.

## 12.5 Aturan Bisnis

1. Penerimaan yang diposting menambah stok.
2. Pengambilan yang diposting mengurangi stok.
3. Permintaan tidak mengurangi stok.
4. Kebutuhan bahan pelatihan tidak mengurangi stok.
5. Stok tidak boleh negatif.
6. Setiap perubahan stok harus memiliki sumber transaksi.
7. Riwayat perubahan stok harus dapat ditelusuri.
8. Transaksi yang sudah diposting tidak boleh dihapus langsung.

---

# 13. MODUL DOKUMEN DAN CHECKLIST ADMINISTRASI

## 13.1 Deskripsi

Modul ini digunakan untuk mengelola kelengkapan dokumen administrasi pada setiap proses operasional gudang, menggantikan sheet **`Ceklis kelengkapan`**, **`DOKUMENTASI PENERIMAAN`**, dan **`DOKUMENTASI PENGAMBILAN`** pada Excel manual.

## 13.2 Daftar Dokumen

Terdapat delapan jenis dokumen utama (sesuai daftar ceklis kelengkapan BBPVP Semarang):

1. Surat Pesanan.
2. Faktur Pengiriman.
3. Dokumentasi Pengiriman (foto barang datang dari penyedia).
4. Permohonan Pengambilan (Bagian/Kejuruan).
5. Berita Acara Pengambilan (`BA` Pengambilan Barang).
6. Daftar Bahan (Lampiran Daftar Bahan).
7. Dokumentasi Pengambilan (foto serah terima barang ke bagian/kejuruan).
8. BAHP Gudang.

## 13.3 Pengelompokan Dokumen

### Penerimaan Barang
- Surat Pesanan.
- Faktur Pengiriman.
- Dokumentasi Pengiriman.
- BAHP Gudang.

### Permintaan Barang
- Permohonan Pengambilan (Bagian/Kejuruan).

### Kegiatan Pelatihan
- Daftar Bahan.

### Pengambilan Barang
- Berita Acara Pengambilan.
- Dokumentasi Pengambilan.

Penempatan dan kewajiban BAHP Gudang dapat disesuaikan dengan prosedur administrasi yang berlaku.

## 13.4 Fitur

- Checklist ketersediaan dokumen.
- Upload dokumen.
- Preview dokumen.
- Download dokumen.
- Mengubah atau mengganti dokumen.
- Menambahkan keterangan.
- Menampilkan nama pengunggah.
- Menampilkan tanggal upload.
- Menampilkan status kelengkapan.
- Riwayat perubahan dokumen.

## 13.5 Format File

Format yang didukung:

- PDF.
- JPG.
- JPEG.
- PNG.
- XLSX.

## 13.6 Status Dokumen

- Belum tersedia.
- Tersedia.
- Tidak wajib, jika ditetapkan untuk jenis transaksi tertentu.

## 13.7 Indikator Kelengkapan

Sistem dapat menampilkan persentase kelengkapan dokumen berdasarkan dokumen yang wajib untuk transaksi tersebut.

Dokumen yang tidak diwajibkan tidak dihitung sebagai kekurangan.

---

# 14. MODUL LAPORAN

## 14.1 Deskripsi

Modul laporan digunakan untuk menghasilkan informasi operasional dan administrasi gudang.

## 14.2 Jenis Laporan

### Laporan Master Data
- Daftar Barang.
- Daftar Kategori.
- Daftar Satuan.
- Daftar Penyedia.
- Daftar Lokasi Gudang.

### Laporan Penerimaan
- Laporan Penerimaan Barang.
- Rekap Penerimaan per Penyedia.
- Rekap Penerimaan per Periode.

### Laporan Kegiatan Pelatihan
- Daftar Kegiatan Pelatihan.
- Formulir Usulan Kebutuhan Bahan Pelatihan (`Form 1`).
- Daftar Bahan per Kegiatan (`Daftar Bahan`).
- Kartu Bahan Pelatihan (`Form 2`: Stok Awal, Masuk, Keluar, Stok Akhir).
- Laporan Sisa Bahan Pelatihan (`Form 4`: kondisi Baik, Rusak, Usang).

### Laporan Permintaan
- Laporan Permintaan Barang / Formulir Bukti Permintaan Barang (`Form 3`).
- Permintaan Belum Selesai.
- Permintaan yang Dipenuhi Sebagian.
- Riwayat Permintaan.

### Laporan Pengambilan
- Laporan Pengambilan Barang.
- Berita Acara Pengambilan.
- Rekap Pengeluaran Barang.

### Laporan Stok
- Laporan Stok Saat Ini.
- Kartu Stok.
- Rekap Barang Masuk.
- Rekap Barang Keluar.
- Rekap Stok per Lokasi jika lokasi stok diterapkan.

## 14.3 Fitur Laporan

- Filter tanggal.
- Filter barang.
- Filter kategori.
- Filter penyedia.
- Filter kegiatan.
- Filter status.
- Cetak laporan.
- Export PDF.
- Export Excel.

---

# 15. MODUL AUDIT TRAIL

## 15.1 Deskripsi

Audit Trail digunakan untuk mencatat aktivitas penting pengguna dalam sistem.

## 15.2 Informasi yang Dicatat

- Pengguna.
- Aktivitas.
- Modul.
- Data yang berubah.
- Nilai sebelum perubahan jika relevan.
- Nilai sesudah perubahan jika relevan.
- Waktu aktivitas.
- Referensi transaksi.

## 15.3 Aktivitas yang Dicatat

- Login dan logout.
- Tambah data.
- Ubah data.
- Nonaktifkan data.
- Posting transaksi.
- Koreksi transaksi.
- Upload dokumen.
- Perubahan status transaksi.
- Pengelolaan pengguna dan hak akses.

Audit Trail digunakan untuk membantu penelusuran perubahan dan akuntabilitas operasional.

---

# 16. ATURAN BISNIS GLOBAL

1. Barang wajib terdaftar sebelum digunakan dalam transaksi.
2. Kode barang harus unik.
3. Setiap transaksi memiliki nomor unik.
4. Penerimaan barang menambah stok setelah diposting.
5. Permintaan barang tidak mengurangi stok.
6. Perencanaan bahan pelatihan tidak mengurangi stok.
7. Pengambilan barang mengurangi stok setelah diposting.
8. Stok tidak boleh negatif.
9. Pengambilan dapat dilakukan sebagian.
10. Satu permintaan dapat memiliki beberapa transaksi pengambilan.
11. Setiap pengeluaran harus dapat ditelusuri ke sumber permintaan atau dasar transaksi yang sah.
12. Setiap transaksi yang memengaruhi stok harus memiliki riwayat.
13. Transaksi yang sudah diposting tidak boleh dihapus langsung.
14. Koreksi transaksi harus dilakukan melalui prosedur yang terkendali.
15. Perubahan data penting dicatat pada Audit Trail.
16. Dokumen disimpan dan dihubungkan dengan transaksi yang relevan.
17. Pengguna hanya dapat mengakses fitur sesuai hak aksesnya.

---

# 17. RANCANGAN ENTITAS DATABASE

Berikut daftar entitas awal yang akan menjadi dasar penyusunan ERD.

## 17.1 Pengguna dan Hak Akses

- users
- roles
- permissions
- role_permissions

## 17.2 Master Data

- items (dilengkapi spesifikasi dan status aktif)
- categories
- units
- suppliers
- employees (dilengkapi NIP, jabatan, pangkat/golongan, unit/bagian/kejuruan)
- warehouse_locations
- training_activities (dilengkapi tahun anggaran, kejuruan/bagian, unit kerja, penanggung jawab)

## 17.3 Penerimaan Barang

- receipts (dilengkapi nomor SP, tanggal SP, nama pekerjaan, penyedia, tanggal penerimaan)
- receipt_details

## 17.4 Kegiatan dan Bahan

- training_materials
- material_requirements
- material_requirement_details
- material_remaining_reports & material_remaining_details (untuk pencatatan kondisi sisa Baik / Rusak / Usang pada `Form 4`)

Struktur akhir dapat disesuaikan untuk mendukung kartu bahan per kegiatan (`Form 2`), kartu bahan per barang, dan laporan sisa bahan (`Form 4`).

## 17.5 Permintaan Barang

- requests
- request_details

## 17.6 Pengambilan Barang

- issues
- issue_details

## 17.7 Stok

- stock_balances
- stock_movements
- stock_adjustments

## 17.8 Dokumen

- document_types
- transaction_documents

## 17.9 Audit

- activity_logs

## 17.10 Relasi Utama

- Satu kategori memiliki banyak barang.
- Satu satuan dapat digunakan banyak barang.
- Satu penyedia dapat memiliki banyak transaksi penerimaan.
- Satu penerimaan memiliki banyak detail barang.
- Satu kegiatan pelatihan memiliki banyak kebutuhan bahan.
- Satu barang dapat digunakan pada banyak kegiatan pelatihan.
- Satu permintaan memiliki banyak detail permintaan.
- Satu permintaan dapat memiliki banyak transaksi pengambilan.
- Satu pengambilan memiliki banyak detail barang keluar.
- Satu barang memiliki banyak catatan pergerakan stok.
- Satu transaksi dapat memiliki banyak dokumen.
- Satu pengguna dapat memiliki banyak aktivitas audit.

Struktur tabel dan relasi final ditetapkan pada dokumen ERD dan desain database.

---

# 18. KEBUTUHAN NONFUNGSIONAL

## 18.1 Keamanan

- Autentikasi pengguna.
- Password disimpan menggunakan hashing.
- Otorisasi berdasarkan role dan permission.
- Validasi input di sisi server.
- Proteksi CSRF.
- Validasi jenis dan ukuran file upload.
- Pembatasan akses file sesuai kewenangan.
- Proteksi terhadap akses data tanpa otorisasi.

## 18.2 Kinerja

- Halaman dapat dimuat secara wajar untuk penggunaan operasional.
- Tabel data menggunakan pagination.
- Pencarian dan filter tidak memuat seluruh data sekaligus.
- Query database perlu dioptimalkan.
- Proses laporan besar dapat dikembangkan menggunakan pemrosesan bertahap.

## 18.3 Kemudahan Penggunaan

- Antarmuka menggunakan Bahasa Indonesia.
- Navigasi konsisten.
- Formulir memiliki label yang jelas.
- Pesan validasi mudah dipahami.
- Tabel memiliki pencarian dan filter yang relevan.
- Tampilan responsif pada desktop dan perangkat mobile.

## 18.4 Kompatibilitas

Aplikasi dapat diakses melalui browser modern seperti:

- Google Chrome.
- Microsoft Edge.
- Mozilla Firefox.
- Safari.

## 18.5 Integritas Data

- Transaksi stok menggunakan database transaction.
- Tidak boleh terjadi stok negatif.
- Nomor transaksi harus unik.
- Relasi data harus konsisten.
- Transaksi yang sudah diposting memiliki mekanisme koreksi.

## 18.6 Backup dan Pemulihan

Mekanisme backup database dan file dokumen perlu disiapkan sebagai bagian dari operasional sistem.

---

# 19. PRIORITAS PENGEMBANGAN

## Tahap 1: Fondasi Sistem

- Setup proyek Laravel 11.
- Setup Blade.
- Layout utama aplikasi.
- Login dan autentikasi.
- Role dan permission.
- Dashboard dasar.

## Tahap 2: Master Data

- Data barang.
- Kategori.
- Satuan.
- Penyedia.
- Pegawai.
- Lokasi gudang.
- Kegiatan pelatihan.

## Tahap 3: Transaksi Penerimaan

- Penerimaan barang.
- Detail penerimaan.
- Upload dokumen.
- Posting penerimaan.
- Penambahan stok.

## Tahap 4: Kegiatan dan Bahan

- Data kebutuhan bahan.
- Kartu Bahan per kegiatan.
- Kartu Bahan per barang.
- Perhitungan sisa kebutuhan.

## Tahap 5: Permintaan dan Pengambilan

- Pembuatan permintaan.
- Pemeriksaan stok.
- Pemenuhan sebagian.
- Transaksi pengambilan.
- Pembaruan status permintaan.
- Pengurangan stok aktual.

## Tahap 6: Dokumen dan Laporan

- Checklist dokumen.
- Upload dan preview.
- Laporan stok.
- Kartu stok.
- Laporan kegiatan.
- Laporan permintaan dan pengambilan.
- Export PDF dan Excel.

## Tahap 7: Penyempurnaan

- Audit Trail.
- Optimasi performa.
- Pengujian hak akses.
- Pengujian integritas transaksi.
- Pengujian responsivitas.
- Penyempurnaan UI/UX.

---

# 20. KRITERIA KEBERHASILAN

GudangHUB dianggap memenuhi kebutuhan awal apabila:

1. Pengguna dapat login sesuai hak akses.
2. Master Data dapat dikelola.
3. Admin dapat mencatat penerimaan barang.
4. Penerimaan yang diposting menambah stok secara benar.
5. Sistem dapat mengelola kebutuhan bahan kegiatan.
6. Sistem dapat menghasilkan Kartu Bahan per kegiatan dan per barang.
7. Pengguna dapat membuat permintaan barang.
8. Sistem dapat memeriksa stok sebelum pengambilan.
9. Sistem dapat memproses permintaan secara sebagian.
10. Satu permintaan dapat memiliki beberapa transaksi pengambilan.
11. Pengeluaran aktual mengurangi stok secara benar.
12. Stok tidak pernah negatif melalui transaksi normal.
13. Dokumen administrasi dapat diunggah dan ditelusuri.
14. Laporan dapat ditampilkan dan diekspor.
15. Perubahan penting dapat ditelusuri melalui Audit Trail.

---

# 21. KEPUTUSAN YANG SUDAH DITETAPKAN & PERLU DIKONFIRMASI

**Sudah ditetapkan pada tahap UI/UX & arsitektur awal:**
1. **CSS framework:** Menggunakan **Tailwind CSS** + **Vite**.
2. **Database:** Menggunakan **MySQL / MariaDB**.
3. **Input cepat tabel barang:** Mendukung fitur salin-tempel (*copy-paste*) langsung dari Excel / Google Sheet pada formulir penerimaan barang.

**Hal-hal berikut masih perlu dikonfirmasi final sebelum atau selama implementasi penuh database & backend:**

1. **Hak akses Admin Gudang:** apakah dapat mengubah seluruh Master Data atau hanya data tertentu.
2. **Permintaan outstanding:** apakah sisa permintaan otomatis dapat dipenuhi ketika stok kembali tersedia atau harus diproses ulang oleh Admin.
3. **Notifikasi stok:** apakah diperlukan peringatan stok minimum.
4. **Pembatalan permintaan:** bagaimana prosedur pembatalan setelah sebagian barang diambil.
5. **Template dokumen cetak:** penyesuaian kop surat resmi BBPVP Semarang dan tata letak final cetak PDF untuk `Form 1`, `Form 2`, `Form 3`, `Form 4`, `BA`, `Daftar Bahan`, dan `BAHP Gudang`.
6. **BAHP Gudang:** definisi, isi, dan penempatan dokumen dalam alur transaksi (Penerimaan vs Pengambilan).
7. **Lokasi stok:** apakah satu barang dapat disimpan di beberapa lokasi gudang.
8. **Stock opname:** apakah pencatatan stok opname dan penyesuaian stok diperlukan.
9. **Barang rusak atau hilang (termasuk sisa `Form 4`):** bagaimana alur tindak lanjut barang sisa berkondisi Baik, Rusak, dan Usang (apakah bisa dikembalikan menjadi stok gudang atau hanya dicatat sebagai laporan kegiatan).
10. **Nomor transaksi:** format penomoran internal penerimaan (`RCV-YYYY-NNNN`), permintaan (`REQ-YYYY-NNNN`), dan pengambilan (`ISS-YYYY-NNNN`), serta relasinya dengan Nomor SP pengadaan.
11. **Stok minimum:** apakah setiap barang memiliki batas minimum stok.
12. **Saldo awal:** bagaimana proses memasukkan stok saat pertama kali sistem digunakan (migrasi stok awal).

---

# 22. DOKUMEN LANJUTAN

Setelah PRD disetujui, dokumen pengembangan berikutnya adalah:

1. Software Requirements Specification (SRS).
2. Entity Relationship Diagram (ERD).
3. Database Design dan Data Dictionary.
4. UI/UX Specification dan Wireframe.
5. Struktur Menu dan Hak Akses.
6. Application Flow dan Business Process Flow.
7. Spesifikasi Modul dan Fitur.
8. Test Case dan Acceptance Criteria.
9. Template Dokumen Administrasi.

---

**AKHIR DOKUMEN PRD GUDANGHUB VERSI 1.2**