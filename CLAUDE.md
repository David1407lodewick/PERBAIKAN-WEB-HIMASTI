# CLAUDE.md — Website HIMASTI IT Del

## Tujuan Proyek
Portal resmi **HIMASTI Institut Teknologi Del** (S1 Informatika) mencakup Website Publik (selaras 1:1 Figma), Portal Anggota Aktif (`/portal/*`), dan Panel Pengurus berbasis RBAC (`/admin/*`). Dokumentasi lengkap ada di folder `docs/00`–`docs/05`.

## Teknologi Utama
- Backend: PHP `^8.2`, Laravel `^12.0`, Inertia.js `^2.0`, PhpSpreadsheet `^5.2`, PostgreSQL (`db_himasti`).
- Frontend: React `^19.2`, Vite `^7.2`, Tailwind CSS `^4.1`, `lucide-react`, custom CSS di `resources/css/himasti.css`.
- Testing: PHPUnit `^11.5` (`php artisan test --filter=HimastiSrsTest`, pakai SQLite `:memory:`).

## Struktur Folder Aktif
- `app/Http/Controllers/Himasti/`: `PublicController`, `AuthController`, `MemberPortalController`, `AdminPanelController`, `FileDownloadController`. (Abaikan controller legacy di luar folder `Himasti/`.)
- `app/Http/Middleware/`: `EnsureAnggotaAuthenticated` (`anggota.auth`), `EnsurePengurusAccess` (`pengurus.access:<modul>`), `HandleInertiaRequests`.
- `app/Models/`: Model tabel Bahasa Indonesia (`AkunPengurus` memegang matriks RBAC `bolehAkses()`).
- `resources/js/pages/himasti/`: `Public/` (27 halaman), `Auth/` (2), `Member/` (7), `Admin/` (19).
- `resources/js/himasti/layouts/`: `PublicLayout.jsx`, `MemberLayout.jsx`, `AdminLayout.jsx`.
- `database/seeders/KabinetLengkapSeeder.php`: Seeder idempoten data publik.

## Aturan Kode & Penamaan
- Bahasa UI & respons ke pengguna: **Bahasa Indonesia**.
- CSS komponen Figma baru memakai prefix `.figma-*` di `resources/css/himasti.css`; wajib jalankan `npm run build` setelah mengubah file JSX/CSS.
- Setelah mengubah `site_settings` langsung di DB, wajib jalankan `php artisan cache:clear`.
- Setiap perubahan di `C:\Users\Yogitrim\Videos\himasti-reengineered` disinkronkan ke mirror `C:\Users\Yogitrim\Documents\ERWIN\HIMASTI_Project\himasti-reengineered`.

## Hal yang TIDAK BOLEH Diubah
- Jangan mengubah `.env` (`DB_CONNECTION=pgsql`, `ASSET_URL` kosong di lokal) dan jangan pernah menulis kredensial/kode teknis SRS (`UC-`, `BR-`, `MOD-`, `Layar`, `SRS`) di UI.
- Jangan membuat logo kiri Navbar menjadi tautan klik, jangan mengubah tombol `Masuk`/Akun di kanan Navbar, dan jangan merusak RBAC atau meruntuhkan `HimastiSrsTest` (5 passed, 219 assertions).
- Jangan memanggil `EventKegiatan::withCount('pendaftaran')` (relasi tidak ada; pakai `serializeEvent()`).
- Di `/keuangan`, rincian Kas per Kelas, Matriks, dan Transaksi **wajib** tetap tersembunyi bagi tamu (hanya tampil untuk Anggota/Pengurus login).

## Tugas Berikutnya
1. Verifikasi & selaraskan tampilan visual Portal Anggota (`/portal/*`) dan Panel Pengurus (`/admin/*`) terhadap Figma bila diminta.
2. Buat CRUD dinamis untuk Study Club, Info Beasiswa & Magang, dan Studi Banding (saat ini masih statis di `PublicController.php`).
3. Bersihkan data uji lama (mis. produk bernama `"b"`) dan isi data riil organisasi melalui Panel Pengurus.
4. Integrasikan SSO/SDI resmi kampus IT Del saat kredensial produksi tersedia.
