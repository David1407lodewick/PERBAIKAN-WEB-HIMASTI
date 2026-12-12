<?php

namespace Tests\Feature;

use App\Models\AkunPengurus;
use App\Models\AlbumGaleri;
use App\Models\Anggota;
use App\Models\Aspirasi;
use App\Models\BankSoal;
use App\Models\BannerBeranda;
use App\Models\Berita;
use App\Models\Divisi;
use App\Models\EventKegiatan;
use App\Models\Kelas;
use App\Models\LogAktivitas;
use App\Models\PembayaranKasKelas;
use App\Models\Pemira;
use App\Models\PendaftaranEvent;
use App\Models\PengaturanSitus;
use App\Models\Pengurus;
use App\Models\PeriodeKas;
use App\Models\PeriodeOprec;
use App\Models\Prestasi;
use App\Models\Produk;
use App\Models\ProgramKerja;
use App\Models\TransaksiKeuangan;
use Database\Seeders\HimastiReengineeringSeeder;
use Database\Seeders\KasKelasSeeder;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class HimastiSrsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(HimastiReengineeringSeeder::class);
        $this->seed(SiteSettingSeeder::class);
        $this->seed(KasKelasSeeder::class);
    }

    private function inertiaPage($response): array
    {
        $html = $response->getContent();
        preg_match('/data-page="([^"]+)"/', $html, $matches);
        $this->assertNotEmpty($matches[1] ?? null, 'Respon tidak mengandung payload Inertia data-page.');

        $decoded = json_decode(html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8'), true);
        $this->assertIsArray($decoded);

        return $decoded;
    }

    public function test_semua_halaman_publik_inertia_dan_bebas_kode_srs_serta_akun_uji(): void
    {
        $publicUrls = [
            '/',
            '/tentang',
            '/proker',
            '/event',
            '/event/cek-status',
            '/berita',
            '/galeri',
            '/store',
            '/prestasi',
            '/pemira',
            '/kalender',
            '/kalender?mode=minggu',
            '/keuangan',
            '/oprec',
            '/kerja-sama',
            '/login',
            '/login-gagal',
            '/login-dikunci',
            '/session-expired',
        ];

        foreach ($publicUrls as $url) {
            $resp = $this->get($url)->assertStatus(200);
            $page = $this->inertiaPage($resp);
            $this->assertStringStartsWith('himasti/', $page['component'], "Komponen Inertia tidak sesuai di {$url}");

            $jsonPayload = json_encode($page['props']);
            $this->assertDoesNotMatchRegularExpression(
                '/\b(UC-\d+|BR-\d+|MOD-\d+|Layar \d+|SRS \d)/',
                $jsonPayload,
                "Kode teknis masih tampil di payload Inertia {$url}"
            );
        }

        // Halaman login tidak mengandung kredensial uji
        $loginHtml = $this->get('/login')->getContent();
        $this->assertStringNotContainsString('himasti123', $loginHtml);
        $this->assertStringNotContainsString('Akun Uji Cepat', $loginHtml);

        // Store menggunakan tautan WhatsApp tanpa keranjang
        $storePage = $this->inertiaPage($this->get('/store')->assertStatus(200));
        $this->assertNotEmpty($storePage['props']['produks']);
        $this->assertStringContainsString('wa.me/', $storePage['props']['produks'][0]['wa_url']);

        // Prestasi publik menampilkan >= 175 data terverifikasi
        $this->assertGreaterThanOrEqual(175, Prestasi::where('status', 'Disetujui')->count());
        $prestasiPage = $this->inertiaPage($this->get('/prestasi')->assertStatus(200));
        $this->assertGreaterThanOrEqual(175, $prestasiPage['props']['totalDisetujui']);
    }

    public function test_tugas1_keuangan_kas_per_kelas_sinkron_transaksi_publik_dan_rbac(): void
    {
        $superAdmin = AkunPengurus::where('username', 'superadmin')->firstOrFail();
        $bendahara = AkunPengurus::where('username', 'bendahara')->firstOrFail();
        $bph = AkunPengurus::where('username', 'bph')->firstOrFail();
        $kadiv = AkunPengurus::where('username', 'kadiv_humas')->firstOrFail();
        $pemira = AkunPengurus::where('username', 'pemira')->firstOrFail();
        $mph = AkunPengurus::where('username', 'mph')->firstOrFail();

        // RBAC Tabel 1: Bendahara & Super Admin = Mode Edit (E); peran lain = Mode Lihat (L: GET 200, POST 403)
        $this->withSession(['pengurus_id' => $bendahara->id])->get('/admin/keuangan')->assertStatus(200);
        $this->withSession(['pengurus_id' => $superAdmin->id])->get('/admin/keuangan')->assertStatus(200);
        $this->withSession(['pengurus_id' => $bph->id])->get('/admin/keuangan')->assertStatus(200);
        $this->withSession(['pengurus_id' => $kadiv->id])->get('/admin/keuangan')->assertStatus(200);
        $this->withSession(['pengurus_id' => $pemira->id])->get('/admin/keuangan')->assertStatus(200);
        $this->withSession(['pengurus_id' => $mph->id])->get('/admin/keuangan')->assertStatus(200);
        $this->withSession(['pengurus_id' => $bph->id])->post('/admin/keuangan/periode-kas', [])->assertStatus(403);
        $this->withSession(['pengurus_id' => $kadiv->id])->post('/admin/keuangan/periode-kas', [])->assertStatus(403);
        $this->withSession(['pengurus_id' => $pemira->id])->post('/admin/keuangan/periode-kas', [])->assertStatus(403);
        $this->withSession(['pengurus_id' => $mph->id])->post('/admin/keuangan/periode-kas', [])->assertStatus(403);

        // Master 8 kelas tersedia (11IF1..14IF2)
        $this->assertEquals(8, Kelas::where('aktif', true)->count());

        // Bendahara membuat periode Desember 2026
        $this->withSession(['pengurus_id' => $bendahara->id])
            ->post('/admin/keuangan/periode-kas', [
                'bulan' => 12,
                'tahun' => 2026,
                'nominal_per_kelas' => 120000,
                'tenggat_bayar' => '2026-12-25',
            ])->assertRedirect();

        $periodeDes = PeriodeKas::where('bulan', 12)->where('tahun', 2026)->firstOrFail();
        $this->assertEquals('Desember 2026', $periodeDes->nama);
        $this->assertEquals(8, PembayaranKasKelas::where('periode_kas_id', $periodeDes->id)->count());

        // Duplikat bulan yang sama ditolak
        $this->withSession(['pengurus_id' => $bendahara->id])
            ->post('/admin/keuangan/periode-kas', [
                'bulan' => 12,
                'tahun' => 2026,
                'nominal_per_kelas' => 120000,
            ])->assertSessionHas('error');

        $pemasukanAwal = (int) TransaksiKeuangan::where('jenis', 'Pemasukan')->sum('nominal');
        $trxCountAwal = TransaksiKeuangan::count();

        $row11IF1 = PembayaranKasKelas::where('periode_kas_id', $periodeDes->id)
            ->whereHas('kelas', fn ($q) => $q->where('kode', '11IF1'))->firstOrFail();
        $row14IF2 = PembayaranKasKelas::where('periode_kas_id', $periodeDes->id)
            ->whereHas('kelas', fn ($q) => $q->where('kode', '14IF2'))->firstOrFail();

        // Tandai 11IF1 Sudah Bayar (single)
        $this->withSession(['pengurus_id' => $bendahara->id])
            ->post("/admin/keuangan/kas/{$row11IF1->id}/bayar", [
                'tanggal_bayar' => '2026-12-05',
                'nominal' => 120000,
                'catatan' => 'Lunas tunai',
            ])->assertSessionHas('success');

        // Tandai ulang 11IF1 tidak menimbulkan duplikasi transaksi
        $this->withSession(['pengurus_id' => $bendahara->id])
            ->post("/admin/keuangan/kas/{$row11IF1->id}/bayar", [
                'tanggal_bayar' => '2026-12-05',
                'nominal' => 120000,
            ])->assertSessionHas('success');

        $this->assertEquals($trxCountAwal + 1, TransaksiKeuangan::count());
        $this->assertEquals($pemasukanAwal + 120000, (int) TransaksiKeuangan::where('jenis', 'Pemasukan')->sum('nominal'));

        // Tandai 14IF2 Sudah Bayar (bulk)
        $this->withSession(['pengurus_id' => $bendahara->id])
            ->post('/admin/keuangan/kas/bulk-bayar', [
                'pembayaran_ids' => [$row14IF2->id],
                'tanggal_bayar' => '2026-12-06',
                'nominal' => 120000,
            ])->assertSessionHas('success');

        $this->assertEquals($trxCountAwal + 2, TransaksiKeuangan::count());
        $this->assertEquals($pemasukanAwal + 240000, (int) TransaksiKeuangan::where('jenis', 'Pemasukan')->sum('nominal'));

        // Verifikasi halaman publik /keuangan (tanpa login): angka cocok & tidak bocor data pribadi/nota
        $pubResp = $this->get("/keuangan?periode_kas_id={$periodeDes->id}")->assertStatus(200);
        $pubPage = $this->inertiaPage($pubResp);
        $this->assertEquals('himasti/Public/Keuangan', $pubPage['component']);
        $this->assertEquals($pemasukanAwal + 240000, $pubPage['props']['ringkasan']['total_pemasukan']);
        $this->assertEquals(2, $pubPage['props']['sudahBayarCount']);
        $this->assertEquals(8, $pubPage['props']['totalKelasAktif']);
        $this->assertStringNotContainsString('11S24031', json_encode($pubPage['props']));
        $this->assertStringNotContainsString('bukti_url', json_encode($pubPage['props']['transaksis']));

        // Batalkan 11IF1 -> status kembali Belum Bayar & pemasukan berkurang 120.000
        $this->withSession(['pengurus_id' => $bendahara->id])
            ->post("/admin/keuangan/kas/{$row11IF1->id}/batal")
            ->assertSessionHas('success');

        $row11IF1->refresh();
        $this->assertEquals(PembayaranKasKelas::STATUS_BELUM, $row11IF1->status);
        $this->assertNull($row11IF1->transaksi_keuangan_id);
        $this->assertEquals($pemasukanAwal + 120000, (int) TransaksiKeuangan::where('jenis', 'Pemasukan')->sum('nominal'));

        // Ekspor rekap kas Excel berhasil (200)
        $this->withSession(['pengurus_id' => $bendahara->id])
            ->get('/admin/keuangan/kas/export-excel')
            ->assertStatus(200);
    }

    public function test_tugas2_status_anggota_aktif_tidak_aktif_alumni_dan_pembatasan_akses(): void
    {
        $bph = AkunPengurus::where('username', 'bph')->firstOrFail();
        $anggotaA = Anggota::where('nim', '11S24031')->firstOrFail();
        $anggotaB = Anggota::where('nim', '11S24012')->firstOrFail();

        // Admin mengubah status anggotaA menjadi Alumni
        $this->withSession(['pengurus_id' => $bph->id])
            ->post("/admin/anggota/{$anggotaA->id}", [
                'nama' => $anggotaA->nama,
                'angkatan' => $anggotaA->angkatan,
                'kelas_id' => null,
                'status' => Anggota::STATUS_ALUMNI,
            ])->assertSessionHas('success');

        // Admin mengubah status anggotaB secara massal menjadi Tidak Aktif
        $this->withSession(['pengurus_id' => $bph->id])
            ->post('/admin/anggota/bulk-status', [
                'anggota_ids' => [$anggotaB->id],
                'status' => Anggota::STATUS_TIDAK_AKTIF,
            ])->assertSessionHas('success');

        $this->assertEquals(Anggota::STATUS_ALUMNI, $anggotaA->fresh()->status);
        $this->assertEquals(Anggota::STATUS_TIDAK_AKTIF, $anggotaB->fresh()->status);

        // Filter publik di /tentang?status_anggota=Alumni menampilkan anggotaA & tidak menampilkan anggotaB
        $tentangAlumni = $this->inertiaPage($this->get('/tentang?status_anggota=Alumni')->assertStatus(200));
        $namaList = collect($tentangAlumni['props']['anggotaList'])->pluck('nama')->all();
        $this->assertContains($anggotaA->nama, $namaList);
        $this->assertNotContains($anggotaB->nama, $namaList);

        // Alumni & Tidak Aktif ditolak masuk Portal Anggota
        $this->post('/login/anggota', ['sdi_identifier' => $anggotaA->nim, 'password' => 'himasti123'])
            ->assertRedirect('/login?tab=anggota')->assertSessionHas('error');
        $this->post('/login/anggota', ['sdi_identifier' => $anggotaB->nim, 'password' => 'himasti123'])
            ->assertRedirect('/login?tab=anggota')->assertSessionHas('error');

        // Even dengan session lama, middleware EnsureAnggotaAuthenticated memblokir Alumni
        $this->withSession(['anggota_id' => $anggotaA->id])
            ->get('/portal/dashboard')
            ->assertRedirect('/login?tab=anggota')
            ->assertSessionHas('error');

        // Event khusus Anggota saja memblokir Alumni, namun Event Umum tetap bisa diikuti
        $divisi = Divisi::firstOrFail();
        $evAnggota = EventKegiatan::create([
            'divisi_id' => $divisi->id,
            'judul' => 'Workshop Khusus Anggota Aktif',
            'tanggal' => Carbon::today()->addDays(10)->toDateString(),
            'waktu' => '10.00 WIB',
            'tempat' => 'GD 512',
            'status' => 'Terbit',
            'pendaftaran_dibuka' => true,
            'sasaran_peserta' => 'Anggota saja',
            'kuota' => 50,
            'biaya' => 0,
        ]);

        $this->withSession(['anggota_id' => $anggotaA->id])
            ->post("/event/{$evAnggota->id}/daftar", [
                'nama' => $anggotaA->nama,
                'email' => $anggotaA->email,
                'no_hp' => '081234567890',
            ])->assertSessionHas('error');

        $evUmum = EventKegiatan::where('sasaran_peserta', 'Umum')->where('status', 'Terbit')->firstOrFail();
        $this->withSession(['anggota_id' => $anggotaA->id])
            ->post("/event/{$evUmum->id}/daftar", [
                'nama' => $anggotaA->nama,
                'email' => 'alumni.umum@example.com',
                'no_hp' => '081234567890',
            ])->assertRedirect();
    }

    public function test_tugas3_upload_dan_ganti_gambar_terpusat_serta_multi_upload_galeri(): void
    {
        Storage::fake('public');
        $superAdmin = AkunPengurus::where('username', 'superadmin')->firstOrFail();
        $divisi = Divisi::whereHas('periode', fn ($q) => $q->where('aktif', true))->firstOrFail();

        // 1. Upload & Ganti Gambar Berita -> file lama terhapus, URL baru 200
        $this->withSession(['pengurus_id' => $superAdmin->id])
            ->post('/admin/berita', [
                'divisi_id' => $divisi->id,
                'judul' => 'Berita Uji Gambar Terpusat',
                'isi' => 'Konten berita lengkap.',
                'status' => 'Terbit',
                'tanggal_terbit' => Carbon::today()->toDateString(),
                'gambar' => UploadedFile::fake()->image('berita-1.jpg', 800, 450),
            ])->assertRedirect();

        $berita = Berita::where('judul', 'Berita Uji Gambar Terpusat')->firstOrFail();
        $oldPath = $berita->gambar;
        Storage::disk('public')->assertExists($oldPath);

        $this->withSession(['pengurus_id' => $superAdmin->id])
            ->post("/admin/berita/{$berita->id}/foto", [
                'gambar' => UploadedFile::fake()->image('berita-2.png', 800, 450),
            ])->assertRedirect();

        $berita->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($berita->gambar);

        $imgUrl = $berita->image_url;
        $this->assertNotNull($imgUrl);
        $this->get(parse_url($imgUrl, PHP_URL_PATH))->assertStatus(200);

        // 2. Multi-upload Galeri (3 foto sekaligus)
        $album = AlbumGaleri::firstOrFail();
        $fotoAwal = $album->foto()->count();
        $this->withSession(['pengurus_id' => $superAdmin->id])
            ->post("/admin/album/{$album->id}/foto", [
                'files' => [
                    UploadedFile::fake()->image('galeri-a.jpg', 600, 400),
                    UploadedFile::fake()->image('galeri-b.png', 600, 400),
                    UploadedFile::fake()->image('galeri-c.jpg', 600, 400),
                ],
                'keterangan' => 'Dokumentasi multi foto',
            ])->assertRedirect();

        $this->assertEquals($fotoAwal + 3, $album->foto()->count());

        // 3. Ganti Foto Divisi, Pengurus, Banner, Proker, Event, Produk, Logo Situs
        $this->withSession(['pengurus_id' => $superAdmin->id])
            ->post("/admin/divisi/{$divisi->id}/foto", ['foto' => UploadedFile::fake()->image('divisi.jpg')])
            ->assertRedirect();
        Storage::disk('public')->assertExists($divisi->fresh()->foto);

        $proker = ProgramKerja::firstOrFail();
        $this->withSession(['pengurus_id' => $superAdmin->id])
            ->post("/admin/proker/{$proker->id}/foto", ['gambar' => UploadedFile::fake()->image('proker.png')])
            ->assertRedirect();
        Storage::disk('public')->assertExists($proker->fresh()->gambar);

        $produk = Produk::firstOrFail();
        $this->withSession(['pengurus_id' => $superAdmin->id])
            ->post("/admin/merchandise/produk/{$produk->id}/foto", ['foto' => UploadedFile::fake()->image('produk.jpg')])
            ->assertRedirect();
        Storage::disk('public')->assertExists($produk->fresh()->foto);

        $this->withSession(['pengurus_id' => $superAdmin->id])
            ->post('/admin/pengaturan-situs', [
                'nama_situs' => 'HIMASTI IT Del',
                'logo' => UploadedFile::fake()->image('logo-baru.png', 200, 200),
            ])->assertRedirect();
        Storage::disk('public')->assertExists(PengaturanSitus::aktif()->logo);

        // 4. Reject berkas non-gambar dengan pesan error validasi
        $this->withSession(['pengurus_id' => $superAdmin->id])
            ->post("/admin/berita/{$berita->id}/foto", [
                'gambar' => UploadedFile::fake()->create('bukan-gambar.pdf', 100, 'application/pdf'),
            ])->assertSessionHasErrors('gambar');
    }

    public function test_rbac_oprec_kontak_aspirasi_lpj_dan_aturan_bisnis_lengkap(): void
    {
        $superAdmin = AkunPengurus::where('username', 'superadmin')->firstOrFail();
        $bph = AkunPengurus::where('username', 'bph')->firstOrFail();
        $bendahara = AkunPengurus::where('username', 'bendahara')->firstOrFail();
        $pemira = AkunPengurus::where('username', 'pemira')->firstOrFail();
        $mph = AkunPengurus::where('username', 'mph')->firstOrFail();

        // Matriks RBAC Resmi Tabel 1:
        // Open Recruitment: Super Admin, BPH, Bendahara = E; Panitia Pemira, MPH = L (GET 200, POST 403)
        $this->withSession(['pengurus_id' => $superAdmin->id])->get('/admin/oprec')->assertStatus(200);
        $this->withSession(['pengurus_id' => $bph->id])->get('/admin/oprec')->assertStatus(200);
        $this->withSession(['pengurus_id' => $bendahara->id])->get('/admin/oprec')->assertStatus(200);
        $this->withSession(['pengurus_id' => $pemira->id])->get('/admin/oprec')->assertStatus(200);
        $this->withSession(['pengurus_id' => $mph->id])->get('/admin/oprec')->assertStatus(200);
        $this->withSession(['pengurus_id' => $pemira->id])->post('/admin/oprec/periode', [])->assertStatus(403);
        $this->withSession(['pengurus_id' => $mph->id])->post('/admin/oprec/periode', [])->assertStatus(403);

        // Pemira: Super Admin & Panitia Pemira = E; BPH = L (GET 200, POST 403)
        $this->withSession(['pengurus_id' => $pemira->id])->get('/admin/pemira')->assertStatus(200);
        $this->withSession(['pengurus_id' => $bph->id])->get('/admin/pemira')->assertStatus(200);
        $this->withSession(['pengurus_id' => $bph->id])->post('/admin/pemira', [])->assertStatus(403);

        // Akun Pengurus & Pengaturan: Super Admin, BPH, Bendahara = E; Panitia Pemira, MPH = L (GET 200, POST 403)
        $this->withSession(['pengurus_id' => $bph->id])->get('/admin/pengaturan-kontak')->assertStatus(200);
        $this->withSession(['pengurus_id' => $bendahara->id])->get('/admin/pengaturan-kontak')->assertStatus(200);
        $this->withSession(['pengurus_id' => $pemira->id])->get('/admin/pengaturan-kontak')->assertStatus(200);
        $this->withSession(['pengurus_id' => $mph->id])->get('/admin/pengaturan-kontak')->assertStatus(200);
        $this->withSession(['pengurus_id' => $pemira->id])->post('/admin/pengaturan-kontak', [])->assertStatus(403);
        $this->withSession(['pengurus_id' => $mph->id])->post('/admin/pengaturan-kontak', [])->assertStatus(403);

        // Hasil Rapat: Super Admin & BPH = E; Bendahara, MPH, Pemira = L (GET 200, POST 403)
        $this->withSession(['pengurus_id' => $bph->id])->get('/admin/hasil-rapat')->assertStatus(200);
        $this->withSession(['pengurus_id' => $bendahara->id])->get('/admin/hasil-rapat')->assertStatus(200);
        $this->withSession(['pengurus_id' => $bendahara->id])->post('/admin/hasil-rapat', [])->assertStatus(403);
        $this->withSession(['pengurus_id' => $mph->id])->post('/admin/hasil-rapat', [])->assertStatus(403);

        // Akademik: Kadiv Pendidikan = E; Kadiv Humas = L (GET 200, POST 403)
        $kadivPendidikan = AkunPengurus::where('username', 'kadiv_pendidikan')->firstOrFail();
        $kadivHumas = AkunPengurus::where('username', 'kadiv_humas')->firstOrFail();
        $this->withSession(['pengurus_id' => $kadivHumas->id])->get('/admin/akademik')->assertStatus(200);
        $this->withSession(['pengurus_id' => $kadivHumas->id])->post('/admin/akademik/kalender', [])->assertStatus(403);
        $this->assertTrue($kadivPendidikan->bolehKelola('akademik'));
        $this->assertFalse($kadivHumas->bolehKelola('akademik'));

        // Verifikasi Bayar: Super Admin & Bendahara = E; BPH = L (GET 200, POST 403)
        $this->withSession(['pengurus_id' => $bph->id])->get('/admin/verifikasi-bayar')->assertStatus(200);
        $this->withSession(['pengurus_id' => $bph->id])->post('/admin/verifikasi-bayar/1', [])->assertStatus(403);

        // Dashboard & Log Aktivitas: Mode Lihat (L) untuk semua peran termasuk Super Admin
        $this->assertFalse($superAdmin->bolehKelola('dashboard'));
        $this->assertFalse($superAdmin->bolehKelola('log_aktivitas'));

        // Prestasi link_bukti tampil di publik setelah disetujui BPH
        $pr = Prestasi::where('status', 'Disetujui')->orderByDesc('tanggal')->firstOrFail();
        $pr->update(['link_bukti' => 'https://example.com/sertifikat-resmi']);
        $pubPrestasi = $this->inertiaPage($this->get('/prestasi')->assertStatus(200));
        $this->assertStringContainsString('https://example.com/sertifikat-resmi', json_encode($pubPrestasi['props']['prestasis'], JSON_UNESCAPED_SLASHES));

        // Aspirasi Anonim tidak membocorkan nama/NIM & tidak menyertakan nomor ID
        $aspAnonim = Aspirasi::with('anggota')->where('anonim', true)->firstOrFail();
        $aspPage = $this->inertiaPage($this->withSession(['pengurus_id' => $mph->id])->get('/admin/aspirasi')->assertStatus(200));
        $aspJson = json_encode($aspPage['props']['aspirasis']);
        $this->assertStringNotContainsString($aspAnonim->nomor, $aspJson);
        $this->assertStringNotContainsString($aspAnonim->anggota->nama, $aspJson);
        $this->assertStringContainsString('Anonim (Identitas Disembunyikan)', $aspJson);

        // Portal Anggota Aktif semua halaman 200
        $this->flushSession();
        $anggotaAktif = Anggota::where('nim', '11S24031')->firstOrFail();
        $this->post('/login/anggota', ['sdi_identifier' => $anggotaAktif->nim, 'password' => 'himasti123'])
            ->assertRedirect('/portal/dashboard');
        foreach (['/portal/dashboard', '/portal/profil', '/portal/event-saya', '/portal/aspirasi', '/portal/oprec', '/portal/akademik', '/portal/prestasi'] as $u) {
            $this->get($u)->assertStatus(200);
        }
        // Tabel 2 Anggota tidak boleh mengakses modul admin (Keuangan Admin, Pengaturan, Hasil Rapat, Dashboard/Log Admin)
        foreach (['/admin/dashboard', '/admin/keuangan', '/admin/hasil-rapat', '/admin/log-aktivitas', '/admin/akun-pengurus'] as $admUrl) {
            $this->get($admUrl)->assertRedirect('/login?tab=pengurus');
        }

        // Lockout 5x gagal login pengurus
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/login/pengurus', ['username' => 'bph', 'password' => 'salah'])->assertStatus(200);
        }
        $this->assertTrue(AkunPengurus::where('username', 'bph')->firstOrFail()->sedangDikunci());

        // Bank Soal private hanya untuk anggota terotentikasi
        $bsOk = BankSoal::where('status', 'Disetujui')->firstOrFail();
        $this->withSession(['anggota_id' => $anggotaAktif->id])->get("/file/bank-soal/{$bsOk->id}")->assertStatus(200);

        // Log aktivitas tidak dapat dihapus (immutable)
        $log = LogAktivitas::firstOrFail();
        $this->expectException(RuntimeException::class);
        $log->delete();
    }
}
