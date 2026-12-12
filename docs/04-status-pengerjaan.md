# Status Pengerjaan — Website HIMASTI IT Del

## 1. Fitur yang SUDAH Selesai & Terverifikasi
Seluruh pengujian otomatis pada `tests/Feature/HimastiSrsTest.php` lulus (`5 passed, 219 assertions`) dan seluruh halaman publik merespons `HTTP 200` pada PostgreSQL (`db_himasti`):

1. **Navbar & Footer 1:1 Figma** (`PublicLayout.jsx`, `himasti.css`, `SiteSetting`)
   - Floating white pill 6 menu + dropdown 2 baris, logo non-klik, tombol `Masuk`/akun terjaga, footer gelombang 2 lapis lengkap dengan 5 ikon sosmed berwarna, telepon, dan tautan `Situs Prodi Informatika ↗`.
2. **Beranda & Mitra Partner** (`Beranda.jsx`, `MitraPartner.php`, `Admin/KerjaSama.jsx`)
   - Hero split light/navy, Showcase Media + sambutan Ketua, carousel Divisi/Event/Berita, serta CRUD Mitra & Media Partner khusus BPH & Super Admin.
3. **Tentang, Kabinet, 7 Halaman Divisi & Direktori Anggota/Alumni** (`Tentang.jsx`, `DivisiDetail.jsx`, `AnggotaAlumni.jsx`, `KabinetLengkapSeeder.php`)
   - Sub-tab 4 item (`Profil & LPJ | Kabinet | Divisi | Anggota & Alumni`), 3 periode kabinet terisi konsisten (`2025/2026`, `2024/2025`, `2023/2024`), 7 halaman divisi resmi dengan grid 8 pengurus, dan direktori anggota/alumni 1:1 Figma.
4. **Kegiatan (Program Kerja, Event, Event Detail, Kalender Akademik)** (`Proker.jsx`, `Event.jsx`, `EventDetail.jsx`, `Kalender.jsx`)
   - Sub-tab 3 item (`Program Kerja | Event | Kalender Akademik`), 10 filter proker, 4 Agenda Mendatang + 11 Semua Event, Event Detail 1:1 dengan hitung mundur live, formulir pendaftaran 3 langkah, dan cek status inline.
5. **Kabar (Berita, Galeri, Prestasi, Keuangan)** (`Berita.jsx`, `Galeri.jsx`, `Prestasi.jsx`, `Keuangan.jsx`)
   - Sub-tab 4 item (`Berita | Galeri | Prestasi | Keuangan`), Sorotan + 6 kartu berita, 9 album galeri (3×3), Hall of Fame Prestasi (terhubung 175+ data terverifikasi di PostgreSQL), dan pembatasan halaman `/keuangan` (publik hanya melihat Ringkasan Keuangan; rincian Kas per Kelas, Matriks & Transaksi hanya tampil untuk Anggota/Pengurus yang login).
6. **Layanan (Oprec, Aspirasi, Pemira, Store, Detail Produk, Pusat Akademik + Detail Study Club & Beasiswa)** (`Oprec.jsx`, `Aspirasi.jsx`, `Pemira.jsx`, `Store.jsx`, `ProdukDetail.jsx`, `Akademik.jsx`, `StudyClubDetail.jsx`, `BeasiswaMagang.jsx`)
   - Sub-tab 5 item Layanan, halaman publik baru `/aspirasi` & `/akademik`, detail Study Club & Info Beasiswa/Magang, serta katalog Store 6 produk + detail produk.
7. **Kontak & Kolaborasi + 3 Halaman Detail** (`Kontak.jsx`, `KerjaSama.jsx`, `KolaborasiDetail.jsx`)
   - Sub-tab 2 item (`Kontak | Kolaborasi`), halaman publik `/kontak` dari `site_settings`, dan 3 halaman detail (`/kerja-sama/sponsorship`, `/kerja-sama/media-partner`, `/kerja-sama/studi-banding`).
8. **Login, Logout & RBAC** (`Auth/Login.jsx`, `Auth/Forbidden.jsx`, `AuthController.php`, `AkunPengurus.php`, `EnsurePengurusAccess.php`, `EnsureAnggotaAuthenticated.php`)
   - Tampilan Login split navy/putih 1:1 Figma, lockout 15 menit setelah 5× gagal, pembatasan Anggota Aktif, dan RBAC 6 peran pengurus pada 19 modul admin.

---

## 2. Fitur yang SEDANG Dikerjakan / Setengah Jadi
- **Pengisian Data Riil Organisasi:** Nama pengurus periode arsip (`2024/2025`, `2023/2024`), foto dokumentasi/poster/produk/paslon, daftar sponsor/media partner/studi banding IT Del & HIMASTI, serta info Study Club & Beasiswa/Magang masih sebagian menggunakan data seeder/placeholder sampai tim menginput data asli via Panel Pengurus.
- **Tampilan Detail Berita (`BeritaDetail.jsx`), Detail Galeri (`GaleriDetail.jsx`), Detail Proker (`ProkerDetail.jsx`), dan Kalender (`Kalender.jsx`):** Sudah fungsional, namun belum dibandingkan 1:1 dengan screenshot Figma khusus halaman tersebut.

---

## 3. Fitur yang BELUM Dikerjakan (Urut Prioritas Tertinggi)
1. **[Prioritas 1] Penyelarasan Visual 1:1 Portal Anggota (`/portal/*`) & Panel Pengurus (`/admin/*`) dengan Figma** — Seluruh fungsi backend & CRUD sudah jalan, tinggal penyesuaian estetika bila tim menginginkan tampilan 1:1 Figma pada halaman internal.
2. **[Prioritas 2] Pengelolaan Dinamis Data Study Club, Info Beasiswa & Magang, dan Daftar Studi Banding di Panel Pengurus** — Saat ini data detail Study Club (`/akademik/study-club/{slug}`), Beasiswa/Magang (`/akademik/beasiswa-magang`), dan daftar Studi Banding (`/kerja-sama/studi-banding`) masih bersumber dari array di `PublicController.php`; perlu tabel/CRUD admin bila ingin bisa diedit tanpa ubah kode.
3. **[Prioritas 3] Integrasi SSO / SDI Kampus IT Del Produksi** — Saat ini `AuthController::loginAnggota()` memakai direktori lokal + tabel `anggota`; integrasi OAuth/SSO resmi kampus (`SSO_CLIENT_ID`, `SSO_AUTHORIZATION_URL`, dll.) statusnya **BELUM DIKETAHUI** kapan kredensial kampus tersedia.
4. **[Prioritas 4] Pembersihan File Legacy Starter Template** — Beberapa controller/model sisa template awal (`Division`, `News`, `Event`, `Auth\AuthController`, `HakAksesController`) masih ada di folder `app/` meskipun tidak dirutekan di `routes/web.php`.

---

## 4. Bug atau Masalah yang Sudah Diketahui
- **Produk Uji Bernama `"b"` di Database Lokal:** Di tabel `produk` lokal (`db_himasti`) masih ada 1 record lama dengan nama `"b"` (ID 5) sisa pengujian; dapat dihapus/diedit langsung melalui `/admin/merchandise`.
- **Cache `site_settings`:** Perubahan langsung di PostgreSQL pada tabel `site_settings` tidak langsung tampil sebelum menjalankan `php artisan cache:clear` (atau menyimpan lewat form `/admin/pengaturan-kontak` yang memanggil `SiteSetting::clearCache()`).
- **Relasi `EventKegiatan::pendaftaran()`:** Model `EventKegiatan` tidak memiliki method relasi `pendaftaran()`; jangan gunakan `withCount('pendaftaran')` (gunakan `serializeEvent()` di `PublicController` yang menghitung dari `kuota - sisaKuota()`).
- **Peta Lokasi `/kontak`:** Saat ini masih berupa kotak placeholder `Peta Institut Teknologi Del` persis seperti Figma (belum menanamkan embed Google Maps/Leaflet).

---

## 5. Keputusan Penting & Alasannya
1. **Memisahkan Halaman Publik `/aspirasi`, `/akademik`, dan `/kontak` dari `/portal/*` dan `/kerja-sama`:** Agar sesuai 1:1 dengan desain Figma di mana pengunjung publik dapat melihat rekap aspirasi anonim, katalog bank soal/study club, dan kontak tanpa dipaksa login terlebih dahulu, sambil tetap menjaga aksi privat di `/portal/*`.
2. **Pembatasan Tampilan `/keuangan` di Frontend (`Keuangan.jsx`):** Rincian Kas per Kelas, Matriks Rekap, dan Riwayat Transaksi disembunyikan dari publik (hanya tampil untuk Anggota/Pengurus login), namun props controller tetap dipertahankan agar kompatibel dengan kontrak uji `HimastiSrsTest`.
3. **Menjaga 2 Direktori Tersinkronisasi:** Direktori utama (`C:\Users\Yogitrim\Videos\himasti-reengineered`) selalu disinkronkan ke mirror (`C:\Users\Yogitrim\Documents\ERWIN\HIMASTI_Project\himasti-reengineered`) via `robocopy /MIR`.
4. **Seeder Idempoten (`KabinetLengkapSeeder.php`):** Semua data pelengkap (periode, pengurus, proker, event, berita, galeri, aspirasi, produk) diletakkan di seeder idempoten dengan `firstOrCreate` agar aman dijalankan ulang tanpa menimpa data yang sudah diinput admin.
