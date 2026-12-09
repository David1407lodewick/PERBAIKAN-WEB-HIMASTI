<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class HimastiReengineeringSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Pastikan file contoh PDF tersedia di private storage agar fitur unduh langsung berfungsi
        $this->seedSampleFiles();

        // 1. PERIODE (BR-03: hanya 1 aktif, periode lama menjadi arsip read-only)
        $periodeAktifId = DB::table('periode')->insertGetId([
            'nama' => 'Periode 2025/2026',
            'tahun_mulai' => 2025,
            'tahun_selesai' => 2026,
            'aktif' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $periode2425Id = DB::table('periode')->insertGetId([
            'nama' => 'Periode 2024/2025',
            'tahun_mulai' => 2024,
            'tahun_selesai' => 2025,
            'aktif' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $periode2324Id = DB::table('periode')->insertGetId([
            'nama' => 'Periode 2023/2024',
            'tahun_mulai' => 2023,
            'tahun_selesai' => 2024,
            'aktif' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. DIVISI (Divisi Pendidikan / AKRISTEK ditandai pengelola_akademik = true sesuai BR-04)
        $divisiData = [
            ['nama' => 'Divisi Pendidikan & Akademik', 'deskripsi' => 'Mengelola layanan akademik HIMASTI meliputi Bank Soal, Tutor Sebaya, pelatihan kompetitif programming, dan Kalender Akademik.', 'pengelola_akademik' => true],
            ['nama' => 'Divisi Humas & Kerja Sama', 'deskripsi' => 'Menjalin relasi eksternal, kemitraan industri, alumni, serta pengelolaan komunikasi kerja sama HIMASTI IT Del.', 'pengelola_akademik' => false],
            ['nama' => 'Divisi Kominfo & Publikasi', 'deskripsi' => 'Mengelola media informasi, berita kegiatan, dokumentasi galeri foto, serta identitas visual HIMASTI.', 'pengelola_akademik' => false],
            ['nama' => 'Divisi Riset & Teknologi', 'deskripsi' => 'Mendorong inovasi perangkat lunak, hackathon, workshop teknologi terkini, dan proyek rekayasa mahasiswa Informatika.', 'pengelola_akademik' => false],
            ['nama' => 'Divisi Minat & Bakat', 'deskripsi' => 'Mewadahi pengembangan bakat seni, olahraga, e-sport, dan kegiatan kebersamaan mahasiswa S1 Informatika.', 'pengelola_akademik' => false],
            ['nama' => 'Divisi Dana & Usaha', 'deskripsi' => 'Mengelola HIMASTI Store Merchandise dan kemandirian finansial organisasi himpunan.', 'pengelola_akademik' => false],
            ['nama' => 'Divisi Kaderisasi & PSDM', 'deskripsi' => 'Menyelenggarakan pembinaan anggota baru, kaderisasi kepemimpinan, dan Open Recruitment pengurus HIMASTI.', 'pengelola_akademik' => false],
        ];

        $divisiIds = [];
        foreach ($divisiData as $d) {
            $divisiIds[$d['nama']] = DB::table('divisi')->insertGetId([
                'periode_id' => $periodeAktifId,
                'nama' => $d['nama'],
                'deskripsi' => $d['deskripsi'],
                'pengelola_akademik' => $d['pengelola_akademik'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Divisi untuk periode arsip (read-only BR-03)
        $divArsip2425 = DB::table('divisi')->insertGetId([
            'periode_id' => $periode2425Id,
            'nama' => 'Divisi Pendidikan (2024/2025)',
            'deskripsi' => 'Arsip Divisi Pendidikan periode 2024/2025.',
            'pengelola_akademik' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $divArsip2324 = DB::table('divisi')->insertGetId([
            'periode_id' => $periode2324Id,
            'nama' => 'Divisi Riset & Teknologi (2023/2024)',
            'deskripsi' => 'Arsip Divisi Ristek periode 2023/2024.',
            'pengelola_akademik' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $divPendidikan = $divisiIds['Divisi Pendidikan & Akademik'];
        $divHumas = $divisiIds['Divisi Humas & Kerja Sama'];
        $divKominfo = $divisiIds['Divisi Kominfo & Publikasi'];
        $divRistek = $divisiIds['Divisi Riset & Teknologi'];
        $divMinbak = $divisiIds['Divisi Minat & Bakat'];
        $divDanus = $divisiIds['Divisi Dana & Usaha'];
        $divKader = $divisiIds['Divisi Kaderisasi & PSDM'];

        // 3. ANGGOTA (Mahasiswa S1 Informatika IT Del)
        $anggotaList = [
            ['nim' => '11S24031', 'nama' => 'Erwin Juliandi Manurung', 'angkatan' => 2024, 'program_studi' => 'Informatika', 'email' => 'ifs24031@students.del.ac.id', 'no_hp' => '081264012431', 'bio' => 'Mahasiswa S1 Informatika IT Del angkatan 2024. Aktif di bidang rekayasa perangkat lunak dan pengembangan web.'],
            ['nim' => '11S24012', 'nama' => 'Johan Christian Simanjuntak', 'angkatan' => 2024, 'program_studi' => 'Informatika', 'email' => 'ifs24012@students.del.ac.id', 'no_hp' => '081264012412', 'bio' => 'Anggota HIMASTI angkatan 2024, tertarik pada kecerdasan buatan dan basis data.'],
            ['nim' => '11S24019', 'nama' => 'Yohana Grace Sihombing', 'angkatan' => 2024, 'program_studi' => 'Informatika', 'email' => 'ifs24019@students.del.ac.id', 'no_hp' => '081264012419', 'bio' => 'UI/UX enthusiast dan anggota aktif HIMASTI IT Del.'],
            ['nim' => '11S23005', 'nama' => 'Dian Pratiwi Hutagalung', 'angkatan' => 2023, 'program_studi' => 'Informatika', 'email' => 'ifs23005@students.del.ac.id', 'no_hp' => '081264012305', 'bio' => 'Asisten dosen Struktur Data & Tutor Sebaya Algoritma Pemrograman.'],
            ['nim' => '11S23018', 'nama' => 'Leona Natalia Tambunan', 'angkatan' => 2023, 'program_studi' => 'Informatika', 'email' => 'ifs23018@students.del.ac.id', 'no_hp' => '081264012318', 'bio' => 'Tutor Sebaya Basis Data & Rekayasa Perangkat Lunak.'],
            ['nim' => '11S22011', 'nama' => 'David Parulian Napitupulu', 'angkatan' => 2022, 'program_studi' => 'Informatika', 'email' => 'ifs22011@students.del.ac.id', 'no_hp' => '081264012211', 'bio' => 'Mahasiswa tingkat akhir S1 Informatika & finalis GEMASTIK.'],
        ];

        $anggotaIds = [];
        foreach ($anggotaList as $a) {
            $anggotaIds[$a['nim']] = DB::table('anggota')->insertGetId([
                'nim' => $a['nim'],
                'nama' => $a['nama'],
                'angkatan' => $a['angkatan'],
                'program_studi' => $a['program_studi'],
                'email' => $a['email'],
                'no_hp' => $a['no_hp'],
                'foto' => null,
                'bio' => $a['bio'],
                'terakhir_login' => $now->copy()->subHours(2),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 4. AKUN PENGURUS (6 peran pengurus sesuai Tabel 5 RBAC Matrix, password default: himasti123)
        $pw = Hash::make('himasti123');
        $akunList = [
            ['nama' => 'Super Admin HIMASTI', 'username' => 'superadmin', 'peran' => 'Super Admin', 'divisi_id' => null],
            ['nama' => 'Samuel Pangaribuan (Ketua HIMASTI)', 'username' => 'bph', 'peran' => 'BPH', 'divisi_id' => null],
            ['nama' => 'Rina Silitonga (Ketua Divisi Pendidikan)', 'username' => 'kadiv_pendidikan', 'peran' => 'Ketua Divisi', 'divisi_id' => $divPendidikan],
            ['nama' => 'Andi Manullang (Ketua Divisi Humas)', 'username' => 'kadiv_humas', 'peran' => 'Ketua Divisi', 'divisi_id' => $divHumas],
            ['nama' => 'Maria Siregar (Ketua Divisi Kominfo)', 'username' => 'kadiv_kominfo', 'peran' => 'Ketua Divisi', 'divisi_id' => $divKominfo],
            ['nama' => 'Grace Hutapea (Bendahara HIMASTI)', 'username' => 'bendahara', 'peran' => 'Bendahara', 'divisi_id' => null],
            ['nama' => 'Kevin Siahaan (Ketua Panitia Pemira)', 'username' => 'pemira', 'peran' => 'Panitia Pemira', 'divisi_id' => null],
            ['nama' => 'Hendra Simamora (Ketua MPH)', 'username' => 'mph', 'peran' => 'MPH', 'divisi_id' => null],
        ];

        $akunIds = [];
        foreach ($akunList as $ak) {
            $akunIds[$ak['username']] = DB::table('akun_pengurus')->insertGetId([
                'nama' => $ak['nama'],
                'username' => $ak['username'],
                'password_hash' => $pw,
                'peran' => $ak['peran'],
                'divisi_id' => $ak['divisi_id'],
                'status' => 'Aktif',
                'gagal_login' => 0,
                'dikunci_sampai' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 5. PENGURUS (Struktur Pengurus Periode Aktif + Arsip)
        $pengurusRows = [
            [$periodeAktifId, null, 'Samuel Pangaribuan', 'Ketua Himpunan (BPH)', 1],
            [$periodeAktifId, null, 'Clara Tampubolon', 'Wakil Ketua Himpunan (BPH)', 2],
            [$periodeAktifId, null, 'Nadia Lumbantoruan', 'Sekretaris Umum (BPH)', 3],
            [$periodeAktifId, null, 'Grace Hutapea', 'Bendahara Umum (BPH)', 4],
            [$periodeAktifId, null, 'Hendra Simamora', 'Ketua Majelis Permusyawaratan Himpunan (MPH)', 5],
            [$periodeAktifId, $divPendidikan, 'Rina Silitonga', 'Ketua Divisi Pendidikan & Akademik', 6],
            [$periodeAktifId, $divPendidikan, 'Dian Pratiwi Hutagalung', 'Koordinator Tutor Sebaya & Bank Soal', 7],
            [$periodeAktifId, $divHumas, 'Andi Manullang', 'Ketua Divisi Humas & Kerja Sama', 8],
            [$periodeAktifId, $divKominfo, 'Maria Siregar', 'Ketua Divisi Kominfo & Publikasi', 9],
            [$periodeAktifId, $divRistek, 'Joshua Sinaga', 'Ketua Divisi Riset & Teknologi', 10],
            [$periodeAktifId, $divMinbak, 'Daniel Pasaribu', 'Ketua Divisi Minat & Bakat', 11],
            [$periodeAktifId, $divDanus, 'Ruth Simbolon', 'Ketua Divisi Dana & Usaha', 12],
            [$periodeAktifId, $divKader, 'Timotius Situmorang', 'Ketua Divisi Kaderisasi & PSDM', 13],
            // Arsip 2024/2025
            [$periode2425Id, null, 'Michael Panjaitan', 'Ketua Himpunan 2024/2025', 1],
            [$periode2425Id, null, 'Ester Gultom', 'Sekretaris Umum 2024/2025', 2],
            [$periode2425Id, $divArsip2425, 'Bintang Silalahi', 'Ketua Divisi Pendidikan 2024/2025', 3],
            // Arsip 2023/2024
            [$periode2324Id, null, 'Gabriel Nainggolan', 'Ketua Himpunan 2023/2024', 1],
            [$periode2324Id, $divArsip2324, 'Siti Rahma Purba', 'Ketua Divisi Ristek 2023/2024', 2],
        ];
        foreach ($pengurusRows as [$pid, $did, $nama, $jabatan, $urutan]) {
            DB::table('pengurus')->insert([
                'periode_id' => $pid,
                'divisi_id' => $did,
                'nama' => $nama,
                'jabatan' => $jabatan,
                'foto' => null,
                'urutan' => $urutan,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 6. PENGATURAN SITUS
        DB::table('pengaturan_situs')->insert([
            'nama_situs' => 'HIMASTI IT Del',
            'logo' => 'img/himasti-logo.png',
            'tentang' => 'Himpunan Mahasiswa Sarjana Informatika (HIMASTI) Institut Teknologi Del adalah wadah resmi pengembangan akademik, kepemimpinan, riset teknologi, dan solidaritas mahasiswa Program Studi S1 Informatika di Laguboti, Toba, Sumatera Utara.',
            'visi' => 'Menjadi himpunan mahasiswa Informatika yang unggul, kolaboratif, adaptif terhadap perkembangan teknologi, serta berlandaskan nilai MarTuhan, Marroha, dan Marbisuk.',
            'misi' => "1. Menyelenggarakan layanan akademik terstruktur berupa Bank Soal, Tutor Sebaya, dan pelatihan kompetensi Informatika.\n2. Membangun tata kelola organisasi yang transparan, akuntabel, dan terdokumentasi dengan baik.\n3. Mengembangkan ekosistem riset, kompetisi, dan kerja sama strategis dengan alumni maupun industri teknologi.\n4. Menjadi jembatan aspirasi mahasiswa S1 Informatika yang inklusif dan responsif.",
            'email' => 'himasti@del.ac.id',
            'no_whatsapp' => '6281264008800',
            'no_whatsapp_store' => '6281264009911',
            'instagram' => '@himasti.itdel',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 7. BANNER BERANDA TERJADWAL
        DB::table('banner')->insert([
            [
                'judul' => 'Selamat Datang di Portal Resmi HIMASTI IT Del 2025/2026',
                'gambar' => null,
                'tautan' => '/event',
                'tampil_mulai' => $now->copy()->subDays(10)->toDateString(),
                'tampil_sampai' => $now->copy()->addDays(90)->toDateString(),
                'urutan' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Open Recruitment Pengurus HIMASTI Periode 2026/2027 Dibuka!',
                'gambar' => null,
                'tautan' => '/portal/oprec',
                'tampil_mulai' => $now->copy()->subDays(5)->toDateString(),
                'tampil_sampai' => $now->copy()->addDays(45)->toDateString(),
                'urutan' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Del Informatics Festival (DIF) 2026 — Pendaftaran Dibuka untuk Umum',
                'gambar' => null,
                'tautan' => '/event',
                'tampil_mulai' => $now->copy()->subDays(2)->toDateString(),
                'tampil_sampai' => $now->copy()->addDays(60)->toDateString(),
                'urutan' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 8. PROGRAM KERJA (Termasuk contoh BR-12: Selesai > 14 hari tanpa LPJ -> Perlu Tindakan)
        DB::table('program_kerja')->insert([
            [
                'divisi_id' => $divPendidikan,
                'nama' => 'Klinik Tutor Sebaya & Bank Soal Terpadu',
                'penanggung_jawab' => 'Dian Pratiwi Hutagalung',
                'deskripsi' => 'Program pendampingan belajar menjelang UTS dan UAS serta kurasi bank soal lintas angkatan S1 Informatika.',
                'tanggal_mulai' => $now->copy()->subDays(30)->toDateString(),
                'tanggal_selesai' => $now->copy()->addDays(60)->toDateString(),
                'status' => 'Berjalan',
                'file_proposal' => 'private/proker/proposal_tutor_sebaya.pdf',
                'file_lpj' => null,
                'status_tinjauan' => 'Disetujui',
                'catatan_tinjauan' => 'Proposal sangat baik dan sesuai kebutuhan akademik mahasiswa.',
                'ditinjau_oleh' => $akunIds['bph'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'divisi_id' => $divRistek,
                'nama' => 'Del Informatics Festival (DIF) & Hackathon 2026',
                'penanggung_jawab' => 'Joshua Sinaga',
                'deskripsi' => 'Kompetisi pemrograman, UI/UX, dan seminar nasional teknologi yang terbuka untuk mahasiswa seluruh Indonesia.',
                'tanggal_mulai' => $now->copy()->addDays(10)->toDateString(),
                'tanggal_selesai' => $now->copy()->addDays(45)->toDateString(),
                'status' => 'Rencana',
                'file_proposal' => 'private/proker/proposal_dif_2026.pdf',
                'file_lpj' => null,
                'status_tinjauan' => 'Menunggu Tinjauan',
                'catatan_tinjauan' => null,
                'ditinjau_oleh' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'divisi_id' => $divHumas,
                'nama' => 'Informatics Alumni Talk & Career Sharing',
                'penanggung_jawab' => 'Andi Manullang',
                'deskripsi' => 'Sesi berbagi pengalaman karier bersama alumni S1 Informatika IT Del di perusahaan teknologi nasional dan global.',
                'tanggal_mulai' => $now->copy()->subDays(45)->toDateString(),
                'tanggal_selesai' => $now->copy()->subDays(20)->toDateString(), // > 14 hari selesai tanpa LPJ (BR-12!)
                'status' => 'Selesai',
                'file_proposal' => 'private/proker/proposal_alumni_talk.pdf',
                'file_lpj' => null,
                'status_tinjauan' => 'Disetujui',
                'catatan_tinjauan' => 'Segera unggah LPJ kegiatan agar status administrasi lengkap.',
                'ditinjau_oleh' => $akunIds['bph'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'divisi_id' => $divKominfo,
                'nama' => 'Pelatihan Desain Visual & Jurnalistik Kampus',
                'penanggung_jawab' => 'Maria Siregar',
                'deskripsi' => 'Pelatihan fotografi, desain grafis, dan penulisan berita kegiatan himpunan.',
                'tanggal_mulai' => $now->copy()->subDays(75)->toDateString(),
                'tanggal_selesai' => $now->copy()->subDays(60)->toDateString(),
                'status' => 'Selesai',
                'file_proposal' => 'private/proker/proposal_jurnalistik.pdf',
                'file_lpj' => 'private/proker/lpj_jurnalistik.pdf',
                'status_tinjauan' => 'Disetujui',
                'catatan_tinjauan' => 'LPJ lengkap beserta dokumentasi dan rincian realisasi.',
                'ditinjau_oleh' => $akunIds['bph'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 9. EVENT (Terbit: Umum berbayar, Umum gratis, Anggota saja, Selesai)
        $eventBerbayarId = DB::table('event')->insertGetId([
            'divisi_id' => $divRistek,
            'judul' => 'Workshop Full-Stack Laravel & PostgreSQL 2026',
            'deskripsi' => 'Pelatihan intensif membangun aplikasi web produksi menggunakan Laravel 12, PostgreSQL, dan arsitektur bersih bersama praktisi industri.',
            'tanggal' => $now->copy()->addDays(18)->toDateString(),
            'waktu' => '09:00 - 15:30 WIB',
            'tempat' => 'Auditorium Institut Teknologi Del',
            'poster' => null,
            'status' => 'Terbit',
            'pendaftaran_dibuka' => true,
            'sasaran_peserta' => 'Umum',
            'kuota' => 80,
            'batas_daftar' => $now->copy()->addDays(14)->toDateString(),
            'biaya' => 35000,
            'info_pembayaran' => 'Transfer ke Bank Mandiri 107-00-1234567-8 a.n. Bendahara HIMASTI IT Del (Grace Hutapea). Cantumkan NIM/Nama pada berita transfer.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $eventGratisId = DB::table('event')->insertGetId([
            'divisi_id' => $divPendidikan,
            'judul' => 'Bootcamp Persiapan GEMASTIK & ICPC Regional',
            'deskripsi' => 'Latihan pemecahan masalah algoritmik, struktur data lanjutan, dan simulasi kompetisi tingkat nasional khusus anggota HIMASTI.',
            'tanggal' => $now->copy()->addDays(10)->toDateString(),
            'waktu' => '13:30 - 17:00 WIB',
            'tempat' => 'Gedung 7 Ruang 722 IT Del',
            'poster' => null,
            'status' => 'Terbit',
            'pendaftaran_dibuka' => true,
            'sasaran_peserta' => 'Anggota saja',
            'kuota' => 50,
            'batas_daftar' => $now->copy()->addDays(8)->toDateString(),
            'biaya' => 0,
            'info_pembayaran' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $eventUmumGratisId = DB::table('event')->insertGetId([
            'divisi_id' => $divHumas,
            'judul' => 'Seminar Nasional AI & Masa Depan Rekayasa Perangkat Lunak',
            'deskripsi' => 'Seminar terbuka membahas tren kecerdasan buatan generatif, keamanan sistem, dan peluang karier insinyur perangkat lunak.',
            'tanggal' => $now->copy()->addDays(28)->toDateString(),
            'waktu' => '08:30 - 12:30 WIB',
            'tempat' => 'Auditorium IT Del & Zoom Meeting',
            'poster' => null,
            'status' => 'Terbit',
            'pendaftaran_dibuka' => true,
            'sasaran_peserta' => 'Umum',
            'kuota' => 200,
            'batas_daftar' => $now->copy()->addDays(24)->toDateString(),
            'biaya' => 0,
            'info_pembayaran' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $eventSelesaiId = DB::table('event')->insertGetId([
            'divisi_id' => $divKader,
            'judul' => 'Welcoming Party Mahasiswa Baru S1 Informatika 2025',
            'deskripsi' => 'Acara penyambutan resmi anggota baru HIMASTI angkatan 2025 dengan pengenalan organisasi dan sesi kebersamaan.',
            'tanggal' => $now->copy()->subDays(40)->toDateString(),
            'waktu' => '15:00 - 19:00 WIB',
            'tempat' => 'Open Theater Institut Teknologi Del',
            'poster' => null,
            'status' => 'Terbit',
            'pendaftaran_dibuka' => false,
            'sasaran_peserta' => 'Anggota saja',
            'kuota' => 120,
            'batas_daftar' => $now->copy()->subDays(45)->toDateString(),
            'biaya' => 0,
            'info_pembayaran' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 10. PENDAFTARAN EVENT
        DB::table('pendaftaran_event')->insert([
            [
                'nomor' => 'EVT-2026-0001',
                'event_id' => $eventBerbayarId,
                'anggota_id' => $anggotaIds['11S24031'],
                'nama' => 'Erwin Juliandi Manurung',
                'email' => 'ifs24031@students.del.ac.id',
                'no_hp' => '081264012431',
                'instansi' => 'Institut Teknologi Del (11S24031)',
                'status' => 'Menunggu Verifikasi',
                'bukti_bayar' => 'private/bukti_bayar/bukti_evt_0001.pdf',
                'alasan_tolak' => null,
                'diverifikasi_oleh' => null,
                'dibuat_pada' => $now->copy()->subDays(1),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nomor' => 'EVT-2026-0002',
                'event_id' => $eventBerbayarId,
                'anggota_id' => null,
                'nama' => 'Budi Santoso',
                'email' => 'budi.santoso@usu.ac.id',
                'no_hp' => '085270011223',
                'instansi' => 'Universitas Sumatera Utara',
                'status' => 'Menunggu Pembayaran',
                'bukti_bayar' => null,
                'alasan_tolak' => null,
                'diverifikasi_oleh' => null,
                'dibuat_pada' => $now->copy()->subHours(12),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nomor' => 'EVT-2026-0003',
                'event_id' => $eventBerbayarId,
                'anggota_id' => $anggotaIds['11S24012'],
                'nama' => 'Johan Christian Simanjuntak',
                'email' => 'ifs24012@students.del.ac.id',
                'no_hp' => '081264012412',
                'instansi' => 'Institut Teknologi Del (11S24012)',
                'status' => 'Terdaftar',
                'bukti_bayar' => 'private/bukti_bayar/bukti_evt_0003.pdf',
                'alasan_tolak' => null,
                'diverifikasi_oleh' => $akunIds['bendahara'],
                'dibuat_pada' => $now->copy()->subDays(2),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nomor' => 'EVT-2026-0004',
                'event_id' => $eventGratisId,
                'anggota_id' => $anggotaIds['11S24031'],
                'nama' => 'Erwin Juliandi Manurung',
                'email' => 'ifs24031@students.del.ac.id',
                'no_hp' => '081264012431',
                'instansi' => 'Institut Teknologi Del (11S24031)',
                'status' => 'Terdaftar',
                'bukti_bayar' => null,
                'alasan_tolak' => null,
                'diverifikasi_oleh' => null,
                'dibuat_pada' => $now->copy()->subDays(3),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 11. BERITA
        DB::table('berita')->insert([
            [
                'divisi_id' => $divKominfo,
                'penulis_id' => $akunIds['kadiv_kominfo'],
                'judul' => 'HIMASTI IT Del Resmi Luncurkan Portal Layanan Terintegrasi 2026',
                'isi' => "Himpunan Mahasiswa Sarjana Informatika (HIMASTI) Institut Teknologi Del resmi meluncurkan pembaruan portal web terintegrasi yang menggabungkan layanan informasi publik, Portal Anggota berbasis akun SDI, hingga Panel Pengurus berbasis peran.\n\nMelalui sistem baru ini, mahasiswa S1 Informatika dapat mengakses Bank Soal terverifikasi, mengajukan sesi Tutor Sebaya, mengirimkan aspirasi secara anonim maupun terbuka kepada MPH, serta memantau status pendaftaran event dan open recruitment secara transparan.",
                'gambar' => null,
                'status' => 'Terbit',
                'tanggal_terbit' => $now->copy()->subDays(2)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'divisi_id' => $divPendidikan,
                'penulis_id' => $akunIds['kadiv_pendidikan'],
                'judul' => 'Tim Informatika IT Del Raih Penghargaan di Ajang GEMASTIK Nasional',
                'isi' => "Delegasi mahasiswa S1 Informatika IT Del kembali menorehkan prestasi membanggakan di tingkat nasional pada kompetisi GEMASTIK.\n\nDivisi Pendidikan & Akademik HIMASTI terus membuka program bootcamp persiapan lomba dan pendampingan mentor bagi mahasiswa angkatan 2023 hingga 2025.",
                'gambar' => null,
                'status' => 'Terbit',
                'tanggal_terbit' => $now->copy()->subDays(7)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'divisi_id' => $divHumas,
                'penulis_id' => $akunIds['kadiv_humas'],
                'judul' => 'Alumni Talk HIMASTI Bahas Karier Software Engineer & Cloud Architect',
                'isi' => "Lebih dari 120 mahasiswa Informatika hadir dalam kegiatan Informatics Alumni Talk yang menghadirkan pembicara dari berbagai perusahaan teknologi terkemuka.\n\nPara alumni menekankan pentingnya penguasaan fundamental ilmu komputer, portofolio proyek nyata, serta kolaborasi tim melalui kegiatan himpunan.",
                'gambar' => null,
                'status' => 'Terbit',
                'tanggal_terbit' => $now->copy()->subDays(18)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 12. ALBUM GALERI & FOTO GALERI
        $album1Id = DB::table('album_galeri')->insertGetId([
            'divisi_id' => $divKominfo,
            'judul' => 'Dokumentasi Welcoming Party Informatika 2025',
            'tanggal_kegiatan' => $now->copy()->subDays(40)->toDateString(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $album2Id = DB::table('album_galeri')->insertGetId([
            'divisi_id' => $divHumas,
            'judul' => 'Informatics Alumni Talk & Sharing Session',
            'tanggal_kegiatan' => $now->copy()->subDays(20)->toDateString(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('foto_galeri')->insert([
            ['album_id' => $album1Id, 'file' => 'img/himasti-logo.png', 'keterangan' => 'Sesi pembukaan dan sambutan Ketua HIMASTI IT Del', 'created_at' => $now, 'updated_at' => $now],
            ['album_id' => $album1Id, 'file' => 'img/gorga-band.png', 'keterangan' => 'Foto bersama seluruh mahasiswa baru S1 Informatika', 'created_at' => $now, 'updated_at' => $now],
            ['album_id' => $album2Id, 'file' => 'img/himasti-mark.png', 'keterangan' => 'Diskusi panel bersama alumni S1 Informatika IT Del', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 13. PERIODE OPREC & 14. PENDAFTAR OPREC (1 periode sedang buka!)
        $oprecId = DB::table('periode_oprec')->insertGetId([
            'periode_id' => $periodeAktifId,
            'nama' => 'Open Recruitment Staf Muda HIMASTI 2026',
            'tanggal_buka' => $now->copy()->subDays(5)->toDateString(),
            'tanggal_tutup' => $now->copy()->addDays(25)->toDateString(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('pendaftar_oprec')->insert([
            [
                'periode_oprec_id' => $oprecId,
                'anggota_id' => $anggotaIds['11S24012'],
                'divisi_pilihan_id' => $divRistek,
                'alasan' => 'Ingin berkontribusi mengembangkan aplikasi dan workshop teknologi di HIMASTI.',
                'status' => 'Wawancara',
                'catatan' => 'Jadwal wawancara: Jumat pukul 16:00 WIB di Gedung 7.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'periode_oprec_id' => $oprecId,
                'anggota_id' => $anggotaIds['11S24019'],
                'divisi_pilihan_id' => $divKominfo,
                'alasan' => 'Berpengalaman di desain Figma dan ingin membantu publikasi kegiatan HIMASTI.',
                'status' => 'Diproses',
                'catatan' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 15. ASPIRASI & 16. TANGGAPAN ASPIRASI (termasuk anonim = true untuk BR-05)
        $asp1Id = DB::table('aspirasi')->insertGetId([
            'nomor' => 'ASP-2026-0001',
            'anggota_id' => $anggotaIds['11S24031'],
            'kategori' => 'Akademik',
            'judul' => 'Penambahan sesi Tutor Sebaya untuk mata kuliah Sistem Operasi',
            'isi' => 'Mohon agar Divisi Pendidikan dapat menambah jadwal tutor sebaya menjelang UTS untuk mata kuliah Sistem Operasi dan Basis Data.',
            'anonim' => false,
            'status' => 'Diproses',
            'dibuat_pada' => $now->copy()->subDays(4),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $asp2Id = DB::table('aspirasi')->insertGetId([
            'nomor' => 'ASP-2026-0002',
            'anggota_id' => $anggotaIds['11S24019'],
            'kategori' => 'Fasilitas',
            'judul' => 'Perbaikan konektivitas Wi-Fi di ruang belajar bersama',
            'isi' => 'Koneksi jaringan di lantai 2 sering melambat saat jam praktikum siang, mohon diteruskan ke pihak terkait kampus.',
            'anonim' => true,
            'status' => 'Baru',
            'dibuat_pada' => $now->copy()->subDays(1),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('tanggapan_aspirasi')->insert([
            'aspirasi_id' => $asp1Id,
            'akun_id' => $akunIds['mph'],
            'isi' => 'Terima kasih atas masukannya. MPH telah meneruskan usulan ini ke Divisi Pendidikan & Akademik dan jadwal tambahan sedang disiapkan untuk pekan depan.',
            'dibuat_pada' => $now->copy()->subDays(2),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 17. PRODUK MERCHANDISE (BR-15: Hubungi Penjual WhatsApp, tanpa keranjang/checkout)
        DB::table('produk')->insert([
            [
                'nama' => 'Jaket Himpunan HIMASTI Official Edition',
                'deskripsi' => 'Jaket resmi HIMASTI IT Del berbahan American Drill premium warna Navy dengan bordir logo HIMASTI dan ornamen Gorga.',
                'harga' => 185000,
                'varian' => 'Ukuran S, M, L, XL, XXL (Navy)',
                'foto' => null,
                'status' => 'Tersedia',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Kaos Informatics Coder IT Del',
                'deskripsi' => 'Kaos katun combed 24s nyaman untuk aktivitas harian kampus dan praktikum laboratorium.',
                'harga' => 95000,
                'varian' => 'Ukuran S, M, L, XL (Hitam / Biru Navy)',
                'foto' => null,
                'status' => 'Tersedia',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Lanyard & Card Holder HIMASTI',
                'deskripsi' => 'Lanyard printing dua sisi motif Navy & Kuning khas HIMASTI lengkap dengan card holder transparan.',
                'harga' => 28000,
                'varian' => 'All Size (Navy-Gold)',
                'foto' => null,
                'status' => 'Tersedia',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Tote Bag Kanvas Del Informatics Festival',
                'deskripsi' => 'Tote bag kanvas tebal edisi terbatas DIF yang muat laptop 15 inci.',
                'harga' => 55000,
                'varian' => 'Cream / Navy',
                'foto' => null,
                'status' => 'Habis',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 18. TRANSAKSI KEUANGAN (6 bulan agar grafik bulanan terisi rapi)
        $keuanganRows = [
            [$now->copy()->subMonths(4)->format('Y-m-10'), 'Pemasukan', 'Iuran Anggota', 3500000, 'Iuran kas anggota semester ganjil'],
            [$now->copy()->subMonths(4)->format('Y-m-22'), 'Pengeluaran', 'Kegiatan', 1200000, 'Konsumsi & spanduk Welcoming Party'],
            [$now->copy()->subMonths(3)->format('Y-m-08'), 'Pemasukan', 'Dana Usaha', 2150000, 'Penjualan Jaket & Kaos HIMASTI Batch 1'],
            [$now->copy()->subMonths(3)->format('Y-m-19'), 'Pengeluaran', 'Operasional', 650000, 'Pengadaan ATK dan perlengkapan sekretariat'],
            [$now->copy()->subMonths(2)->format('Y-m-05'), 'Pemasukan', 'Sponsorship', 4000000, 'Sponsor kegiatan Alumni Talk & Workshop'],
            [$now->copy()->subMonths(2)->format('Y-m-21'), 'Pengeluaran', 'Kegiatan', 1850000, 'Honorarium narasumber dan konsumsi Alumni Talk'],
            [$now->copy()->subMonths(1)->format('Y-m-12'), 'Pemasukan', 'Pendaftaran Event', 1750000, 'Kontribusi peserta Workshop Laravel & PostgreSQL'],
            [$now->copy()->subMonths(1)->format('Y-m-25'), 'Pengeluaran', 'Akademik', 450000, 'Pencetakan modul dan konsumsi Tutor Sebaya'],
            [$now->copy()->format('Y-m-02'), 'Pemasukan', 'Dana Usaha', 1250000, 'Penjualan Lanyard HIMASTI'],
        ];
        foreach ($keuanganRows as [$tgl, $jenis, $kat, $nom, $ket]) {
            DB::table('transaksi_keuangan')->insert([
                'tanggal' => $tgl,
                'jenis' => $jenis,
                'kategori' => $kat,
                'nominal' => $nom,
                'keterangan' => $ket,
                'bukti' => 'private/keuangan/bukti_transaksi_contoh.pdf',
                'dicatat_oleh' => $akunIds['bendahara'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 19. PEMIRA & 20. KANDIDAT (BR-13: hasil baru bisa diumumkan setelah tanggal_selesai)
        $pemiraId = DB::table('pemira')->insertGetId([
            'nama' => 'PEMIRA Ketua HIMASTI IT Del Periode 2026/2027',
            'tanggal_mulai' => $now->copy()->subDays(12)->toDateString(),
            'tanggal_selesai' => $now->copy()->subDays(2)->toDateString(), // sudah selesai -> Panitia bisa klik Umumkan Hasil
            'hasil_diumumkan' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('kandidat')->insert([
            [
                'pemira_id' => $pemiraId,
                'nomor_urut' => 1,
                'nama' => 'Samuel Pangaribuan & Clara Tampubolon',
                'foto' => null,
                'visi' => 'Mewujudkan HIMASTI yang Progresif, Terbuka, dan Berdaya Saing Global di Bidang Informatika.',
                'misi' => "1. Memperluas program Tutor Sebaya dan Bank Soal digital.\n2. Meningkatkan kolaborasi riset serta keikutsertaan kompetisi nasional.\n3. Mengoptimalkan transparansi anggaran dan program kerja himpunan.",
                'perolehan_suara' => 148,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'pemira_id' => $pemiraId,
                'nomor_urut' => 2,
                'nama' => 'Joshua Sinaga & Nadia Lumbantoruan',
                'foto' => null,
                'visi' => 'Sinergi Informatika yang Solid, Inovatif, dan Berkarakter MarTuhan, Marroha, Marbisuk.',
                'misi' => "1. Menghadirkan klinik proyek perangkat lunak lintas angkatan.\n2. Memperkuat jejaring alumni dan kemitraan industri.\n3. Membuka ruang aspirasi mahasiswa yang cepat dan terukur.",
                'perolehan_suara' => 121,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 21. BANK SOAL (BR-09: hanya Disetujui tampil ke anggota & hanya anggota login yang bisa unduh)
        DB::table('bank_soal')->insert([
            [
                'mata_kuliah' => 'Struktur Data & Algoritma',
                'semester' => 3,
                'tahun' => 2025,
                'file' => 'private/bank_soal/uas_struktur_data_2025.pdf',
                'status' => 'Disetujui',
                'alasan_tolak' => null,
                'pengunggah_anggota_id' => $anggotaIds['11S23005'],
                'disetujui_oleh' => $akunIds['kadiv_pendidikan'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'mata_kuliah' => 'Basis Data Relasional',
                'semester' => 4,
                'tahun' => 2025,
                'file' => 'private/bank_soal/uts_basis_data_2025.pdf',
                'status' => 'Disetujui',
                'alasan_tolak' => null,
                'pengunggah_anggota_id' => $anggotaIds['11S23018'],
                'disetujui_oleh' => $akunIds['kadiv_pendidikan'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'mata_kuliah' => 'Rekayasa Perangkat Lunak',
                'semester' => 5,
                'tahun' => 2026,
                'file' => 'private/bank_soal/uts_rpl_2026.pdf',
                'status' => 'Disetujui',
                'alasan_tolak' => null,
                'pengunggah_anggota_id' => $anggotaIds['11S24031'],
                'disetujui_oleh' => $akunIds['bph'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'mata_kuliah' => 'Sistem Operasi',
                'semester' => 4,
                'tahun' => 2026,
                'file' => 'private/bank_soal/kuis_sistem_operasi_2026.pdf',
                'status' => 'Menunggu Persetujuan',
                'alasan_tolak' => null,
                'pengunggah_anggota_id' => $anggotaIds['11S24031'],
                'disetujui_oleh' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 22. PERMINTAAN TUTOR SEBAYA (BR-10: Pengumuman hanya untuk status Disetujui)
        DB::table('permintaan_tutor')->insert([
            [
                'anggota_id' => $anggotaIds['11S24031'],
                'mata_kuliah' => 'Struktur Data & Algoritma',
                'topik' => 'Binary Search Tree, AVL Tree, dan Graph Traversal (BFS/DFS)',
                'waktu_luang' => 'Selasa & Kamis pukul 16:00 - 18:00 WIB',
                'mode' => 'Luring',
                'status' => 'Disetujui',
                'tutor_id' => $anggotaIds['11S23005'],
                'jadwal' => $now->copy()->addDays(4)->format('d M Y') . ', 16:30 WIB',
                'tempat_atau_tautan' => 'Gedung 7 Ruang 714 IT Del',
                'alasan_tolak' => null,
                'ditangani_oleh' => $akunIds['kadiv_pendidikan'],
                'isi_pengumuman' => 'Dibuka sesi Tutor Sebaya Struktur Data (BST & Graph) bersama Kak Dian Pratiwi (11S23005). Terbuka bagi seluruh mahasiswa S1 Informatika yang ingin ikut belajar bersama!',
                'diumumkan_pada' => $now->copy()->subHours(6),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'anggota_id' => $anggotaIds['11S24012'],
                'mata_kuliah' => 'Basis Data Relasional',
                'topik' => 'Normalisasi 1NF-BCNF dan Optimasi Query SQL PostgreSQL',
                'waktu_luang' => 'Rabu pukul 19:00 WIB',
                'mode' => 'Daring',
                'status' => 'Mencari Tutor',
                'tutor_id' => null,
                'jadwal' => null,
                'tempat_atau_tautan' => null,
                'alasan_tolak' => null,
                'ditangani_oleh' => $akunIds['kadiv_pendidikan'],
                'isi_pengumuman' => null,
                'diumumkan_pada' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'anggota_id' => $anggotaIds['11S24019'],
                'mata_kuliah' => 'Pemrograman Berorientasi Objek',
                'topik' => 'Design Pattern & SOLID Principle di Java',
                'waktu_luang' => 'Jumat sore pukul 15:30 WIB',
                'mode' => 'Luring',
                'status' => 'Menunggu',
                'tutor_id' => null,
                'jadwal' => null,
                'tempat_atau_tautan' => null,
                'alasan_tolak' => null,
                'ditangani_oleh' => null,
                'isi_pengumuman' => null,
                'diumumkan_pada' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 23. KALENDER AKADEMIK
        DB::table('kalender_akademik')->insert([
            [
                'judul' => 'Ujian Tengah Semester (UTS) Genap 2025/2026',
                'jenis' => 'Ujian',
                'tanggal_mulai' => $now->copy()->addDays(12)->toDateString(),
                'tanggal_selesai' => $now->copy()->addDays(17)->toDateString(),
                'keterangan' => 'Pelaksanaan UTS seluruh mata kuliah Prodi S1 Informatika IT Del.',
                'dibuat_oleh' => $akunIds['kadiv_pendidikan'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Batas Akhir Pengumpulan Proposal GEMASTIK 2026',
                'jenis' => 'Deadline',
                'tanggal_mulai' => $now->copy()->addDays(6)->toDateString(),
                'tanggal_selesai' => $now->copy()->addDays(6)->toDateString(),
                'keterangan' => 'Seluruh tim Informatika wajib mengunggah proposal sebelum pukul 23:59 WIB.',
                'dibuat_oleh' => $akunIds['kadiv_pendidikan'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Rapat Evaluasi Program Kerja Tengah Periode HIMASTI',
                'jenis' => 'Organisasi',
                'tanggal_mulai' => $now->copy()->addDays(3)->toDateString(),
                'tanggal_selesai' => $now->copy()->addDays(3)->toDateString(),
                'keterangan' => 'Evaluasi seluruh divisi bersama BPH dan MPH.',
                'dibuat_oleh' => $akunIds['bph'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'judul' => 'Libur Hari Raya Nasional',
                'jenis' => 'Libur',
                'tanggal_mulai' => $now->copy()->addDays(22)->toDateString(),
                'tanggal_selesai' => $now->copy()->addDays(23)->toDateString(),
                'keterangan' => 'Kegiatan perkuliahan diliburkan sesuai kalender akademik IT Del.',
                'dibuat_oleh' => $akunIds['kadiv_pendidikan'],
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 24. PRESTASI — Muat SEMUA 175 data prestasi nyata mahasiswa S1 Informatika IT Del + 2 pending verifikasi!
        $jsonPath = database_path('seeders/data_prestasi_175.json');
        if (file_exists($jsonPath)) {
            $items = json_decode(file_get_contents($jsonPath), true) ?? [];
            $batch = [];
            foreach ($items as $item) {
                $tahun = (int) ($item['tahun'] ?? 2024);
                $tgl = $this->parseIndonesianDate($item['tanggal'] ?? null, $tahun);
                $tingkat = $this->normalizeTingkat($item['tingkat'] ?? 'Nasional');
                $batch[] = [
                    'anggota_id' => null,
                    'nama_mahasiswa' => $item['nama_mahasiswa'] ?? 'Mahasiswa S1 Informatika',
                    'nama_lomba' => mb_substr((string) ($item['nama_kompetisi'] ?? 'Kompetisi Informatika'), 0, 250),
                    'capaian' => mb_substr((string) ($item['capaian'] ?? 'Juara / Finalis'), 0, 145),
                    'penyelenggara' => mb_substr((string) ($item['penyelenggara'] ?? 'Penyelenggara Resmi'), 0, 195),
                    'tingkat' => $tingkat,
                    'tanggal' => $tgl,
                    'bukti' => null,
                    'status' => 'Disetujui',
                    'alasan_tolak' => null,
                    'diverifikasi_oleh' => $akunIds['bph'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            foreach (array_chunk($batch, 50) as $chunk) {
                DB::table('prestasi')->insert($chunk);
            }
        }

        // Tambah 2 prestasi anggota yang Menunggu Verifikasi BPH (BR-11)
        DB::table('prestasi')->insert([
            [
                'anggota_id' => $anggotaIds['11S24031'],
                'nama_mahasiswa' => 'Erwin Juliandi Manurung',
                'nama_lomba' => 'Hackathon Nasional Inovasi Digital 2026',
                'capaian' => 'Juara 2 Kategori Software Engineering',
                'penyelenggara' => 'Kementerian Komunikasi dan Digital RI',
                'tingkat' => 'Nasional',
                'tanggal' => $now->copy()->subDays(5)->toDateString(),
                'bukti' => 'private/prestasi/sertifikat_hackathon_2026.pdf',
                'status' => 'Menunggu Verifikasi',
                'alasan_tolak' => null,
                'diverifikasi_oleh' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'anggota_id' => $anggotaIds['11S24012'],
                'nama_mahasiswa' => 'Johan Christian Simanjuntak',
                'nama_lomba' => 'ICPC Asia Jakarta Regional Contest',
                'capaian' => 'Honorable Mention',
                'penyelenggara' => 'ICPC Foundation & BINUS University',
                'tingkat' => 'Internasional',
                'tanggal' => $now->copy()->subDays(9)->toDateString(),
                'bukti' => 'private/prestasi/sertifikat_icpc_2026.pdf',
                'status' => 'Menunggu Verifikasi',
                'alasan_tolak' => null,
                'diverifikasi_oleh' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 25. KERJA SAMA
        DB::table('kerja_sama')->insert([
            [
                'nama' => 'Rizky Pratama',
                'email' => 'rizky.pratama@techcorp.id',
                'instansi' => 'PT Solusi Awan Nusantara',
                'jenis' => 'Sponsorship',
                'pesan' => 'Kami tertarik menjadi mitra sponsor dan menyediakan pembicara tamu untuk acara Del Informatics Festival 2026.',
                'status' => 'Baru',
                'catatan' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Sinta Dewi',
                'email' => 'sinta@media-kampus.id',
                'instansi' => 'Komunitas Developer Sumatera',
                'jenis' => 'Media Partner',
                'pesan' => 'Penawaran kolaborasi publikasi media partner untuk workshop pemrograman mahasiswa se-Sumatera Utara.',
                'status' => 'Dihubungi',
                'catatan' => 'Sudah dihubungi via email oleh Divisi Humas pada 2 hari lalu.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 26. LOG AKTIVITAS (BR-16: hanya tambah & baca, tidak bisa diubah/dihapus)
        DB::table('log_aktivitas')->insert([
            [
                'akun_id' => $akunIds['superadmin'],
                'modul' => 'Akun Pengurus',
                'aktivitas' => 'Inisialisasi Akun Pengurus Periode 2025/2026',
                'keterangan' => 'Seluruh peran pengurus (Super Admin, BPH, Ketua Divisi, Bendahara, Panitia Pemira, MPH) aktif.',
                'waktu' => $now->copy()->subDays(5),
            ],
            [
                'akun_id' => $akunIds['bph'],
                'modul' => 'Program Kerja',
                'aktivitas' => 'Menyetujui Proposal Program Kerja',
                'keterangan' => 'Menyetujui proposal Klinik Tutor Sebaya & Bank Soal Terpadu.',
                'waktu' => $now->copy()->subDays(3),
            ],
            [
                'akun_id' => $akunIds['bendahara'],
                'modul' => 'Event dan Pendaftaran',
                'aktivitas' => 'Verifikasi Pembayaran Event',
                'keterangan' => 'Menyetujui bukti bayar pendaftaran EVT-2026-0003 (Johan Christian Simanjuntak).',
                'waktu' => $now->copy()->subDays(2),
            ],
            [
                'akun_id' => $akunIds['kadiv_pendidikan'],
                'modul' => 'Akademik',
                'aktivitas' => 'Membuat Pengumuman Tutor Sebaya',
                'keterangan' => 'Mempublikasikan jadwal Tutor Sebaya Struktur Data & Algoritma.',
                'waktu' => $now->copy()->subHours(6),
            ],
        ]);
    }

    private function parseIndonesianDate(?string $raw, int $fallbackYear): string
    {
        if (! $raw) {
            return sprintf('%04d-06-15', max(2018, min(2026, $fallbackYear)));
        }
        $months = [
            'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
            'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
            'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
            'jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4, 'jun' => 6, 'jul' => 7,
            'agu' => 8, 'ags' => 8, 'sep' => 9, 'okt' => 10, 'nov' => 11, 'des' => 12,
        ];
        $lower = mb_strtolower(trim($raw));
        if (preg_match('/(\d{1,2})\s+([a-z]+)\s+(\d{4})/', $lower, $m)) {
            $d = max(1, min(28, (int) $m[1]));
            $mon = $months[$m[2]] ?? 6;
            $y = (int) $m[3];
            return sprintf('%04d-%02d-%02d', $y, $mon, $d);
        }
        if (preg_match('/(\d{4})-(\d{2})-(\d{2})/', $lower, $m)) {
            return $m[0];
        }
        return sprintf('%04d-06-15', max(2018, min(2026, $fallbackYear)));
    }

    private function normalizeTingkat(string $raw): string
    {
        $l = mb_strtolower($raw);
        if (str_contains($l, 'internasional') || str_contains($l, 'international')) {
            return 'Internasional';
        }
        if (str_contains($l, 'nasional') || str_contains($l, 'national')) {
            return 'Nasional';
        }
        if (str_contains($l, 'regional') || str_contains($l, 'provinsi') || str_contains($l, 'wilayah')) {
            return 'Regional/Provinsi';
        }
        return 'Lokal/Institusi';
    }

    private function seedSampleFiles(): void
    {
        $minimalPdf = "%PDF-1.4\n1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R >> endobj\n4 0 obj << /Length 44 >> stream\nBT /F1 14 Tf 72 720 Td (Dokumen Resmi HIMASTI IT Del) Tj ET\nendstream endobj\nxref\n0 5\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000202 00000 n \ntrailer << /Size 5 /Root 1 0 R >>\nstartxref\n295\n%%EOF\n";

        $files = [
            'private/bank_soal/uas_struktur_data_2025.pdf',
            'private/bank_soal/uts_basis_data_2025.pdf',
            'private/bank_soal/uts_rpl_2026.pdf',
            'private/bank_soal/kuis_sistem_operasi_2026.pdf',
            'private/proker/proposal_tutor_sebaya.pdf',
            'private/proker/proposal_dif_2026.pdf',
            'private/proker/proposal_alumni_talk.pdf',
            'private/proker/proposal_jurnalistik.pdf',
            'private/proker/lpj_jurnalistik.pdf',
            'private/bukti_bayar/bukti_evt_0001.pdf',
            'private/bukti_bayar/bukti_evt_0003.pdf',
            'private/keuangan/bukti_transaksi_contoh.pdf',
            'private/prestasi/sertifikat_hackathon_2026.pdf',
            'private/prestasi/sertifikat_icpc_2026.pdf',
        ];

        foreach ($files as $path) {
            if (! Storage::disk('local')->exists($path)) {
                Storage::disk('local')->put($path, $minimalPdf);
            }
        }
    }
}
