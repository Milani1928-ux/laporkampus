# Aturan Arsitektur & Pengembangan — LaporKampus

## Identitas Proyek
- **Nama Aplikasi:** LaporKampus (Aplikasi Pengaduan Fasilitas & Layanan Kampus)
- **Pembuat:** Milani Nuril Sandi (NIM: `231011400889`, Kelas: `07TPLP021`)
- **Mata Kuliah:** Tugas Projek Akhir Pemrograman Web 2 (`22TIF0433`)
- **Dosen Pengampu:** Jaka Sutresna, S.Kom., M.Kom.

## Stack Teknologi
- **Backend:** PHP 8.x, Laravel, MySQL (`db_laporkampus`)
- **PDF Generator:** `barryvdh/laravel-dompdf`
- **Frontend:** Blade Template + Bootstrap 5.3 (CDN) + Bootstrap Icons (CDN) + Vanilla JavaScript (**tanpa jQuery**)

## Larangan & Batasan Kustomisasi UI
- **DILARANG** memakai template admin siap pakai (seperti AdminLTE, SB Admin, atau template CRUD jadi lainnya).
- Seluruh layout, sidebar/navbar, komponen tabel, form, modal, dan kartu statistik harus dibuat kustom menggunakan Blade + Bootstrap 5.3.

## Standar Penamaan & Bahasa
- **Antarmuka (UI) & Konten:** Wajib menggunakan **Bahasa Indonesia** untuk seluruh teks antarmuka (judul, menu, label form, tombol, pesan validasi, notifikasi, status tiket, dan laporan PDF).
- **Kode & Skema Database:** Gunakan standar **Bahasa Inggris Laravel** untuk nama tabel, kolom, model, migration, seeder, controller, request, dan route.

## Desain Sistem (*Clean Civic Blue*)
- **Latar Utama:** `#F8FAFC`
- **Kartu / Kontainer:** Putih (`#FFFFFF`) dengan kelas `rounded-3 shadow-sm`
- **Warna Aksen:** Civic Navy (`#1E3A8A`) dan Slate Blue (`#3B82F6`)
- **Badge Status Tiket:**
  - **Menunggu:** Kuning (`warning`)
  - **Diproses:** Biru (`primary` / `info`)
  - **Selesai:** Hijau (`success`)
  - **Ditolak:** Merah (`danger`)

## Kebersihan Workspace & Git
- Pastikan `.env` tidak di-commit ke repositori.
- Folder `/.agent` wajib tercantum di `.gitignore` agar konfigurasi internal AI tidak ikut ter-push ke GitHub.
- Setiap tahap harus diverifikasi bebas error sebelum melakukan `git add .`, `git commit`, dan `git push`.
