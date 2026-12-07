# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# GUDANGHUB
## Sistem Informasi Manajemen Persediaan dan Pengeluaran Bahan Gudang

**Versi:** 1.1  
**Status:** Draft kebutuhan produk  
**Platform:** Web Application  
**Backend:** Laravel 11  
**Frontend:** Laravel Blade  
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

- Super Admin.
- Admin Gudang.
- Panitia/Petugas yang memiliki akses untuk membuat permintaan barang.

Nama dan hak akses akhir setiap profil pengguna dapat disesuaikan pada tahap desain sistem.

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
| Bahasa antarmuka | HTML, CSS, JavaScript |
| Arsitektur | Monolithic Web Application |
| Rendering | Server-Side Rendering |
| Database | Relational Database |
| Kandidat database | MySQL |
| Asset frontend | Vite |
| Autentikasi | Laravel Authentication |
| File storage | Laravel Filesystem |

CSS framework dan library tambahan belum ditetapkan.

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

Informasi:

- NIP atau identitas pegawai jika digunakan.
- Nama pegawai.
- Jabatan.
- Bagian/unit.
- Nomor telepon.
- Status.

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
- Nama kegiatan.
- Jenis pelatihan.
- Bagian/kejuruan penyelenggara.
- Tanggal mulai.
- Tanggal selesai.
- Lokasi kegiatan.
- Penanggung jawab.
- Deskripsi.
- Status kegiatan.

## 7.9 Daftar Bahan

Sistem menyediakan fitur untuk menghasilkan Daftar Bahan berdasarkan kebutuhan kegiatan pelatihan.

Data bersumber dari master barang dan perencanaan kebutuhan bahan.

---

# 8. MODUL PENERIMAAN BARANG

## 8.1 Deskripsi

Modul ini digunakan untuk mencatat barang yang diterima gudang dari penyedia atau sumber penerimaan lainnya.

## 8.2 Data Penerimaan

Informasi transaksi:

- Nomor penerimaan.
- Tanggal penerimaan.
- Penyedia.
- Nomor surat pesanan atau referensi pengadaan.
- Petugas penerima.
- Lokasi gudang.
- Keterangan.
- Daftar barang yang diterima.

Detail barang:

- Barang.
- Satuan.
- Jumlah diterima.
- Harga jika diperlukan.
- Keterangan kondisi barang.

## 8.3 Fitur

- Membuat transaksi penerimaan.
- Menambahkan beberapa jenis barang dalam satu transaksi.
- Mengubah transaksi sebelum diposting.
- Melihat detail penerimaan.
- Mencetak bukti penerimaan.
- Mengunggah dokumen pendukung.
- Melihat riwayat penerimaan.
- Import data dari Excel jika diperlukan.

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

Modul ini digunakan untuk mengelola kebutuhan bahan berdasarkan kegiatan pelatihan.

Sistem menyediakan dua jenis Kartu Bahan:

1. Kartu Bahan per kegiatan pelatihan.
2. Kartu Bahan per barang yang dapat menampilkan riwayat penggunaan pada berbagai kegiatan.

## 9.2 Kebutuhan Bahan Kegiatan

Informasi:

- Kegiatan pelatihan.
- Barang.
- Jumlah kebutuhan.
- Satuan.
- Keterangan.
- Penanggung jawab.
- Tanggal pencatatan.

Satu kegiatan dapat memiliki banyak jenis bahan.

Satu jenis barang dapat digunakan pada banyak kegiatan.

## 9.3 Kartu Bahan per Kegiatan

Menampilkan:

- Identitas kegiatan.
- Daftar barang yang dibutuhkan.
- Jumlah kebutuhan.
- Jumlah yang telah diambil.
- Sisa kebutuhan yang belum dipenuhi.
- Riwayat pengambilan.

## 9.4 Kartu Bahan per Barang

Menampilkan:

- Identitas barang.
- Stok gudang saat ini.
- Daftar kegiatan yang menggunakan barang.
- Jumlah kebutuhan per kegiatan.
- Jumlah aktual yang telah diambil.
- Riwayat transaksi keluar.

## 9.5 Perhitungan Sisa Bahan Pelatihan

Sistem menghitung:

Sisa kebutuhan = Jumlah kebutuhan kegiatan - Jumlah aktual yang telah diambil untuk kegiatan.

Sisa kebutuhan tidak sama dengan stok fisik gudang.

Stok fisik gudang dihitung secara terpisah berdasarkan penerimaan dan pengeluaran aktual.

## 9.6 Laporan

Sistem dapat menghasilkan:

- Kartu Bahan Pelatihan.
- Laporan Sisa Bahan Pelatihan.
- Daftar kebutuhan bahan per kegiatan.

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

Modul ini digunakan untuk mencatat permintaan barang dari pengguna kepada gudang.

Permintaan dapat dibuat oleh Panitia/Petugas maupun Admin Gudang.

## 10.2 Jenis Permintaan

Terdapat dua jenis permintaan:

1. Permintaan untuk kegiatan pelatihan.
2. Permintaan umum di luar kegiatan pelatihan.

## 10.3 Data Permintaan

- Nomor permintaan.
- Tanggal permintaan.
- Pemohon.
- Bagian/kejuruan.
- Jenis permintaan.
- Kegiatan pelatihan jika terkait.
- Keperluan.
- Daftar barang.
- Jumlah yang diminta.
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

Stok tersedia = Total penerimaan yang telah diposting - Total pengeluaran aktual yang telah diposting +/− penyesuaian stok yang sah.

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

Modul ini digunakan untuk mencatat proses pengeluaran atau pengambilan barang dari gudang berdasarkan permintaan.

## 11.2 Data Pengambilan

- Nomor pengambilan.
- Tanggal pengambilan.
- Nomor permintaan.
- Pemohon.
- Petugas gudang.
- Penerima barang.
- Daftar barang.
- Jumlah diminta.
- Jumlah diambil saat ini.
- Total jumlah yang telah diambil sebelumnya.
- Sisa permintaan.
- Keterangan.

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

Modul ini digunakan untuk mengelola kelengkapan dokumen administrasi pada setiap proses operasional gudang.

## 13.2 Daftar Dokumen

Terdapat delapan jenis dokumen utama:

1. Surat Pesanan.
2. Faktur Pengiriman.
3. Dokumentasi Pengiriman.
4. Permohonan Pengambilan (Bagian/Kejuruan).
5. Berita Acara Pengambilan.
6. Daftar Bahan.
7. Dokumentasi Pengambilan.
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
- Daftar Bahan per Kegiatan.
- Kartu Bahan Pelatihan.
- Laporan Sisa Bahan Pelatihan.

### Laporan Permintaan
- Laporan Permintaan Barang.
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

- items
- categories
- units
- suppliers
- employees
- warehouse_locations
- training_activities

## 17.3 Penerimaan Barang

- receipts
- receipt_details

## 17.4 Kegiatan dan Bahan

- training_materials
- material_requirements
- material_requirement_details

Struktur akhir dapat disesuaikan untuk mendukung kartu bahan per kegiatan dan per barang.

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

## Tahap 1 — Fondasi Sistem

- Setup proyek Laravel 11.
- Setup Blade.
- Layout utama aplikasi.
- Login dan autentikasi.
- Role dan permission.
- Dashboard dasar.

## Tahap 2 — Master Data

- Data barang.
- Kategori.
- Satuan.
- Penyedia.
- Pegawai.
- Lokasi gudang.
- Kegiatan pelatihan.

## Tahap 3 — Transaksi Penerimaan

- Penerimaan barang.
- Detail penerimaan.
- Upload dokumen.
- Posting penerimaan.
- Penambahan stok.

## Tahap 4 — Kegiatan dan Bahan

- Data kebutuhan bahan.
- Kartu Bahan per kegiatan.
- Kartu Bahan per barang.
- Perhitungan sisa kebutuhan.

## Tahap 5 — Permintaan dan Pengambilan

- Pembuatan permintaan.
- Pemeriksaan stok.
- Pemenuhan sebagian.
- Transaksi pengambilan.
- Pembaruan status permintaan.
- Pengurangan stok aktual.

## Tahap 6 — Dokumen dan Laporan

- Checklist dokumen.
- Upload dan preview.
- Laporan stok.
- Kartu stok.
- Laporan kegiatan.
- Laporan permintaan dan pengambilan.
- Export PDF dan Excel.

## Tahap 7 — Penyempurnaan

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

# 21. KEPUTUSAN YANG MASIH PERLU DIKONFIRMASI

Hal-hal berikut belum ditetapkan secara final dan perlu diputuskan sebelum atau selama penyusunan desain teknis.

1. **CSS framework:** Bootstrap atau Tailwind CSS.
2. **Database final:** MySQL atau database relasional lainnya.
3. **Hak akses Admin Gudang:** apakah dapat mengubah seluruh Master Data atau hanya data tertentu.
4. **Permintaan outstanding:** apakah sisa permintaan otomatis dapat dipenuhi ketika stok kembali tersedia atau harus diproses ulang oleh Admin.
5. **Notifikasi stok:** apakah diperlukan peringatan stok minimum.
6. **Pembatalan permintaan:** bagaimana prosedur pembatalan setelah sebagian barang diambil.
7. **Template dokumen:** format resmi masing-masing dokumen.
8. **BAHP Gudang:** definisi, isi, dan penempatan dokumen dalam alur transaksi.
9. **Lokasi stok:** apakah satu barang dapat disimpan di beberapa lokasi gudang.
10. **Stock opname:** apakah pencatatan stok opname dan penyesuaian stok diperlukan.
11. **Barang rusak atau hilang:** bagaimana proses pencatatannya.
12. **Nomor transaksi:** format penomoran penerimaan, permintaan, dan pengambilan.
13. **Stok minimum:** apakah setiap barang memiliki batas minimum stok.
14. **Saldo awal:** bagaimana proses memasukkan stok saat pertama kali sistem digunakan.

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

**AKHIR DOKUMEN PRD GUDANGHUB VERSI 1.1**