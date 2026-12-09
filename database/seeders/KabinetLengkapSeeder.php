<?php

namespace Database\Seeders;

use App\Models\AkunPengurus;
use App\Models\AlbumGaleri;
use App\Models\Anggota;
use App\Models\Aspirasi;
use App\Models\Berita;
use App\Models\Divisi;
use App\Models\EventKegiatan;
use App\Models\Pengurus;
use App\Models\Periode;
use App\Models\Produk;
use App\Models\ProgramKerja;
use App\Models\TanggapanAspirasi;
use Illuminate\Database\Seeder;

class KabinetLengkapSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil 1 periode utama per tahun (hindari duplikat periode kosong)
        $periodes = Periode::withCount(['divisi', 'pengurus'])
            ->orderByDesc('aktif')
            ->orderByDesc('tahun_mulai')
            ->orderByDesc('divisi_count')
            ->orderByDesc('pengurus_count')
            ->orderBy('id')
            ->get()
            ->unique(fn ($p) => strtolower(trim((string) $p->nama)))
            ->values();

        foreach ($periodes as $p) {
            $this->seedPeriodeLengkap($p);
        }

        $aktif = $periodes->first(fn ($p) => $p->aktif) ?? $periodes->first();
        if ($aktif) {
            $this->seedEventLengkap($aktif);
            $this->seedBeritaLengkap($aktif);
            $this->seedGaleriLengkap($aktif);
            $this->seedAspirasiLengkap();
            $this->seedProdukLengkap();
        }
    }

    private function seedProdukLengkap(): void
    {
        if (Produk::count() >= 6) {
            return;
        }
        Produk::firstOrCreate(
            ['nama' => 'Stiker Pack Developer HIMASTI'],
            [
                'harga' => 20000,
                'deskripsi' => 'Paket 6 stiker vinyl anti air bertema Informatika & HIMASTI IT Del untuk laptop dan tumbler.',
                'status' => 'Tersedia',
            ]
        );
    }

    private function seedAspirasiLengkap(): void
    {
        $anggotaId = Anggota::orderBy('id')->value('id');
        $mphId = AkunPengurus::where('peran', 'MPH')->value('id') ?? AkunPengurus::orderBy('id')->value('id');
        if (! $anggotaId) {
            return;
        }

        $items = [
            [
                'nomor' => 'ASP-003',
                'kategori' => 'Fasilitas',
                'judul' => 'Perbaikan AC ruang kelas Gedung 7',
                'isi' => 'Mohon bantuan pengecekan AC di ruang kelas Gedung 7 lantai 2 yang kurang dingin saat perkuliahan siang.',
                'status' => 'Selesai',
                'tindak_lanjut' => 'Sudah diteruskan ke fakultas dan unit sarana; perbaikan telah dijadwalkan.',
                'dibuat_pada' => '2026-11-28 09:00:00',
            ],
            [
                'nomor' => 'ASP-004',
                'kategori' => 'Akademik',
                'judul' => 'Penyesuaian jadwal praktikum yang berbenturan',
                'isi' => 'Beberapa kelas mengalami bentrok jadwal praktikum sore dengan kegiatan pembinaan lomba.',
                'status' => 'Diproses',
                'tindak_lanjut' => 'Dibahas di forum dialog bersama program studi minggu ini.',
                'dibuat_pada' => '2026-11-25 14:30:00',
            ],
            [
                'nomor' => 'ASP-005',
                'kategori' => 'Himpunan',
                'judul' => 'Usul study club Cyber Security & CTF',
                'isi' => 'Mengusulkan pembukaan kelas belajar rutin Cyber Security untuk persiapan kompetisi CTF nasional.',
                'status' => 'Selesai',
                'tindak_lanjut' => 'Study club Cyber Security resmi dibuka mulai bulan depan bersama Divisi Riset & Teknologi.',
                'dibuat_pada' => '2026-11-20 11:15:00',
            ],
            [
                'nomor' => 'ASP-006',
                'kategori' => 'Keuangan',
                'judul' => 'Publikasi berkala laporan transparansi iuran kas',
                'isi' => 'Mohon laporan ringkas pemasukan dan pengeluaran kas himpunan dipublikasikan secara rutin tiap bulan.',
                'status' => 'Baru',
                'tindak_lanjut' => 'Laporan keuangan bulanan akan dipublikasikan secara berkala melalui portal HIMASTI.',
                'dibuat_pada' => '2026-11-18 16:00:00',
            ],
        ];

        foreach ($items as $it) {
            $asp = Aspirasi::firstOrCreate(
                ['nomor' => $it['nomor']],
                [
                    'anggota_id' => $anggotaId,
                    'kategori' => $it['kategori'],
                    'judul' => $it['judul'],
                    'isi' => $it['isi'],
                    'anonim' => true,
                    'status' => $it['status'],
                    'dibuat_pada' => $it['dibuat_pada'],
                ]
            );

            if ($mphId && $asp->tanggapan()->count() === 0) {
                TanggapanAspirasi::create([
                    'aspirasi_id' => $asp->id,
                    'akun_id' => $mphId,
                    'isi' => $it['tindak_lanjut'],
                    'dibuat_pada' => $it['dibuat_pada'],
                ]);
            }
        }
    }

    private function seedGaleriLengkap(Periode $p): void
    {
        $divs = Divisi::where('periode_id', $p->id)->get();
        $findDiv = fn (string $kw) => $divs->first(fn ($d) => str_contains(strtolower($d->nama), $kw))?->id ?? $divs->first()?->id;

        $albums = [
            ['judul' => 'Makrab Informatika', 'divisi_id' => $findDiv('pendidikan'), 'tanggal_kegiatan' => '2026-11-28'],
            ['judul' => 'Pekan IT HIMASTI', 'divisi_id' => $findDiv('riset'), 'tanggal_kegiatan' => '2026-11-20'],
            ['judul' => 'Study Club Web & Algoritma', 'divisi_id' => $findDiv('riset'), 'tanggal_kegiatan' => '2026-11-18'],
            ['judul' => 'Company Visit Industri Teknologi', 'divisi_id' => $findDiv('humas'), 'tanggal_kegiatan' => '2026-10-30'],
            ['judul' => 'Bakti Sosial Informatika', 'divisi_id' => $findDiv('humas'), 'tanggal_kegiatan' => '2026-10-18'],
            ['judul' => 'Dies Natalis HIMASTI IT Del', 'divisi_id' => $findDiv('minat'), 'tanggal_kegiatan' => '2026-10-12'],
            ['judul' => 'Informatics Cup', 'divisi_id' => $findDiv('minat'), 'tanggal_kegiatan' => '2025-12-05'],
        ];

        foreach ($albums as $alb) {
            if (! $alb['divisi_id']) {
                continue;
            }
            AlbumGaleri::firstOrCreate(
                ['judul' => $alb['judul']],
                [
                    'divisi_id' => $alb['divisi_id'],
                    'tanggal_kegiatan' => $alb['tanggal_kegiatan'],
                ]
            );
        }
    }

    private function seedBeritaLengkap(Periode $p): void
    {
        $divs = Divisi::where('periode_id', $p->id)->get();
        $findDiv = fn (string $kw) => $divs->first(fn ($d) => str_contains(strtolower($d->nama), $kw))?->id ?? $divs->first()?->id;
        $penulisId = AkunPengurus::orderBy('id')->value('id');

        $articles = [
            [
                'judul' => 'Tips Lolos Magang di Perusahaan Teknologi untuk Mahasiswa Informatika',
                'divisi_id' => $findDiv('riset'),
                'tanggal_terbit' => '2026-11-24',
                'isi' => 'Persiapan portofolio proyek perangkat lunak, latihan algoritma terstruktur, dan komunikasi teknis saat wawancara menjadi kunci utama mahasiswa S1 Informatika IT Del dalam menembus program magang di perusahaan teknologi nasional maupun global. Divisi Riset & Teknologi merangkum panduan langkah demi langkah dari pengalaman para senior dan alumni.',
            ],
            [
                'judul' => 'GEMASTIK 2026: Pendaftaran Tim Delegasi IT Del Resmi Dibuka',
                'divisi_id' => $findDiv('riset'),
                'tanggal_terbit' => '2026-11-21',
                'isi' => 'Pendaftaran seleksi internal delegasi Institut Teknologi Del untuk Pagelaran Mahasiswa Nasional Bidang Teknologi Informasi dan Komunikasi (GEMASTIK) 2026 telah dibuka. Mahasiswa S1 Informatika dapat mendaftarkan tim pada cabang Pemrograman, Keamanan Siber, Penambangan Data, Desain Pengalaman Pengguna, hingga Pengembangan Perangkat Lunak.',
            ],
            [
                'judul' => 'Kunjungan Studi Banding Himpunan Mahasiswa Informatika Antar-Kampus',
                'divisi_id' => $findDiv('humas'),
                'tanggal_terbit' => '2026-11-12',
                'isi' => 'HIMASTI IT Del menyambut kunjungan studi banding dari himpunan mahasiswa informatika mitra dalam forum diskusi tata kelola kabinet, inovasi program kerja akademik, serta kolaborasi kompetisi teknologi antar-kampus.',
            ],
            [
                'judul' => 'Hackathon Nasional 2026: Hadiah Total Puluhan Juta Rupiah',
                'divisi_id' => $findDiv('riset'),
                'tanggal_terbit' => '2026-11-05',
                'isi' => 'Kompetisi Hackathon Nasional 2026 kembali hadir mengajak tim mahasiswa dari seluruh Indonesia membangun solusi digital inovatif dalam 24 jam. Pendaftaran dibuka untuk tim beranggotakan 3 orang dengan berbagai kategori tantangan industri dan total hadiah puluhan juta rupiah.',
            ],
        ];

        foreach ($articles as $art) {
            if (! $art['divisi_id']) {
                continue;
            }
            Berita::firstOrCreate(
                ['judul' => $art['judul']],
                [
                    'divisi_id' => $art['divisi_id'],
                    'penulis_id' => $penulisId,
                    'isi' => $art['isi'],
                    'status' => 'Terbit',
                    'tanggal_terbit' => $art['tanggal_terbit'],
                ]
            );
        }
    }

    private function seedEventLengkap(Periode $p): void
    {
        $divs = Divisi::where('periode_id', $p->id)->get();
        $findDiv = fn (string $kw) => $divs->first(fn ($d) => str_contains(strtolower($d->nama), $kw))?->id ?? $divs->first()?->id;

        $events = [
            // 1 tambahan event mendatang agar Agenda Mendatang tepat 4 kartu penuh (2 Umum + 2 Khusus Anggota)
            [
                'judul' => 'Informatics Cup: E-Sport & Futsal 2026',
                'divisi_id' => $findDiv('minat'),
                'tanggal' => '2026-12-28',
                'waktu' => '09:00 - 17:00 WIB',
                'tempat' => 'GOR Institut Teknologi Del',
                'sasaran_peserta' => 'Anggota saja',
                'kuota' => 120,
                'batas_daftar' => '2026-12-25',
                'biaya' => 0,
                'deskripsi' => 'Turnamen olahraga dan e-sport tahunan antar-angkatan S1 Informatika Institut Teknologi Del.',
            ],
            // 6 event arsip/selesai agar Semua Event tampil lengkap (10 kartu seperti Figma)
            [
                'judul' => 'Dies Natalis HIMASTI IT Del',
                'divisi_id' => $findDiv('minat'),
                'tanggal' => '2026-10-12',
                'waktu' => '16:00 - 21:00 WIB',
                'tempat' => 'Auditorium Institut Teknologi Del',
                'sasaran_peserta' => 'Anggota saja',
                'kuota' => 180,
                'batas_daftar' => '2026-10-10',
                'biaya' => 0,
                'deskripsi' => 'Perayaan hari jadi HIMASTI dengan malam keakraban, pentas seni, dan apresiasi mahasiswa berprestasi.',
            ],
            [
                'judul' => 'Makrab Informatika 2026',
                'divisi_id' => $findDiv('pendidikan'),
                'tanggal' => '2026-09-26',
                'waktu' => '14:00 - 21:00 WIB',
                'tempat' => 'Open Theater Institut Teknologi Del',
                'sasaran_peserta' => 'Umum',
                'kuota' => 150,
                'batas_daftar' => '2026-09-24',
                'biaya' => 0,
                'deskripsi' => 'Malam keakraban untuk mempererat solidaritas lintas angkatan mahasiswa S1 Informatika.',
            ],
            [
                'judul' => 'HIMASTI Hackathon 2026',
                'divisi_id' => $findDiv('riset'),
                'tanggal' => '2026-09-10',
                'waktu' => '08:00 - 18:00 WIB',
                'tempat' => 'Gedung 7 Institut Teknologi Del',
                'sasaran_peserta' => 'Umum',
                'kuota' => 100,
                'batas_daftar' => '2026-09-07',
                'biaya' => 0,
                'deskripsi' => 'Kompetisi rekayasa perangkat lunak 24 jam bertema solusi digital untuk pendidikan dan UMKM.',
            ],
            [
                'judul' => 'Seminar Karier: Dari Kampus ke Industri',
                'divisi_id' => $findDiv('humas'),
                'tanggal' => '2026-08-22',
                'waktu' => '09:00 - 12:30 WIB',
                'tempat' => 'Auditorium IT Del & Zoom',
                'sasaran_peserta' => 'Anggota saja',
                'kuota' => 160,
                'batas_daftar' => '2026-08-20',
                'biaya' => 0,
                'deskripsi' => 'Sesi diskusi bersama alumni praktisi teknologi mengenai persiapan magang dan karier software engineer.',
            ],
            [
                'judul' => 'Bootcamp Data Science & Machine Learning',
                'divisi_id' => $findDiv('riset'),
                'tanggal' => '2026-08-08',
                'waktu' => '09:00 - 16:00 WIB',
                'tempat' => 'Lab Komputer Gedung 7 IT Del',
                'sasaran_peserta' => 'Umum',
                'kuota' => 75,
                'batas_daftar' => '2026-08-05',
                'biaya' => 0,
                'deskripsi' => 'Pelatihan intensif pengolahan data, visualisasi, dan pemodelan machine learning menggunakan Python.',
            ],
            [
                'judul' => 'Workshop Desain UI/UX Modern',
                'divisi_id' => $findDiv('kominfo'),
                'tanggal' => '2026-07-19',
                'waktu' => '13:00 - 17:00 WIB',
                'tempat' => 'Gedung 7 Ruang 722 IT Del',
                'sasaran_peserta' => 'Umum',
                'kuota' => 90,
                'batas_daftar' => '2026-07-17',
                'biaya' => 0,
                'deskripsi' => 'Belajar merancang prototipe antarmuka aplikasi yang ramah pengguna menggunakan Figma.',
            ],
        ];

        foreach ($events as $ev) {
            if (! $ev['divisi_id']) {
                continue;
            }
            EventKegiatan::firstOrCreate(
                ['judul' => $ev['judul']],
                [
                    'divisi_id' => $ev['divisi_id'],
                    'deskripsi' => $ev['deskripsi'],
                    'tanggal' => $ev['tanggal'],
                    'waktu' => $ev['waktu'],
                    'tempat' => $ev['tempat'],
                    'sasaran_peserta' => $ev['sasaran_peserta'],
                    'kuota' => $ev['kuota'],
                    'batas_daftar' => $ev['batas_daftar'],
                    'biaya' => $ev['biaya'],
                    'status' => 'Terbit',
                ]
            );
        }
    }

    private function seedPeriodeLengkap(Periode $p): void
    {
        $tahun = (int) ($p->tahun_mulai ?: 2025);
        $labelTahun = preg_replace('/^Periode\s+/i', '', (string) $p->nama) ?: "{$tahun}/" . ($tahun + 1);
        $isArsip = ! $p->aktif;

        // 1. Pastikan 6 BPH + 4 MPH lengkap di setiap periode (tidak menimpa nama yang sudah ada)
        $bphSlots = [
            ['urutan' => 1, 'match' => 'Ketua Himpunan', 'jabatan' => 'Ketua Himpunan (BPH)', 'nama' => $isArsip ? "Ketua HIMASTI {$labelTahun}" : 'Samuel Pangaribuan'],
            ['urutan' => 2, 'match' => 'Wakil Ketua', 'jabatan' => 'Wakil Ketua Himpunan (BPH)', 'nama' => $isArsip ? "Wakil Ketua {$labelTahun}" : 'Clara Tampubolon'],
            ['urutan' => 3, 'match' => 'Sekretaris Umum', 'jabatan' => 'Sekretaris Umum (BPH)', 'nama' => $isArsip ? "Sekretaris Umum {$labelTahun}" : 'Nadia Lumbantoruan'],
            ['urutan' => 4, 'match' => 'Sekretaris II', 'jabatan' => 'Sekretaris II (BPH)', 'nama' => $isArsip ? "Sekretaris II {$labelTahun}" : 'Yohana Sihombing'],
            ['urutan' => 5, 'match' => 'Bendahara Umum', 'jabatan' => 'Bendahara Umum (BPH)', 'nama' => $isArsip ? "Bendahara Umum {$labelTahun}" : 'Grace Hutapea'],
            ['urutan' => 6, 'match' => 'Bendahara II', 'jabatan' => 'Bendahara II (BPH)', 'nama' => $isArsip ? "Bendahara II {$labelTahun}" : 'Kevin Siahaan'],
        ];

        foreach ($bphSlots as $slot) {
            $exists = Pengurus::where('periode_id', $p->id)
                ->whereNull('divisi_id')
                ->where('jabatan', 'like', $slot['match'] . '%')
                ->first();

            if (! $exists) {
                Pengurus::create([
                    'periode_id' => $p->id,
                    'divisi_id' => null,
                    'nama' => $slot['nama'],
                    'jabatan' => $slot['jabatan'],
                    'urutan' => $slot['urutan'],
                ]);
            } else {
                $exists->update(['urutan' => $slot['urutan']]);
            }
        }

        $mphSlots = [
            ['urutan' => 7, 'match' => 'Ketua', 'jabatan' => 'Ketua Majelis Permusyawaratan Himpunan (MPH)', 'nama' => $isArsip ? "Ketua MPH {$labelTahun}" : 'Hendra Simamora'],
            ['urutan' => 8, 'match' => 'Sekretaris MPH', 'jabatan' => 'Sekretaris MPH', 'nama' => $isArsip ? "Sekretaris MPH {$labelTahun}" : 'Ester Hutabarat'],
            ['urutan' => 9, 'match' => 'Komisi Pengawasan', 'jabatan' => 'Komisi Pengawasan (MPH)', 'nama' => $isArsip ? "Komisi Pengawasan {$labelTahun}" : 'Darmawan Manurung'],
            ['urutan' => 10, 'match' => 'Komisi Aspirasi', 'jabatan' => 'Komisi Aspirasi (MPH)', 'nama' => $isArsip ? "Komisi Aspirasi {$labelTahun}" : 'Gracia Silalahi'],
        ];

        foreach ($mphSlots as $slot) {
            $exists = Pengurus::where('periode_id', $p->id)
                ->whereNull('divisi_id')
                ->where(function ($q) use ($slot) {
                    if ($slot['match'] === 'Ketua') {
                        $q->where('jabatan', 'like', '%Ketua%MPH%')->orWhere('jabatan', 'like', '%Ketua Majelis%');
                    } else {
                        $q->where('jabatan', 'like', '%' . $slot['match'] . '%');
                    }
                })
                ->first();

            if (! $exists) {
                Pengurus::create([
                    'periode_id' => $p->id,
                    'divisi_id' => null,
                    'nama' => $slot['nama'],
                    'jabatan' => $slot['jabatan'],
                    'urutan' => $slot['urutan'],
                ]);
            } else {
                $exists->update(['urutan' => $slot['urutan']]);
            }
        }

        // 2. Pastikan 6 Divisi Figma lengkap di setiap periode
        $divisiDefs = [
            [
                'key' => 'pendidikan',
                'nama' => 'Divisi Pendidikan & Akademik',
                'label' => 'Pendidikan',
                'akademik' => true,
                'desc' => 'Mengelola layanan akademik HIMASTI meliputi Bank Soal, Tutor Sebaya, Study Club, dan Kalender Akademik.',
                'prokers' => [
                    ['nama' => 'Klinik Tutor Sebaya & Bank Soal Terpadu', 'status' => $isArsip ? 'Selesai' : 'Berjalan', 'desc' => 'Pendampingan belajar menjelang UTS/UAS dan kurasi soal kuliah S1 Informatika.'],
                    ['nama' => 'Study Club Pemrograman & Algoritma', 'status' => $isArsip ? 'Selesai' : 'Rencana', 'desc' => 'Kelas belajar mingguan struktur data, web, dan competitive programming.'],
                    ['nama' => 'Arsip Bank Soal & Materi UTS/UAS', 'status' => 'Selesai', 'desc' => 'Kurasi dan publikasi bank soal terverifikasi untuk mahasiswa S1 Informatika.'],
                ],
                'staf' => [
                    ['nama' => 'Rina Silitonga', 'jabatan' => 'Kepala Divisi Pendidikan'],
                    ['nama' => 'Togar Napitupulu', 'jabatan' => 'Wakil Kepala Divisi Pendidikan'],
                    ['nama' => 'Sinta Marpaung', 'jabatan' => 'Staf Pendidikan'],
                    ['nama' => 'Rama Siregar', 'jabatan' => 'Staf Pendidikan'],
                    ['nama' => 'Clara Nainggolan', 'jabatan' => 'Staf Pendidikan'],
                    ['nama' => 'Bima Hutauruk', 'jabatan' => 'Staf Pendidikan'],
                    ['nama' => 'Dian Pratiwi Hutagalung', 'jabatan' => 'Staf Pendidikan'],
                    ['nama' => 'Edo Simanjuntak', 'jabatan' => 'Staf Pendidikan'],
                ],
            ],
            [
                'key' => 'riset',
                'nama' => 'Divisi Riset & Teknologi',
                'label' => 'Riset dan Teknologi',
                'akademik' => false,
                'desc' => 'Mendorong inovasi perangkat lunak, hackathon, workshop teknologi terkini, dan proyek rekayasa mahasiswa Informatika.',
                'prokers' => [
                    ['nama' => 'Del Informatics Festival (DIF) & Hackathon', 'status' => $isArsip ? 'Selesai' : 'Rencana', 'desc' => 'Kompetisi pengembangan perangkat lunak dan seminar teknologi tahunan HIMASTI.'],
                    ['nama' => 'Workshop Full-Stack & Cloud Native', 'status' => $isArsip ? 'Selesai' : 'Berjalan', 'desc' => 'Pelatihan praktis pengembangan aplikasi modern bersama praktisi dan alumni.'],
                    ['nama' => 'Klinik Persiapan GEMASTIK & ICPC', 'status' => 'Selesai', 'desc' => 'Pembinaan tim lomba pemrograman, UI/UX, dan keamanan siber IT Del.'],
                ],
                'staf' => [
                    ['nama' => 'Joshua Sinaga', 'jabatan' => 'Kepala Divisi Riset & Teknologi'],
                    ['nama' => 'Reinhard Samosir', 'jabatan' => 'Wakil Kepala Divisi Riset & Teknologi'],
                    ['nama' => 'Agnes Siahaan', 'jabatan' => 'Staf Riset & Teknologi'],
                    ['nama' => 'Bagas Simanjuntak', 'jabatan' => 'Staf Riset & Teknologi'],
                    ['nama' => 'Felix Tobing', 'jabatan' => 'Staf Riset & Teknologi'],
                    ['nama' => 'Theresia Lubis', 'jabatan' => 'Staf Riset & Teknologi'],
                    ['nama' => 'Dicky Harianja', 'jabatan' => 'Staf Riset & Teknologi'],
                    ['nama' => 'Naomi Pardede', 'jabatan' => 'Staf Riset & Teknologi'],
                ],
            ],
            [
                'key' => 'kominfo',
                'nama' => 'Divisi Kominfo & Publikasi',
                'label' => 'Komunikasi dan Informasi',
                'akademik' => false,
                'desc' => 'Mengelola media informasi, berita kegiatan, dokumentasi galeri foto, serta identitas visual HIMASTI.',
                'prokers' => [
                    ['nama' => 'Pelatihan Desain Visual & Jurnalistik Kampus', 'status' => 'Selesai', 'desc' => 'Peningkatan kapasitas publikasi, desain grafis, dan penulisan berita himpunan.'],
                    ['nama' => 'Pengelolaan Website & Newsletter HIMASTI', 'status' => $isArsip ? 'Selesai' : 'Berjalan', 'desc' => 'Pembaruan berkala portal web HIMASTI, berita kegiatan, dan galeri dokumentasi.'],
                    ['nama' => 'Konten Mingguan Media Sosial & Branding', 'status' => $isArsip ? 'Selesai' : 'Rencana', 'desc' => 'Produksi konten edukatif informatika, publikasi event, dan apresiasi prestasi.'],
                ],
                'staf' => [
                    ['nama' => 'Maria Siregar', 'jabatan' => 'Kepala Divisi Kominfo'],
                    ['nama' => 'Nadia Sitanggang', 'jabatan' => 'Wakil Kepala Divisi Kominfo'],
                    ['nama' => 'Rizky Hutagalung', 'jabatan' => 'Staf Desain & Media'],
                    ['nama' => 'Putri Sibarani', 'jabatan' => 'Staf Jurnalistik & Website'],
                    ['nama' => 'Alvin Siagian', 'jabatan' => 'Staf Dokumentasi & Video'],
                    ['nama' => 'Sarah Pakpahan', 'jabatan' => 'Staf Media Sosial'],
                    ['nama' => 'Yosua Sinambela', 'jabatan' => 'Staf Publikasi'],
                    ['nama' => 'Erika Manalu', 'jabatan' => 'Staf Desain Grafis'],
                ],
            ],
            [
                'key' => 'humas',
                'nama' => 'Divisi Humas & Kerja Sama',
                'label' => 'Hubungan Masyarakat',
                'akademik' => false,
                'desc' => 'Menjalin relasi eksternal, kemitraan industri, alumni, serta pengelolaan komunikasi kerja sama HIMASTI IT Del.',
                'prokers' => [
                    ['nama' => 'Informatics Alumni Talk & Career Sharing', 'status' => 'Selesai', 'desc' => 'Sesi berbagi karier teknologi bersama alumni S1 Informatika IT Del.'],
                    ['nama' => 'Studi Banding Antar-Himpunan Informatika', 'status' => $isArsip ? 'Selesai' : 'Berjalan', 'desc' => 'Kunjungan dan forum diskusi tata kelola organisasi bersama himpunan mitra.'],
                    ['nama' => 'Company Visit Industri Teknologi', 'status' => $isArsip ? 'Selesai' : 'Rencana', 'desc' => 'Kunjungan industri untuk mengenal budaya kerja rekayasa perangkat lunak modern.'],
                ],
                'staf' => [
                    ['nama' => 'Andi Manullang', 'jabatan' => 'Kepala Divisi Hubungan Masyarakat'],
                    ['nama' => 'Vina Lumbanraja', 'jabatan' => 'Wakil Kepala Divisi Hubungan Masyarakat'],
                    ['nama' => 'Christian Purba', 'jabatan' => 'Staf Kemitraan & Alumni'],
                    ['nama' => 'Dina Panggabean', 'jabatan' => 'Staf Relasi Eksternal'],
                    ['nama' => 'Michael Saragih', 'jabatan' => 'Staf Media Partner'],
                    ['nama' => 'Jesica Tamba', 'jabatan' => 'Staf Hubungan Alumni'],
                    ['nama' => 'Rian Sihite', 'jabatan' => 'Staf Kerja Sama'],
                    ['nama' => 'Olivia Sinurat', 'jabatan' => 'Staf Hubungan Masyarakat'],
                ],
            ],
            [
                'key' => 'minat',
                'nama' => 'Divisi Minat & Bakat',
                'label' => 'Minat dan Bakat',
                'akademik' => false,
                'desc' => 'Mewadahi pengembangan bakat seni, olahraga, e-sport, dan kegiatan kebersamaan mahasiswa S1 Informatika.',
                'prokers' => [
                    ['nama' => 'Informatics Cup (Futsal, Badminton & E-Sport)', 'status' => 'Selesai', 'desc' => 'Turnamen olahraga dan e-sport tahunan antar-angkatan S1 Informatika IT Del.'],
                    ['nama' => 'Gelar Seni & Kreativitas Informatika', 'status' => $isArsip ? 'Selesai' : 'Berjalan', 'desc' => 'Panggung ekspresi seni musik, fotografi, dan karya kreatif mahasiswa Informatika.'],
                    ['nama' => 'Dies Natalis HIMASTI IT Del', 'status' => $isArsip ? 'Selesai' : 'Rencana', 'desc' => 'Perayaan hari jadi HIMASTI dengan malam keakraban dan penghargaan civitas.'],
                ],
                'staf' => [
                    ['nama' => 'Daniel Pasaribu', 'jabatan' => 'Kepala Divisi Minat & Bakat'],
                    ['nama' => 'Gideon Tambunan', 'jabatan' => 'Wakil Kepala Divisi Minat & Bakat'],
                    ['nama' => 'Lidya Sitorus', 'jabatan' => 'Staf Seni & Kreativitas'],
                    ['nama' => 'Fajar Panjaitan', 'jabatan' => 'Staf Olahraga & E-Sport'],
                    ['nama' => 'Mikhael Sibuea', 'jabatan' => 'Staf Olahraga'],
                    ['nama' => 'Rahel Hasibuan', 'jabatan' => 'Staf Seni & Musik'],
                    ['nama' => 'Steven Simarmata', 'jabatan' => 'Staf E-Sport'],
                    ['nama' => 'Claudia Tarigan', 'jabatan' => 'Staf Minat & Bakat'],
                ],
            ],
            [
                'key' => 'dana',
                'nama' => 'Divisi Dana & Usaha',
                'label' => 'Dana dan Usaha',
                'akademik' => false,
                'desc' => 'Mengelola HIMASTI Store Merchandise dan kemandirian finansial organisasi himpunan.',
                'prokers' => [
                    ['nama' => 'HIMASTI Store (Merchandise Resmi)', 'status' => $isArsip ? 'Selesai' : 'Berjalan', 'desc' => 'Pengelolaan katalog jaket, kaus, lanyard, dan stiker resmi HIMASTI.'],
                    ['nama' => 'Dana Usaha (Danus) Event & Sponsor', 'status' => 'Selesai', 'desc' => 'Penggalangan dana mandiri untuk mendukung operasional program kerja himpunan.'],
                    ['nama' => 'Pelatihan Kewirausahaan Digital Mahasiswa', 'status' => $isArsip ? 'Selesai' : 'Rencana', 'desc' => 'Sesi berbagi bisnis produk digital dan technopreneurship bagi anggota.'],
                ],
                'staf' => [
                    ['nama' => 'Ruth Simbolon', 'jabatan' => 'Kepala Divisi Dana & Usaha'],
                    ['nama' => 'Hosea Gultom', 'jabatan' => 'Wakil Kepala Divisi Dana & Usaha'],
                    ['nama' => 'Mona Simatupang', 'jabatan' => 'Staf HIMASTI Store'],
                    ['nama' => 'Andre Silaban', 'jabatan' => 'Staf Kewirausahaan'],
                    ['nama' => 'Bella Sitompul', 'jabatan' => 'Staf Merchandise'],
                    ['nama' => 'Jonathan Nababan', 'jabatan' => 'Staf Dana Usaha'],
                    ['nama' => 'Gloria Pasaribu', 'jabatan' => 'Staf Pemasaran'],
                    ['nama' => 'Eben Hutapea', 'jabatan' => 'Staf Dana & Usaha'],
                ],
            ],
        ];

        $existingDivs = Divisi::where('periode_id', $p->id)->get();

        foreach ($divisiDefs as $def) {
            $div = $existingDivs->first(fn ($d) => str_contains(strtolower($d->nama), $def['key']));
            if (! $div) {
                $div = Divisi::create([
                    'periode_id' => $p->id,
                    'nama' => $def['nama'],
                    'deskripsi' => $def['desc'],
                    'pengelola_akademik' => $def['akademik'],
                ]);
            }

            // Lengkapi 3 Program Kerja pada divisi ini
            $existingProkerCount = ProgramKerja::where('divisi_id', $div->id)->count();
            foreach ($def['prokers'] as $idx => $pk) {
                if ($existingProkerCount >= 3) {
                    break;
                }
                $created = ProgramKerja::firstOrCreate(
                    ['divisi_id' => $div->id, 'nama' => $pk['nama']],
                    [
                        'penanggung_jawab' => $isArsip ? "PJ {$def['label']} {$labelTahun}" : $def['staf'][0]['nama'],
                        'deskripsi' => $pk['desc'],
                        'tanggal_mulai' => sprintf('%04d-%02d-10', $tahun, 9 + $idx),
                        'tanggal_selesai' => sprintf('%04d-%02d-25', $tahun + ($idx >= 2 ? 1 : 0), $idx >= 2 ? 2 : 11),
                        'status' => $pk['status'],
                        'status_tinjauan' => $pk['status'] === 'Selesai' ? 'Disetujui' : 'Menunggu',
                    ]
                );
                if ($created->wasRecentlyCreated) {
                    $existingProkerCount++;
                }
            }

            // Lengkapi 8 Pengurus Divisi (siap diedit namanya oleh admin)
            $existingPgCount = Pengurus::where('periode_id', $p->id)->where('divisi_id', $div->id)->count();
            $urutan = $existingPgCount + 1;
            foreach ($def['staf'] as $sIdx => $st) {
                if ($existingPgCount >= 8) {
                    break;
                }
                $namaTampil = $isArsip
                    ? ($sIdx === 0 ? "Kepala {$def['label']} {$labelTahun}" : ($sIdx === 1 ? "Wakil {$def['label']} {$labelTahun}" : "Staf {$def['label']} " . ($sIdx - 1) . " ({$labelTahun})"))
                    : $st['nama'];

                $created = Pengurus::firstOrCreate(
                    ['periode_id' => $p->id, 'divisi_id' => $div->id, 'nama' => $namaTampil],
                    ['jabatan' => $st['jabatan'], 'urutan' => $urutan++]
                );
                if ($created->wasRecentlyCreated) {
                    $existingPgCount++;
                }
            }
        }
    }
}
