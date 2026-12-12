# Requirement dan Ringkasan SRS — Website HIMASTI IT Del

> **Catatan:** Sebagian rincian dokumen SRS/Excel asal tidak dibaca ulang secara langsung saat penyusunan berkas ini dan disarikan dari implementasi kode + pengujian (`tests/Feature/HimastiSrsTest.php`) serta diskusi sebelumnya *(dari ingatan, perlu diverifikasi ulang terhadap dokumen SRS/Excel resmi tim Anda)*.

---

## 1. Aktor dan Peran Pengguna
1. **Publik (Tamu / Tanpa Login):** Mengakses informasi publik organisasi, mendaftar event berstatus `Umum`, cek status pendaftaran event, melihat ringkasan keuangan, rekap aspirasi anonim, katalog HIMASTI Store, dan kontak/kolaborasi.
2. **Anggota Aktif (Mahasiswa S1 Informatika IT Del):** Masuk melalui tab **Anggota (akun SDI)**; dapat mengakses seluruh fitur `/portal/*`, mendaftar event `Anggota saja`, mengunduh/mengunggah Bank Soal, mengajukan Tutor Sebaya, mengirim Aspirasi (boleh anonim), mendaftar Open Recruitment, dan melaporkan Prestasi.
3. **Anggota Tidak Aktif & Alumni:** Terdata di direktori `/anggota`, tetapi **diblokir** dari akses `/portal/*` dan pendaftaran event khusus anggota aktif.
4. **Pengurus HIMASTI (6 Peran RBAC pada `/admin/*`):**
   - **Super Admin:** Akses penuh ke seluruh 19 modul admin.
   - **BPH:** Akses ke Profil & Kepengurusan, Data Anggota, Proker, Event, Berita & Galeri, Oprec, Merchandise, Akademik, Prestasi, Kerja Sama & Mitra Partner, Akun Pengurus, Pengaturan Kontak/Situs, dan Log Aktivitas. **Tidak boleh** mengakses Keuangan & Verifikasi Bayar.
   - **Bendahara:** Akses khusus ke **Keuangan (Transaksi + Kas per Kelas + Master Kelas)** dan **Verifikasi Bayar Event**, serta modul operasional yang diizinkan di `AkunPengurus::bolehAkses()`.
   - **Ketua Divisi:** Akses ke Proker, Event, dan Berita & Galeri. Khusus **Ketua Divisi Pendidikan** (`pengelola_akademik = true`) mendapat akses tambahan ke modul **Akademik**.
   - **Panitia Pemira:** Akses khusus ke modul **Pemira** (kandidat, perolehan suara, pengumuman hasil).
   - **MPH (Majelis Permusyawaratan Himpunan):** Akses khusus ke modul **Aspirasi** (menanggapi & memperbarui status aspirasi).

---

## 2. Requirement Fungsional (Berdasarkan Modul)

### 2.1 Website Publik & Profil Organisasi
- **2.1.1 Beranda (`/`):** Menampilkan Hero HIMASTI, Showcase Media & sambutan Ketua Himpunan, carousel Divisi (7 divisi), Event, Berita, serta daftar Mitra & Media Partner (hanya tombol `Ajukan Kerja Sama →` yang dapat diklik; logo mitra non-klik).
- **2.1.2 Tentang — Profil & LPJ (`/tentang`):** Sejarah singkat, Visi & Misi, serta dokumen Laporan Pertanggungjawaban (LPJ) kabinet sebelumnya.
- **2.1.3 Kabinet (`/tentang#pengurus`):** Pemilih periode (`2025/2026`, `2024/2025`, `2023/2024`), 6 kartu BPH, 6 kartu Divisi (masing-masing 3 proker terbaru), 4 kartu MPH, dan arsip kepengurusan.
- **2.1.4 Halaman 7 Divisi (`/divisi/bph`, `/divisi/{id}`):** Menampilkan 7 halaman resmi (`Badan Pengurus Harian`, `Pendidikan`, `Riset dan Teknologi`, `Komunikasi dan Informasi`, `Hubungan Masyarakat`, `Minat dan Bakat`, `Dana dan Usaha`), masing-masing berisi Fungsi & Tujuan, Bagian di dalam divisi, 8 pengurus divisi (grid 2×4), program kerja divisi, dan navigasi divisi lain.
- **2.1.5 Direktori Anggota & Alumni (`/anggota`):** KPI jumlah total/aktif/tidak aktif/alumni, filter status, pencarian nama/kelas/angkatan, dan daftar kartu anggota.

### 2.2 Kegiatan (Program Kerja, Event, Kalender)
- **2.2.1 Program Kerja (`/proker` & `/proker/{id}`):** Pencarian proker, 10 filter pill (divisi & status), kartu proker dengan kode divisi 2 huruf, status, dan detail dokumentasi.
- **2.2.2 Event & Pendaftaran (`/event`, `/event/{id}`, `/event/cek-status`):**
  - Daftar Agenda Mendatang (4 kartu) dan Semua Event (grid 3 kolom).
  - Halaman Event Detail menampilkan hitung mundur penutupan, Cabang Lomba, Formulir Pendaftaran 3 langkah (`POST /event/{id}/daftar`), Cek Status Pendaftaran inline (`nomor` + `email`), dan daftar sponsor.
  - Event berbayar mewajibkan unggah bukti pembayaran (`POST /pendaftaran-event/{id}/bukti-bayar`, maks 2 MB: JPG/PNG/WEBP/PDF) untuk diverifikasi Bendahara.
- **2.2.3 Kalender Akademik & Kegiatan (`/kalender`):** Tampilan bulanan dan mingguan yang menggabungkan jadwal akademik dan event HIMASTI.

### 2.3 Kabar (Berita, Galeri, Prestasi, Keuangan)
- **2.3.1 Berita (`/berita`, `/berita/{id}`):** Kartu Sorotan utama, pencarian + filter kategori (`Semua`, `Berita`, `Artikel`, `Info Lomba`), grid 3 kolom, dan detail artikel.
- **2.3.2 Galeri (`/galeri`, `/galeri/{id}`):** Grid album foto 3×3 dan halaman detail foto dengan lightbox perbesar.
- **2.3.3 Prestasi / Hall of Fame (`/prestasi`):** Tampilan kartu Hall of Fame terverifikasi dengan filter tingkat (`Semua`, `Internasional`, `Nasional`, `Regional`, `Internal`) dan tombol lapor prestasi.
- **2.3.4 Transparansi Keuangan (`/keuangan`):**
  - **Publik (belum login):** Hanya melihat banner dan **Ringkasan Keuangan** (filter bulan, Total Pemasukan, Total Pengeluaran, Sisa Saldo).
  - **Anggota / Pengurus (sudah login):** Dapat melihat Status Pembayaran Uang Kas per Kelas, Matriks Rekap Bulanan, dan Riwayat Transaksi Ringkas (tanpa nota internal dan tanpa data individu anggota).

### 2.4 Layanan (Oprec, Aspirasi, Pemira, Store, Pusat Akademik)
- **2.4.1 Open Recruitment (`/oprec` & `/portal/oprec`):** Informasi 8 bidang lowongan, syarat, manfaat, dan pendaftaran pengurus melalui Portal Anggota.
- **2.4.2 Kotak Aspirasi (`/aspirasi` & `/portal/aspirasi`):** Rekap aspirasi publik (anonim, 5 kolom + ringkasan) dan pengiriman aspirasi khusus anggota aktif (bisa memilih anonim).
- **2.4.3 PEMIRA (`/pemira`):** Informasi pasangan calon, visi/misi, dan tabel hasil resmi (hanya tampil angka setelah Panitia Pemira mengumumkan hasil; pemungutan suara dilakukan di luar website).
- **2.4.4 HIMASTI Store (`/store` & `/store/{id}`):** Carousel Sorotan Produk, panduan Size Chart, filter ketersediaan, katalog lengkap, dan pemesanan langsung melalui tautan WhatsApp (`wa.me/`, tanpa keranjang belanja).
- **2.4.5 Pusat Akademik (`/akademik`, `/akademik/study-club/{slug}`, `/akademik/beasiswa-magang`, `/portal/akademik`):** Daftar Bank Soal & Materi (unduh khusus anggota aktif), 6 Study Club + halaman detail, Info Beasiswa & Magang + halaman detail, serta Kalender Informatika.

### 2.5 Kontak & Kolaborasi
- **2.5.1 Kontak (`/kontak`):** Alamat sekretariat, jam buka, email, Instagram, narahubung (dari `site_settings`), dan area peta IT Del.
- **2.5.2 Kolaborasi (`/kerja-sama`, `/kerja-sama/{sponsorship|media-partner|studi-banding}`):** 3 kartu kolaborasi dan 3 halaman detail sponsor/media partner/studi banding (terhubung dengan tabel `mitra_partner`).

### 2.6 Autentikasi & Hak Akses
- **2.6.1 Login Anggota (`POST /login/anggota`):** Menggunakan NIM/email SDI + kata sandi. Hanya mahasiswa Prodi `Informatika` berstatus `Aktif` yang diizinkan masuk.
- **2.6.2 Login Pengurus (`POST /login/pengurus`):** Menggunakan username + kata sandi (`Hash::check`). Akun terkunci otomatis **15 menit** setelah **5 kali gagal login berturut-turut**.
- **2.6.3 Logout (`POST /logout`):** Menghapus sesi `anggota_id` & `pengurus_id`, membatalkan sesi, regenerasi token CSRF, dan mencatat log aktivitas pengurus.
- **2.6.4 Penegakan RBAC Server-Side:** Ditegakkan melalui middleware `EnsurePengurusAccess` (`pengurus.access:<modul>`) dan `EnsureAnggotaAuthenticated` (`anggota.auth`); akses ilegal mengembalikan `HTTP 403` (`Auth/Forbidden.jsx`).

---

## 3. Aturan Bisnis Penting
1. **Sinkronisasi Uang Kas per Kelas:** Pembayaran kas dicatat per kelas (8 kelas master `11IF1`–`14IF2`), bukan per individu. Menandai kelas *Sudah Bayar* otomatis membuat transaksi pemasukan (tanpa duplikasi bila ditandai ulang); pembatalan otomatis menghapus transaksi terkait.
2. **Keamanan Data Publik:** Halaman publik tidak boleh membocorkan NIM, data pribadi pengirim aspirasi anonim, nota/bukti keuangan internal, kode teknis SRS (`UC-`, `BR-`, `MOD-`, `Layar`, `SRS`), maupun kredensial uji.
3. **Kuota & Duplikasi Event:** Pendaftaran event memakai transaksi database + `lockForUpdate()` untuk mencegah kelebihan kuota dan duplikasi email/NIM pada event yang sama.
4. **Manajemen Mitra & Media Partner:** Upload/ganti logo/toggle/hapus mitra di `/admin/kerja-sama` hanya boleh dilakukan oleh **BPH** dan **Super Admin** (peran lain ditolak `403`).
5. **Unduhan Berkas Privat:** Berkas bank soal, proposal/LPJ proker, bukti bayar event, bukti keuangan, dan bukti prestasi dilayani melalui `FileDownloadController` dengan validasi otorisasi (tidak diakses langsung dari `public/`).

---

## 4. Requirement Non-Fungsional
- **Responsif:** Tampilan harus rapi di desktop, tablet, dan mobile (grid adaptif 1/2/3/4 kolom + menu mobile).
- **Keamanan:** Proteksi CSRF bawaan Laravel, hashing kata sandi Bcrypt, lockout login pengurus 5× gagal / 15 menit, validasi MIME & ukuran unggahan gambar/berkas, serta RBAC server-side.
- **Kinerja & Cache:** `site_settings` di-cache (`himasti_site_settings_map`, TTL 3600 detik); wajib memanggil `SiteSetting::clearCache()` atau `php artisan cache:clear` setiap kali mengubah data langsung di database.
- **Keterujian:** Seluruh alur bisnis kritis terverifikasi oleh pengujian otomatis `tests/Feature/HimastiSrsTest.php`.
