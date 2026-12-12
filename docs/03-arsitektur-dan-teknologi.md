# Arsitektur dan Teknologi — Website HIMASTI IT Del

## 1. Stack Teknologi dan Versi

### 1.1 Backend (`composer.json`)
- **PHP:** `^8.2` (runtime teruji: PHP 8.4.27)
- **Framework:** `laravel/framework` `^12.0`
- **Bridge SPA:** `inertiajs/inertia-laravel` `^2.0`
- **Ekspor Excel:** `phpoffice/phpspreadsheet` `^5.2`
- **Routing Helper JS:** `tightenco/ziggy` `^2.6`
- **Testing & Quality:** `phpunit/phpunit` `^11.5.3`, `larastan/larastan` `^3.8`, `laravel/pint` `^1.25`
- **Database Produksi/Lokal:** PostgreSQL (`pgsql`, nama database lokal: `db_himasti`)
- **Database Testing (`phpunit.xml`):** SQLite `:memory:`

### 1.2 Frontend (`package.json`)
- **UI Library:** `react` `^19.2.0`, `react-dom` `^19.2.0`
- **Inertia Client:** `@inertiajs/react` `^2.2.15`
- **Bundler:** `vite` `^7.2.2`, `laravel-vite-plugin` `^2.0.0`, `@vitejs/plugin-react` `^5.1.1`
- **Styling:** `tailwindcss` `^4.1.17` (`@tailwindcss/vite`) + custom design system `resources/css/himasti.css`
- **Ikon & UI Utility:** `lucide-react` `^0.553.0`, `@radix-ui/*`, `recharts` `^2.15.4`, `@tanstack/react-table` `^8.21.3`, `sweetalert2` `^11.26.3`, `sonner` `^2.0.7`, `dayjs` `^1.11.21`, `zod` `^4.1.12`

---

## 2. Struktur Folder Penting
```text
himasti-reengineered/
├── app/
│   ├── Http/
│   │   ├── Controllers/Himasti/        # Controller AKTIF HIMASTI:
│   │   │   ├── PublicController.php    # Semua halaman publik & pendaftaran event/kerja sama
│   │   │   ├── AuthController.php      # Login Anggota/Pengurus, Logout, halaman status auth
│   │   │   ├── MemberPortalController.php # Fitur /portal/* (Anggota Aktif)
│   │   │   ├── AdminPanelController.php   # 19 modul /admin/* (RBAC)
│   │   │   └── FileDownloadController.php # Unduh berkas privat & layanan /media/{path}
│   │   └── Middleware/
│   │       ├── EnsureAnggotaAuthenticated.php  # Alias: anggota.auth
│   │       ├── EnsurePengurusAccess.php        # Alias: pengurus.access:<modul>
│   │       └── HandleInertiaRequests.php       # Share props global (site, contactSettings, auth, flash)
│   └── Models/                         # Eloquent models HIMASTI (+ trait HasPublicImage)
├── bootstrap/app.php                   # Registrasi middleware & exception handler
├── database/
│   ├── migrations/                     # 8 file migrasi (3 bawaan Laravel + 5 migrasi HIMASTI)
│   └── seeders/
│       └── KabinetLengkapSeeder.php    # Seeder idempoten periode, pengurus, divisi, event, berita, galeri, aspirasi, produk
├── resources/
│   ├── css/himasti.css                 # Seluruh token warna, layout publik/admin, & gaya 1:1 Figma
│   └── js/
│       ├── himasti/
│       │   ├── layouts/                # PublicLayout.jsx, MemberLayout.jsx, AdminLayout.jsx
│       │   ├── components/SharedUI.jsx # MediaImage, PageBanner, FlashAlert, Lightbox, Pagination
│       │   └── lib/format.js           # formatRupiah & helper badge status
│       └── pages/himasti/
│           ├── Public/                 # 27 halaman publik
│           ├── Auth/                   # Login.jsx, Forbidden.jsx
│           ├── Member/                 # 7 halaman Portal Anggota
│           └── Admin/                  # 19 halaman Panel Pengurus
├── routes/
│   ├── web.php                         # Seluruh rute aktif HIMASTI (Publik, Auth, Portal, Admin, Media)
│   └── api.php                         # Endpoint API bawaan template (rate-limited)
├── tests/Feature/HimastiSrsTest.php    # Suite uji regresi utama (5 test, 219 assertions)
└── docs/                               # Dokumentasi serah terima proyek ini
```

> **Catatan File Legacy:** Terdapat beberapa controller/model sisa template starter awal di `app/Http/Controllers/Admin/`, `Auth/`, `App/`, dan `Public/` (mis. `Division`, `News`, `Event`). **Yang aktif dipakai aplikasi HIMASTI saat ini adalah seluruh kode di bawah namespace `App\Http\Controllers\Himasti\*` dan tabel-tabel Bahasa Indonesia di bawah.**

---

## 3. Skema Database & Relasi Utama (32 Tabel HIMASTI)

### 3.1 Organisasi & Pengaturan
- `periode` (1) → (N) `divisi`, `pengurus`, `periode_oprec`
- `divisi` (1) → (N) `pengurus`, `program_kerja`, `event`, `berita`, `album_galeri`, `akun_pengurus`
- `pengaturan_situs` (profil situs, visi, misi, logo, nomor WA store)
- `site_settings` (key-value kontak resmi, alamat, telepon, media sosial, link prodi — di-cache `himasti_site_settings_map`)
- `banner` (banner beranda)
- `mitra_partner` (logo sponsor & media partner aktif)

### 3.2 Keanggotaan, Akun & Audit
- `kelas` (master 8 kelas `11IF1`–`14IF2`) (1) → (N) `anggota`, `pembayaran_kas_kelas`
- `anggota` (NIM, status `Aktif` / `Tidak Aktif` / `Alumni`, prodi, kelas_id) (1) → (N) `pendaftaran_event`, `pendaftar_oprec`, `aspirasi`, `bank_soal`, `permintaan_tutor`, `prestasi`
- `akun_pengurus` (peran RBAC, status, `gagal_login`, `dikunci_sampai`, `divisi_id`) (1) → (N) `berita`, `tanggapan_aspirasi`, `log_aktivitas`
- `log_aktivitas` (riwayat aksi pengurus per modul)

### 3.3 Kegiatan, Publikasi & Layanan
- `program_kerja` (milik `divisi`, punya proposal/LPJ & status tinjauan)
- `event` (milik `divisi`) (1) → (N) `pendaftaran_event` (nomor pendaftaran, status, bukti bayar)
- `berita` (milik `divisi` & `akun_pengurus`)
- `album_galeri` (milik `divisi`) (1) → (N) `foto_galeri`
- `periode_oprec` (1) → (N) `pendaftar_oprec`
- `aspirasi` (milik `anggota`) (1) → (N) `tanggapan_aspirasi`
- `produk` (katalog HIMASTI Store)
- `pemira` (1) → (N) `kandidat`
- `bank_soal`, `permintaan_tutor`, `kalender_akademik`, `prestasi`, `kerja_sama`

### 3.4 Keuangan & Uang Kas per Kelas
- `transaksi_keuangan` (pemasukan & pengeluaran organisasi)
- `periode_kas` (bulan, tahun, nominal per kelas) (1) → (N) `pembayaran_kas_kelas`
- `pembayaran_kas_kelas` (terhubung ke `kelas`, `periode_kas`, dan `transaksi_keuangan` agar sinkron otomatis)

---

## 4. Daftar Endpoint API & Rute Utama
- **API (`routes/api.php`, prefix `/api`):**
  - `GET /api/test-limit` — Cek rate limit (`throttle:req-limit`).
  - `POST /api/fetch-users` — Endpoint template (middleware `api.check.auth`).
- **Web Routes (`routes/web.php`):**
  - **Publik:** `/`, `/tentang`, `/anggota`, `/divisi/bph`, `/divisi/{divisi}`, `/proker`, `/proker/{proker}`, `/event`, `/event/{event}`, `POST /event/{event}/daftar`, `/event/cek-status`, `POST /pendaftaran-event/{pendaftaran}/bukti-bayar`, `/berita`, `/berita/{berita}`, `/galeri`, `/galeri/{album}`, `/store`, `/store/{produk}`, `/prestasi`, `/pemira`, `/kalender`, `/keuangan`, `/oprec`, `/aspirasi`, `/akademik`, `/akademik/study-club/{slug}`, `/akademik/beasiswa-magang`, `/kontak`, `/kerja-sama`, `/kerja-sama/{kategori}`, `POST /kerja-sama`, `/media/{path}`.
  - **Auth:** `/login`, `POST /login/anggota`, `POST /login/pengurus`, `POST /logout`, `/login-gagal`, `/login-dikunci`, `/session-expired`, `/akses-ditolak`.
  - **File Privat:** `/file/bank-soal/{bankSoal}`, `/file/proker/{proker}/{jenis}`, `/file/bukti-bayar/{pendaftaran}`, `/file/keuangan/{transaksi}`, `/file/prestasi/{prestasi}`.
  - **Portal Anggota (`/portal/*`, middleware `anggota.auth`):** `dashboard`, `profil`, `event-saya`, `aspirasi`, `oprec`, `akademik`, `prestasi`.
  - **Panel Pengurus (`/admin/*`, middleware `pengurus.access:<modul>`):** 19 grup modul sesuai matriks RBAC di `AkunPengurus::bolehAkses()`.
