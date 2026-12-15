<?php

namespace App\Http\Controllers\Himasti;

use App\Http\Controllers\Controller;
use App\Models\AkunPengurus;
use App\Models\AlbumGaleri;
use App\Models\Anggota;
use App\Models\Aspirasi;
use App\Models\BankSoal;
use App\Models\BannerBeranda;
use App\Models\Berita;
use App\Models\Divisi;
use App\Models\EventKegiatan;
use App\Models\FotoGaleri;
use App\Models\HasilRapat;
use App\Models\KalenderAkademik;
use App\Models\Kandidat;
use App\Models\Kelas;
use App\Models\KerjaSama;
use App\Models\LogAktivitas;
use App\Models\MitraPartner;
use App\Models\PembayaranKasKelas;
use App\Models\Pemira;
use App\Models\PendaftarOprec;
use App\Models\PendaftaranEvent;
use App\Models\PengaturanSitus;
use App\Models\Pengurus;
use App\Models\Periode;
use App\Models\PeriodeKas;
use App\Models\PeriodeOprec;
use App\Models\PermintaanTutor;
use App\Models\Prestasi;
use App\Models\Produk;
use App\Models\ProgramKerja;
use App\Models\SiteSetting;
use App\Models\TanggapanAspirasi;
use App\Models\TransaksiKeuangan;
use App\Services\ImageUploadService;
use App\Services\Sdi\AnggotaSyncService;
use App\Services\Sdi\OidcService;
use App\Services\Sdi\ServiceUsersClient;
use App\Services\Sdi\ServiceUsersException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AdminPanelController extends Controller
{
    private function akun(Request $request): AkunPengurus
    {
        return $request->attributes->get('pengurus');
    }

    private function assertDivisionScope(AkunPengurus $akun, int $divisiId): void
    {
        if ($akun->peran === 'Ketua Divisi' && (int) $akun->divisi_id !== $divisiId) {
            abort(403, 'Ketua Divisi hanya dapat mengelola data milik divisinya sendiri.');
        }
    }

    // =========================================================================
    // DASHBOARD PENGURUS
    // =========================================================================
    public function dashboard(Request $request)
    {
        $akun = $this->akun($request);

        $prokerQuery = ProgramKerja::with('divisi');
        if ($akun->peran === 'Ketua Divisi') {
            $prokerQuery->where('divisi_id', $akun->divisi_id);
        }
        $lpjPerluTindakan = $prokerQuery->get()
            ->filter(fn (ProgramKerja $p) => $p->lpjTerlambat())
            ->map(fn (ProgramKerja $p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'divisi_nama' => $p->divisi?->nama ?? 'Divisi HIMASTI',
                'tanggal_selesai' => $p->tanggal_selesai->format('d M Y'),
                'hari_terlambat' => $p->hariTerlambatLpj(),
            ])->values();

        $pemasukan = (int) TransaksiKeuangan::where('jenis', 'Pemasukan')->sum('nominal');
        $pengeluaran = (int) TransaksiKeuangan::where('jenis', 'Pengeluaran')->sum('nominal');
        $latestPeriodeKas = PeriodeKas::orderByDesc('tahun')->orderByDesc('bulan')->first();
        $kasBelumBayar = $latestPeriodeKas
            ? PembayaranKasKelas::where('periode_kas_id', $latestPeriodeKas->id)
                ->where('status', PembayaranKasKelas::STATUS_BELUM)->count()
            : 0;

        $periodeAktifDash = Periode::where('aktif', true)->orderBy('id')->first();
        $summary = [
            'lpj_terlambat' => $lpjPerluTindakan->count(),
            'bayar_pending' => PendaftaranEvent::where('status', 'Menunggu Verifikasi')->count(),
            'bank_soal_pending' => BankSoal::where('status', 'Menunggu Persetujuan')->count(),
            'tutor_pending' => PermintaanTutor::whereIn('status', ['Menunggu', 'Mencari Tutor'])->count(),
            'prestasi_pending' => Prestasi::where('status', 'Menunggu Verifikasi')->count(),
            'aspirasi_baru' => Aspirasi::whereIn('status', ['Baru', 'Diproses'])->count(),
            'kerja_sama_baru' => KerjaSama::where('status', 'Baru')->count(),
            'oprec_pending' => PendaftarOprec::where('status', 'Diproses')->count(),
            'pemira_total' => Pemira::count(),
            'kas_belum_bayar' => $kasBelumBayar,
            'kas_periode_nama' => $latestPeriodeKas?->nama,
            'anggota_aktif' => Anggota::where('status', Anggota::STATUS_AKTIF)->count(),
            'saldo' => $pemasukan - $pengeluaran,
            'pengurus_total' => Pengurus::when($periodeAktifDash, fn ($q) => $q->where('periode_id', $periodeAktifDash->id))->count(),
            'proker_berjalan' => ProgramKerja::where('status', 'Berjalan')->count(),
            'oprec_total' => PendaftarOprec::count(),
            'oprec_perlu_seleksi' => PendaftarOprec::whereIn('status', ['Baru', 'Diproses', 'Menunggu'])->count(),
            'aspirasi_lewat_2_hari' => Aspirasi::whereIn('status', ['Baru', 'Diproses'])
                ->where('dibuat_pada', '<', Carbon::now()->subDays(2))->count(),
            'produk_perlu_update' => Produk::where('status', 'Habis')->count(),
            'konten_menunggu' => Berita::where('status', '!=', 'Terbit')->count(),
        ];

        $prokerPerDivisi = Divisi::when($periodeAktifDash, fn ($q) => $q->where('periode_id', $periodeAktifDash->id))
            ->orderBy('id')
            ->get()
            ->map(function (Divisi $d) {
                $rows = ProgramKerja::where('divisi_id', $d->id)->get();
                $selesai = $rows->where('status', 'Selesai');
                return [
                    'id' => $d->id,
                    'nama' => preg_replace('/^Divisi\s+/i', '', (string) $d->nama),
                    'total' => $rows->count(),
                    'selesai' => $selesai->count(),
                    'berjalan' => $rows->where('status', 'Berjalan')->count(),
                    'lpj_masuk' => $selesai->filter(fn ($p) => ! empty($p->file_lpj))->count(),
                    'lpj_target' => $selesai->count(),
                ];
            })->values();

        $logTerbaru = $akun->bolehAkses('log_aktivitas')
            ? LogAktivitas::with('akun')->orderByDesc('waktu')->limit(6)->get()->map(fn ($l) => [
                'id' => $l->id,
                'aktivitas' => $l->aktivitas,
                'modul' => $l->modul,
                'pengurus' => $l->akun?->nama ?? 'Sistem',
                'waktu' => optional($l->waktu)->format('d M Y H:i'),
            ])
            : collect();

        return Inertia::render('himasti/Admin/Dashboard', [
            'summary' => $summary,
            'lpjPerluTindakan' => $lpjPerluTindakan,
            'logTerbaru' => $logTerbaru,
            'prokerPerDivisi' => $prokerPerDivisi,
        ]);
    }

    // =========================================================================
    // PROFIL & KEPENGURUSAN (Periode, Divisi, Pengurus, Banner + Ganti Foto)
    // =========================================================================
    public function profilKepengurusan(Request $request)
    {
        $tab = $request->query('tab', 'profil');
        $site = PengaturanSitus::aktif();
        $periodes = Periode::withCount(['divisi', 'pengurus'])->orderByDesc('tahun_mulai')->get();
        $periodeAktif = $periodes->firstWhere('aktif', true);

        return Inertia::render('himasti/Admin/ProfilKepengurusan', [
            'tab' => in_array($tab, ['profil', 'periode', 'divisi', 'pengurus', 'banner'], true) ? $tab : 'profil',
            'profilForm' => [
                'tentang' => $site->tentang ?? '',
                'visi' => $site->visi ?? '',
                'misi' => $site->misi ?? '',
            ],
            'periodeAktifId' => $periodeAktif?->id,
            'periodes' => $periodes->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'tahun_mulai' => $p->tahun_mulai,
                'tahun_selesai' => $p->tahun_selesai,
                'aktif' => (bool) $p->aktif,
                'divisi_count' => $p->divisi_count,
                'pengurus_count' => $p->pengurus_count,
            ]),
            'divisis' => Divisi::with('periode')->orderByDesc('periode_id')->orderBy('id')->get()->map(fn ($d) => [
                'id' => $d->id,
                'nama' => $d->nama,
                'deskripsi' => $d->deskripsi,
                'periode_id' => $d->periode_id,
                'periode_nama' => $d->periode?->nama,
                'periode_aktif' => (bool) $d->periode?->aktif,
                'pengelola_akademik' => (bool) $d->pengelola_akademik,
                'image_url' => $d->image_url,
            ]),
            'pengurusList' => Pengurus::with(['periode', 'divisi'])->orderByDesc('periode_id')->orderBy('urutan')->get()->map(fn ($pg) => [
                'id' => $pg->id,
                'nama' => $pg->nama,
                'jabatan' => $pg->jabatan,
                'periode_nama' => $pg->periode?->nama,
                'periode_aktif' => (bool) $pg->periode?->aktif,
                'divisi_nama' => $pg->divisi?->nama ?? 'Inti',
                'image_url' => $pg->image_url,
            ]),
            'banners' => BannerBeranda::orderBy('urutan')->get()->map(fn ($b) => [
                'id' => $b->id,
                'judul' => $b->judul,
                'tautan' => $b->tautan,
                'tampil_mulai' => $b->tampil_mulai->format('d M Y'),
                'tampil_sampai' => $b->tampil_sampai->format('d M Y'),
                'urutan' => $b->urutan,
                'image_url' => $b->image_url,
            ]),
        ]);
    }

    public function updateProfilOrganisasi(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'tentang' => ['required', 'string'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
        ]);
        PengaturanSitus::firstOrCreate([])->update($data);
        ImageUploadService::flushPublicCaches();
        $akun->catatLog('Profil & Kepengurusan', 'Memperbarui Profil, Visi & Misi', 'Profil organisasi HIMASTI diperbarui.');

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'profil'])->with('success', 'Profil, visi, dan misi HIMASTI berhasil disimpan.');
    }

    public function storePeriode(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'tahun_mulai' => ['required', 'integer', 'min:2010', 'max:2040'],
            'tahun_selesai' => ['required', 'integer', 'gte:tahun_mulai', 'max:2045'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $isAktif = $request->boolean('aktif');
            if ($isAktif) {
                Periode::query()->update(['aktif' => false]);
            }
            Periode::create([
                'nama' => $data['nama'],
                'tahun_mulai' => $data['tahun_mulai'],
                'tahun_selesai' => $data['tahun_selesai'],
                'aktif' => $isAktif,
            ]);
        });

        $akun->catatLog('Profil & Kepengurusan', 'Menambah Periode Kepengurusan', "Periode {$data['nama']} ditambahkan.");
        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'periode'])->with('success', 'Periode kepengurusan berhasil ditambahkan.');
    }

    public function aktifkanPeriode(Request $request, Periode $periode)
    {
        $akun = $this->akun($request);
        DB::transaction(function () use ($periode) {
            Periode::query()->update(['aktif' => false]);
            $periode->update(['aktif' => true]);
        });
        $akun->catatLog('Profil & Kepengurusan', 'Mengaktifkan Periode', "Periode aktif kini: {$periode->nama}.");

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'periode'])->with('success', "Periode {$periode->nama} kini aktif. Periode lainnya menjadi arsip hanya-baca.");
    }

    public function storeDivisi(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'periode_id' => ['required', 'exists:periode,id'],
            'nama' => ['required', 'string', 'max:120'],
            'deskripsi' => ['nullable', 'string'],
            'pengelola_akademik' => ['nullable', 'boolean'],
            'foto' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('foto', 2));

        $periode = Periode::findOrFail($data['periode_id']);
        if ($periode->adalahArsip()) {
            return back()->with('error', 'Periode arsip bersifat hanya-baca dan tidak dapat diubah.');
        }

        $foto = $request->hasFile('foto') ? ImageUploadService::upload($request->file('foto'), 'divisi') : null;
        Divisi::create([
            'periode_id' => $periode->id,
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'foto' => $foto,
            'pengelola_akademik' => $request->boolean('pengelola_akademik'),
        ]);
        $akun->catatLog('Profil & Kepengurusan', 'Menambah Divisi', "Divisi {$data['nama']} ditambahkan.");

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'divisi'])->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function updateDivisiFoto(Request $request, Divisi $divisi)
    {
        $akun = $this->akun($request);
        if ($divisi->periode && $divisi->periode->adalahArsip()) {
            return back()->with('error', 'Periode arsip bersifat hanya-baca.');
        }
        $request->validate(['foto' => ImageUploadService::imageRules(true, 2048)], ImageUploadService::validationMessages('foto', 2));
        $divisi->update(['foto' => ImageUploadService::replace($divisi->foto, $request->file('foto'), 'divisi')]);
        $akun->catatLog('Profil & Kepengurusan', 'Mengganti Foto Divisi', "Foto divisi {$divisi->nama} diperbarui.");

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'divisi'])->with('success', "Foto divisi {$divisi->nama} berhasil diperbarui.");
    }

    public function deleteDivisi(Request $request, Divisi $divisi)
    {
        $akun = $this->akun($request);
        if ($divisi->periode && $divisi->periode->adalahArsip()) {
            return back()->with('error', 'Data divisi pada periode arsip bersifat hanya-baca dan tidak dapat dihapus.');
        }
        $nama = $divisi->nama;
        $divisi->delete();
        $akun->catatLog('Profil & Kepengurusan', 'Menghapus Divisi', "Divisi {$nama} dihapus.");

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'divisi'])->with('success', 'Divisi berhasil dihapus.');
    }

    public function storePengurus(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'periode_id' => ['required', 'exists:periode,id'],
            'divisi_id' => ['nullable', 'exists:divisi,id'],
            'nama' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:120'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'foto' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('foto', 2));

        $periode = Periode::findOrFail($data['periode_id']);
        if ($periode->adalahArsip()) {
            return back()->with('error', 'Tidak dapat menambah pengurus pada periode arsip (hanya-baca).');
        }

        $fotoPath = $request->hasFile('foto') ? ImageUploadService::upload($request->file('foto'), 'pengurus') : null;
        Pengurus::create([
            'periode_id' => $periode->id,
            'divisi_id' => $data['divisi_id'] ?: null,
            'nama' => $data['nama'],
            'jabatan' => $data['jabatan'],
            'urutan' => $data['urutan'] ?? 10,
            'foto' => $fotoPath,
        ]);
        $akun->catatLog('Profil & Kepengurusan', 'Menambah Pengurus', "{$data['nama']} ({$data['jabatan']}) ditambahkan.");

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'pengurus'])->with('success', 'Data pengurus berhasil ditambahkan.');
    }

    public function updatePengurusFoto(Request $request, Pengurus $pengurus)
    {
        $akun = $this->akun($request);
        if ($pengurus->periode && $pengurus->periode->adalahArsip()) {
            return back()->with('error', 'Data pengurus periode arsip tidak dapat diubah.');
        }
        $request->validate(['foto' => ImageUploadService::imageRules(true, 2048)], ImageUploadService::validationMessages('foto', 2));
        $pengurus->update(['foto' => ImageUploadService::replace($pengurus->foto, $request->file('foto'), 'pengurus')]);
        $akun->catatLog('Profil & Kepengurusan', 'Mengganti Foto Pengurus', "Foto {$pengurus->nama} diperbarui.");

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'pengurus'])->with('success', "Foto {$pengurus->nama} berhasil diperbarui.");
    }

    public function deletePengurus(Request $request, Pengurus $pengurus)
    {
        $akun = $this->akun($request);
        if ($pengurus->periode && $pengurus->periode->adalahArsip()) {
            return back()->with('error', 'Data pengurus periode arsip tidak dapat dihapus.');
        }
        $nama = $pengurus->nama;
        $pengurus->delete();
        $akun->catatLog('Profil & Kepengurusan', 'Menghapus Pengurus', "Pengurus {$nama} dihapus.");

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'pengurus'])->with('success', 'Data pengurus berhasil dihapus.');
    }

    public function storeBanner(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'tautan' => ['nullable', 'string', 'max:255'],
            'tampil_mulai' => ['required', 'date'],
            'tampil_sampai' => ['required', 'date', 'after_or_equal:tampil_mulai'],
            'urutan' => ['nullable', 'integer', 'min:1'],
            'gambar' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('gambar', 2));

        $gambar = $request->hasFile('gambar') ? ImageUploadService::upload($request->file('gambar'), 'banner') : null;
        BannerBeranda::create([
            ...$data,
            'gambar' => $gambar,
            'urutan' => $data['urutan'] ?? 1,
        ]);
        ImageUploadService::flushPublicCaches();
        $akun->catatLog('Banner Beranda', 'Menambah Banner Terjadwal', "Banner \"{$data['judul']}\" ditambahkan.");

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'banner'])->with('success', 'Banner beranda terjadwal berhasil ditambahkan.');
    }

    public function updateBannerFoto(Request $request, BannerBeranda $banner)
    {
        $akun = $this->akun($request);
        $request->validate(['gambar' => ImageUploadService::imageRules(true, 2048)], ImageUploadService::validationMessages('gambar', 2));
        $banner->update(['gambar' => ImageUploadService::replace($banner->gambar, $request->file('gambar'), 'banner')]);
        $akun->catatLog('Banner Beranda', 'Mengganti Gambar Banner', "Gambar banner \"{$banner->judul}\" diperbarui.");

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'banner'])->with('success', 'Gambar banner berhasil diganti.');
    }

    public function deleteBanner(Request $request, BannerBeranda $banner)
    {
        $akun = $this->akun($request);
        $judul = $banner->judul;
        $banner->delete();
        $akun->catatLog('Banner Beranda', 'Menghapus Banner', "Banner \"{$judul}\" dihapus.");

        return redirect()->route('admin.profil_kepengurusan', ['tab' => 'banner'])->with('success', 'Banner berhasil dihapus.');
    }

    // =========================================================================
    // TUGAS 2: KELOLA DATA & STATUS ANGGOTA (Aktif, Tidak Aktif, Alumni)
    // =========================================================================
    public function anggota(Request $request, OidcService $oidcService, ServiceUsersClient $usersClient)
    {
        $statusFilter = (string) $request->query('status', '');
        $kelasFilter = (string) $request->query('kelas_id', '');
        $q = trim((string) $request->query('q', ''));

        $query = Anggota::with('kelas')->orderByDesc('angkatan')->orderBy('nama');
        if (in_array($statusFilter, Anggota::STATUS_LIST, true)) {
            $query->where('status', $statusFilter);
        }
        if ($kelasFilter !== '' && is_numeric($kelasFilter)) {
            $query->where('kelas_id', (int) $kelasFilter);
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%");
            });
        }

        $sessionToken = trim((string) $request->session()->get('oidc_access_token', ''));
        $hasServiceToken = $usersClient->hasServiceToken();

        return Inertia::render('himasti/Admin/Anggota', [
            'anggotas' => $query->get()->map(fn ($a) => [
                'id' => $a->id,
                'nim' => $a->nim,
                'nama' => $a->nama,
                'angkatan' => $a->angkatan,
                'kelas_id' => $a->kelas_id,
                'kelas_kode' => $a->kelas?->kode,
                'email' => $a->email,
                'no_hp' => $a->no_hp,
                'status' => $a->status ?? Anggota::STATUS_AKTIF,
                'image_url' => $a->image_url,
            ]),
            'kelasList' => Kelas::orderBy('urutan')->orderBy('kode')->get(['id', 'kode', 'nama', 'aktif']),
            'statusOptions' => Anggota::STATUS_LIST,
            'ringkasan' => [
                'total' => Anggota::count(),
                'Aktif' => Anggota::where('status', Anggota::STATUS_AKTIF)->count(),
                'Tidak Aktif' => Anggota::where('status', Anggota::STATUS_TIDAK_AKTIF)->count(),
                'Alumni' => Anggota::where('status', Anggota::STATUS_ALUMNI)->count(),
            ],
            'filters' => [
                'status' => $statusFilter,
                'kelas_id' => $kelasFilter,
                'q' => $q,
            ],
            'sdiSync' => [
                'hasToken' => $sessionToken !== '' || $hasServiceToken,
                'hasSessionToken' => $sessionToken !== '',
                'hasServiceToken' => $hasServiceToken,
                'oidcEnabled' => $oidcService->isEnabled(),
                'prodiIdsConfigured' => ! empty(config('services.users_service.informatika_prodi_ids', [])),
            ],
        ]);
    }

    public function connectSdiAnggota(Request $request, OidcService $oidcService)
    {
        $akun = $this->akun($request);
        if (! $akun->bolehKelola('anggota')) {
            return Inertia::render('himasti/Auth/Forbidden', [
                'pesan' => 'Peran Anda (' . $akun->peran . ') hanya memiliki akses lihat (hanya baca) pada modul ini.',
            ])->toResponse($request)->setStatusCode(403);
        }

        if (! $oidcService->isConfigured()) {
            return redirect()->route('admin.anggota')
                ->with('error', 'OpenID Connect SDI IT Del belum aktif atau belum dikonfigurasi.');
        }

        try {
            $redirectUri = trim((string) config('services.oidc.redirect_uri', '')) ?: route('sso.callback');
            $authPayload = $oidcService->createAuthSessionPayload($redirectUri);
            $authorizeUrl = $oidcService->buildAuthorizationUrl($authPayload);

            $angkatan = trim((string) $request->query('angkatan', ''));
            $request->session()->put('oidc_auth', [
                'state' => $authPayload['state'],
                'nonce' => $authPayload['nonce'],
                'code_verifier' => $authPayload['code_verifier'],
                'redirect_uri' => $authPayload['redirect_uri'],
                'created_at' => time(),
                'intent' => 'admin_sync',
                'pengurus_id' => $akun->id,
                'angkatan' => is_numeric($angkatan) ? (int) $angkatan : null,
                'include_alumni' => $request->query('include_alumni', '1') !== '0',
            ]);
            $request->session()->save();

            return redirect()->away($authorizeUrl);
        } catch (\Throwable $e) {
            Log::warning('Admin SDI connect redirect failed', ['reason' => $e->getMessage()]);
            return redirect()->route('admin.anggota')
                ->with('error', 'Gagal menghubungkan ke SDI IT Del: ' . $e->getMessage());
        }
    }

    public function syncAnggotaSdi(Request $request, AnggotaSyncService $syncService, ServiceUsersClient $usersClient)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'angkatan' => ['nullable', 'integer', 'min:2010', 'max:2035'],
            'include_alumni' => ['nullable', 'boolean'],
        ]);

        $sessionToken = trim((string) $request->session()->get('oidc_access_token', ''));
        $serviceToken = trim((string) config('services.users_service.token', ''));
        $token = $sessionToken !== '' ? $sessionToken : $serviceToken;

        if ($token === '') {
            return back()->with('error', 'Token SDI belum tersedia pada sesi ini. Silakan klik "Hubungkan Akun SDI & Sinkronkan" terlebih dahulu.');
        }

        $options = [
            'angkatan' => $data['angkatan'] ?? null,
            'include_alumni' => array_key_exists('include_alumni', $data) ? (bool) $data['include_alumni'] : true,
        ];

        try {
            $result = $syncService->syncFromServiceUsers($token, $options);
        } catch (ServiceUsersException $e) {
            // Jika token sesi OIDC kedaluwarsa (401) dan masih ada USERS_SERVICE_TOKEN, coba fallback sekali lagi
            if ($e->getCode() === 401 && $sessionToken !== '' && $serviceToken !== '' && $token === $sessionToken) {
                $request->session()->forget('oidc_access_token');
                try {
                    $result = $syncService->syncFromServiceUsers($serviceToken, $options);
                } catch (ServiceUsersException $fallbackError) {
                    return back()->with('error', 'Sinkronisasi Service Users gagal: ' . $fallbackError->getMessage());
                }
            } else {
                if ($e->getCode() === 401 && $sessionToken !== '') {
                    $request->session()->forget('oidc_access_token');
                    return back()->with('error', 'Sesi token SDI telah kedaluwarsa atau ditolak (' . $e->getMessage() . '). Silakan klik "Hubungkan Ulang Akun SDI".');
                }
                return back()->with('error', 'Sinkronisasi Service Users gagal: ' . $e->getMessage());
            }
        }

        $akun->catatLog(
            'Data Anggota',
            'Sinkronisasi Anggota dari SDI',
            "Sinkronisasi {$result['filtered_informatika']} anggota S1 Informatika ({$result['created']} baru, {$result['updated']} diperbarui)."
        );

        $msg = "Sinkronisasi SDI selesai: {$result['filtered_informatika']} anggota S1 Informatika diproses ({$result['created']} baru, {$result['updated']} diperbarui; {$result['skipped_non_informatika']} non-Informatika dilewati).";
        if (! empty($result['warnings'])) {
            $msg .= ' Catatan: ' . implode(' ', $result['warnings']);
        }

        return back()->with('success', $msg);
    }

    public function storeAnggota(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'nim' => ['required', 'string', 'max:30', 'unique:anggota,nim'],
            'nama' => ['required', 'string', 'max:150'],
            'angkatan' => ['required', 'integer', 'min:2010', 'max:2035'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'email' => ['required', 'email', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:' . implode(',', Anggota::STATUS_LIST)],
            'foto' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('foto', 2));

        $foto = $request->hasFile('foto') ? ImageUploadService::upload($request->file('foto'), 'profil') : null;
        $anggota = Anggota::create([
            'nim' => strtoupper(trim($data['nim'])),
            'nama' => $data['nama'],
            'angkatan' => $data['angkatan'],
            'kelas_id' => $data['kelas_id'] ?: null,
            'program_studi' => 'Informatika',
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'status' => $data['status'],
            'foto' => $foto,
        ]);

        $akun->catatLog('Data Anggota', 'Menambah Anggota', "{$anggota->nama} ({$anggota->nim}) · Status: {$anggota->status}.");
        return back()->with('success', "Anggota {$anggota->nama} berhasil ditambahkan.");
    }

    public function updateAnggota(Request $request, Anggota $anggota)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'angkatan' => ['required', 'integer', 'min:2010', 'max:2035'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'status' => ['required', 'in:' . implode(',', Anggota::STATUS_LIST)],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'foto' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('foto', 2));

        $updates = [
            'nama' => $data['nama'],
            'angkatan' => $data['angkatan'],
            'kelas_id' => $data['kelas_id'] ?: null,
            'status' => $data['status'],
            'no_hp' => $data['no_hp'] ?? $anggota->no_hp,
        ];

        if ($request->hasFile('foto')) {
            $updates['foto'] = ImageUploadService::replace($anggota->foto, $request->file('foto'), 'profil');
        }

        $anggota->update($updates);
        $akun->catatLog('Data Anggota', 'Memperbarui Status/Data Anggota', "{$anggota->nama} ({$anggota->nim}) → Status: {$anggota->status}.");

        return back()->with('success', "Data anggota {$anggota->nama} diperbarui (Status: {$anggota->status}).");
    }

    public function bulkStatusAnggota(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'anggota_ids' => ['required', 'array', 'min:1'],
            'anggota_ids.*' => ['integer', 'exists:anggota,id'],
            'status' => ['required', 'in:' . implode(',', Anggota::STATUS_LIST)],
        ], [
            'anggota_ids.required' => 'Pilih minimal satu anggota untuk diubah statusnya.',
        ]);

        $count = Anggota::whereIn('id', $data['anggota_ids'])->update(['status' => $data['status']]);
        $akun->catatLog('Data Anggota', 'Ubah Status Massal Anggota', "{$count} anggota diubah menjadi status {$data['status']}.");

        return back()->with('success', "Berhasil mengubah status {$count} anggota menjadi {$data['status']}.");
    }

    // =========================================================================
    // PROGRAM KERJA (+ Gambar Proker)
    // =========================================================================
    public function proker(Request $request)
    {
        $akun = $this->akun($request);
        $periodeAktif = Periode::where('aktif', true)->first();

        $query = ProgramKerja::with(['divisi', 'peninjau'])->orderByDesc('tanggal_mulai');
        if ($akun->peran === 'Ketua Divisi') {
            $query->where('divisi_id', $akun->divisi_id);
        }

        $divisiList = $akun->peran === 'Ketua Divisi'
            ? Divisi::whereKey($akun->divisi_id)->get(['id', 'nama'])
            : Divisi::when($periodeAktif, fn ($q) => $q->where('periode_id', $periodeAktif->id))->orderBy('nama')->get(['id', 'nama']);

        return Inertia::render('himasti/Admin/Proker', [
            'prokers' => $query->get()->map(fn (ProgramKerja $pk) => [
                'id' => $pk->id,
                'nama' => $pk->nama,
                'penanggung_jawab' => $pk->penanggung_jawab,
                'deskripsi' => $pk->deskripsi,
                'divisi_nama' => $pk->divisi?->nama,
                'tanggal_mulai' => $pk->tanggal_mulai->format('d M Y'),
                'tanggal_selesai' => $pk->tanggal_selesai->format('d M Y'),
                'status' => $pk->status,
                'status_tinjauan' => $pk->status_tinjauan,
                'catatan_tinjauan' => $pk->catatan_tinjauan,
                'peninjau_nama' => $pk->peninjau?->nama,
                'lpj_terlambat' => $pk->lpjTerlambat(),
                'hari_terlambat' => $pk->hariTerlambatLpj(),
                'proposal_url' => $pk->file_proposal ? route('file.proker', [$pk, 'proposal']) : null,
                'lpj_url' => $pk->file_lpj ? route('file.proker', [$pk, 'lpj']) : null,
                'image_url' => $pk->image_url,
            ]),
            'divisiList' => $divisiList,
            'canReview' => in_array($akun->peran, ['Super Admin', 'BPH', 'Bendahara'], true),
        ]);
    }

    public function storeProker(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'divisi_id' => ['required', 'exists:divisi,id'],
            'nama' => ['required', 'string', 'max:180'],
            'penanggung_jawab' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', 'in:Rencana,Berjalan,Selesai,Batal'],
            'gambar' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('gambar', 2));

        $this->assertDivisionScope($akun, (int) $data['divisi_id']);
        $gambar = $request->hasFile('gambar') ? ImageUploadService::upload($request->file('gambar'), 'proker') : null;

        $proker = ProgramKerja::create([
            ...$data,
            'gambar' => $gambar,
            'status_tinjauan' => 'Menunggu Tinjauan',
        ]);
        $akun->catatLog('Program Kerja', 'Menambah Program Kerja', "Proker \"{$proker->nama}\" dibuat.");

        return back()->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function updateProkerFoto(Request $request, ProgramKerja $proker)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $proker->divisi_id);
        $request->validate(['gambar' => ImageUploadService::imageRules(true, 2048)], ImageUploadService::validationMessages('gambar', 2));
        $proker->update(['gambar' => ImageUploadService::replace($proker->gambar, $request->file('gambar'), 'proker')]);
        $akun->catatLog('Program Kerja', 'Mengganti Gambar Proker', "Gambar \"{$proker->nama}\" diperbarui.");

        return back()->with('success', 'Gambar program kerja berhasil diperbarui.');
    }

    public function updateProkerStatus(Request $request, ProgramKerja $proker)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $proker->divisi_id);
        $data = $request->validate(['status' => ['required', 'in:Rencana,Berjalan,Selesai,Batal']]);
        $proker->update(['status' => $data['status']]);
        $akun->catatLog('Program Kerja', 'Mengubah Status Proker', "Proker \"{$proker->nama}\" -> {$data['status']}.");

        return back()->with('success', 'Status program kerja berhasil diperbarui.');
    }

    public function uploadProkerDokumen(Request $request, ProgramKerja $proker)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $proker->divisi_id);

        $request->validate([
            'jenis' => ['required', 'in:proposal,lpj'],
            'berkas' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'berkas.mimes' => 'Proposal dan LPJ wajib berformat PDF.',
            'berkas.max' => 'Ukuran Proposal/LPJ maksimal 5 MB.',
        ]);

        $path = $request->file('berkas')->store('private/proker', 'local');
        if ($request->input('jenis') === 'lpj') {
            $proker->update(['file_lpj' => $path, 'status_tinjauan' => 'Menunggu Tinjauan']);
            $label = 'LPJ';
        } else {
            $proker->update(['file_proposal' => $path, 'status_tinjauan' => 'Menunggu Tinjauan']);
            $label = 'Proposal';
        }

        $akun->catatLog('Program Kerja', "Mengunggah {$label}", "Unggah {$label} untuk \"{$proker->nama}\".");
        return back()->with('success', "{$label} program kerja berhasil diunggah.");
    }

    public function tinjauProker(Request $request, ProgramKerja $proker)
    {
        $akun = $this->akun($request);
        if (! in_array($akun->peran, ['Super Admin', 'BPH', 'Bendahara'], true)) {
            abort(403, 'Hanya BPH / Super Admin yang berwenang meninjau Proposal dan LPJ.');
        }

        $data = $request->validate([
            'status_tinjauan' => ['required', 'in:Disetujui,Perlu Revisi'],
            'catatan_tinjauan' => ['nullable', 'string', 'max:1500'],
        ]);

        $proker->update([
            'status_tinjauan' => $data['status_tinjauan'],
            'catatan_tinjauan' => $data['catatan_tinjauan'] ?? null,
            'ditinjau_oleh' => $akun->id,
        ]);
        $akun->catatLog('Program Kerja', 'Meninjau Dokumen Proker', "Proker \"{$proker->nama}\" ditandai {$data['status_tinjauan']}.");

        return back()->with('success', "Hasil tinjauan program kerja ({$data['status_tinjauan']}) berhasil disimpan.");
    }

    public function deleteProker(Request $request, ProgramKerja $proker)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $proker->divisi_id);
        $nama = $proker->nama;
        $proker->delete();
        $akun->catatLog('Program Kerja', 'Menghapus Program Kerja', "Proker \"{$nama}\" dihapus.");

        return back()->with('success', 'Program kerja berhasil dihapus.');
    }

    // =========================================================================
    // EVENT & PENDAFTAR (+ Ganti Poster & Excel Export)
    // =========================================================================
    public function event(Request $request)
    {
        $akun = $this->akun($request);
        $periodeAktif = Periode::where('aktif', true)->first();

        $eventQuery = EventKegiatan::with(['divisi', 'pendaftar'])->orderByDesc('tanggal');
        if ($akun->peran === 'Ketua Divisi') {
            $eventQuery->where('divisi_id', $akun->divisi_id);
        }
        $events = $eventQuery->get();

        $selectedEventId = (int) $request->query('event_id', $events->first()?->id ?? 0);
        $selectedEvent = $events->firstWhere('id', $selectedEventId);

        $pendaftars = $selectedEvent
            ? PendaftaranEvent::where('event_id', $selectedEvent->id)->orderByDesc('dibuat_pada')->get()->map(function ($p) {
                $instansiRaw = trim((string) ($p->instansi ?? ''));
                $statusPeserta = '-';
                if (preg_match('/\((Umum|Mahasiswa)\)\s*$/i', $instansiRaw, $m)) {
                    $statusPeserta = ucfirst(strtolower($m[1]));
                } elseif (in_array(strtolower($instansiRaw), ['umum', 'mahasiswa'], true)) {
                    $statusPeserta = ucfirst(strtolower($instansiRaw));
                }

                return [
                    'id' => $p->id,
                    'nomor' => $p->nomor,
                    'nama' => $p->nama,
                    'email' => $p->email,
                    'instansi' => $p->instansi,
                    'status_peserta' => $statusPeserta,
                    'status' => $p->status,
                ];
            })
            : collect();

        $divisiList = $akun->peran === 'Ketua Divisi'
            ? Divisi::whereKey($akun->divisi_id)->get(['id', 'nama'])
            : Divisi::when($periodeAktif, fn ($q) => $q->where('periode_id', $periodeAktif->id))->orderBy('nama')->get(['id', 'nama']);

        return Inertia::render('himasti/Admin/Event', [
            'events' => $events->map(fn ($ev) => [
                'id' => $ev->id,
                'judul' => $ev->judul,
                'divisi_nama' => $ev->divisi?->nama,
                'tanggal' => $ev->tanggal->format('d M Y'),
                'terpakai' => $ev->jumlahTerpakai(),
                'kuota' => (int) $ev->kuota,
                'pendaftaran_dibuka' => (bool) $ev->pendaftaran_dibuka,
                'image_url' => $ev->image_url,
            ]),
            'selectedEvent' => $selectedEvent ? [
                'id' => $selectedEvent->id,
                'judul' => $selectedEvent->judul,
                'export_url' => route('admin.event.export', $selectedEvent),
            ] : null,
            'pendaftars' => $pendaftars,
            'divisiList' => $divisiList,
        ]);
    }

    public function storeEvent(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'divisi_id' => ['required', 'exists:divisi,id'],
            'judul' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required', 'string', 'max:60'],
            'tempat' => ['required', 'string', 'max:200'],
            'status' => ['required', 'in:Draf,Terbit'],
            'pendaftaran_dibuka' => ['nullable', 'boolean'],
            'sasaran_peserta' => ['required', 'in:Anggota saja,Umum'],
            'kuota' => ['required', 'integer', 'min:1'],
            'batas_daftar' => ['nullable', 'date'],
            'biaya' => ['required', 'integer', 'min:0'],
            'info_pembayaran' => ['nullable', 'string'],
            'poster' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('poster', 2));

        $this->assertDivisionScope($akun, (int) $data['divisi_id']);
        $poster = $request->hasFile('poster') ? ImageUploadService::upload($request->file('poster'), 'event') : null;
        $event = EventKegiatan::create([
            ...$data,
            'pendaftaran_dibuka' => $request->boolean('pendaftaran_dibuka', true),
            'poster' => $poster,
        ]);
        $akun->catatLog('Event dan Pendaftaran', 'Menambah Event', "Event \"{$event->judul}\" ({$event->status}) ditambahkan.");

        return back()->with('success', 'Event berhasil disimpan.');
    }

    public function updateEventPoster(Request $request, EventKegiatan $event)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $event->divisi_id);
        $request->validate(['poster' => ImageUploadService::imageRules(true, 2048)], ImageUploadService::validationMessages('poster', 2));
        $event->update(['poster' => ImageUploadService::replace($event->poster, $request->file('poster'), 'event')]);
        $akun->catatLog('Event dan Pendaftaran', 'Mengganti Poster Event', "Poster \"{$event->judul}\" diperbarui.");

        return back()->with('success', 'Poster event berhasil diperbarui.');
    }

    public function toggleEventPendaftaran(Request $request, EventKegiatan $event)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $event->divisi_id);
        $event->update(['pendaftaran_dibuka' => ! $event->pendaftaran_dibuka]);
        $statusText = $event->pendaftaran_dibuka ? 'Dibuka' : 'Ditutup';
        $akun->catatLog('Event dan Pendaftaran', "Pendaftaran Event {$statusText}", "Event \"{$event->judul}\".");

        return back()->with('success', "Pendaftaran event \"{$event->judul}\" kini {$statusText}.");
    }

    public function batalkanPendaftaran(Request $request, PendaftaranEvent $pendaftaran)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $pendaftaran->event->divisi_id);
        $pendaftaran->update(['status' => 'Dibatalkan']);
        $akun->catatLog('Event dan Pendaftaran', 'Membatalkan Pendaftaran', "Nomor {$pendaftaran->nomor} dibatalkan.");

        return back()->with('success', "Pendaftaran {$pendaftaran->nomor} dibatalkan dan kuota otomatis tersedia kembali.");
    }

    public function exportPendaftarExcel(Request $request, EventKegiatan $event)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $event->divisi_id);
        $rows = PendaftaranEvent::where('event_id', $event->id)->orderBy('dibuat_pada')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pendaftar Event');
        $sheet->fromArray(['No', 'Nomor Pendaftaran', 'Nama Lengkap', 'Email', 'No HP', 'Status Peserta', 'Instansi', 'Status', 'Tanggal Daftar'], null, 'A1');

        $r = 2;
        foreach ($rows as $i => $row) {
            $instansiRaw = trim((string) ($row->instansi ?? ''));
            $statusPeserta = '-';
            if (preg_match('/\((Umum|Mahasiswa)\)\s*$/i', $instansiRaw, $m)) {
                $statusPeserta = ucfirst(strtolower($m[1]));
            } elseif (in_array(strtolower($instansiRaw), ['umum', 'mahasiswa'], true)) {
                $statusPeserta = ucfirst(strtolower($instansiRaw));
            }
            $sheet->fromArray([
                $i + 1, $row->nomor, $row->nama, $row->email, $row->no_hp ?? '-',
                $statusPeserta, $row->instansi ?? '-', $row->status, optional($row->dibuat_pada)->format('Y-m-d H:i') ?? '-',
            ], null, "A{$r}");
            $r++;
        }

        $akun->catatLog('Event dan Pendaftaran', 'Mengunduh Excel Pendaftar', "Ekspor {$rows->count()} pendaftar untuk \"{$event->judul}\".");

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'Pendaftar_Event_' . $event->id . '_' . date('Ymd') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // =========================================================================
    // VERIFIKASI PEMBAYARAN EVENT (Bendahara & Super Admin)
    // =========================================================================
    public function verifikasiBayar(Request $request)
    {
        return Inertia::render('himasti/Admin/VerifikasiBayar', [
            'pending' => PendaftaranEvent::with('event')->where('status', 'Menunggu Verifikasi')->orderBy('dibuat_pada')->get()->map(fn ($p) => [
                'id' => $p->id,
                'nomor' => $p->nomor,
                'nama' => $p->nama,
                'email' => $p->email,
                'event_judul' => $p->event?->judul,
                'event_biaya' => (int) ($p->event?->biaya ?? 0),
                'bukti_url' => $p->bukti_bayar ? route('file.bukti_bayar', $p) : null,
            ]),
            'riwayat' => PendaftaranEvent::with(['event', 'verifikator'])->whereNotNull('diverifikasi_oleh')->orderByDesc('updated_at')->limit(25)->get()->map(fn ($r) => [
                'id' => $r->id,
                'nomor' => $r->nomor,
                'nama' => $r->nama,
                'event_judul' => $r->event?->judul,
                'status' => $r->status,
                'verifikator' => $r->verifikator?->nama ?? '-',
            ]),
        ]);
    }

    public function aksiVerifikasiBayar(Request $request, PendaftaranEvent $pendaftaran)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'keputusan' => ['required', 'in:setujui,tolak'],
            'alasan_tolak' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['keputusan'] === 'setujui') {
            $pendaftaran->update(['status' => 'Terdaftar', 'alasan_tolak' => null, 'diverifikasi_oleh' => $akun->id]);
            $akun->catatLog('Verifikasi Pembayaran', 'Menyetujui Bukti Bayar', "Pendaftaran {$pendaftaran->nomor} sah Terdaftar.");
            return back()->with('success', "Bukti pembayaran {$pendaftaran->nomor} disetujui. Status peserta kini: Terdaftar.");
        }

        if (empty(trim((string) ($data['alasan_tolak'] ?? '')))) {
            return back()->with('error', 'Alasan penolakan wajib diisi ketika menolak bukti pembayaran.');
        }

        $pendaftaran->update([
            'status' => 'Ditolak',
            'alasan_tolak' => trim($data['alasan_tolak']),
            'diverifikasi_oleh' => $akun->id,
        ]);
        $akun->catatLog('Verifikasi Pembayaran', 'Menolak Bukti Bayar', "Pendaftaran {$pendaftaran->nomor} ditolak: {$data['alasan_tolak']}");

        return back()->with('success', "Bukti pembayaran {$pendaftaran->nomor} ditolak dengan alasan tercatat.");
    }

    // =========================================================================
    // BERITA & GALERI (+ Ganti Gambar Berita + Multi-Upload Foto Album!)
    // =========================================================================
    public function beritaGaleri(Request $request)
    {
        $akun = $this->akun($request);
        $tab = $request->query('tab', 'berita');
        $periodeAktif = Periode::where('aktif', true)->first();

        $beritaQuery = Berita::with(['divisi', 'penulis'])->orderByDesc('created_at');
        $albumQuery = AlbumGaleri::with(['divisi', 'foto'])->orderByDesc('tanggal_kegiatan');
        if ($akun->peran === 'Ketua Divisi') {
            $beritaQuery->where('divisi_id', $akun->divisi_id);
            $albumQuery->where('divisi_id', $akun->divisi_id);
        }

        $divisiList = $akun->peran === 'Ketua Divisi'
            ? Divisi::whereKey($akun->divisi_id)->get(['id', 'nama'])
            : Divisi::when($periodeAktif, fn ($q) => $q->where('periode_id', $periodeAktif->id))->orderBy('nama')->get(['id', 'nama']);

        return Inertia::render('himasti/Admin/BeritaGaleri', [
            'tab' => $tab === 'galeri' ? 'galeri' : 'berita',
            'beritas' => $beritaQuery->get()->map(fn ($b) => [
                'id' => $b->id,
                'judul' => $b->judul,
                'divisi_nama' => $b->divisi?->nama,
                'status' => $b->status,
                'tanggal_terbit' => optional($b->tanggal_terbit)->format('d M Y'),
                'image_url' => $b->image_url,
            ]),
            'albums' => $albumQuery->get()->map(fn ($a) => [
                'id' => $a->id,
                'judul' => $a->judul,
                'divisi_nama' => $a->divisi?->nama,
                'tanggal_kegiatan' => $a->tanggal_kegiatan->format('d M Y'),
                'foto' => $a->foto->map(fn ($f) => [
                    'id' => $f->id,
                    'image_url' => $f->image_url,
                    'keterangan' => $f->keterangan,
                ]),
            ]),
            'divisiList' => $divisiList,
        ]);
    }

    public function storeBerita(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'divisi_id' => ['required', 'exists:divisi,id'],
            'judul' => ['required', 'string', 'max:220'],
            'isi' => ['required', 'string'],
            'status' => ['required', 'in:Draf,Terbit'],
            'tanggal_terbit' => ['nullable', 'date'],
            'gambar' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('gambar', 2));

        $this->assertDivisionScope($akun, (int) $data['divisi_id']);
        $gambar = $request->hasFile('gambar') ? ImageUploadService::upload($request->file('gambar'), 'berita') : null;

        Berita::create([
            'divisi_id' => $data['divisi_id'],
            'penulis_id' => $akun->id,
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'gambar' => $gambar,
            'status' => $data['status'],
            'tanggal_terbit' => $data['tanggal_terbit'] ?? Carbon::today()->toDateString(),
        ]);
        ImageUploadService::flushPublicCaches();
        $akun->catatLog('Berita dan Galeri', 'Menambah Berita', "Berita \"{$data['judul']}\" ({$data['status']}) disimpan.");

        return redirect()->route('admin.berita_galeri', ['tab' => 'berita'])->with('success', 'Berita berhasil disimpan.');
    }

    public function updateBeritaFoto(Request $request, Berita $berita)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $berita->divisi_id);
        $request->validate(['gambar' => ImageUploadService::imageRules(true, 2048)], ImageUploadService::validationMessages('gambar', 2));
        $berita->update(['gambar' => ImageUploadService::replace($berita->gambar, $request->file('gambar'), 'berita')]);
        $akun->catatLog('Berita dan Galeri', 'Mengganti Gambar Berita', "Gambar berita \"{$berita->judul}\" diperbarui.");

        return redirect()->route('admin.berita_galeri', ['tab' => 'berita'])->with('success', 'Gambar berita berhasil diperbarui.');
    }

    public function deleteBerita(Request $request, Berita $berita)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $berita->divisi_id);
        $judul = $berita->judul;
        $berita->delete();
        $akun->catatLog('Berita dan Galeri', 'Menghapus Berita', "Berita \"{$judul}\" dihapus.");

        return redirect()->route('admin.berita_galeri', ['tab' => 'berita'])->with('success', 'Berita berhasil dihapus.');
    }

    public function storeAlbum(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'divisi_id' => ['required', 'exists:divisi,id'],
            'judul' => ['required', 'string', 'max:200'],
            'tanggal_kegiatan' => ['required', 'date'],
        ]);
        $this->assertDivisionScope($akun, (int) $data['divisi_id']);
        AlbumGaleri::create($data);
        $akun->catatLog('Berita dan Galeri', 'Membuat Album Galeri', "Album \"{$data['judul']}\" dibuat.");

        return redirect()->route('admin.berita_galeri', ['tab' => 'galeri'])->with('success', 'Album galeri berhasil dibuat.');
    }

    /**
     * Tugas 3: Mendukung upload banyak foto sekaligus (files[]) maupun tunggal (file) ke satu album galeri!
     */
    public function uploadFotoAlbum(Request $request, AlbumGaleri $album)
    {
        $akun = $this->akun($request);
        $this->assertDivisionScope($akun, (int) $album->divisi_id);

        $uploaded = [];
        if ($request->hasFile('files')) {
            $request->validate([
                'files' => ['required', 'array', 'min:1'],
                'files.*' => ImageUploadService::imageRules(true, 2048),
                'keterangan' => ['nullable', 'string', 'max:255'],
            ], [
                'files.*.image' => 'Semua berkas galeri harus berupa gambar.',
                'files.*.mimes' => 'Format foto galeri yang didukung hanya JPG, PNG, atau WEBP.',
                'files.*.max' => 'Ukuran setiap foto galeri maksimal 2 MB.',
            ]);
            $uploaded = $request->file('files');
        } else {
            $request->validate([
                'file' => ImageUploadService::imageRules(true, 2048),
                'keterangan' => ['nullable', 'string', 'max:255'],
            ], ImageUploadService::validationMessages('file', 2));
            $uploaded = [$request->file('file')];
        }

        $ket = $request->input('keterangan');
        foreach ($uploaded as $img) {
            $path = ImageUploadService::upload($img, 'galeri');
            FotoGaleri::create([
                'album_id' => $album->id,
                'file' => $path,
                'keterangan' => $ket ?: null,
            ]);
        }

        $jml = count($uploaded);
        $akun->catatLog('Berita dan Galeri', 'Mengunggah Foto Galeri', "{$jml} foto ditambahkan ke album \"{$album->judul}\".");

        return redirect()->route('admin.berita_galeri', ['tab' => 'galeri'])->with('success', "{$jml} foto berhasil diunggah ke album \"{$album->judul}\".");
    }

    public function deleteFotoGaleri(Request $request, FotoGaleri $foto)
    {
        $akun = $this->akun($request);
        $album = $foto->album;
        if ($album) {
            $this->assertDivisionScope($akun, (int) $album->divisi_id);
        }
        $foto->delete();
        $akun->catatLog('Berita dan Galeri', 'Menghapus Foto Galeri', '1 foto galeri dihapus.');

        return redirect()->route('admin.berita_galeri', ['tab' => 'galeri'])->with('success', 'Foto galeri berhasil dihapus.');
    }

    // =========================================================================
    // OPEN RECRUITMENT (Panitia Pemira & Super Admin)
    // =========================================================================
    public function oprec(Request $request)
    {
        return Inertia::render('himasti/Admin/Oprec', [
            'periodes' => PeriodeOprec::withCount('pendaftar')->orderByDesc('tanggal_buka')->get()->map(fn ($po) => [
                'id' => $po->id,
                'nama' => $po->nama,
                'tanggal_buka' => $po->tanggal_buka->format('d M Y'),
                'tanggal_tutup' => $po->tanggal_tutup->format('d M Y'),
                'pendaftar_count' => $po->pendaftar_count,
                'sedang_dibuka' => $po->sedangDibuka(),
            ]),
            'pendaftars' => PendaftarOprec::with(['periodeOprec', 'anggota', 'divisiPilihan'])->orderByDesc('created_at')->get()->map(fn ($pf) => [
                'id' => $pf->id,
                'anggota_nama' => $pf->anggota?->nama,
                'anggota_nim' => $pf->anggota?->nim,
                'periode_nama' => $pf->periodeOprec?->nama,
                'divisi_nama' => $pf->divisiPilihan?->nama,
                'alasan' => $pf->alasan,
                'status' => $pf->status,
                'catatan' => $pf->catatan ?? '',
            ]),
        ]);
    }

    public function storePeriodeOprec(Request $request)
    {
        $akun = $this->akun($request);
        $periodeAktif = Periode::where('aktif', true)->firstOrFail();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:180'],
            'tanggal_buka' => ['required', 'date'],
            'tanggal_tutup' => ['required', 'date', 'after_or_equal:tanggal_buka'],
        ]);

        PeriodeOprec::create(['periode_id' => $periodeAktif->id, ...$data]);
        $akun->catatLog('Open Recruitment', 'Membuka Periode Oprec', "Periode \"{$data['nama']}\" dibuat.");

        return back()->with('success', 'Periode Open Recruitment berhasil ditambahkan.');
    }

    public function updateStatusOprec(Request $request, PendaftarOprec $pendaftar)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'status' => ['required', 'in:Diproses,Wawancara,Diterima,Tidak Diterima'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);
        $pendaftar->update($data);
        $akun->catatLog('Open Recruitment', 'Mengubah Status Pendaftar', "Pendaftar #{$pendaftar->id} -> {$data['status']}.");

        return back()->with('success', 'Status pendaftaran Open Recruitment diperbarui.');
    }

    // =========================================================================
    // MERCHANDISE STORE (+ Ganti Foto Produk)
    // =========================================================================
    public function merchandise(Request $request)
    {
        $site = PengaturanSitus::aktif();
        return Inertia::render('himasti/Admin/Merchandise', [
            'produks' => Produk::orderByDesc('created_at')->get()->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'harga' => (int) $p->harga,
                'varian' => $p->varian,
                'status' => $p->status,
                'image_url' => $p->image_url,
                'galeri_count' => count($p->galeriUrls()),
            ]),
            'waStore' => $site->no_whatsapp_store ?? '',
        ]);
    }

    public function storeProduk(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:180'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'varian' => ['nullable', 'string', 'max:180'],
            'status' => ['required', 'in:Tersedia,Habis'],
            'foto' => ImageUploadService::imageRules(false, 2048),
            'galeri' => ['nullable', 'array'],
            'galeri.*' => ImageUploadService::imageRules(true, 2048),
        ], ImageUploadService::validationMessages('foto', 2));

        $foto = $request->hasFile('foto') ? ImageUploadService::upload($request->file('foto'), 'produk') : null;
        $galeriPaths = [];
        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $gFile) {
                $galeriPaths[] = ImageUploadService::upload($gFile, 'produk');
            }
        }
        unset($data['galeri']);
        Produk::create([...$data, 'foto' => $foto, 'galeri_foto' => $galeriPaths ?: null]);
        $akun->catatLog('Store Merchandise', 'Menambah Produk', "Produk \"{$data['nama']}\" ditambahkan.");

        return back()->with('success', 'Produk merchandise berhasil ditambahkan.');
    }

    public function updateProdukFoto(Request $request, Produk $produk)
    {
        $akun = $this->akun($request);
        $request->validate(['foto' => ImageUploadService::imageRules(true, 2048)], ImageUploadService::validationMessages('foto', 2));
        $produk->update(['foto' => ImageUploadService::replace($produk->foto, $request->file('foto'), 'produk')]);
        $akun->catatLog('Store Merchandise', 'Mengganti Foto Produk', "Foto \"{$produk->nama}\" diperbarui.");

        return back()->with('success', 'Foto produk berhasil diperbarui.');
    }

    public function toggleProdukStatus(Request $request, Produk $produk)
    {
        $akun = $this->akun($request);
        $produk->update(['status' => $produk->status === 'Tersedia' ? 'Habis' : 'Tersedia']);
        $akun->catatLog('Store Merchandise', 'Mengubah Status Stok', "Produk \"{$produk->nama}\" -> {$produk->status}.");

        return back()->with('success', "Status stok produk \"{$produk->nama}\" kini {$produk->status}.");
    }

    public function updateWaStore(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate(['no_whatsapp_store' => ['required', 'string', 'max:30']]);
        PengaturanSitus::firstOrCreate([])->update($data);
        $akun->catatLog('Store Merchandise', 'Memperbarui Nomor WhatsApp Penjual', "Nomor WA Store: {$data['no_whatsapp_store']}.");

        return back()->with('success', 'Nomor WhatsApp penjual HIMASTI Store berhasil diperbarui.');
    }

    public function deleteProduk(Request $request, Produk $produk)
    {
        $akun = $this->akun($request);
        $nama = $produk->nama;
        $produk->delete();
        $akun->catatLog('Store Merchandise', 'Menghapus Produk', "Produk \"{$nama}\" dihapus.");

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    // =========================================================================
    // AKADEMIK
    // =========================================================================
    public function akademik(Request $request)
    {
        $tab = $request->query('tab', 'bank-soal');
        return Inertia::render('himasti/Admin/Akademik', [
            'tab' => in_array($tab, ['bank-soal', 'kalender'], true) ? $tab : 'bank-soal',
            'bankSoals' => BankSoal::with(['pengunggah', 'penyetuju'])->orderByDesc('created_at')->get()->map(fn ($b) => [
                'id' => $b->id,
                'kode' => sprintf('AKD-%03d', $b->id),
                'mata_kuliah' => $b->mata_kuliah,
                'semester' => $b->semester,
                'tahun' => $b->tahun,
                'status' => $b->status,
                'alasan_tolak' => $b->alasan_tolak,
                'pengunggah' => $b->pengunggah?->nama ?? 'Pengurus',
                'tanggal' => optional($b->created_at)->format('d M Y') ?? '-',
                'download_url' => route('file.bank_soal', $b),
            ]),
            'agendas' => KalenderAkademik::orderBy('tanggal_mulai')->get()->map(fn ($a) => [
                'id' => $a->id,
                'judul' => $a->judul,
                'jenis' => $a->jenis,
                'tanggal_mulai' => $a->tanggal_mulai->format('d M Y'),
                'tanggal_selesai' => $a->tanggal_selesai->format('d M Y'),
            ]),
        ]);
    }

    public function exportBankSoalCsv(Request $request)
    {
        $akun = $this->akun($request);
        $rows = BankSoal::with('pengunggah')->orderByDesc('created_at')->get();

        $akun->catatLog('Akademik', 'Ekspor CSV Bank Soal', "Ekspor {$rows->count()} data bank soal.");

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode', 'Mata Kuliah', 'Semester', 'Tahun', 'Pengunggah', 'Tanggal', 'Status', 'Alasan Tolak']);
            foreach ($rows as $b) {
                fputcsv($out, [
                    sprintf('AKD-%03d', $b->id),
                    $b->mata_kuliah,
                    'Semester ' . $b->semester,
                    $b->tahun,
                    $b->pengunggah?->nama ?? 'Pengurus',
                    optional($b->created_at)->format('Y-m-d') ?? '-',
                    $b->status,
                    $b->alasan_tolak ?? '-',
                ]);
            }
            fclose($out);
        }, 'Bank_Soal_HIMASTI_' . date('Ymd') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function storeBankSoalAdmin(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'mata_kuliah' => ['required', 'string', 'max:150'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'tahun' => ['required', 'integer', 'min:2015', 'max:2030'],
            'status' => ['nullable', 'in:Menunggu Persetujuan,Disetujui,Ditolak'],
            'alasan_tolak' => ['nullable', 'string', 'max:500'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'file.mimes' => 'Berkas bank soal wajib berformat PDF.',
            'file.max' => 'Ukuran berkas bank soal maksimal 10 MB.',
        ]);

        $status = $data['status'] ?? 'Disetujui';
        if ($status === 'Ditolak' && empty(trim((string) ($data['alasan_tolak'] ?? '')))) {
            return back()->with('error', 'Alasan penolakan bank soal wajib diisi.');
        }

        $path = $request->file('file')->store('private/bank_soal', 'local');

        $bs = BankSoal::create([
            'mata_kuliah' => trim($data['mata_kuliah']),
            'semester' => (int) $data['semester'],
            'tahun' => (int) $data['tahun'],
            'file' => $path,
            'status' => $status,
            'alasan_tolak' => $status === 'Ditolak' ? trim((string) $data['alasan_tolak']) : null,
            'pengunggah_anggota_id' => null,
            'disetujui_oleh' => $status === 'Menunggu Persetujuan' ? null : $akun->id,
        ]);

        $akun->catatLog('Akademik', 'Menambah Bank Soal', "Bank soal \"{$bs->mata_kuliah}\" ({$bs->tahun}) ditambahkan.");

        return redirect()->route('admin.akademik', ['tab' => 'bank-soal'])
            ->with('success', 'Bank soal berhasil ditambahkan.');
    }

    public function updateBankSoalAdmin(Request $request, BankSoal $bankSoal)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'mata_kuliah' => ['required', 'string', 'max:150'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'tahun' => ['required', 'integer', 'min:2015', 'max:2030'],
            'status' => ['required', 'in:Menunggu Persetujuan,Disetujui,Ditolak'],
            'alasan_tolak' => ['nullable', 'string', 'max:500'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'file.mimes' => 'Berkas bank soal wajib berformat PDF.',
            'file.max' => 'Ukuran berkas bank soal maksimal 10 MB.',
        ]);

        if ($data['status'] === 'Ditolak' && empty(trim((string) ($data['alasan_tolak'] ?? '')))) {
            return back()->with('error', 'Alasan penolakan bank soal wajib diisi.');
        }

        $path = $bankSoal->file;
        if ($request->hasFile('file')) {
            $newPath = $request->file('file')->store('private/bank_soal', 'local');
            if ($path && \Illuminate\Support\Facades\Storage::disk('local')->exists($path)) {
                \Illuminate\Support\Facades\Storage::disk('local')->delete($path);
            }
            $path = $newPath;
        }

        $bankSoal->update([
            'mata_kuliah' => trim($data['mata_kuliah']),
            'semester' => (int) $data['semester'],
            'tahun' => (int) $data['tahun'],
            'file' => $path,
            'status' => $data['status'],
            'alasan_tolak' => $data['status'] === 'Ditolak' ? trim((string) $data['alasan_tolak']) : null,
            'disetujui_oleh' => $data['status'] === 'Menunggu Persetujuan' ? null : $akun->id,
        ]);

        $akun->catatLog('Akademik', 'Mengubah Bank Soal', "Bank soal \"{$bankSoal->mata_kuliah}\" diperbarui.");

        return redirect()->route('admin.akademik', ['tab' => 'bank-soal'])
            ->with('success', 'Data bank soal berhasil diperbarui.');
    }

    public function deleteBankSoalAdmin(Request $request, BankSoal $bankSoal)
    {
        $akun = $this->akun($request);
        $judul = $bankSoal->mata_kuliah;
        if ($bankSoal->file && \Illuminate\Support\Facades\Storage::disk('local')->exists($bankSoal->file)) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($bankSoal->file);
        }
        $bankSoal->delete();
        $akun->catatLog('Akademik', 'Menghapus Bank Soal', "Bank soal \"{$judul}\" dihapus.");

        return redirect()->route('admin.akademik', ['tab' => 'bank-soal'])
            ->with('success', 'Bank soal berhasil dihapus.');
    }

    public function moderasiBankSoal(Request $request, BankSoal $bankSoal)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'keputusan' => ['required', 'in:Disetujui,Ditolak'],
            'alasan_tolak' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['keputusan'] === 'Ditolak' && empty(trim((string) ($data['alasan_tolak'] ?? '')))) {
            return back()->with('error', 'Alasan penolakan bank soal wajib diisi.');
        }

        $bankSoal->update([
            'status' => $data['keputusan'],
            'alasan_tolak' => $data['keputusan'] === 'Ditolak' ? trim($data['alasan_tolak']) : null,
            'disetujui_oleh' => $akun->id,
        ]);
        $akun->catatLog('Akademik', 'Moderasi Bank Soal', "Bank soal \"{$bankSoal->mata_kuliah}\" -> {$data['keputusan']}.");

        return redirect()->route('admin.akademik', ['tab' => 'bank-soal'])->with('success', "Status bank soal diperbarui menjadi {$data['keputusan']}.");
    }

    public function prosesTutor(Request $request, PermintaanTutor $permintaan)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'status' => ['required', 'in:Menunggu,Mencari Tutor,Disetujui,Selesai,Ditolak'],
            'tutor_id' => ['nullable', 'exists:anggota,id'],
            'jadwal' => ['nullable', 'string', 'max:150'],
            'tempat_atau_tautan' => ['nullable', 'string', 'max:255'],
            'alasan_tolak' => ['nullable', 'string', 'max:500'],
        ]);

        $permintaan->update([...$data, 'ditangani_oleh' => $akun->id]);
        $akun->catatLog('Akademik', 'Memproses Permintaan Tutor', "Permintaan #{$permintaan->id} ({$permintaan->mata_kuliah}) -> {$data['status']}.");

        return redirect()->route('admin.akademik', ['tab' => 'tutor'])->with('success', 'Permintaan tutor sebaya berhasil diperbarui.');
    }

    public function buatPengumumanTutor(Request $request, PermintaanTutor $permintaan)
    {
        $akun = $this->akun($request);
        if (! $permintaan->bolehBuatPengumuman()) {
            return redirect()->route('admin.akademik', ['tab' => 'tutor'])
                ->with('error', 'Pengumuman tutor sebaya hanya dapat dibuat untuk permintaan yang berstatus Disetujui.');
        }

        $data = $request->validate(['isi_pengumuman' => ['required', 'string', 'max:2000']]);
        $permintaan->update([
            'isi_pengumuman' => $data['isi_pengumuman'],
            'diumumkan_pada' => Carbon::now(),
            'ditangani_oleh' => $akun->id,
        ]);
        $akun->catatLog('Akademik', 'Membuat Pengumuman Tutor Sebaya', "Pengumuman untuk {$permintaan->mata_kuliah} diterbitkan.");

        return redirect()->route('admin.akademik', ['tab' => 'tutor'])->with('success', 'Pengumuman Tutor Sebaya berhasil diterbitkan ke Portal Anggota.');
    }

    public function storeAgendaKalender(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'jenis' => ['required', 'string', 'max:50'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'keterangan' => ['nullable', 'string'],
        ]);

        KalenderAkademik::create([...$data, 'dibuat_oleh' => $akun->id]);
        $akun->catatLog('Akademik', 'Menambah Agenda Kalender', "Agenda \"{$data['judul']}\" ditambahkan.");

        return redirect()->route('admin.akademik', ['tab' => 'kalender'])->with('success', 'Agenda kalender akademik berhasil ditambahkan.');
    }

    public function deleteAgendaKalender(Request $request, KalenderAkademik $agenda)
    {
        $akun = $this->akun($request);
        $judul = $agenda->judul;
        $agenda->delete();
        $akun->catatLog('Akademik', 'Menghapus Agenda Kalender', "Agenda \"{$judul}\" dihapus.");

        return redirect()->route('admin.akademik', ['tab' => 'kalender'])->with('success', 'Agenda kalender berhasil dihapus.');
    }

    // =========================================================================
    // HASIL RAPAT (BPH & Super Admin kelola; peran lain hanya lihat)
    // =========================================================================
    public function hasilRapat(Request $request)
    {
        $akun = $this->akun($request);
        $q = trim((string) $request->query('q', ''));
        $divisiId = (string) $request->query('divisi_id', '');
        $statusFilter = (string) $request->query('status', '');

        $query = HasilRapat::with(['divisi', 'pengunggah'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($q !== '') {
            $query->where('judul', 'like', "%{$q}%");
        }
        if ($divisiId !== '' && is_numeric($divisiId)) {
            $query->where('divisi_id', (int) $divisiId);
        }
        if (in_array($statusFilter, ['Final', 'Draf', 'Arsip'], true)) {
            $query->where('status', $statusFilter);
        }

        $paginated = $query->paginate(7)->withQueryString();
        $periodeAktif = Periode::where('aktif', true)->first();

        return Inertia::render('himasti/Admin/HasilRapat', [
            'canEdit' => $akun->bolehKelola('hasil_rapat'),
            'summary' => [
                'total' => HasilRapat::count(),
                'menunggu_notulen' => HasilRapat::where(function ($sub) {
                    $sub->whereNull('ringkasan')
                        ->orWhere('ringkasan', '')
                        ->orWhere('status', 'Draf');
                })->count(),
            ],
            'rapats' => [
                'data' => collect($paginated->items())->map(fn (HasilRapat $r) => [
                    'id' => $r->id,
                    'judul' => $r->judul,
                    'jenis' => $r->jenis,
                    'divisi_id' => $r->divisi_id,
                    'divisi_nama' => $r->divisi?->nama ?? 'Umum',
                    'tanggal' => optional($r->tanggal)->format('Y-m-d') ?? '',
                    'tanggal_fmt' => optional($r->tanggal)->format('d M Y') ?? '-',
                    'jumlah_peserta' => (int) $r->jumlah_peserta,
                    'ringkasan' => $r->ringkasan ?? '',
                    'diunggah_oleh' => $r->pengunggah?->nama ?? 'BPH HIMASTI',
                    'status' => $r->status,
                ])->values(),
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => $paginated->total(),
                'from' => $paginated->firstItem() ?? 0,
                'to' => $paginated->lastItem() ?? 0,
                'prev_page_url' => $paginated->previousPageUrl(),
                'next_page_url' => $paginated->nextPageUrl(),
            ],
            'divisiList' => Divisi::when($periodeAktif, fn ($sub) => $sub->where('periode_id', $periodeAktif->id))
                ->orderBy('nama')->get(['id', 'nama']),
            'filters' => [
                'q' => $q,
                'divisi_id' => $divisiId,
                'status' => $statusFilter,
            ],
        ]);
    }

    public function storeHasilRapat(Request $request)
    {
        $akun = $this->akun($request);
        abort_if(! $akun->bolehKelola('hasil_rapat'), 403, 'Hanya BPH dan Super Admin yang dapat mengunggah hasil rapat.');

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'jenis' => ['required', 'string', 'max:60'],
            'divisi_id' => ['nullable', 'exists:divisi,id'],
            'tanggal' => ['nullable', 'date'],
            'jumlah_peserta' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'ringkasan' => ['nullable', 'string', 'max:10000'],
            'status' => ['nullable', 'in:Final,Draf,Arsip'],
        ]);

        $ringkasan = trim((string) ($data['ringkasan'] ?? ''));
        $status = $data['status'] ?? ($ringkasan !== '' ? 'Final' : 'Draf');

        HasilRapat::create([
            'judul' => trim($data['judul']),
            'jenis' => trim($data['jenis']),
            'divisi_id' => $data['divisi_id'] ?: null,
            'tanggal' => $data['tanggal'] ?: Carbon::today()->toDateString(),
            'jumlah_peserta' => (int) ($data['jumlah_peserta'] ?? 0),
            'ringkasan' => $ringkasan !== '' ? $ringkasan : null,
            'status' => $status,
            'diunggah_oleh' => $akun->id,
        ]);

        $akun->catatLog('Hasil Rapat', 'Mengunggah Hasil Rapat', "Hasil rapat \"{$data['judul']}\" ditambahkan.");

        return redirect()->route('admin.hasil_rapat')->with('success', 'Hasil rapat berhasil disimpan.');
    }

    public function updateHasilRapat(Request $request, HasilRapat $rapat)
    {
        $akun = $this->akun($request);
        abort_if(! $akun->bolehKelola('hasil_rapat'), 403, 'Hanya BPH dan Super Admin yang dapat mengubah hasil rapat.');

        $data = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'jenis' => ['required', 'string', 'max:60'],
            'divisi_id' => ['nullable', 'exists:divisi,id'],
            'tanggal' => ['nullable', 'date'],
            'jumlah_peserta' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'ringkasan' => ['nullable', 'string', 'max:10000'],
            'status' => ['nullable', 'in:Final,Draf,Arsip'],
        ]);

        $ringkasan = trim((string) ($data['ringkasan'] ?? ''));
        $status = $data['status'] ?? ($ringkasan !== '' ? 'Final' : 'Draf');

        $rapat->update([
            'judul' => trim($data['judul']),
            'jenis' => trim($data['jenis']),
            'divisi_id' => $data['divisi_id'] ?: null,
            'tanggal' => $data['tanggal'] ?: $rapat->tanggal,
            'jumlah_peserta' => (int) ($data['jumlah_peserta'] ?? 0),
            'ringkasan' => $ringkasan !== '' ? $ringkasan : null,
            'status' => $status,
        ]);

        $akun->catatLog('Hasil Rapat', 'Memperbarui Hasil Rapat', "Hasil rapat \"{$rapat->judul}\" diperbarui.");

        return redirect()->route('admin.hasil_rapat')
            ->with('success', 'Hasil rapat berhasil diperbarui.');
    }

    // =========================================================================
    // VERIFIKASI PRESTASI & KERJA SAMA
    // =========================================================================
    public function prestasi(Request $request)
    {
        $paginated = Prestasi::with(['anggota', 'verifikator'])->where('status', '!=', 'Menunggu Verifikasi')->orderByDesc('tanggal')->paginate(20);
        return Inertia::render('himasti/Admin/Prestasi', [
            'pending' => Prestasi::with('anggota')->where('status', 'Menunggu Verifikasi')->orderByDesc('created_at')->get()->map(fn ($pr) => [
                'id' => $pr->id,
                'nama_lomba' => $pr->nama_lomba,
                'nama_peraih' => $pr->namaPeraih(),
                'capaian' => $pr->capaian,
                'kategori' => $pr->kategori ?? 'Lomba',
                'tingkat' => $pr->tingkat,
                'tanggal' => optional($pr->tanggal)->format('d M Y'),
                'link_bukti' => $pr->link_bukti ?? '',
                'ringkasan' => $pr->ringkasan ?? '',
                'detail' => $pr->detail ?? '',
                'bukti_url' => $pr->bukti ? route('file.bukti_prestasi', $pr) : null,
                'foto_url' => $pr->foto ? ImageUploadService::resolveUrl($pr->foto) : null,
            ]),
            'semua' => [
                'data' => collect($paginated->items())->map(fn ($s) => [
                    'id' => $s->id,
                    'kode' => 'PRS-' . str_pad((string) $s->id, 3, '0', STR_PAD_LEFT),
                    'nama_peraih' => $s->namaPeraih(),
                    'nim' => $s->anggota?->nim ?? '-',
                    'nama_lomba' => $s->nama_lomba,
                    'capaian' => $s->capaian,
                    'kategori' => $s->kategori ?? 'Lomba',
                    'tingkat' => $s->tingkat,
                    'link_bukti' => $s->link_bukti ?? '',
                    'ringkasan' => $s->ringkasan ?? '',
                    'detail' => $s->detail ?? '',
                    'bukti_url' => $s->bukti ? route('file.bukti_prestasi', $s) : null,
                    'foto_url' => $s->publicImageUrl(),
                    'public_detail_url' => $s->status === 'Disetujui' ? route('prestasi.detail', $s) : null,
                    'status' => $s->status,
                ])->values(),
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => $paginated->total(),
                'prev_page_url' => $paginated->previousPageUrl(),
                'next_page_url' => $paginated->nextPageUrl(),
            ],
        ]);
    }

    public function verifikasiPrestasi(Request $request, Prestasi $prestasi)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'keputusan' => ['required', 'in:Disetujui,Ditolak'],
            'alasan_tolak' => ['nullable', 'string', 'max:500'],
            'link_bukti' => ['nullable', 'url', 'max:500'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'ringkasan' => ['nullable', 'string', 'max:2000'],
            'detail' => ['nullable', 'string', 'max:5000'],
            'foto' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('foto', 2));

        if ($data['keputusan'] === 'Ditolak' && empty(trim((string) ($data['alasan_tolak'] ?? '')))) {
            return back()->with('error', 'Alasan penolakan prestasi wajib diisi.');
        }

        $fotoPath = $prestasi->foto;
        if ($request->hasFile('foto')) {
            $fotoPath = ImageUploadService::replace($prestasi->foto, $request->file('foto'), 'prestasi');
        }

        $prestasi->update([
            'status' => $data['keputusan'],
            'alasan_tolak' => $data['keputusan'] === 'Ditolak' ? trim($data['alasan_tolak']) : null,
            'link_bukti' => array_key_exists('link_bukti', $data) && $data['link_bukti'] ? trim($data['link_bukti']) : $prestasi->link_bukti,
            'kategori' => array_key_exists('kategori', $data) && $data['kategori'] ? trim($data['kategori']) : ($prestasi->kategori ?? 'Lomba'),
            'ringkasan' => array_key_exists('ringkasan', $data) && trim((string) $data['ringkasan']) !== '' ? trim($data['ringkasan']) : $prestasi->ringkasan,
            'detail' => array_key_exists('detail', $data) && trim((string) $data['detail']) !== '' ? trim($data['detail']) : $prestasi->detail,
            'foto' => $fotoPath,
            'diverifikasi_oleh' => $akun->id,
        ]);
        $akun->catatLog('Prestasi', 'Verifikasi Prestasi', "Prestasi \"{$prestasi->nama_lomba}\" -> {$data['keputusan']}.");

        return back()->with('success', "Prestasi \"{$prestasi->nama_lomba}\" kini berstatus {$data['keputusan']}.");
    }

    public function updatePrestasiDetail(Request $request, Prestasi $prestasi)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'link_bukti' => ['nullable', 'url', 'max:500'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'ringkasan' => ['nullable', 'string', 'max:2000'],
            'detail' => ['nullable', 'string', 'max:5000'],
            'foto' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('foto', 2));

        $fotoPath = $prestasi->foto;
        if ($request->hasFile('foto')) {
            $fotoPath = ImageUploadService::replace($prestasi->foto, $request->file('foto'), 'prestasi');
        }

        $prestasi->update([
            'link_bukti' => ! empty(trim((string) ($data['link_bukti'] ?? ''))) ? trim($data['link_bukti']) : null,
            'kategori' => ! empty(trim((string) ($data['kategori'] ?? ''))) ? trim($data['kategori']) : ($prestasi->kategori ?? 'Lomba'),
            'ringkasan' => ! empty(trim((string) ($data['ringkasan'] ?? ''))) ? trim($data['ringkasan']) : null,
            'detail' => ! empty(trim((string) ($data['detail'] ?? ''))) ? trim($data['detail']) : null,
            'foto' => $fotoPath,
        ]);

        $akun->catatLog('Prestasi', 'Memperbarui Detail Prestasi', "Detail & tautan prestasi \"{$prestasi->nama_lomba}\" diperbarui.");

        return back()->with('success', "Detail & tautan prestasi \"{$prestasi->nama_lomba}\" berhasil disimpan.");
    }

    public function kerjaSama(Request $request)
    {
        $akun = $this->akun($request);
        $canManageMitra = $akun->bolehKelola('kerja_sama');

        return Inertia::render('himasti/Admin/KerjaSama', [
            'canManageMitra' => $canManageMitra,
            'mitraList' => MitraPartner::orderBy('urutan')->orderBy('id')->get()->map(fn ($m) => [
                'id' => $m->id,
                'nama_instansi' => $m->nama_instansi,
                'kategori' => $m->kategori,
                'urutan' => (int) $m->urutan,
                'aktif' => (bool) $m->aktif,
                'image_url' => $m->image_url,
            ]),
            'daftar' => KerjaSama::orderByDesc('created_at')->get()->map(fn ($k) => [
                'id' => $k->id,
                'nama' => $k->nama,
                'email' => $k->email,
                'instansi' => $k->instansi,
                'jenis' => $k->jenis,
                'pesan' => $k->pesan,
                'status' => $k->status,
                'catatan' => $k->catatan ?? '',
            ]),
        ]);
    }

    public function storeMitraPartner(Request $request)
    {
        $akun = $this->akun($request);
        abort_unless($akun->bolehKelola('kerja_sama'), 403, 'Peran Anda hanya memiliki akses lihat pada modul Kerja Sama.');

        $data = $request->validate([
            'nama_instansi' => ['required', 'string', 'max:160'],
            'kategori' => ['required', 'in:Mitra,Media Partner,Sponsor'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:999'],
            'logo' => ImageUploadService::imageRules(true, 2048),
        ], ImageUploadService::validationMessages('logo', 2));

        $path = ImageUploadService::upload($request->file('logo'), 'mitra');

        $mitra = MitraPartner::create([
            'nama_instansi' => trim($data['nama_instansi']),
            'kategori' => $data['kategori'],
            'logo' => $path,
            'urutan' => (int) ($data['urutan'] ?? (MitraPartner::max('urutan') + 1)),
            'aktif' => true,
        ]);

        $akun->catatLog('Kerja Sama', 'Menambah Logo Mitra', "Logo mitra \"{$mitra->nama_instansi}\" ({$mitra->kategori}) ditambahkan ke Beranda.");

        return back()->with('success', "Logo mitra \"{$mitra->nama_instansi}\" berhasil diunggah dan tampil di Beranda.");
    }

    public function updateMitraPartnerLogo(Request $request, MitraPartner $mitra)
    {
        $akun = $this->akun($request);
        abort_unless($akun->bolehKelola('kerja_sama'), 403, 'Peran Anda hanya memiliki akses lihat pada modul Kerja Sama.');

        $request->validate([
            'logo' => ImageUploadService::imageRules(true, 2048),
        ], ImageUploadService::validationMessages('logo', 2));

        $newPath = ImageUploadService::upload($request->file('logo'), 'mitra', $mitra->logo);
        $mitra->update(['logo' => $newPath]);

        $akun->catatLog('Kerja Sama', 'Mengganti Logo Mitra', "Logo mitra \"{$mitra->nama_instansi}\" diperbarui.");

        return back()->with('success', "Logo \"{$mitra->nama_instansi}\" berhasil diperbarui.");
    }

    public function toggleMitraPartner(Request $request, MitraPartner $mitra)
    {
        $akun = $this->akun($request);
        abort_unless($akun->bolehKelola('kerja_sama'), 403, 'Peran Anda hanya memiliki akses lihat pada modul Kerja Sama.');

        $mitra->update(['aktif' => ! $mitra->aktif]);
        $statusLabel = $mitra->aktif ? 'Ditampilkan' : 'Disembunyikan';
        $akun->catatLog('Kerja Sama', 'Mengubah Status Logo Mitra', "\"{$mitra->nama_instansi}\" -> {$statusLabel}.");

        return back()->with('success', "Logo \"{$mitra->nama_instansi}\" sekarang {$statusLabel} di Beranda.");
    }

    public function deleteMitraPartner(Request $request, MitraPartner $mitra)
    {
        $akun = $this->akun($request);
        abort_unless($akun->bolehKelola('kerja_sama'), 403, 'Peran Anda hanya memiliki akses lihat pada modul Kerja Sama.');

        $nama = $mitra->nama_instansi;
        $mitra->delete();
        $akun->catatLog('Kerja Sama', 'Menghapus Logo Mitra', "Logo mitra \"{$nama}\" dihapus.");

        return back()->with('success', "Logo mitra \"{$nama}\" berhasil dihapus.");
    }

    public function updateKerjaSama(Request $request, KerjaSama $kerjaSama)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'status' => ['required', 'in:Baru,Dihubungi,Selesai'],
            'catatan' => ['nullable', 'string', 'max:1500'],
        ]);
        $kerjaSama->update($data);
        $akun->catatLog('Kerja Sama', 'Memperbarui Status Kerja Sama', "Pengajuan dari {$kerjaSama->instansi} -> {$data['status']}.");

        return back()->with('success', 'Status & catatan tindak lanjut kerja sama diperbarui.');
    }

    // =========================================================================
    // TUGAS 1a: KEUANGAN + PENCATATAN UANG KAS PER KELAS + MATRIKS + MASTER KELAS
    // (KHUSUS Bendahara & Super Admin — role lain otomatis 403)
    // =========================================================================
    public function keuangan(Request $request)
    {
        $tab = $request->query('tab', 'kas');
        $tahunMatriks = (int) $request->query('tahun', (int) date('Y'));

        $transaksis = TransaksiKeuangan::with('pencatat')->orderByDesc('tanggal')->orderByDesc('id')->get()->map(fn ($t) => [
            'id' => $t->id,
            'tanggal' => $t->tanggal->format('d M Y'),
            'jenis' => $t->jenis,
            'kategori' => $t->kategori,
            'nominal' => (int) $t->nominal,
            'keterangan' => $t->keterangan,
            'bukti_url' => $t->bukti ? route('file.keuangan', $t) : null,
            'is_kas_kelas' => PembayaranKasKelas::where('transaksi_keuangan_id', $t->id)->exists(),
        ]);

        $totalPemasukan = (int) TransaksiKeuangan::where('jenis', 'Pemasukan')->sum('nominal');
        $totalPengeluaran = (int) TransaksiKeuangan::where('jenis', 'Pengeluaran')->sum('nominal');
        $saldo = $totalPemasukan - $totalPengeluaran;

        $bulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $start = $m->copy()->startOfMonth()->toDateString();
            $end = $m->copy()->endOfMonth()->toDateString();
            $bulanan[] = [
                'label' => $m->translatedFormat('M Y'),
                'pemasukan' => (int) TransaksiKeuangan::where('jenis', 'Pemasukan')->whereBetween('tanggal', [$start, $end])->sum('nominal'),
                'pengeluaran' => (int) TransaksiKeuangan::where('jenis', 'Pengeluaran')->whereBetween('tanggal', [$start, $end])->sum('nominal'),
            ];
        }

        // Master Kelas & Periode Kas Bulanan
        $kelasList = Kelas::orderBy('urutan')->orderBy('kode')->get();
        $kelasAktif = $kelasList->where('aktif', true)->values();
        $periodeKasList = PeriodeKas::orderByDesc('tahun')->orderByDesc('bulan')->get();
        $selectedPeriodeId = (int) $request->query('periode_kas_id', $periodeKasList->first()?->id ?? 0);
        $selectedPeriode = $periodeKasList->firstWhere('id', $selectedPeriodeId) ?? $periodeKasList->first();

        $pembayaranBulan = collect();
        $rekapBulan = ['terkumpul' => 0, 'sudah_bayar' => 0, 'belum_bayar' => 0, 'total_kelas' => 0];
        if ($selectedPeriode) {
            $rows = PembayaranKasKelas::with('kelas')
                ->where('periode_kas_id', $selectedPeriode->id)
                ->get()
                ->sortBy(fn ($r) => $r->kelas?->urutan ?? 999)
                ->values();

            $pembayaranBulan = $rows->map(fn ($r) => [
                'id' => $r->id,
                'kelas_id' => $r->kelas_id,
                'kelas_kode' => $r->kelas?->kode,
                'kelas_nama' => $r->kelas?->nama,
                'status' => $r->status,
                'tanggal_bayar' => $r->tanggal_bayar?->format('Y-m-d'),
                'tanggal_bayar_fmt' => $r->tanggal_bayar?->format('d M Y'),
                'nominal' => (int) ($r->nominal ?: $selectedPeriode->nominal_per_kelas),
                'catatan' => $r->catatan ?? '',
            ]);

            $rekapBulan = [
                'terkumpul' => (int) $rows->where('status', PembayaranKasKelas::STATUS_SUDAH)->sum('nominal'),
                'sudah_bayar' => $rows->where('status', PembayaranKasKelas::STATUS_SUDAH)->count(),
                'belum_bayar' => $rows->where('status', PembayaranKasKelas::STATUS_BELUM)->count(),
                'total_kelas' => $rows->count(),
            ];
        }

        // Matriks Kelas x Bulan
        $periodeMatriks = PeriodeKas::where('tahun', $tahunMatriks)->orderBy('bulan')->get();
        if ($periodeMatriks->isEmpty() && $periodeKasList->isNotEmpty()) {
            $tahunMatriks = (int) $periodeKasList->first()->tahun;
            $periodeMatriks = PeriodeKas::where('tahun', $tahunMatriks)->orderBy('bulan')->get();
        }
        $allBayarMatriks = PembayaranKasKelas::whereIn('periode_kas_id', $periodeMatriks->pluck('id'))->get();
        $matriksRows = $kelasAktif->map(function ($k) use ($periodeMatriks, $allBayarMatriks) {
            $sel = [];
            foreach ($periodeMatriks as $pm) {
                $r = $allBayarMatriks->first(fn ($b) => $b->periode_kas_id === $pm->id && $b->kelas_id === $k->id);
                $sel[$pm->id] = ($r && $r->status === PembayaranKasKelas::STATUS_SUDAH)
                    ? PembayaranKasKelas::STATUS_SUDAH
                    : PembayaranKasKelas::STATUS_BELUM;
            }
            return ['kelas_id' => $k->id, 'kode' => $k->kode, 'sel' => $sel];
        })->values();

        return Inertia::render('himasti/Admin/Keuangan', [
            'tab' => in_array($tab, ['kas', 'matriks', 'transaksi', 'kelas'], true) ? $tab : 'kas',
            'ringkasan' => [
                'total_pemasukan' => $totalPemasukan,
                'total_pengeluaran' => $totalPengeluaran,
                'saldo' => $saldo,
            ],
            'bulanan' => $bulanan,
            'transaksis' => $transaksis,
            'kelasList' => $kelasList->map(fn ($k) => [
                'id' => $k->id,
                'kode' => $k->kode,
                'nama' => $k->nama,
                'angkatan' => $k->angkatan,
                'aktif' => (bool) $k->aktif,
                'urutan' => $k->urutan,
            ]),
            'periodeKasList' => $periodeKasList->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'bulan' => $p->bulan,
                'tahun' => $p->tahun,
                'nominal_per_kelas' => (int) $p->nominal_per_kelas,
                'tenggat_bayar' => $p->tenggat_bayar?->format('d M Y'),
            ]),
            'selectedPeriode' => $selectedPeriode ? [
                'id' => $selectedPeriode->id,
                'nama' => $selectedPeriode->nama,
                'nominal_per_kelas' => (int) $selectedPeriode->nominal_per_kelas,
                'tenggat_bayar' => $selectedPeriode->tenggat_bayar?->format('d M Y'),
            ] : null,
            'pembayaranBulan' => $pembayaranBulan,
            'rekapBulan' => $rekapBulan,
            'matriks' => [
                'tahun' => $tahunMatriks,
                'available_years' => PeriodeKas::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun')->values(),
                'columns' => $periodeMatriks->map(fn ($p) => [
                    'id' => $p->id,
                    'nama' => $p->nama,
                    'bulan_singkat' => substr(PeriodeKas::NAMA_BULAN[$p->bulan] ?? '', 0, 3),
                ])->values(),
                'rows' => $matriksRows,
            ],
            'namaBulanOptions' => PeriodeKas::NAMA_BULAN,
            'exportTransaksiUrl' => route('admin.keuangan.export'),
            'exportKasUrl' => route('admin.keuangan.kas.export'),
            'cetakUrl' => route('admin.keuangan.cetak'),
        ]);
    }

    public function storeKelas(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:30', 'unique:kelas,kode'],
            'nama' => ['required', 'string', 'max:100'],
            'angkatan' => ['nullable', 'integer', 'min:2010', 'max:2040'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $kelas = Kelas::create([
            'kode' => strtoupper(trim($data['kode'])),
            'nama' => $data['nama'],
            'angkatan' => $data['angkatan'] ?? null,
            'aktif' => true,
            'urutan' => $data['urutan'] ?? (Kelas::count() + 1),
        ]);
        $akun->catatLog('Keuangan', 'Menambah Master Kelas', "Kelas {$kelas->kode} ditambahkan.");

        return redirect()->route('admin.keuangan', ['tab' => 'kelas'])->with('success', "Kelas {$kelas->kode} berhasil ditambahkan.");
    }

    public function toggleKelas(Request $request, Kelas $kelas)
    {
        $akun = $this->akun($request);
        $kelas->update(['aktif' => ! $kelas->aktif]);
        $st = $kelas->aktif ? 'Aktif' : 'Nonaktif';
        $akun->catatLog('Keuangan', 'Mengubah Status Kelas', "Kelas {$kelas->kode} kini {$st}.");

        return redirect()->route('admin.keuangan', ['tab' => 'kelas'])->with('success', "Status kelas {$kelas->kode} diubah menjadi {$st}.");
    }

    public function storePeriodeKas(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'bulan' => ['required', 'integer', 'min:1', 'max:12'],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2040'],
            'nominal_per_kelas' => ['required', 'integer', 'min:1000'],
            'tenggat_bayar' => ['nullable', 'date'],
        ]);

        if (PeriodeKas::where('bulan', $data['bulan'])->where('tahun', $data['tahun'])->exists()) {
            $nama = PeriodeKas::formatNama((int) $data['bulan'], (int) $data['tahun']);
            return back()->with('error', "Periode kas {$nama} sudah pernah dibuat. Satu bulan hanya dapat memiliki satu periode kas.");
        }

        $periode = DB::transaction(function () use ($data) {
            $nama = PeriodeKas::formatNama((int) $data['bulan'], (int) $data['tahun']);
            $p = PeriodeKas::create([
                'nama' => $nama,
                'bulan' => (int) $data['bulan'],
                'tahun' => (int) $data['tahun'],
                'nominal_per_kelas' => (int) $data['nominal_per_kelas'],
                'tenggat_bayar' => $data['tenggat_bayar'] ?? null,
            ]);

            $kelasAktif = Kelas::where('aktif', true)->orderBy('urutan')->get();
            foreach ($kelasAktif as $k) {
                PembayaranKasKelas::create([
                    'periode_kas_id' => $p->id,
                    'kelas_id' => $k->id,
                    'status' => PembayaranKasKelas::STATUS_BELUM,
                    'nominal' => 0,
                ]);
            }

            return $p;
        });

        $akun->catatLog('Keuangan', 'Membuat Periode Kas Bulanan', "Periode kas {$periode->nama} (Rp " . number_format($periode->nominal_per_kelas, 0, ',', '.') . '/kelas) dibuat.');

        return redirect()->route('admin.keuangan', ['tab' => 'kas', 'periode_kas_id' => $periode->id])
            ->with('success', "Periode kas {$periode->nama} berhasil dibuat dengan status Belum Bayar untuk seluruh kelas aktif.");
    }

    /**
     * Tandai 1 kelas Sudah Bayar -> otomatis catat tepat 1 Pemasukan "Uang Kas" di transaksi_keuangan (anti duplikat!)
     */
    public function bayarKasKelas(Request $request, PembayaranKasKelas $pembayaran)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'tanggal_bayar' => ['required', 'date'],
            'nominal' => ['required', 'integer', 'min:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $this->markKasPaid($pembayaran, $akun, $data['tanggal_bayar'], (int) $data['nominal'], $data['catatan'] ?? null);

        return back()->with('success', "Kas kelas {$pembayaran->kelas->kode} ({$pembayaran->periodeKas->nama}) ditandai Sudah Bayar dan otomatis dicatat sebagai Pemasukan.");
    }

    /**
     * Tandai beberapa kelas sekaligus Sudah Bayar (bulk) -> masing-masing tepat 1 transaksi Pemasukan
     */
    public function bayarKasKelasBulk(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'pembayaran_ids' => ['required', 'array', 'min:1'],
            'pembayaran_ids.*' => ['integer', 'exists:pembayaran_kas_kelas,id'],
            'tanggal_bayar' => ['required', 'date'],
            'nominal' => ['nullable', 'integer', 'min:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'pembayaran_ids.required' => 'Pilih minimal satu kelas untuk ditandai Sudah Bayar.',
        ]);

        $count = 0;
        $rows = PembayaranKasKelas::with(['kelas', 'periodeKas'])->whereIn('id', $data['pembayaran_ids'])->get();
        foreach ($rows as $row) {
            if ($row->status === PembayaranKasKelas::STATUS_SUDAH) {
                continue;
            }
            $nom = (int) ($data['nominal'] ?: $row->periodeKas->nominal_per_kelas);
            $this->markKasPaid($row, $akun, $data['tanggal_bayar'], $nom, $data['catatan'] ?? null);
            $count++;
        }

        return back()->with('success', "{$count} kelas berhasil ditandai Sudah Bayar dan otomatis dicatat sebagai Pemasukan Uang Kas.");
    }

    private function markKasPaid(PembayaranKasKelas $pembayaran, AkunPengurus $akun, string $tanggalBayar, int $nominal, ?string $catatan): void
    {
        DB::transaction(function () use ($pembayaran, $akun, $tanggalBayar, $nominal, $catatan) {
            $locked = PembayaranKasKelas::with(['kelas', 'periodeKas'])->whereKey($pembayaran->id)->lockForUpdate()->firstOrFail();
            $ket = "Kas {$locked->kelas->kode} – {$locked->periodeKas->nama}";

            if ($locked->transaksi_keuangan_id) {
                // Sudah ada transaksi terkait -> perbarui agar tidak pernah terjadi pencatatan ganda
                TransaksiKeuangan::whereKey($locked->transaksi_keuangan_id)->update([
                    'tanggal' => $tanggalBayar,
                    'nominal' => $nominal,
                    'keterangan' => $ket . ($catatan ? " ({$catatan})" : ''),
                ]);
                $trxId = $locked->transaksi_keuangan_id;
            } else {
                $trx = TransaksiKeuangan::create([
                    'tanggal' => $tanggalBayar,
                    'jenis' => 'Pemasukan',
                    'kategori' => 'Uang Kas',
                    'nominal' => $nominal,
                    'keterangan' => $ket . ($catatan ? " ({$catatan})" : ''),
                    'bukti' => null,
                    'dicatat_oleh' => $akun->id,
                ]);
                $trxId = $trx->id;
            }

            $locked->update([
                'status' => PembayaranKasKelas::STATUS_SUDAH,
                'tanggal_bayar' => $tanggalBayar,
                'nominal' => $nominal,
                'catatan' => $catatan,
                'transaksi_keuangan_id' => $trxId,
                'dicatat_oleh' => $akun->id,
            ]);

            $akun->catatLog('Keuangan', 'Mencatat Kas Kelas Sudah Bayar', "{$ket} · Rp " . number_format($nominal, 0, ',', '.'));
        });
    }

    /**
     * Batalkan pembayaran kas kelas -> kembalikan ke Belum Bayar & hapus transaksi pemasukan terkait!
     */
    public function batalkanKasKelas(Request $request, PembayaranKasKelas $pembayaran)
    {
        $akun = $this->akun($request);

        DB::transaction(function () use ($pembayaran, $akun) {
            $locked = PembayaranKasKelas::with(['kelas', 'periodeKas'])->whereKey($pembayaran->id)->lockForUpdate()->firstOrFail();
            $trxId = $locked->transaksi_keuangan_id;

            $locked->update([
                'status' => PembayaranKasKelas::STATUS_BELUM,
                'tanggal_bayar' => null,
                'nominal' => 0,
                'catatan' => null,
                'transaksi_keuangan_id' => null,
                'dicatat_oleh' => $akun->id,
            ]);

            if ($trxId) {
                TransaksiKeuangan::whereKey($trxId)->delete();
            }

            $akun->catatLog('Keuangan', 'Membatalkan Status Kas Kelas', "Pembayaran Kas {$locked->kelas->kode} – {$locked->periodeKas->nama} dibatalkan (pemasukan dibalik).");
        });

        return back()->with('success', 'Status pembayaran kas kelas berhasil dibatalkan dan catatan pemasukan terkait telah dihapus.');
    }

    public function exportKasKelasExcel(Request $request)
    {
        $akun = $this->akun($request);
        $kelasList = Kelas::where('aktif', true)->orderBy('urutan')->orderBy('kode')->get();
        $periodes = PeriodeKas::orderBy('tahun')->orderBy('bulan')->get();
        $all = PembayaranKasKelas::all();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Kas Per Kelas');

        $headers = array_merge(['Kelas'], $periodes->pluck('nama')->all());
        $sheet->fromArray($headers, null, 'A1');

        $r = 2;
        foreach ($kelasList as $k) {
            $row = [$k->kode];
            foreach ($periodes as $p) {
                $rec = $all->first(fn ($b) => $b->periode_kas_id === $p->id && $b->kelas_id === $k->id);
                $row[] = ($rec && $rec->status === PembayaranKasKelas::STATUS_SUDAH)
                    ? 'Sudah Bayar (' . ($rec->tanggal_bayar?->format('d/m/Y') ?? '-') . ')'
                    : 'Belum Bayar';
            }
            $sheet->fromArray($row, null, "A{$r}");
            $r++;
        }

        $akun->catatLog('Keuangan', 'Mengunduh Rekap Kas Kelas Excel', "Ekspor matriks kas {$kelasList->count()} kelas x {$periodes->count()} bulan.");

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'Rekap_Kas_Kelas_HIMASTI_' . date('Ymd') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function storeTransaksi(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:Pemasukan,Pengeluaran'],
            'kategori' => ['required', 'string', 'max:80'],
            'nominal' => ['required', 'integer', 'min:100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ]);

        $buktiPath = $request->hasFile('bukti') ? $request->file('bukti')->store('private/keuangan', 'local') : null;
        TransaksiKeuangan::create([...$data, 'bukti' => $buktiPath, 'dicatat_oleh' => $akun->id]);
        $akun->catatLog('Keuangan', "Mencatat {$data['jenis']}", 'Nominal Rp ' . number_format($data['nominal'], 0, ',', '.') . " ({$data['kategori']}).");

        return redirect()->route('admin.keuangan', ['tab' => 'transaksi'])->with('success', 'Transaksi keuangan berhasil dicatat.');
    }

    public function deleteTransaksi(Request $request, TransaksiKeuangan $transaksi)
    {
        $akun = $this->akun($request);
        if (PembayaranKasKelas::where('transaksi_keuangan_id', $transaksi->id)->exists()) {
            return back()->with('error', 'Transaksi ini berasal dari Uang Kas Kelas. Batalkan melalui tab Uang Kas per Kelas agar sinkron.');
        }
        $info = "{$transaksi->jenis} Rp " . number_format($transaksi->nominal, 0, ',', '.');
        $transaksi->delete();
        $akun->catatLog('Keuangan', 'Menghapus Transaksi', "Transaksi {$info} dihapus.");

        return redirect()->route('admin.keuangan', ['tab' => 'transaksi'])->with('success', 'Transaksi berhasil dihapus.');
    }

    public function exportKeuanganExcel(Request $request)
    {
        $akun = $this->akun($request);
        $rows = TransaksiKeuangan::with('pencatat')->orderBy('tanggal')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Keuangan HIMASTI');
        $sheet->fromArray(['No', 'Tanggal', 'Jenis', 'Kategori', 'Nominal (Rp)', 'Keterangan', 'Dicatat Oleh'], null, 'A1');

        $r = 2;
        foreach ($rows as $i => $row) {
            $sheet->fromArray([
                $i + 1, optional($row->tanggal)->format('Y-m-d'), $row->jenis, $row->kategori,
                (int) $row->nominal, $row->keterangan ?? '-', $row->pencatat?->nama ?? '-',
            ], null, "A{$r}");
            $r++;
        }

        $akun->catatLog('Keuangan', 'Mengunduh Laporan Keuangan Excel', "Ekspor {$rows->count()} transaksi.");

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, 'Laporan_Keuangan_HIMASTI_' . date('Ymd') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function cetakLaporanKeuangan(Request $request)
    {
        $akun = $this->akun($request);
        $transaksis = TransaksiKeuangan::with('pencatat')->orderBy('tanggal')->get();
        $totalPemasukan = (int) $transaksis->where('jenis', 'Pemasukan')->sum('nominal');
        $totalPengeluaran = (int) $transaksis->where('jenis', 'Pengeluaran')->sum('nominal');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('himasti.admin.keuangan-cetak', compact('akun', 'transaksis', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
    }

    // =========================================================================
    // PEMIRA (+ Ganti Foto Kandidat)
    // =========================================================================
    public function pemira(Request $request)
    {
        return Inertia::render('himasti/Admin/Pemira', [
            'pemiraList' => Pemira::with('kandidat')->orderByDesc('tanggal_mulai')->get()->map(fn ($pm) => [
                'id' => $pm->id,
                'nama' => $pm->nama,
                'tanggal_mulai' => $pm->tanggal_mulai->format('d M Y'),
                'tanggal_selesai' => $pm->tanggal_selesai->format('d M Y'),
                'hasil_diumumkan' => (bool) $pm->hasil_diumumkan,
                'boleh_umumkan' => $pm->bolehUmumkanHasil(),
                'kandidat' => $pm->kandidat->map(fn ($k) => [
                    'id' => $k->id,
                    'nomor_urut' => $k->nomor_urut,
                    'nama' => $k->nama,
                    'visi' => $k->visi,
                    'misi' => $k->misi,
                    'perolehan_suara' => (int) $k->perolehan_suara,
                    'image_url' => $k->image_url,
                ]),
            ]),
        ]);
    }

    public function storePemira(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:180'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);
        Pemira::create([...$data, 'hasil_diumumkan' => false]);
        $akun->catatLog('Pemira', 'Membuat Jadwal Pemira', "Pemira \"{$data['nama']}\" ditambahkan.");

        return back()->with('success', 'Jadwal Pemira berhasil dibuat.');
    }

    public function storeKandidat(Request $request, Pemira $pemira)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'nomor_urut' => ['required', 'integer', 'min:1'],
            'nama' => ['required', 'string', 'max:180'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'foto' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('foto', 2));

        $foto = $request->hasFile('foto') ? ImageUploadService::upload($request->file('foto'), 'kandidat') : null;
        Kandidat::create(['pemira_id' => $pemira->id, ...$data, 'foto' => $foto, 'perolehan_suara' => 0]);
        $akun->catatLog('Pemira', 'Menambah Kandidat', "Kandidat #{$data['nomor_urut']} {$data['nama']} ditambahkan.");

        return back()->with('success', 'Kandidat Pemira berhasil ditambahkan.');
    }

    public function updateSuaraKandidat(Request $request, Kandidat $kandidat)
    {
        $akun = $this->akun($request);
        $data = $request->validate(['perolehan_suara' => ['required', 'integer', 'min:0']]);
        $kandidat->update(['perolehan_suara' => $data['perolehan_suara']]);
        $akun->catatLog('Pemira', 'Memperbarui Perolehan Suara', "Kandidat {$kandidat->nama}: {$data['perolehan_suara']} suara.");

        return back()->with('success', 'Perolehan suara kandidat diperbarui.');
    }

    public function umumkanHasilPemira(Request $request, Pemira $pemira)
    {
        $akun = $this->akun($request);
        if (! $pemira->bolehUmumkanHasil()) {
            return back()->with('error', 'Hasil Pemira belum dapat diumumkan sebelum tanggal selesai Pemira (' . $pemira->tanggal_selesai->format('d M Y') . ') berlalu.');
        }

        $pemira->update(['hasil_diumumkan' => true]);
        $akun->catatLog('Pemira', 'Mengumumkan Hasil Pemira', "Hasil \"{$pemira->nama}\" resmi dipublikasikan.");

        return back()->with('success', "Hasil \"{$pemira->nama}\" resmi diumumkan di halaman publik!");
    }

    // =========================================================================
    // ASPIRASI MPH (Sembunyikan ID + Badge Warna Kategori & Status + Anonim)
    // =========================================================================
    public function aspirasi(Request $request)
    {
        $kategori = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');

        $query = Aspirasi::with(['anggota', 'tanggapan.akun'])->orderByDesc('dibuat_pada');
        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }
        if ($status !== '') {
            $query->where('status', $status);
        }

        return Inertia::render('himasti/Admin/Aspirasi', [
            'aspirasis' => $query->get()->map(fn (Aspirasi $a) => [
                'id' => $a->id,
                'kategori' => $a->kategori,
                'kategori_class' => $a->kategoriBadgeClass(),
                'status' => $a->status,
                'status_class' => $a->statusBadgeClass(),
                'judul' => $a->judul,
                'isi' => $a->isi,
                'pengirim' => $a->namaPengirimAman(),
                'dibuat_pada' => optional($a->dibuat_pada)->format('d M Y, H:i'),
                'tanggapan' => $a->tanggapan->map(fn ($t) => [
                    'id' => $t->id,
                    'isi' => $t->isi,
                    'oleh' => $t->akun?->nama ?? 'MPH',
                    'waktu' => optional($t->dibuat_pada)->format('d M Y H:i'),
                ]),
            ]),
            'filters' => ['kategori' => $kategori, 'status' => $status],
        ]);
    }

    public function tanggapiAspirasi(Request $request, Aspirasi $aspirasi)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'isi' => ['required', 'string', 'max:2500'],
            'status' => ['required', 'in:Baru,Diproses,Selesai'],
        ]);

        TanggapanAspirasi::create([
            'aspirasi_id' => $aspirasi->id,
            'akun_id' => $akun->id,
            'isi' => $data['isi'],
            'dibuat_pada' => Carbon::now(),
        ]);
        $aspirasi->update(['status' => $data['status']]);
        $akun->catatLog('Aspirasi', 'Menanggapi Aspirasi', "Aspirasi \"{$aspirasi->judul}\" ditanggapi & diubah menjadi {$data['status']}.");

        return back()->with('success', 'Tanggapan aspirasi berhasil dikirim.');
    }

    // =========================================================================
    // AKUN PENGURUS, PENGATURAN KONTAK/MEDSOS, PENGATURAN SITUS, LOG AKTIVITAS
    // =========================================================================
    public function akunPengurus(Request $request)
    {
        $akun = $this->akun($request);
        $periodeAktif = Periode::where('aktif', true)->first();

        return Inertia::render('himasti/Admin/AkunPengurus', [
            'akuns' => AkunPengurus::with('divisi')->orderBy('id')->get()->map(fn ($a) => [
                'id' => $a->id,
                'nama' => $a->nama,
                'username' => $a->username,
                'peran' => $a->peran,
                'divisi_nama' => $a->divisi?->nama,
                'status' => $a->status,
                'is_self' => $a->id === $akun->id,
                'locked_superadmin' => $a->peran === 'Super Admin' && $akun->peran !== 'Super Admin',
            ]),
            'divisiList' => Divisi::when($periodeAktif, fn ($q) => $q->where('periode_id', $periodeAktif->id))
                ->orderBy('nama')->get(['id', 'nama', 'pengelola_akademik']),
            'isSuperAdmin' => $akun->peran === 'Super Admin',
        ]);
    }

    public function storeAkunPengurus(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:80', 'unique:akun_pengurus,username'],
            'password' => ['required', 'string', 'min:8'],
            'peran' => ['required', 'in:Super Admin,BPH,Ketua Divisi,Bendahara,Panitia Pemira,MPH'],
            'divisi_id' => ['nullable', 'exists:divisi,id'],
        ]);

        if ($data['peran'] === 'Super Admin' && $akun->peran !== 'Super Admin') {
            abort(403, 'Hanya Super Admin yang dapat membuat akun Super Admin.');
        }

        if ($data['peran'] === 'Ketua Divisi' && empty($data['divisi_id'])) {
            return back()->withInput()->with('error', 'Peran Ketua Divisi wajib memilih divisi yang dikelola.');
        }

        AkunPengurus::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'password_hash' => Hash::make($data['password']),
            'peran' => $data['peran'],
            'divisi_id' => $data['peran'] === 'Ketua Divisi' ? $data['divisi_id'] : null,
            'status' => 'Aktif',
        ]);
        $akun->catatLog('Akun Pengurus', 'Membuat Akun Pengurus', "Akun {$data['username']} ({$data['peran']}) dibuat.");

        return back()->with('success', "Akun pengurus {$data['username']} ({$data['peran']}) berhasil dibuat.");
    }

    public function toggleAkunStatus(Request $request, AkunPengurus $target)
    {
        $akun = $this->akun($request);
        if ($target->peran === 'Super Admin' && $akun->peran !== 'Super Admin') {
            abort(403, 'Akun Super Admin hanya dapat diubah atau dinonaktifkan oleh Super Admin.');
        }
        if ($target->id === $akun->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $target->update([
            'status' => $target->status === 'Aktif' ? 'Nonaktif' : 'Aktif',
            'gagal_login' => 0,
            'dikunci_sampai' => null,
        ]);
        $akun->catatLog('Akun Pengurus', 'Mengubah Status Akun', "Akun {$target->username} -> {$target->status}.");

        return back()->with('success', "Status akun {$target->username} kini {$target->status}.");
    }

    public function pengaturanSitus(Request $request)
    {
        $site = PengaturanSitus::aktif();
        return Inertia::render('himasti/Admin/PengaturanSitus', [
            'form' => [
                'nama_situs' => $site->nama_situs ?? 'HIMASTI IT Del',
                'no_whatsapp_store' => $site->no_whatsapp_store ?? '',
                'logo_url' => $site->image_url ?: asset('img/himasti-logo.png'),
            ],
        ]);
    }

    public function updatePengaturanSitus(Request $request)
    {
        $akun = $this->akun($request);
        $data = $request->validate([
            'nama_situs' => ['required', 'string', 'max:150'],
            'no_whatsapp_store' => ['nullable', 'string', 'max:30'],
            'logo' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('logo', 2));

        $site = PengaturanSitus::firstOrCreate([]);
        $updates = [
            'nama_situs' => $data['nama_situs'],
            'no_whatsapp_store' => $data['no_whatsapp_store'] ?? $site->no_whatsapp_store,
        ];
        if ($request->hasFile('logo')) {
            $updates['logo'] = ImageUploadService::replace($site->logo, $request->file('logo'), 'logo');
        }
        $site->update($updates);
        ImageUploadService::flushPublicCaches();
        $akun->catatLog('Pengaturan Situs', 'Memperbarui Pengaturan Situs', 'Nama situs, logo, dan kontak store diperbarui.');

        return back()->with('success', 'Pengaturan situs berhasil diperbarui.');
    }

    public function pengaturanKontak(Request $request)
    {
        return Inertia::render('himasti/Admin/PengaturanKontak', [
            'fields' => SiteSetting::CONTACT_FIELDS,
            'values' => SiteSetting::allCached(),
        ]);
    }

    public function updatePengaturanKontak(Request $request)
    {
        $akun = $this->akun($request);
        $fields = SiteSetting::CONTACT_FIELDS;

        $rules = [];
        $messages = [];
        foreach ($fields as $key => $meta) {
            if ($meta['type'] === 'url') {
                $rules[$key] = ['nullable', 'string', 'max:500', 'url', 'starts_with:https://'];
                $messages["{$key}.url"] = "{$meta['label']} harus berupa URL yang valid (contoh: https://...).";
                $messages["{$key}.starts_with"] = "{$meta['label']} wajib diawali dengan https://.";
            } elseif ($meta['type'] === 'email') {
                $rules[$key] = ['nullable', 'email', 'max:150'];
                $messages["{$key}.email"] = "{$meta['label']} harus berupa alamat email yang valid.";
            } else {
                $rules[$key] = ['nullable', 'string', 'max:500'];
            }
        }

        $validated = $request->validate($rules, $messages);
        SiteSetting::saveMany($validated);

        $akun->catatLog('Pengaturan Kontak & Media Sosial', 'Memperbarui Kontak & Media Sosial', 'Alamat sekretariat, kontak resmi, dan tautan media sosial diperbarui.');

        return back()->with('success', 'Pengaturan Kontak & Media Sosial berhasil disimpan dan langsung diperbarui di halaman publik.');
    }

    public function logAktivitas(Request $request)
    {
        $akunId = (string) $request->query('akun_id', '');
        $modul = (string) $request->query('modul', '');
        $tanggal = (string) $request->query('tanggal', '');

        $query = LogAktivitas::with('akun')->orderByDesc('waktu');
        if ($akunId !== '') {
            $query->where('akun_id', (int) $akunId);
        }
        if ($modul !== '') {
            $query->where('modul', $modul);
        }
        if ($tanggal !== '') {
            $query->whereDate('waktu', $tanggal);
        }

        $paginated = $query->paginate(30)->withQueryString();

        return Inertia::render('himasti/Admin/LogAktivitas', [
            'logs' => [
                'data' => collect($paginated->items())->map(fn ($l) => [
                    'id' => $l->id,
                    'waktu' => optional($l->waktu)->format('Y-m-d H:i:s'),
                    'pengurus' => $l->akun?->nama ?? 'Sistem',
                    'peran' => $l->akun?->peran ?? '',
                    'modul' => $l->modul,
                    'aktivitas' => $l->aktivitas,
                    'keterangan' => $l->keterangan ?: '-',
                ])->values(),
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => $paginated->total(),
                'prev_page_url' => $paginated->previousPageUrl(),
                'next_page_url' => $paginated->nextPageUrl(),
            ],
            'pengurusList' => AkunPengurus::orderBy('nama')->get(['id', 'nama', 'peran']),
            'modulList' => LogAktivitas::select('modul')->distinct()->orderBy('modul')->pluck('modul')->values(),
            'filters' => ['akun_id' => $akunId, 'modul' => $modul, 'tanggal' => $tanggal],
        ]);
    }
}
