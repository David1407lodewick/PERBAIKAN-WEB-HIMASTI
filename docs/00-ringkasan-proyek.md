# Ringkasan Proyek — Website HIMASTI IT Del

## 1. Identitas Proyek
- **Nama Proyek:** Website HIMASTI Institut Teknologi Del (`himasti-reengineered`)
- **Organisasi:** Himpunan Mahasiswa Sarjana Informatika (HIMASTI) — Program Studi S1 Informatika, Institut Teknologi Del
- **Jenis Aplikasi:** Aplikasi Web Full-Stack Monolitik (Laravel 12 + React 19 + Inertia.js 2.0 + PostgreSQL)
- **Direktori Kerja Utama:** `C:\Users\Yogitrim\Videos\himasti-reengineered`
- **Direktori Mirror (Sinkronisasi):** `C:\Users\Yogitrim\Documents\ERWIN\HIMASTI_Project\himasti-reengineered`

## 2. Masalah yang Diselesaikan
Sebelumnya, informasi organisasi HIMASTI (kepengurusan, program kerja, pendaftaran event, berita, galeri, prestasi, transparansi kas, bank soal, aspirasi, open recruitment, merchandise, dan pemira) tersebar di berbagai kanal manual dan tidak terintegrasi dalam satu portal resmi dengan pembatasan hak akses yang jelas.

## 3. Tujuan Proyek
1. Menyediakan **Website Publik** resmi HIMASTI yang modern, informatif, dan selaras 1:1 dengan prototipe Figma resmi HIMASTI (31 halaman / 23 modul).
2. Menyediakan **Portal Anggota** khusus mahasiswa S1 Informatika berstatus **Aktif** untuk layanan internal (Bank Soal, Tutor Sebaya, Aspirasi ke MPH, Open Recruitment, Event Saya, dan Pelaporan Prestasi).
3. Menyediakan **Panel Pengurus (Admin)** berbasis **RBAC (Role-Based Access Control)** di sisi server untuk 6 peran pengurus (`Super Admin`, `BPH`, `Bendahara`, `Ketua Divisi`, `Panitia Pemira`, `MPH`) lengkap dengan pencatatan log aktivitas dan manajemen media terpusat.

## 4. Target Pengguna
- **Pengunjung Publik / Calon Mitra:** Mahasiswa umum, alumni, dosen, pihak kampus, sponsor, dan media partner.
- **Anggota Aktif HIMASTI:** Mahasiswa aktif Program Studi S1 Informatika IT Del (masuk menggunakan Akun SDI).
- **Pengurus HIMASTI:** Super Admin, BPH, Bendahara, Ketua Divisi (termasuk Ketua Divisi Pendidikan), Panitia Pemira, dan MPH.

## 5. Status Singkat Saat Serah Terima
- Seluruh **halaman publik utama & detail** (Beranda, Tentang/Profil & LPJ, Kabinet, 7 halaman Divisi, Anggota & Alumni, Program Kerja, Event & Event Detail, Kalender, Berita, Galeri, Prestasi/Hall of Fame, Keuangan, Open Recruitment, Aspirasi, Pemira, Store & Detail Produk, Pusat Akademik + Detail Study Club & Beasiswa, Kontak, Kolaborasi + 3 halaman detail, serta halaman Login) sudah selesai diselaraskan 1:1 dengan desain Figma.
- Seluruh **fitur backend inti, Portal Anggota, dan 19 modul Panel Pengurus** berjalan dengan basis data PostgreSQL dan lulus 100% pengujian fitur (`HimastiSrsTest`: 5 test, 219 assertions).
- **Fokus lanjutan:** Verifikasi visual akhir pada halaman Portal Anggota & Panel Pengurus terhadap Figma, pengisian data riil (nama pengurus periode arsip, foto dokumentasi, nomor kontak resmi), serta integrasi SSO/SDI produksi bila sudah tersedia dari kampus.
