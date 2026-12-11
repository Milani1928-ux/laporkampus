# LaporKampus — Aplikasi Pengaduan Fasilitas & Layanan Kampus

Aplikasi web berbasis **Laravel** untuk pengelolaan pengaduan fasilitas dan layanan kampus secara terstruktur, transparan, dan terdokumentasi mulai dari pelaporan tiket oleh sivitas akademika hingga tindak lanjut petugas dan rekapitulasi laporan PDF.

---

## Identitas Pembuat & Informasi Akademik

| Keterangan | Detail |
| :--- | :--- |
| **Nama Pembuat** | Milani Nuril Sandi |
| **NIM** | `231011400889` |
| **Kelas** | `07TPLP021` |
| **Mata Kuliah** | Pemrograman Web 2 (`22TIF0433`) |
| **Dosen Pengampu** | Jaka Sutresna, S.Kom., M.Kom. |

---

## Fitur Utama per Peran (Role)

### 1. Pelapor (Mahasiswa / Sivitas Akademika)
- **Registrasi Mandiri & Autentikasi:** Pendaftaran akun pelapor baru (`/register`) dengan pencatatan NIM/identitas dan login otomatis.
- **Dashboard Pelapor (`/pelapor/dashboard`):** Ringkasan statistik tiket pribadi (*Total*, *Menunggu*, *Diproses*, *Selesai*) serta tabel riwayat laporan dengan filter status.
- **Kirim Pengaduan Baru (`/pelapor/complaints/create`):** Pembuatan laporan lengkap dengan nomor tiket otomatis format `ADU-YYYYMMDD-XXXX`, lokasi kejadian, deskripsi, dan unggah foto bukti (`jpg`, `jpeg`, `png`, maks. 2 MB) disertai pratinjau gambar.
- **Detail, Timeline & Diskusi Tiket (`/pelapor/complaints/{complaint}`):** Memantau riwayat perubahan status (`complaint_logs`) dan mengirim pesan balasan diskusi selama status tiket belum `Selesai` atau `Ditolak`.
- **Cetak Bukti Pengaduan (`/pelapor/complaints/{complaint}/print`):** Halaman bukti pengajuan siap cetak (`@media print`).

### 2. Petugas
- **Dashboard Petugas (`/petugas/dashboard`):** Statistik keseluruhan pengaduan, ringkasan aduan per kategori, dan daftar tiket aktif berstatus *Menunggu* / *Diproses*.
- **Daftar & Tindak Lanjut Pengaduan (`/complaints`):** Pencarian tiket berdasarkan nomor tiket, judul, atau lokasi, filter kategori & status, pembaruan status tiket disertai catatan keterangan (tercatat otomatis di `complaint_logs` melalui `DB::transaction()`), serta pengiriman tanggapan resmi dan unggah foto bukti perbaikan (`storage/app/public/responses`).
- **Rekap & Ekspor Laporan PDF (`/reports` & `/reports/export-pdf`):** Filter laporan berdasarkan rentang tanggal, kategori, dan status, serta unduh laporan PDF resmi.

### 3. Administrator
- Seluruh kemampuan **Petugas** dalam tindak lanjut pengaduan dan rekapitulasi laporan PDF.
- **Manajemen Kategori Aduan (`/admin/categories`):** CRUD kategori pengaduan dengan proteksi penghapusan apabila kategori masih memiliki tiket terkait.
- **Manajemen Pengguna (`/admin/users`):** CRUD akun Admin, Petugas, dan Pelapor, fitur reset kata sandi, serta pengaktifan/penonaktifan status akun (`is_active`).

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel 12
- **Database:** MySQL (`db_laporkampus`)
- **Ekspor PDF:** `barryvdh/laravel-dompdf`
- **Frontend:** Blade Template kustom (*Clean Civic Blue*: latar `#F8FAFC`, aksen Civic Navy `#1E3A8A` & Slate Blue `#3B82F6`), Bootstrap 5.3 (CDN), Bootstrap Icons (CDN), dan Vanilla JavaScript (tanpa template admin siap pakai dan tanpa jQuery)

---

## Panduan Instalasi Lokal

1. **Clone repositori dan masuk ke direktori proyek:**
   ```bash
   git clone https://github.com/Milani1928-ux/laporkampus.git
   cd laporkampus
   ```
2. **Pasang dependensi Composer:**
   ```bash
   composer install
   ```
3. **Salin dan sesuaikan file konfigurasi `.env`:**
   ```bash
   cp .env.example .env
   ```
   Pastikan pengaturan utama di `.env`:
   ```env
   APP_NAME="LaporKampus"
   APP_TIMEZONE=Asia/Jakarta
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_laporkampus
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. **Generate application key:**
   ```bash
   php artisan key:generate
   ```
5. **Buat database MySQL `db_laporkampus`, lalu jalankan migrasi & seeder:**
   ```bash
   php artisan migrate --seed
   ```
6. **Buat symbolic link penyimpanan publik untuk foto lampiran:**
   ```bash
   php artisan storage:link
   ```
7. **Jalankan server pengembangan lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000` (atau `http://localhost/laporkampus/public` pada XAMPP Apache).

---

## Akun Login Demo

Kata sandi seluruh akun demo berikut adalah: **`password`**

| Peran | Nama | NIM / NIP | Email | URL Dashboard |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Admin Sarpras | `ADM-001` | `admin@laporkampus.test` | `/admin/dashboard` |
| **Petugas** | Andi Petugas Teknis | `PTG-001` | `petugas@laporkampus.test` | `/petugas/dashboard` |
| **Pelapor 1** | Milani Nuril Sandi | `231011400889` | `milani@laporkampus.test` | `/pelapor/dashboard` |
| **Pelapor 2** | Rizky Pratama | `231011400901` | `mahasiswa@laporkampus.test` | `/pelapor/dashboard` |

---

## Pengujian Otomatis

Jalankan seluruh pengujian fitur dan unit dengan perintah:
```bash
php artisan test
```
