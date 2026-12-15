# Desain dan UI — Website HIMASTI IT Del

> **Catatan Referensi Figma:** Prototipe acuan adalah berkas Figma *"HIMASTI – Prototipe 31 Halaman (23 Modul sesuai Excel)"* (`figma.com/design/ruKDAP2DCK5uDsHVPrUaUV/...`). Seluruh spesifikasi di bawah bersumber dari screenshot Figma yang diberikan selama pengerjaan dan kode CSS/React aktual di proyek ini; untuk halaman admin/portal yang belum sempat dibandingkan screenshot-nya, ditandai *(dari ingatan / belum dibandingkan 1:1 dengan Figma, perlu diverifikasi)*.

---

## 1. Design Tokens (Warna, Tipografi, Gaya)
Seluruh token utama berada di `resources/css/himasti.css`:

### 1.1 Palet Warna
- **Navy Utama (`--ink`):** `#0F1B4C` / `#0D1B4C` (heading, footer, panel kiri login)
- **Biru Navy Sekunder (`--ink-2`, `--ink-card`):** `#1E3A6E`, `#26427A`
- **Biru Aksi / Primary (`--primary`, `--accent`):** `#2F5B96` / gradasi tombol glossy `linear-gradient(180deg, #527BC0 0%, #24457F 100%)`
- **Biru Muda Banner & Gelombang:** `#F5F9FF` → `#E4F0FD` → `#CFE0F5` + gelombang navy `#6D95CE` → `#355F9F` → `#162D68`
- **Canvas Publik (`--bg`):** `#F6F7FB` / `#FAFBFD` dengan dekorasi 2 lingkaran biru lembut (`#DCE8F8`)
- **Canvas Admin (`--bg-admin`):** `#F4F6FF`
- **Aksen Kuning (`--gold`):** `#FFD23F` / `#F4CE47` (khusus aksen dekorasi/ikon kecil, bukan tombol CTA utama)
- **Border Pill Gradasi (Filter & CTA Outline):** `linear-gradient(90deg, #3B82F6 0%, #A855F7 100%)`
- **Status Badge:**
  - Sukses / Aktif / Selesai / Ready: latar `#DCFCE7`, teks `#15803D` / `#166534`
  - Peringatan / Diproses / Direncanakan / Habis: latar `#FEF3C7`, teks `#B45309` / `#92400E`
  - Info / Berjalan / Diterima / Alumni: latar `#DBEAFE` / `#E8F0FD`, teks `#1D4ED8` / `#1E3A6E`
  - Bahaya / Ditolak: latar `#FEE4E2`, teks `#B42318`

### 1.2 Tipografi
- **Heading (`--display`):** `Nunito` (700, 800, 900)
- **Body (`--font`):** `Plus Jakarta Sans` (400, 500, 600, 700, 800)
- **Monospace:** `JetBrains Mono` (500, 600)

### 1.3 Aturan Tampilan & Responsivitas
- **Navbar Publik (`PublicLayout.jsx`):** Floating white pill dengan 3 kolom grid:
  - Kiri: Logo HIMASTI (`S1 Informatika · IT Del`) — **sengaja non-klik** agar tidak redundan dengan menu `Beranda`.
  - Tengah: 6 menu (`Beranda`, `Tentang ▾`, `Kegiatan ▾`, `Kabar ▾`, `Layanan ▾`, `Kontak ▾`). Dropdown 2 baris terbuka saat hover pada ikon panah (`chevron`) atau klik tombol menu.
  - Kanan: Tombol `Masuk` (atau dropdown akun bila sudah login) — **tidak boleh diubah** tanpa instruksi.
- **Footer Publik (`PublicLayout.jsx`):** Gelombang 2 lapis (`#5A77AC` + `#0E1D4C`), kotak logo putih, `Institut Teknologi Del`, `Sekretariat`, 5 ikon media sosial berwarna (Instagram, TikTok, YouTube, LinkedIn, Email), `Telepon`, 3 kolom tautan (`Himpunan` 5 tautan, `Layanan Anggota` 4 tautan, `Kerja Sama` 4 tautan termasuk `Situs Prodi Informatika ↗`), dan 1 baris hak cipta.
- **Responsif:** Breakpoint utama di `640px`, `720px`, `820px`, `900px`, `1040px`, dan `1120px`; tabel membungkus `overflowX: auto`.

---

## 2. Daftar Halaman & Komponen UI

### 2.1 Halaman Publik (`resources/js/pages/himasti/Public/`)
| Halaman | Route | File Komponen | Fungsi & Ringkasan UI |
| :--- | :--- | :--- | :--- |
| Beranda | `/` | `Beranda.jsx` | Hero split light/navy + CTA `Kenali Himasti`, Showcase Media + kutipan Ketua, carousel Divisi (7), Event, Berita, dan Mitra & Media Partner. |
| Tentang (Profil & LPJ / Kabinet) | `/tentang`, `/tentang#pengurus` | `Tentang.jsx` | Pill switcher 4 tab (`Profil & LPJ \| Kabinet \| Divisi \| Anggota & Alumni`), Sejarah, Visi-Misi, LPJ, serta Kabinet (6 BPH, 6 Divisi + 3 proker, 4 MPH, 3 Arsip). |
| Detail Divisi (7 Halaman) | `/divisi/bph`, `/divisi/{id}` | `DivisiDetail.jsx` | Banner aksen teal, Kepala/Wakil/jumlah proker, Fungsi & Tujuan, Bagian divisi, grid 2×4 (8 pengurus), Proker Divisi, pill Divisi lain. |
| Anggota & Alumni | `/anggota` | `AnggotaAlumni.jsx` | 4 KPI status, bar filter 4 status + pencarian, grid 3 kolom kartu anggota & alumni. |
| Program Kerja | `/proker` | `Proker.jsx` | Pill switcher 3 tab (`Program Kerja \| Event \| Kalender Akademik`), input cari, 10 filter pill, grid 3 kolom kartu proker. |
| Detail Program Kerja | `/proker/{id}` | `ProkerDetail.jsx` | Rincian program kerja & dokumentasi. |
| Event HIMASTI | `/event` | `Event.jsx` | Sub-tab 3 item di dalam banner, Agenda Mendatang (4 kolom + `Lihat kalender →`), Semua Event (grid 3 kolom). |
| Detail Event | `/event/{id}` | `EventDetail.jsx` | Hero + hitung mundur live, 4 kartu Cabang Lomba, Formulir Pendaftaran 3 langkah, Cek Status inline, 6 badge Sponsor. |
| Cek Status Event | `/event/cek-status` | `EventStatus.jsx` | Halaman cek status pendaftaran & unggah bukti bayar event berbayar. |
| Kalender Akademik | `/kalender` | `Kalender.jsx` | Sub-tab 3 item Kegiatan, kalender interaktif bulanan/mingguan, tabel agenda akademik. |
| Berita (Kabar) | `/berita` | `Berita.jsx` | Pill switcher 4 tab (`Berita \| Galeri \| Prestasi \| Keuangan`), kartu Sorotan 50/50, cari + 4 pill kategori, grid 3 kolom, 2 pill bawah (`Galeri foto`, `Prestasi Mahasiswa`). |
| Detail Berita | `/berita/{id}` | `BeritaDetail.jsx` | Isi lengkap artikel + sidebar berita lainnya. |
| Galeri | `/galeri` | `Galeri.jsx` | Pill switcher 4 tab Kabar, grid 3×3 kartu album foto (judul + tahun). |
| Detail Galeri | `/galeri/{id}` | `GaleriDetail.jsx` | Daftar foto album + modal lightbox. |
| Prestasi (Hall of Fame) | `/prestasi` | `Prestasi.jsx` | Pill switcher 4 tab Kabar, tombol Lapor Prestasi, 5 filter tingkat, grid 3×2 kartu Hall of Fame. |
| Keuangan | `/keuangan` | `Keuangan.jsx` | Pill switcher 4 tab Kabar, Ringkasan Keuangan (publik); Status Kas per Kelas, Matriks & Riwayat Transaksi (khusus login). |
| Open Recruitment | `/oprec` | `Oprec.jsx` | Hero + sub-tab 5 item Layanan + poster oprec, 8 kartu divisi (4×2), 2 kartu `Syarat` & `Yang kamu dapatkan`. |
| Kotak Aspirasi | `/aspirasi` | `Aspirasi.jsx` | Sub-tab 5 item Layanan, kartu CTA masuk anggota, tabel 5 kolom Rekap Aspirasi Publik + catatan ringkasan. |
| PEMIRA | `/pemira` | `Pemira.jsx` | Sub-tab 5 item Layanan, 2 kartu Paslon (`01`, `02`) + toggle Misi, kartu tabel `Hasil`. |
| HIMASTI Store | `/store` | `Store.jsx` | Sub-tab 5 item Layanan, tombol Size chart, carousel Sorotan Produk, filter 3 pill + grid 3×2 Katalog Lengkap. |
| Detail Produk | `/store/{id}` | `ProdukDetail.jsx` | Banner `Detail Produk` + kartu tunggal foto, varian, deskripsi, tombol Kembali & WhatsApp. |
| Pusat Akademik | `/akademik` | `Akademik.jsx` | Sub-tab 5 item Layanan, tabel Bank Soal & Materi (8 MK + cari + semester), 6 kartu Study Club, Info Beasiswa & Magang, Kalender Informatika 7 kolom. |
| Detail Study Club | `/akademik/study-club/{slug}` | `StudyClubDetail.jsx` | Kartu detail jadwal, mentor, deskripsi, dan 3 baris materi/repo. |
| Info Beasiswa & Magang | `/akademik/beasiswa-magang` | `BeasiswaMagang.jsx` | Kartu daftar 4 info beasiswa & magang. |
| Kontak | `/kontak` | `Kontak.jsx` | Pill switcher 2 tab (`Kontak \| Kolaborasi`), kartu `Kontak Institut Teknologi Del`, kotak `Peta Institut Teknologi Del`. |
| Kolaborasi & Kerja Sama | `/kerja-sama` | `KerjaSama.jsx` | Pill switcher 2 tab, 3 kartu (`Sponsorship`, `Media Partner`, `Studi Banding & Kunjungan`). |
| Detail Kolaborasi (3 Halaman) | `/kerja-sama/{kategori}` | `KolaborasiDetail.jsx` | 2 seksi × 3 kartu (IT Del & HIMASTI) + tombol `Kembali ke Kolaborasi` & `Hubungi Kami`. |

### 2.2 Autentikasi, Portal Anggota & Panel Pengurus
- **Auth (`resources/js/pages/himasti/Auth/`):** `Login.jsx` (split navy/putih persis Figma 1:1), `Forbidden.jsx` (403).
- **Portal Anggota (`resources/js/pages/himasti/Member/`):** `Dashboard.jsx`, `Profil.jsx`, `EventSaya.jsx`, `Aspirasi.jsx`, `Oprec.jsx`, `Akademik.jsx`, `Prestasi.jsx` *(layout fungsional `MemberLayout.jsx`, belum dibandingkan 1:1 dengan Figma — perlu diverifikasi)*.
- **Panel Pengurus (`resources/js/pages/himasti/Admin/`):** 19 halaman modul (`Dashboard`, `ProfilKepengurusan`, `Anggota`, `Proker`, `Event`, `VerifikasiBayar`, `BeritaGaleri`, `Oprec`, `Merchandise`, `Akademik`, `Prestasi`, `KerjaSama`, `Keuangan`, `Pemira`, `Aspirasi`, `AkunPengurus`, `PengaturanKontak`, `PengaturanSitus`, `LogAktivitas`) *(layout fungsional `AdminLayout.jsx`, belum dibandingkan 1:1 dengan Figma — perlu diverifikasi)*.

---

## 3. Alur Navigasi Utama
- **Beranda** → `/`
- **Tentang ▾** → `Profil & LPJ` (`/tentang`) | `Kabinet` (`/tentang#pengurus`) | `Divisi` (`/divisi/bph`) | `Anggota & Alumni` (`/anggota`)
- **Kegiatan ▾** → `Program Kerja` (`/proker`) | `Event` (`/event` → `/event/{id}`) | `Kalender Akademik` (`/kalender`)
- **Kabar ▾** → `Berita` (`/berita` → `/berita/{id}`) | `Galeri` (`/galeri` → `/galeri/{id}`) | `Prestasi` (`/prestasi`) | `Keuangan` (`/keuangan`)
- **Layanan ▾** → `Open Recruitment` (`/oprec`) | `Aspirasi` (`/aspirasi`) | `Pemira` (`/pemira`) | `Store` (`/store` → `/store/{id}`) | `Pusat Akademik` (`/akademik` → `/akademik/study-club/{slug}` & `/akademik/beasiswa-magang`)
- **Kontak ▾** → `Kontak` (`/kontak`) | `Kolaborasi` (`/kerja-sama` → `/kerja-sama/{sponsorship|media-partner|studi-banding}`)
- **Login** → `/login` → Anggota ke `/portal/dashboard`, Pengurus ke `/admin/dashboard`.
