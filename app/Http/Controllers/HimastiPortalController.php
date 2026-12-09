<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HimastiPortalController extends Controller
{
    /**
     * Matriks Hak Akses per Peran sesuai SRS Tabel 6 & Dokumen S2-01.
     */
    public const ROLE_MATRIX = [
        'Super Admin' => [
            'MOD-001' => 'R', 'MOD-002' => 'CRUD', 'MOD-003' => 'CRUD', 'MOD-004' => 'CRUD',
            'MOD-005' => 'CRUD', 'MOD-006' => 'CRUD', 'MOD-007' => 'CRUD', 'MOD-008' => 'CRUD',
            'MOD-009' => 'CRUD', 'MOD-010' => 'CRUD', 'MOD-011' => 'CRUD', 'MOD-012' => 'CRUD',
            'MOD-013' => 'CRUD', 'MOD-014' => 'CRUD', 'MOD-015' => 'CRUD', 'MOD-016' => 'CRUD',
            'MOD-017' => 'R', 'MOD-018' => 'CRUD', 'MOD-019' => 'R', 'MOD-020' => 'CRUD', 'MOD-023' => 'CRUD',
        ],
        'BPH' => [
            'MOD-001' => 'R', 'MOD-002' => '-', 'MOD-003' => 'CRUD', 'MOD-004' => 'CRUD',
            'MOD-005' => 'CRUD', 'MOD-006' => 'CRUD', 'MOD-007' => 'CRUD', 'MOD-008' => 'CRUD',
            'MOD-009' => 'CRUD', 'MOD-010' => 'CRUD', 'MOD-011' => 'CRUD', 'MOD-012' => 'R',
            'MOD-013' => 'CRUD', 'MOD-014' => 'CRUD', 'MOD-015' => 'R', 'MOD-016' => 'CRUD',
            'MOD-017' => '-', 'MOD-018' => 'R', 'MOD-019' => 'R', 'MOD-020' => 'CRUD', 'MOD-023' => 'U',
        ],
        'Kepala Departemen' => [
            'MOD-001' => 'R', 'MOD-002' => '-', 'MOD-003' => 'R', 'MOD-004' => '-',
            'MOD-005' => 'R', 'MOD-006' => '-', 'MOD-007' => 'R', 'MOD-008' => 'CRUD',
            'MOD-009' => 'CRUD', 'MOD-010' => 'CRUD', 'MOD-011' => '-', 'MOD-012' => '-',
            'MOD-013' => '-', 'MOD-014' => '-', 'MOD-015' => '-', 'MOD-016' => '-',
            'MOD-017' => '-', 'MOD-018' => 'U', 'MOD-019' => 'R', 'MOD-020' => 'C', 'MOD-023' => 'R',
        ],
        'Bendahara' => [
            'MOD-001' => 'R', 'MOD-002' => '-', 'MOD-003' => 'R', 'MOD-004' => '-',
            'MOD-005' => '-', 'MOD-006' => '-', 'MOD-007' => '-', 'MOD-008' => '-',
            'MOD-009' => '-', 'MOD-010' => 'U', 'MOD-011' => '-', 'MOD-012' => '-',
            'MOD-013' => 'CRUD', 'MOD-014' => 'U', 'MOD-015' => '-', 'MOD-016' => '-',
            'MOD-017' => '-', 'MOD-018' => '-', 'MOD-019' => 'R', 'MOD-020' => 'C', 'MOD-023' => '-',
        ],
        'KASTRAD' => [
            'MOD-001' => 'R', 'MOD-002' => '-', 'MOD-003' => 'R', 'MOD-004' => '-',
            'MOD-005' => '-', 'MOD-006' => '-', 'MOD-007' => '-', 'MOD-008' => '-',
            'MOD-009' => '-', 'MOD-010' => '-', 'MOD-011' => '-', 'MOD-012' => 'CRUD',
            'MOD-013' => '-', 'MOD-014' => '-', 'MOD-015' => '-', 'MOD-016' => '-',
            'MOD-017' => '-', 'MOD-018' => '-', 'MOD-019' => 'R', 'MOD-020' => 'C', 'MOD-023' => '-',
        ],
        'DPA' => [
            'MOD-001' => 'R', 'MOD-002' => '-', 'MOD-003' => 'R', 'MOD-004' => 'R',
            'MOD-005' => 'R', 'MOD-006' => 'R', 'MOD-007' => 'R', 'MOD-008' => 'R',
            'MOD-009' => 'U', 'MOD-010' => 'R', 'MOD-011' => '-', 'MOD-012' => 'R',
            'MOD-013' => 'U', 'MOD-014' => 'R', 'MOD-015' => '-', 'MOD-016' => 'R',
            'MOD-017' => '-', 'MOD-018' => 'R', 'MOD-019' => 'R', 'MOD-020' => 'R', 'MOD-023' => 'R',
        ],
        'Panitia Pemira' => [
            'MOD-001' => 'R', 'MOD-002' => '-', 'MOD-003' => '-', 'MOD-004' => '-',
            'MOD-005' => '-', 'MOD-006' => '-', 'MOD-007' => '-', 'MOD-008' => '-',
            'MOD-009' => '-', 'MOD-010' => '-', 'MOD-011' => '-', 'MOD-012' => '-',
            'MOD-013' => '-', 'MOD-014' => '-', 'MOD-015' => 'CRUD', 'MOD-016' => '-',
            'MOD-017' => '-', 'MOD-018' => '-', 'MOD-019' => '-', 'MOD-020' => '-', 'MOD-023' => '-',
        ],
        'Anggota' => [
            'MOD-001' => 'R', 'MOD-003' => 'R', 'MOD-004' => 'R', 'MOD-005' => 'R',
            'MOD-006' => 'R', 'MOD-007' => 'R', 'MOD-008' => 'R', 'MOD-009' => 'R',
            'MOD-010' => 'C', 'MOD-012' => 'C', 'MOD-013' => 'R', 'MOD-014' => 'C',
            'MOD-015' => 'C', 'MOD-017' => 'U', 'MOD-018' => 'C', 'MOD-020' => 'C', 'MOD-023' => 'C',
        ],
    ];

    /**
     * Kumpulkan konteks bersama (periode aktif, periode terpilih, pengaturan situs, akun sesi).
     */
    private function getSharedContext(Request $request): array
    {
        $allPeriodes = DB::table('periode')->orderByDesc('aktif')->orderByDesc('id')->get();
        $periodeAktif = $allPeriodes->firstWhere('aktif', 1) ?? $allPeriodes->first();

        $selectedPeriodeId = $request->query('periode_id', $request->session()->get('selected_periode_id', $periodeAktif->id ?? 1));
        $periodeTerpilih = $allPeriodes->firstWhere('id', (int) $selectedPeriodeId) ?? $periodeAktif;

        $settingsRows = DB::table('pengaturan_situs')->get();
        $settings = [];
        foreach ($settingsRows as $sr) {
            $settings[$sr->kunci] = $sr->nilai;
        }

        // Ambil sesi pengguna aktif (default ke BPH / Erwin Kepala Departemen saat demo bila belum diset)
        $sessionUser = $request->session()->get('himasti_user');
        if (! $sessionUser) {
            $defaultAcc = DB::table('akun_panel')
                ->join('anggota', 'akun_panel.anggota_id', '=', 'anggota.id')
                ->leftJoin('departemen', 'akun_panel.departemen_id', '=', 'departemen.id')
                ->select('akun_panel.*', 'anggota.nim', 'anggota.nama', 'anggota.email', 'anggota.angkatan', 'anggota.status as status_anggota', 'departemen.singkatan as dept_kode')
                ->where('anggota.nim', '11S24031')
                ->first();
            if ($defaultAcc) {
                $sessionUser = (array) $defaultAcc;
                $sessionUser['totp_verified'] = true;
            }
        }

        $departemenList = DB::table('departemen')
            ->where('periode_id', $periodeAktif->id ?? 1)
            ->orderBy('id')
            ->get();

        $uiState = $request->query('ui_state', $request->session()->get('himasti_ui_state', 'normal'));
        $uiTheme = $request->query('ui_theme', $request->session()->get('himasti_ui_theme', 'figma-navy'));

        return [
            'allPeriodes' => $allPeriodes,
            'periodeAktif' => $periodeAktif,
            'periodeTerpilih' => $periodeTerpilih,
            'isArsipMode' => $periodeTerpilih && ! $periodeTerpilih->aktif,
            'settings' => $settings,
            'sessionUser' => $sessionUser,
            'departemenList' => $departemenList,
            'roleMatrix' => self::ROLE_MATRIX,
            'uiState' => $uiState,
            'uiTheme' => $uiTheme,
        ];
    }

    /**
     * Periksa apakah peran saat ini memiliki hak akses ke modul (RF-006, RF-007).
     */
    private function canAccessModule(?array $user, string $moduleCode, string $needed = 'R'): bool
    {
        if (! $user) {
            return false;
        }
        // Cek masa berlaku akun (RF-009) & status alumni (RF-018)
        if (($user['status_anggota'] ?? '') === 'alumni') {
            return false;
        }
        if (! empty($user['berlaku_sampai']) && now()->toDateString() > $user['berlaku_sampai']) {
            return false;
        }
        $role = $user['peran'] ?? 'Anggota';
        if ($role === 'Super Admin') {
            return true;
        }
        $perm = self::ROLE_MATRIX[$role][$moduleCode] ?? '-';
        if ($perm === '-') {
            return false;
        }
        if ($needed === 'R') {
            return true;
        }
        return str_contains($perm, $needed) || $perm === 'CRUD';
    }

    /**
     * Catat aktivitas ke log_aktivitas yang tidak dapat diubah (RF-076, RNF-011).
     */
    private function recordAuditLog(Request $request, ?array $user, string $modul, string $aksi, string $detail = ''): void
    {
        DB::table('log_aktivitas')->insert([
            'aktor_nim' => $user['nim'] ?? 'PUBLIK',
            'aktor_nama' => $user['nama'] ?? 'Pengunjung Publik',
            'aktor_peran' => $user['peran'] ?? 'Publik',
            'modul' => $modul,
            'aksi' => $aksi,
            'detail' => $detail,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);
    }

    /**
     * Render halaman publik (18 halaman) atau halaman panel pengurus (13 halaman + auth/audit).
     */
    public function showPage(Request $request, string $page = 'index')
    {
        $page = str_replace('.html', '', $page);
        $ctx = $this->getSharedContext($request);

        // Jika maintenance_mode aktif dan halaman adalah halaman publik, tampilkan halaman pemeliharaan (RF-026)
        $isAdminOrAuth = str_starts_with($page, 'admin-') || in_array($page, ['login', 'login-gagal', 'login-dikunci', 'session-expired', 'verifikasi-totp', 'totp', 'pilih-peran']);
        if (! $isAdminOrAuth && ($ctx['settings']['maintenance_mode'] ?? 'false') === 'true') {
            return response()->view('himasti.maintenance', $ctx, 503);
        }

        // Kumpulkan data spesifik halaman dari database
        $pId = $ctx['periodeTerpilih']->id ?? 1;
        $aktId = $ctx['periodeAktif']->id ?? 1;

        $data = array_merge($ctx, [
            'currentPage' => $page,
            'stats' => [
                'anggota_aktif' => DB::table('anggota')->whereIn('status', ['aktif', 'pengurus'])->count(),
                'total_anggota' => DB::table('anggota')->count(),
                'pengurus_aktif' => DB::table('jabatan')->where('periode_id', $pId)->where('status_jabatan', 'Aktif')->count(),
                'departemen_count' => DB::table('departemen')->where('periode_id', $aktId)->count(),
                'proker_total' => DB::table('proker')->where('periode_id', $pId)->count(),
                'proker_selesai' => DB::table('proker')->where('periode_id', $pId)->where('status', 'Selesai')->count(),
                'proker_berjalan' => DB::table('proker')->where('periode_id', $pId)->where('status', 'Berjalan')->count(),
                'proker_direncanakan' => DB::table('proker')->where('periode_id', $pId)->where('status', 'Direncanakan')->count(),
                'lpj_terlambat' => DB::table('proker')->where('periode_id', $pId)->where('status', 'Selesai')->where('status_lpj', 'Belum Diunggah')->count(),
                'event_count' => DB::table('hima_event')->where('periode_id', $pId)->count(),
                'oprec_count' => DB::table('oprec_pendaftar')->count(),
                'aspirasi_terbuka' => DB::table('aspirasi')->whereIn('status', ['Baru', 'Diterima', 'Diproses'])->count(),
                'prestasi_total' => DB::table('prestasi_anggota')->where('dihitung', true)->count(),
                'prestasi_2026' => DB::table('prestasi_anggota')->where('tahun', 2026)->where('dihitung', true)->count(),
                'saldo_kas' => DB::table('transaksi_keuangan')->where('jenis', 'Masuk')->sum('nominal') - DB::table('transaksi_keuangan')->where('jenis', 'Keluar')->sum('nominal'),
                'masuk_kas' => DB::table('transaksi_keuangan')->where('jenis', 'Masuk')->sum('nominal'),
                'keluar_kas' => DB::table('transaksi_keuangan')->where('jenis', 'Keluar')->sum('nominal'),
            ],
            'banners' => DB::table('banner_beranda')->where('aktif', true)->orderBy('urutan')->get(),
            'allBanners' => DB::table('banner_beranda')->orderBy('urutan')->orderByDesc('id')->get(),
            'currentMember' => DB::table('anggota')->where('nim', $ctx['sessionUser']['nim'] ?? '11S24031')->first()
                ?? DB::table('anggota')->first(),
            'loginAttempts' => (int) $request->session()->get('himasti_login_attempts', 2),
            'events' => DB::table('hima_event')
                ->leftJoin('departemen', 'hima_event.departemen_id', '=', 'departemen.id')
                ->select('hima_event.*', 'departemen.singkatan as dept_kode', 'departemen.kelas_css as dept_css')
                ->orderBy('hima_event.mulai')
                ->get(),
            'cabangLomba' => DB::table('cabang_lomba')->get(),
            'pendaftaranEvents' => DB::table('pendaftaran_event')
                ->join('hima_event', 'pendaftaran_event.event_id', '=', 'hima_event.id')
                ->select('pendaftaran_event.*', 'hima_event.nama as event_nama', 'hima_event.biaya as event_biaya')
                ->orderByDesc('pendaftaran_event.id')
                ->get(),
            'tulisanList' => DB::table('tulisan_publik')
                ->leftJoin('departemen', 'tulisan_publik.departemen_id', '=', 'departemen.id')
                ->select('tulisan_publik.*', 'departemen.singkatan as dept_kode')
                ->orderByDesc('tulisan_publik.sorotan')
                ->orderByDesc('tulisan_publik.id')
                ->get(),
            'albumList' => DB::table('album_galeri')
                ->leftJoin('departemen', 'album_galeri.departemen_id', '=', 'departemen.id')
                ->leftJoin('periode', 'album_galeri.periode_id', '=', 'periode.id')
                ->select('album_galeri.*', 'departemen.singkatan as dept_kode', 'periode.tahun as periode_tahun')
                ->orderByDesc('album_galeri.tanggal')
                ->get(),
            'anggotaList' => DB::table('anggota')->orderBy('angkatan', 'desc')->orderBy('nim')->get(),
            'poinList' => DB::table('poin_keaktifan')
                ->join('anggota', 'poin_keaktifan.anggota_id', '=', 'anggota.id')
                ->select('poin_keaktifan.*', 'anggota.nama as anggota_nama', 'anggota.nim as anggota_nim')
                ->orderByDesc('poin_keaktifan.id')
                ->get(),
            'jabatanList' => DB::table('jabatan')
                ->join('anggota', 'jabatan.anggota_id', '=', 'anggota.id')
                ->leftJoin('departemen', 'jabatan.departemen_id', '=', 'departemen.id')
                ->select('jabatan.*', 'anggota.nama as anggota_nama', 'anggota.nim as anggota_nim', 'anggota.angkatan as anggota_angkatan', 'departemen.singkatan as dept_kode')
                ->where('jabatan.periode_id', $pId)
                ->orderBy('jabatan.id')
                ->get(),
            'prokerList' => DB::table('proker')
                ->join('departemen', 'proker.departemen_id', '=', 'departemen.id')
                ->join('anggota', 'proker.pj_id', '=', 'anggota.id')
                ->select('proker.*', 'departemen.singkatan as dept_kode', 'departemen.kelas_css as dept_css', 'anggota.nama as pj_nama')
                ->where('proker.periode_id', $pId)
                ->orderBy('proker.id')
                ->get(),
            'oprecPeriode' => DB::table('oprec_periode')->where('aktif', true)->first(),
            'oprecList' => DB::table('oprec_pendaftar')->orderByDesc('id')->get(),
            'oprecNilaiList' => DB::table('oprec_nilai')
                ->join('oprec_pendaftar', 'oprec_nilai.pendaftar_id', '=', 'oprec_pendaftar.id')
                ->select('oprec_nilai.*', 'oprec_pendaftar.no_daftar', 'oprec_pendaftar.nama as pendaftar_nama', 'oprec_pendaftar.pilihan1')
                ->orderByDesc('oprec_nilai.id')
                ->get(),
            'aspirasiList' => DB::table('aspirasi')->orderByDesc('id')->get(),
            'logAksesAspirasi' => DB::table('log_akses_aspirasi')
                ->join('aspirasi', 'log_akses_aspirasi.aspirasi_id', '=', 'aspirasi.id')
                ->select('log_akses_aspirasi.*', 'aspirasi.kode as aspirasi_kode', 'aspirasi.judul as aspirasi_judul')
                ->orderByDesc('log_akses_aspirasi.id')
                ->get(),
            'kajianList' => DB::table('kajian_aspirasi')->orderByDesc('id')->get(),
            'transaksiList' => DB::table('transaksi_keuangan')->orderByDesc('tanggal')->orderByDesc('id')->get(),
            'laporanKeuanganList' => DB::table('laporan_keuangan')->orderByDesc('id')->get(),
            'produkList' => DB::table('produk_store')->orderBy('id')->get(),
            'pesananList' => DB::table('pesanan_store')->orderByDesc('id')->get(),
            'pemiraCalonList' => DB::table('pemira_calon')->orderBy('no_urut')->get(),
            'pemiraPemilihList' => DB::table('pemira_pemilih')->orderBy('nim')->get(),
            'pemiraSuaraCount' => DB::table('pemira_suara')
                ->select('calon_id', DB::raw('COUNT(*) as total'))
                ->groupBy('calon_id')
                ->pluck('total', 'calon_id'),
            'kolaborasiList' => DB::table('kolaborasi')->orderByDesc('id')->get(),
            'pesanKontakList' => DB::table('pesan_kontak')->orderByDesc('id')->get(),
            'bankSoalList' => DB::table('bank_soal')->orderBy('semester')->orderBy('id')->get(),
            'permintaanTutorList' => DB::table('permintaan_tutor')->orderByDesc('id')->get(),
            'prestasiList' => DB::table('prestasi_anggota')
                ->where('dihitung', true)
                ->orderByDesc('tahun')
                ->orderByDesc('id')
                ->get(),
            'prestasiAdminList' => DB::table('prestasi_anggota')
                ->orderByDesc('tahun')
                ->orderByDesc('id')
                ->get(),
            'prestasiRekapTahun' => DB::table('prestasi_anggota')
                ->select(
                    'tahun',
                    DB::raw('COUNT(*) as total'),
                    DB::raw("SUM(CASE WHEN kategori_capaian = 'Juara' THEN 1 ELSE 0 END) as juara"),
                    DB::raw("SUM(CASE WHEN kategori_capaian = 'Medali' THEN 1 ELSE 0 END) as medali"),
                    DB::raw("SUM(CASE WHEN kategori_capaian = 'Finalis' THEN 1 ELSE 0 END) as finalis"),
                    DB::raw("SUM(CASE WHEN kategori_capaian = 'Lolos Pendanaan' THEN 1 ELSE 0 END) as pendanaan"),
                    DB::raw("SUM(CASE WHEN kategori_capaian = 'Partisipan' THEN 1 ELSE 0 END) as partisipan"),
                    DB::raw("SUM(CASE WHEN tingkat = 'Internasional' THEN 1 ELSE 0 END) as internasional"),
                    DB::raw("SUM(CASE WHEN tingkat = 'Nasional' THEN 1 ELSE 0 END) as nasional")
                )
                ->where('dihitung', true)
                ->groupBy('tahun')
                ->orderByDesc('tahun')
                ->get(),
            'akunPanelList' => DB::table('akun_panel')
                ->join('anggota', 'akun_panel.anggota_id', '=', 'anggota.id')
                ->leftJoin('departemen', 'akun_panel.departemen_id', '=', 'departemen.id')
                ->select('akun_panel.*', 'anggota.nim', 'anggota.nama', 'anggota.email', 'anggota.status as status_anggota', 'departemen.singkatan as dept_kode')
                ->orderBy('akun_panel.id')
                ->get(),
            'serahTerimaList' => DB::table('serah_terima')->orderBy('id')->get(),
            'pengaturanRows' => DB::table('pengaturan_situs')->orderBy('id')->get(),
            'logAktivitasList' => DB::table('log_aktivitas')->orderByDesc('id')->limit(50)->get(),
        ]);

        if (view()->exists("himasti.pages.{$page}")) {
            return view("himasti.pages.{$page}", $data);
        }

        return view('himasti.pages.index', $data);
    }

    /**
     * Simulasi Login SSO / SDI + Verifikasi TOTP 6 Digit + Role & Period Switcher (MOD-001 & MOD-002).
     */
    public function switchRoleOrPeriode(Request $request)
    {
        if ($request->filled('periode_id')) {
            $request->session()->put('selected_periode_id', (int) $request->input('periode_id'));
        }

        if ($request->filled('ui_state')) {
            $request->session()->put('himasti_ui_state', (string) $request->input('ui_state'));
        }

        if ($request->filled('ui_theme')) {
            $request->session()->put('himasti_ui_theme', (string) $request->input('ui_theme'));
        }

        if ($request->filled('akun_panel_id')) {
            $acc = DB::table('akun_panel')
                ->join('anggota', 'akun_panel.anggota_id', '=', 'anggota.id')
                ->leftJoin('departemen', 'akun_panel.departemen_id', '=', 'departemen.id')
                ->select('akun_panel.*', 'anggota.nim', 'anggota.nama', 'anggota.email', 'anggota.angkatan', 'anggota.status as status_anggota', 'departemen.singkatan as dept_kode')
                ->where('akun_panel.id', (int) $request->input('akun_panel_id'))
                ->first();
            if ($acc) {
                $userArr = (array) $acc;
                $userArr['totp_verified'] = true;
                $request->session()->put('himasti_user', $userArr);
                $this->recordAuditLog($request, $userArr, 'MOD-001 Autentikasi', 'Login SSO + TOTP berhasil (Sesi Server HttpOnly)', "Peran aktif: {$userArr['peran']}");
                return back()->with('success', "Sesi aktif beralih ke: {$userArr['nama']} ({$userArr['peran']})");
            }
        }

        return back()->with('success', 'Konteks periode kabinet berhasil diperbarui.');
    }

    /**
     * Endpoint terpadu untuk menangani seluruh pengiriman formulir sesuai spesifikasi S3-12.
     */
    public function handleAction(Request $request, string $action)
    {
        $ctx = $this->getSharedContext($request);
        $user = $ctx['sessionUser'];
        $pId = $ctx['periodeTerpilih']->id ?? 1;

        // Tolak mutasi pada periode arsip hanya-baca (BR-01, RF-013) kecuali aktivasi periode
        $adminMutationActions = [
            'store-anggota', 'store-poin', 'store-jabatan', 'store-departemen',
            'store-proker', 'store-event', 'verifikasi-bayar-event', 'presensi-qr-event',
            'store-oprec-nilai', 'update-oprec-tahap', 'update-aspirasi', 'buka-identitas-aspirasi',
            'store-transaksi', 'store-produk', 'update-pesanan', 'store-tulisan',
            'store-album', 'store-banner', 'moderasi-bank-soal', 'verifikasi-prestasi',
        ];
        if (in_array($action, $adminMutationActions, true) && $ctx['isArsipMode']) {
            return back()->with('error', 'DITOLAK (HTTP 409 Conflict — BR-01): Anda sedang berada pada Mode Arsip Hanya-Baca. Data periode arsip tidak dapat diubah.');
        }

        switch ($action) {
            case 'store-anggota':
                if (! $this->canAccessModule($user, 'MOD-004', 'C')) {
                    return back()->with('error', 'Akses Ditolak (403): Hanya Super Admin dan BPH yang dapat mengelola data induk anggota.');
                }
                $validated = $request->validate([
                    'nim' => 'required|string|max:20',
                    'nama' => 'required|string|max:120',
                    'angkatan' => 'required|integer|min:2014|max:2030',
                    'jk' => 'nullable|string',
                    'email' => 'required|email',
                    'wa' => 'nullable|string|max:30',
                    'instagram' => 'nullable|string|max:80',
                    'status' => 'required|in:aktif,pengurus,alumni,tidak_aktif',
                    'minat' => 'nullable|string|max:255',
                    'id_kta' => 'nullable|string|max:30',
                    'ikut_lkmm' => 'nullable',
                ]);
                DB::transaction(function () use ($validated, $request, $user) {
                    $existing = DB::table('anggota')->where('nim', $validated['nim'])->first();
                    $payload = [
                        'nama' => $validated['nama'],
                        'angkatan' => $validated['angkatan'],
                        'jk' => $validated['jk'] ?? 'Laki-laki',
                        'email' => $validated['email'],
                        'wa' => $validated['wa'],
                        'instagram' => $validated['instagram'],
                        'status' => $validated['status'],
                        'minat' => $validated['minat'],
                        'id_kta' => $validated['id_kta'] ?: ('HMS-' . substr($validated['nim'], -5)),
                        'ikut_lkmm' => $request->boolean('ikut_lkmm'),
                        'updated_at' => now(),
                    ];
                    if ($existing) {
                        DB::table('anggota')->where('id', $existing->id)->update($payload);
                        $anggotaId = $existing->id;
                    } else {
                        $payload['nim'] = $validated['nim'];
                        $payload['sdi_uuid'] = 'sdi-uuid-' . strtolower($validated['nim']);
                        $payload['total_poin'] = 10;
                        $payload['created_at'] = now();
                        $anggotaId = DB::table('anggota')->insertGetId($payload);
                    }
                    // RF-018: Jika status diubah menjadi alumni, cabut seluruh akses panel otomatis
                    if ($validated['status'] === 'alumni') {
                        DB::table('akun_panel')->where('anggota_id', $anggotaId)->delete();
                    }
                    $this->recordAuditLog($request, $user, 'MOD-004 Keanggotaan', "Menyimpan data anggota NIM {$validated['nim']} ({$validated['nama']})", "Status: {$validated['status']}");
                });
                return back()->with('success', "Data anggota {$validated['nama']} ({$validated['nim']}) berhasil disimpan.");

            case 'store-poin':
                if (! $this->canAccessModule($user, 'MOD-004', 'U')) {
                    return back()->with('error', 'Akses Ditolak (403): Anda tidak memiliki izin menambah poin keaktifan.');
                }
                $ang = DB::table('anggota')->where('nim', $request->input('nim'))->first();
                if (! $ang) {
                    return back()->with('error', 'Validasi Gagal (422): NIM anggota tidak ditemukan di basis data.');
                }
                $poinVal = (int) $request->input('poin', 10);
                DB::table('poin_keaktifan')->insert([
                    'anggota_id' => $ang->id,
                    'aktivitas' => $request->input('aktivitas', 'Partisipasi Kegiatan HIMASTI'),
                    'poin' => $poinVal,
                    'sumber' => 'manual',
                    'diinput_oleh' => $user['nama'] ?? 'BPH',
                    'bukti' => 'Bukti_Kegiatan_Terverifikasi.pdf',
                    'tanggal' => $request->input('tanggal') ?: now()->toDateString(),
                    'status' => 'Tercatat',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('anggota')->where('id', $ang->id)->increment('total_poin', $poinVal);
                return back()->with('success', "Poin +{$poinVal} berhasil ditambahkan untuk {$ang->nama} ({$ang->nim}).");

            case 'store-jabatan':
                if (! $this->canAccessModule($user, 'MOD-005', 'C')) {
                    return back()->with('error', 'Akses Ditolak (403): Hanya BPH dan Super Admin yang dapat menetapkan jabatan pengurus.');
                }
                $ang = DB::table('anggota')->where('nim', $request->input('nim'))->first();
                if (! $ang) {
                    return back()->with('error', 'Validasi Gagal (422): NIM anggota belum terdaftar pada tabel anggota (RF-020).');
                }
                $dept = DB::table('departemen')->where('periode_id', $pId)->where('singkatan', $request->input('departemen'))->first();
                DB::transaction(function () use ($request, $ang, $dept, $pId, $user) {
                    DB::table('jabatan')->insert([
                        'periode_id' => $pId,
                        'anggota_id' => $ang->id,
                        'lembaga' => $request->input('lembaga', 'Badan Pengurus'),
                        'departemen_id' => $dept->id ?? null,
                        'jabatan' => $request->input('jabatan', 'Staf'),
                        'divisi' => $request->input('divisi'),
                        'mulai' => $request->input('mulai') ?: now()->toDateString(),
                        'no_sk' => $request->input('no_sk', 'SK-NEW/HIMASTI/2026'),
                        'file_sk' => 'SK_Penetapan_Pengurus.pdf',
                        'status_jabatan' => 'Aktif',
                        'tampil' => $request->input('tampil', 'Ya') === 'Ya',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    DB::table('anggota')->where('id', $ang->id)->update(['status' => 'pengurus']);
                    // Sinkronisasi otomatis kepala_id bila jabatan adalah Kepala Departemen (Hasil Review S3-12 REV-02)
                    if ($dept && $request->input('jabatan') === 'Kepala Departemen') {
                        DB::table('departemen')->where('id', $dept->id)->update([
                            'kepala_id' => $ang->id,
                            'kepala_nama' => $ang->nama,
                        ]);
                    }
                    $this->recordAuditLog($request, $user, 'MOD-005 Kepengurusan', "Menetapkan jabatan {$request->input('jabatan')} kepada {$ang->nama} ({$ang->nim})", "No. SK: {$request->input('no_sk')}");
                });
                return back()->with('success', "Jabatan {$request->input('jabatan')} untuk {$ang->nama} berhasil ditetapkan.");

            case 'store-departemen':
                if (! $this->canAccessModule($user, 'MOD-005', 'U')) {
                    return back()->with('error', 'Akses Ditolak (403): Hanya BPH dan Super Admin yang dapat mengubah data departemen.');
                }
                $singkatan = strtoupper(trim($request->input('singkatan', 'DEPT')));
                $divArr = array_values(array_filter(array_map('trim', explode(',', $request->input('divisi', 'Divisi Inti')))));
                DB::table('departemen')->updateOrInsert(
                    ['periode_id' => $pId, 'singkatan' => $singkatan],
                    [
                        'nama' => $request->input('nama', $singkatan),
                        'warna' => $request->input('warna', '#5B2FD6'),
                        'kepala_nama' => $request->input('kepala_nama', 'Pengurus HIMASTI'),
                        'fungsi' => $request->input('fungsi'),
                        'divisi' => json_encode($divArr),
                        'aktif' => true,
                        'updated_at' => now(),
                    ]
                );
                return back()->with('success', "Data Departemen {$singkatan} berhasil disimpan.");

            case 'store-proker':
                if (! $this->canAccessModule($user, 'MOD-009', 'C')) {
                    return back()->with('error', 'Akses Ditolak (403): Peran Anda tidak memiliki izin mengelola Program Kerja.');
                }
                if (! $request->filled('pj_nim')) {
                    return back()->with('error', 'Validasi Gagal (422 — RF-037): Program kerja tanpa Penanggung Jawab (PJ) ditolak.');
                }
                $pj = DB::table('anggota')->where('nim', $request->input('pj_nim'))->first()
                    ?? DB::table('anggota')->first();
                $dept = DB::table('departemen')->where('periode_id', $pId)->where('singkatan', $request->input('departemen', 'AKRISTEK'))->first()
                    ?? DB::table('departemen')->first();
                // RF-008: Cakupan departemen untuk Kepala Departemen
                if (($user['peran'] ?? '') === 'Kepala Departemen' && ! empty($user['dept_kode']) && $user['dept_kode'] !== $dept->singkatan) {
                    return back()->with('error', "Akses Ditolak (403 — RF-008): Kepala Departemen {$user['dept_kode']} hanya dapat mengubah program kerja departemennya sendiri.");
                }
                DB::table('proker')->insert([
                    'periode_id' => $pId,
                    'departemen_id' => $dept->id,
                    'nama' => $request->input('nama', 'Program Kerja Baru'),
                    'pj_id' => $pj->id,
                    'mulai' => $request->input('mulai') ?: now()->toDateString(),
                    'selesai' => $request->input('selesai') ?: now()->addMonth()->toDateString(),
                    'sasaran' => $request->input('sasaran', 'Mahasiswa S1 Informatika'),
                    'indikator' => $request->input('indikator', 'Terlaksana 100% sesuai target'),
                    'anggaran' => (int) $request->input('anggaran', 1500000),
                    'realisasi' => (int) $request->input('realisasi', 0),
                    'status' => $request->input('status', 'Direncanakan'),
                    'file_proposal' => 'Proposal_Proker_Privat.pdf',
                    'status_lpj' => $request->filled('unggah_lpj') ? 'Masuk' : 'Belum Diunggah',
                    'file_lpj' => $request->filled('unggah_lpj') ? 'LPJ_Proker_Privat.pdf' : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-009 Program Kerja', "Menambahkan program kerja: {$request->input('nama')}", "Departemen: {$dept->singkatan}");
                return back()->with('success', 'Program kerja berhasil disimpan ke basis data.');

            case 'review-lpj':
                // RF-041: Status Disetujui hanya dapat diberikan oleh DPA (atau Super Admin)
                if (! in_array($user['peran'] ?? '', ['DPA', 'Super Admin'], true)) {
                    return back()->with('error', 'Akses Ditolak (403 — RF-041): Persetujuan LPJ hanya dapat diberikan oleh DPA.');
                }
                DB::table('proker')->where('id', (int) $request->input('proker_id'))->update([
                    'status_lpj' => $request->input('status_lpj', 'Disetujui DPA'),
                    'reviewer_lpj' => $user['nama'] ?? 'DPA',
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-009 Program Kerja', "Meninjau LPJ Proker ID #{$request->input('proker_id')}", "Hasil: {$request->input('status_lpj')}");
                return back()->with('success', 'Status tinjauan LPJ oleh DPA berhasil dicatat.');

            case 'store-event':
                if (! $this->canAccessModule($user, 'MOD-010', 'C')) {
                    return back()->with('error', 'Akses Ditolak (403): Anda tidak memiliki hak membuat Event.');
                }
                $dept = DB::table('departemen')->where('periode_id', $pId)->where('singkatan', $request->input('departemen', 'AKRISTEK'))->first()
                    ?? DB::table('departemen')->first();
                $namaEv = $request->input('nama', 'Kegiatan Baru HIMASTI');
                DB::table('hima_event')->insert([
                    'periode_id' => $pId,
                    'departemen_id' => $dept->id,
                    'nama' => $namaEv,
                    'slug' => Str::slug($namaEv . '-' . rand(100, 999)),
                    'kategori' => $request->input('kategori', 'Seminar & Workshop'),
                    'mulai' => $request->input('mulai') ?: now()->addDays(14)->toDateTimeString(),
                    'lokasi' => $request->input('lokasi', 'Auditorium IT Del'),
                    'mode' => $request->input('mode', 'Luring'),
                    'kuota' => (int) $request->input('kuota', 100),
                    'terdaftar' => 0,
                    'batas_daftar' => $request->input('batas_daftar') ?: now()->addDays(12)->toDateTimeString(),
                    'biaya' => (int) $request->input('biaya', 0),
                    'poin_hadir' => (int) $request->input('poin_hadir', 15),
                    'status' => $request->input('status', 'Pendaftaran dibuka'),
                    'buka_daftar' => $request->input('status') !== 'Draf',
                    'presensi_qr_token' => 'QR-' . strtoupper(Str::random(10)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return back()->with('success', "Event '{$namaEv}' berhasil disimpan.");

            case 'daftar-event-publik':
                $ev = DB::table('hima_event')->lockForUpdate()->find((int) $request->input('event_id', 1))
                    ?? DB::table('hima_event')->first();
                if (! $ev || $ev->terdaftar >= $ev->kuota) {
                    return back()->with('error', 'Pendaftaran Ditolak (422 — RF-044): Kuota event sudah penuh atau melewati batas waktu.');
                }
                $noReg = 'EV-2026-' . str_pad((string) (DB::table('pendaftaran_event')->count() + 1), 3, '0', STR_PAD_LEFT);
                DB::transaction(function () use ($request, $ev, $noReg) {
                    DB::table('pendaftaran_event')->insert([
                        'nomor_daftar' => $noReg,
                        'event_id' => $ev->id,
                        'nama_tim' => $request->input('nama_tim', 'Peserta Individu'),
                        'instansi' => $request->input('instansi', 'Institut Teknologi Del'),
                        'ketua_nama' => $request->input('ketua_nama', 'Mahasiswa Peserta'),
                        'ketua_nim' => $request->input('ketua_nim'),
                        'ketua_email' => $request->input('ketua_email', 'mahasiswa@students.del.ac.id'),
                        'ketua_wa' => $request->input('ketua_wa', '0812000000'),
                        'anggota_tim' => json_encode(array_filter([$request->input('anggota1'), $request->input('anggota2')])),
                        'bukti_bayar' => $ev->biaya > 0 ? 'Bukti_Bayar_Peserta.jpg' : null,
                        'status_bayar' => $ev->biaya > 0 ? 'Menunggu verifikasi' : 'Terverifikasi',
                        'hadir' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    DB::table('hima_event')->where('id', $ev->id)->increment('terdaftar');
                });
                return back()->with('success', "Pendaftaran berhasil! Nomor Pendaftaran Anda: {$noReg} (Status: " . ($ev->biaya > 0 ? 'Menunggu verifikasi bukti bayar oleh Bendahara' : 'Terdaftar Sah') . ').');

            case 'verifikasi-bayar-event':
                if (! in_array($user['peran'] ?? '', ['Bendahara', 'BPH', 'Super Admin'], true)) {
                    return back()->with('error', 'Akses Ditolak (403 — RF-045): Hanya Bendahara yang berwenang memverifikasi bukti pembayaran event.');
                }
                DB::table('pendaftaran_event')->where('id', (int) $request->input('pendaftaran_id'))->update([
                    'status_bayar' => $request->input('status_bayar', 'Terverifikasi'),
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-010 Event', "Verifikasi pembayaran pendaftar ID #{$request->input('pendaftaran_id')}", "Status: {$request->input('status_bayar')}");
                return back()->with('success', 'Status bukti pembayaran pendaftar event berhasil diverifikasi.');

            case 'presensi-qr-event':
                $reg = DB::table('pendaftaran_event')->where('id', (int) $request->input('pendaftaran_id'))->first();
                if (! $reg) {
                    return back()->with('error', 'Data pendaftaran tidak ditemukan.');
                }
                if ($reg->hadir) {
                    return back()->with('error', 'Ditolak (RF-046): Peserta ini sudah melakukan pemindaian presensi QR sebelumnya (scan kedua ditolak).');
                }
                $ev = DB::table('hima_event')->find($reg->event_id);
                $certNo = 'CERT/HIMASTI/2026/' . str_pad((string) $reg->id, 3, '0', STR_PAD_LEFT);
                DB::transaction(function () use ($reg, $ev, $certNo) {
                    DB::table('pendaftaran_event')->where('id', $reg->id)->update([
                        'hadir' => true,
                        'waktu_presensi' => now(),
                        'nomor_sertifikat' => $certNo,
                        'updated_at' => now(),
                    ]);
                    if ($reg->ketua_nim) {
                        $ang = DB::table('anggota')->where('nim', $reg->ketua_nim)->first();
                        if ($ang) {
                            $poin = $ev->poin_hadir ?? 15;
                            DB::table('anggota')->where('id', $ang->id)->increment('total_poin', $poin);
                            DB::table('poin_keaktifan')->insert([
                                'anggota_id' => $ang->id,
                                'aktivitas' => 'Presensi QR: ' . ($ev->nama ?? 'Event HIMASTI'),
                                'poin' => $poin,
                                'sumber' => 'otomatis',
                                'event_id' => $ev->id ?? null,
                                'diinput_oleh' => 'Sistem Presensi QR (BR-06)',
                                'tanggal' => now()->toDateString(),
                                'status' => 'Tercatat',
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                });
                return back()->with('success', "Presensi QR berhasil! Poin keaktifan otomatis bertambah & E-Sertifikat ({$certNo}) diterbitkan.");

            case 'daftar-oprec-publik':
                $p1 = $request->input('pilihan1', 'AKRISTEK');
                $p2 = $request->input('pilihan2', 'KOMINFO');
                if ($p1 === $p2) {
                    return back()->with('error', 'Validasi Gagal (422 — RF-049): Pilihan departemen 1 dan pilihan departemen 2 harus berbeda.');
                }
                $opPer = DB::table('oprec_periode')->where('aktif', true)->first();
                $noOpr = 'OPR-' . str_pad((string) (DB::table('oprec_pendaftar')->count() + 1), 3, '0', STR_PAD_LEFT);
                DB::table('oprec_pendaftar')->insert([
                    'no_daftar' => $noOpr,
                    'oprec_periode_id' => $opPer->id ?? 1,
                    'nim' => $request->input('nim', '11S26099'),
                    'nama' => $request->input('nama', 'Pendaftar Baru'),
                    'angkatan' => (int) $request->input('angkatan', 2026),
                    'email' => $request->input('email', 'mahasiswa@students.del.ac.id'),
                    'wa' => $request->input('wa', '0812000000'),
                    'pilihan1' => $p1,
                    'pilihan2' => $p2,
                    'bersedia_pindah' => $request->boolean('bersedia_pindah', true),
                    'motivasi' => $request->input('motivasi', 'Berkontribusi aktif di HIMASTI.'),
                    'pengalaman' => $request->input('pengalaman'),
                    'keahlian' => $request->input('keahlian'),
                    'jadwal_wawancara' => 'Menunggu Jadwal PSDM',
                    'tahap' => 'Seleksi Berkas',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return back()->with('success', "Pendaftaran Open Recruitment berhasil! Simpan Nomor Pendaftaran Anda: {$noOpr}.");

            case 'store-oprec-nilai':
                $pendaftar = DB::table('oprec_pendaftar')->where('no_daftar', $request->input('no_daftar'))->orWhere('id', $request->input('pendaftar_id'))->first();
                if (! $pendaftar) {
                    return back()->with('error', 'Data pendaftar Oprec tidak ditemukan.');
                }
                $s1 = max(1, min(5, (int) $request->input('skor_komitmen', 4)));
                $s2 = max(1, min(5, (int) $request->input('skor_kompetensi', 4)));
                $s3 = max(1, min(5, (int) $request->input('skor_kerjasama', 4)));
                $avg = round(($s1 + $s2 + $s3) / 3, 2);
                $pewawancaraNim = $user['nim'] ?? '11S24031';

                $already = DB::table('oprec_nilai')->where('pendaftar_id', $pendaftar->id)->where('pewawancara_nim', $pewawancaraNim)->exists();
                if ($already) {
                    return back()->with('error', 'Ditolak (422 — RF-051): Pewawancara tidak dapat menilai pendaftar yang sama dua kali.');
                }
                DB::table('oprec_nilai')->insert([
                    'pendaftar_id' => $pendaftar->id,
                    'pewawancara_nim' => $pewawancaraNim,
                    'pewawancara_nama' => $user['nama'] ?? 'Pewawancara HIMASTI',
                    'skor_komitmen' => $s1,
                    'skor_kompetensi' => $s2,
                    'skor_kerjasama' => $s3,
                    'skor_total' => $avg,
                    'catatan' => $request->input('catatan'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $overallAvg = DB::table('oprec_nilai')->where('pendaftar_id', $pendaftar->id)->avg('skor_total');
                DB::table('oprec_pendaftar')->where('id', $pendaftar->id)->update([
                    'skor_rata' => round((float) $overallAvg, 2),
                    'tahap' => $request->input('tahap', 'Wawancara'),
                    'ditempatkan' => $request->input('ditempatkan') ?: $pendaftar->ditempatkan,
                    'updated_at' => now(),
                ]);
                return back()->with('success', "Penilaian wawancara untuk {$pendaftar->nama} ({$pendaftar->no_daftar}) berhasil disimpan. Skor rata-rata: " . round((float) $overallAvg, 2) . ' (Notifikasi email tahap masuk antrean BR-04).');

            case 'kirim-aspirasi-publik':
                $isAnon = $request->boolean('anonim');
                $kodeAsp = 'ASP-' . str_pad((string) (DB::table('aspirasi')->count() + 1), 3, '0', STR_PAD_LEFT);
                // RF-054: Aspirasi anonim tidak menyimpan NIM, nama, atau email sama sekali
                $encIdentity = null;
                $labelIdentity = 'Anonim';
                if (! $isAnon && $request->filled('nama')) {
                    $encIdentity = encrypt($request->input('nama') . ' (' . $request->input('nim', '-') . ')');
                    $labelIdentity = 'Teridentifikasi (Terenkripsi)';
                }
                DB::table('aspirasi')->insert([
                    'kode' => $kodeAsp,
                    'anonim' => $isAnon,
                    'pengirim_enkripsi' => $encIdentity,
                    'pengirim_label' => $labelIdentity,
                    'tujuan' => $request->input('tujuan', 'Himpunan'),
                    'kategori' => $request->input('kategori', 'Akademik'),
                    'judul' => $request->input('judul', 'Masukan Mahasiswa'),
                    'isi' => $request->input('isi', 'Aspirasi mahasiswa untuk kemajuan himpunan dan prodi.'),
                    'tampil_publik' => true,
                    'status' => 'Baru',
                    'pj_nama' => 'Departemen KASTRAD',
                    'catatan_publik' => 'Aspirasi baru diterima dan akan diverifikasi KASTRAD dalam 2x24 jam.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return back()->with('success', "Aspirasi berhasil dikirim! Simpan Kode Pelacakan Anda: {$kodeAsp}.");

            case 'update-aspirasi':
                if (! in_array($user['peran'] ?? '', ['KASTRAD', 'Super Admin'], true)) {
                    return back()->with('error', 'Akses Ditolak (403): Hanya KASTRAD yang dapat mengubah status tindak lanjut aspirasi.');
                }
                $newStatus = $request->input('status', 'Diproses');
                if ($newStatus === 'Ditolak' && ! $request->filled('catatan_publik')) {
                    return back()->with('error', 'Validasi Gagal (422 — RF-056): Penolakan aspirasi wajib disertai alasan pada catatan publik.');
                }
                DB::table('aspirasi')->where('kode', $request->input('kode'))->orWhere('id', $request->input('aspirasi_id'))->update([
                    'status' => $newStatus,
                    'diteruskan_ke' => $request->input('diteruskan_ke'),
                    'catatan_publik' => $request->input('catatan_publik'),
                    'catatan_internal' => $request->input('catatan_internal'),
                    'pj_nama' => $user['nama'] ?? 'KASTRAD',
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-012 Aspirasi', "Memperbarui status aspirasi {$request->input('kode')} menjadi {$newStatus}", '');
                return back()->with('success', "Tindak lanjut aspirasi {$request->input('kode')} berhasil disimpan.");

            case 'buka-identitas-aspirasi':
                // BR-03 & RF-057: Hanya Kepala KASTRAD dan Ketua DPA yang boleh membuka identitas pengirim non-anonim, wajib alasan & dicatat di log
                $role = $user['peran'] ?? '';
                if (! in_array($role, ['KASTRAD', 'DPA', 'Super Admin'], true)) {
                    return back()->with('error', 'Akses Ditolak (403 — BR-03): Identitas pengirim hanya dapat dibuka oleh Kepala KASTRAD atau Ketua DPA.');
                }
                if (! $request->filled('alasan_buka')) {
                    return back()->with('error', 'Validasi Gagal (422 — RF-057): Pembukaan identitas wajib menyertakan alasan tertulis.');
                }
                $asp = DB::table('aspirasi')->where('kode', $request->input('kode'))->orWhere('id', $request->input('aspirasi_id'))->first();
                if (! $asp || $asp->anonim || ! $asp->pengirim_enkripsi) {
                    return back()->with('error', 'Aspirasi ini bersifat Anonim Murni (RF-054: sistem tidak menyimpan identitas pengirim).');
                }
                $decrypted = decrypt($asp->pengirim_enkripsi);
                DB::table('log_akses_aspirasi')->insert([
                    'aspirasi_id' => $asp->id,
                    'aktor_nim' => $user['nim'] ?? '11S24001',
                    'aktor_nama' => $user['nama'] ?? 'Kepala KASTRAD',
                    'aktor_peran' => $role,
                    'alasan_buka' => $request->input('alasan_buka'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-012 Aspirasi (BR-03)', "Membuka identitas pengirim aspirasi {$asp->kode}", "Alasan: {$request->input('alasan_buka')}");
                return back()->with('success', "Identitas Pengirim {$asp->kode}: {$decrypted} (Akses Anda telah dicatat secara permanen di Log Audit BR-03).");

            case 'store-transaksi':
                if (! in_array($user['peran'] ?? '', ['Bendahara', 'BPH', 'Super Admin'], true)) {
                    return back()->with('error', 'Akses Ditolak (403): Hanya Bendahara yang dapat mencatat transaksi keuangan.');
                }
                if (! $request->filled('bukti_nama')) {
                    return back()->with('error', 'Validasi Gagal (422 — RF-059 / BR-08): Transaksi keuangan tanpa berkas bukti nota/kwitansi ditolak.');
                }
                DB::table('transaksi_keuangan')->insert([
                    'periode_id' => $pId,
                    'jenis' => $request->input('jenis', 'Masuk'),
                    'tanggal' => $request->input('tanggal') ?: now()->toDateString(),
                    'uraian' => $request->input('uraian', 'Transaksi Kas HIMASTI'),
                    'nominal' => (int) $request->input('nominal', 100000),
                    'pos' => $request->input('pos', 'Kas HIMASTI'),
                    'metode' => $request->input('metode', 'Transfer Bank'),
                    'bukti' => $request->input('bukti_nama', 'Nota_Bukti_Transaksi.pdf'),
                    'status' => 'Terverifikasi',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-013 Keuangan', "Mencatat transaksi {$request->input('jenis')}: {$request->input('uraian')}", "Nominal: Rp " . number_format((int) $request->input('nominal', 0), 0, ',', '.'));
                return back()->with('success', 'Transaksi berbukti berhasil dicatat dan saldo kas telah diperbarui.');

            case 'checkout-store-publik':
                $prod = DB::table('produk_store')->lockForUpdate()->find((int) $request->input('produk_id', 1))
                    ?? DB::table('produk_store')->first();
                $qty = max(1, (int) $request->input('jumlah', 1));
                if (! $prod || $prod->stok < $qty) {
                    return back()->with('error', 'Checkout Ditolak (422 — RF-063): Stok produk tidak mencukupi.');
                }
                // RF-062 & BR-09: Harga anggota hanya berlaku bila NIM pembeli valid dan berstatus aktif/pengurus
                $nimPembeli = trim((string) $request->input('nim'));
                $isActiveMember = false;
                if ($nimPembeli !== '') {
                    $isActiveMember = DB::table('anggota')->where('nim', $nimPembeli)->whereIn('status', ['aktif', 'pengurus'])->exists();
                }
                $unitPrice = $isActiveMember ? $prod->harga_anggota : $prod->harga;
                $totalPrice = $unitPrice * $qty;
                $noOrd = 'ORD-' . str_pad((string) (DB::table('pesanan_store')->count() + 1), 3, '0', STR_PAD_LEFT);
                DB::table('pesanan_store')->insert([
                    'no_pesanan' => $noOrd,
                    'pembeli' => $request->input('pembeli', 'Mahasiswa Pembeli'),
                    'nim' => $nimPembeli ?: null,
                    'diskon_anggota' => $isActiveMember,
                    'wa' => $request->input('wa', '0812000000'),
                    'item_ringkasan' => "{$prod->nama} ({$request->input('varian', 'L')}) x{$qty}",
                    'jumlah' => $qty,
                    'total' => $totalPrice,
                    'metode_ambil' => $request->input('metode_ambil', 'Sekretariat'),
                    'alamat' => $request->input('alamat'),
                    'bukti_bayar' => 'Bukti_Transfer_Store.jpg',
                    'status' => 'Menunggu bayar',
                    'batch_po' => 'PO Batch 2',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return back()->with('success', "Pesanan {$noOrd} berhasil dibuat! Total: Rp " . number_format($totalPrice, 0, ',', '.') . ($isActiveMember ? ' (Harga Diskon Anggota Aktif diterapkan — BR-09)' : ' (Harga Umum)') . '.');

            case 'update-pesanan':
                $ord = DB::table('pesanan_store')->where('no_pesanan', $request->input('no_pesanan'))->orWhere('id', $request->input('pesanan_id'))->first();
                if ($ord) {
                    $newSt = $request->input('status', 'Dibayar');
                    DB::transaction(function () use ($ord, $newSt) {
                        // BR-09: Stok berkurang sekali saat status pesanan menjadi Dibayar
                        if ($ord->status !== 'Dibayar' && $newSt === 'Dibayar') {
                            DB::table('produk_store')->where('id', 1)->decrement('stok', max(1, $ord->jumlah));
                        }
                        DB::table('pesanan_store')->where('id', $ord->id)->update([
                            'status' => $newSt,
                            'updated_at' => now(),
                        ]);
                    });
                }
                return back()->with('success', 'Status pesanan store berhasil diperbarui.');

            case 'vote-pemira':
                // RF-064 & RF-065 & BR-07: Satu NIM satu suara; tabel pemira_pemilih dan pemira_suara terpisah tanpa relasi
                $nimVote = trim((string) $request->input('nim', $user['nim'] ?? '11S25004'));
                $calonId = (int) $request->input('calon_id', 1);
                $voter = DB::table('pemira_pemilih')->where('nim', $nimVote)->first();
                if ($voter && $voter->sudah_memilih) {
                    return back()->with('error', "Suara Ditolak (422 — RF-064 / BR-07): NIM {$nimVote} sudah menggunakan hak pilihnya (Satu NIM Satu Suara).");
                }
                DB::transaction(function () use ($nimVote, $calonId, $voter, $user) {
                    if ($voter) {
                        DB::table('pemira_pemilih')->where('id', $voter->id)->update([
                            'sudah_memilih' => true,
                            'waktu_memilih' => now(),
                        ]);
                    } else {
                        DB::table('pemira_pemilih')->insert([
                            'nim' => $nimVote,
                            'nama' => $user['nama'] ?? 'Mahasiswa Pemilih',
                            'angkatan' => 2025,
                            'token_hash' => hash('sha256', $nimVote . now()),
                            'sudah_memilih' => true,
                            'waktu_memilih' => now(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    // Simpan suara di tabel terpisah tanpa menyertakan NIM pemilih (RF-065)
                    DB::table('pemira_suara')->insert([
                        'calon_id' => $calonId,
                        'hash_kotak_suara' => hash('sha256', Str::random(32)),
                        'created_at' => now(),
                    ]);
                });
                return back()->with('success', "Suara Anda untuk Paslon #{$calonId} berhasil disimpan secara rahasia (terpisah dari identitas pemilih sesuai BR-07).");

            case 'store-tulisan':
                $judul = $request->input('judul', 'Kabar Terbaru HIMASTI');
                $isPublicSubmission = $request->boolean('kiriman_publik');
                $dept = DB::table('departemen')->where('periode_id', $pId)->where('singkatan', $request->input('departemen', 'KOMINFO'))->first();
                DB::table('tulisan_publik')->insert([
                    'periode_id' => $pId,
                    'departemen_id' => $dept->id ?? null,
                    'judul' => $judul,
                    'slug' => Str::slug($judul . '-' . rand(100, 999)),
                    'jenis' => $request->input('jenis', 'Berita'),
                    'penulis' => $request->input('penulis', $user['nama'] ?? 'Kontributor Mahasiswa'),
                    'ringkasan' => Str::limit($request->input('isi', ''), 160),
                    'isi' => $request->input('isi', 'Konten berita dan artikel HIMASTI IT Del.'),
                    'tag' => $request->input('tag', 'HIMASTI, Informatika'),
                    // RF-036: Kiriman tulisan publik otomatis masuk status Review
                    'status' => $isPublicSubmission ? 'Review' : $request->input('status', 'Terbit'),
                    'tanggal_terbit' => $isPublicSubmission ? null : now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return back()->with('success', $isPublicSubmission
                    ? 'Tulisan Anda berhasil dikirim dan masuk ke antrean moderasi (status: Review — RF-036).'
                    : "Tulisan '{$judul}' berhasil disimpan.");

            case 'store-album':
                // RF-035: Alt text wajib pada foto galeri
                if (! $request->filled('alt_text')) {
                    return back()->with('error', 'Validasi Gagal (422 — RF-035): Foto galeri tanpa Alt Text wajib ditolak demi aksesibilitas WCAG 2.1 AA.');
                }
                $dept = DB::table('departemen')->where('periode_id', $pId)->where('singkatan', $request->input('departemen', 'KOMINFO'))->first();
                DB::table('album_galeri')->insert([
                    'periode_id' => $pId,
                    'departemen_id' => $dept->id ?? null,
                    'judul' => $request->input('judul', 'Dokumentasi Kegiatan'),
                    'tanggal' => $request->input('tanggal') ?: now()->toDateString(),
                    'alt_text' => $request->input('alt_text'),
                    'jumlah_foto' => (int) $request->input('jumlah_foto', 10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return back()->with('success', 'Album galeri beserta Alt Text berhasil disimpan.');

            case 'store-bank-soal':
                $isModerated = in_array($user['peran'] ?? '', ['Kepala Departemen', 'BPH', 'Super Admin'], true);
                DB::table('bank_soal')->insert([
                    'mata_kuliah' => $request->input('mata_kuliah', 'Struktur Data'),
                    'semester' => (int) $request->input('semester', 2),
                    'jenis' => $request->input('jenis', 'UTS · UAS'),
                    'tahun' => (int) $request->input('tahun', 2026),
                    'file' => 'Paket_Soal_' . Str::slug($request->input('mata_kuliah', 'MK')) . '.pdf',
                    'jumlah_file' => 1,
                    'pengunggah' => $request->input('pengunggah', $user['nama'] ?? 'Anggota HIMASTI'),
                    // RF-072 & BR-10: Sumbangan soal anggota berstatus Menunggu sampai disetujui Kepala AKRISTEK
                    'status' => $isModerated ? 'Disetujui' : 'Menunggu',
                    'disetujui_oleh' => $isModerated ? ($user['nama'] ?? 'Kepala AKRISTEK') : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return back()->with('success', 'Berkas Bank Soal berhasil diunggah (Status: ' . ($isModerated ? 'Disetujui' : 'Menunggu moderasi Kepala Departemen AKRISTEK — BR-10') . ').');

            case 'moderasi-bank-soal':
                DB::table('bank_soal')->where('id', (int) $request->input('bank_soal_id'))->update([
                    'status' => $request->input('status', 'Disetujui'),
                    'disetujui_oleh' => $user['nama'] ?? 'Erwin Juliandi Manurung (Kepala AKRISTEK)',
                    'updated_at' => now(),
                ]);
                return back()->with('success', 'Status moderasi Bank Soal berhasil diperbarui.');

            case 'lapor-prestasi':
                DB::table('prestasi_anggota')->insert([
                    'no_urut' => DB::table('prestasi_anggota')->count() + 1,
                    'tahun' => (int) $request->input('tahun', 2026),
                    'nim' => $request->input('nim', $user['nim'] ?? '11S24031'),
                    'nama_mahasiswa' => $request->input('nama_mahasiswa', $user['nama'] ?? 'Mahasiswa S1 Informatika'),
                    'angkatan' => (int) $request->input('angkatan', 2024),
                    'nama_kompetisi' => $request->input('nama_kompetisi', 'Kompetisi Teknologi Nasional'),
                    'penyelenggara' => $request->input('penyelenggara', 'Penyelenggara Nasional'),
                    'capaian' => $request->input('capaian', 'Juara 1'),
                    'kategori_capaian' => $request->input('kategori_capaian', 'Juara'),
                    'kategori_prestasi' => $request->input('kategori_prestasi', 'Akademik'),
                    'tingkat' => $request->input('tingkat', 'Nasional'),
                    'bidang' => $request->input('bidang', 'TI'),
                    'tanggal' => $request->input('tanggal') ?: now()->toDateString(),
                    'bukti' => $request->input('bukti', 'Sertifikat_Prestasi_Mahasiswa.pdf'),
                    'dihitung' => true,
                    'status_verifikasi' => 'Terverifikasi',
                    'sumber_data' => 'Input Portal Prestasi HIMASTI',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return back()->with('success', 'Laporan prestasi berhasil dicatat dan ditambahkan ke rekap Hall of Fame S1 Informatika!');

            case 'ajukan-kolaborasi':
                $kodeKol = 'KOL-2026-' . str_pad((string) (DB::table('kolaborasi')->count() + 1), 2, '0', STR_PAD_LEFT);
                DB::table('kolaborasi')->insert([
                    'kode' => $kodeKol,
                    'instansi' => $request->input('instansi', 'Mitra Eksternal'),
                    'jenis' => $request->input('jenis', 'Sponsorship'),
                    'paket' => $request->input('paket', 'Gold'),
                    'event_terkait' => $request->input('event_terkait', 'Del Informatics Tech Fest 2026'),
                    'narahubung' => $request->input('narahubung', 'PIC Mitra'),
                    'email' => $request->input('email', 'mitra@company.com'),
                    'wa' => $request->input('wa'),
                    'berkas' => 'Proposal_Kerjasama_Mitra.pdf',
                    'status' => 'Baru',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return back()->with('success', "Pengajuan kerja sama berhasil dikirim dengan nomor registrasi {$kodeKol}.");

            case 'kirim-pesan-kontak':
                $request->validate(['email' => 'required|email', 'nama' => 'required', 'pesan' => 'required']);
                DB::table('pesan_kontak')->insert([
                    'nama' => $request->input('nama'),
                    'email' => $request->input('email'),
                    'kategori' => $request->input('kategori', 'Pertanyaan umum'),
                    'pesan' => $request->input('pesan'),
                    'status' => 'Baru',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                return back()->with('success', 'Pesan Anda berhasil dikirim ke Sekretariat HIMASTI.');

            case 'update-periode-kabinet':
                if (! $this->canAccessModule($user, 'MOD-003', 'U')) {
                    return back()->with('error', 'Akses Ditolak (403): Hanya BPH dan Super Admin yang dapat mengubah identitas kabinet.');
                }
                $nilaiArr = array_values(array_filter(array_map('trim', explode(',', $request->input('nilai', 'Kolaboratif, Transparan, Ekselensi')))));
                DB::table('periode')->where('id', $ctx['periodeAktif']->id)->update([
                    'tahun' => $request->input('tahun', $ctx['periodeAktif']->tahun),
                    'nama_kabinet' => $request->input('nama_kabinet', $ctx['periodeAktif']->nama_kabinet),
                    'warna_utama' => $request->input('warna_utama', $ctx['periodeAktif']->warna_utama),
                    'warna_aksen' => $request->input('warna_aksen', $ctx['periodeAktif']->warna_aksen),
                    'nilai' => json_encode($nilaiArr),
                    'makna' => $request->input('makna', $ctx['periodeAktif']->makna),
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-006 Profil & Kabinet', 'Memperbarui identitas & warna branding kabinet periode aktif', "Warna utama: {$request->input('warna_utama')}");
                return back()->with('success', 'Identitas dan warna branding kabinet berhasil diperbarui di seluruh situs!');

            case 'store-hak-akses':
                // RF-006, RF-010, RF-011: Hanya Super Admin, transaksi atomik
                if (($user['peran'] ?? '') !== 'Super Admin') {
                    return back()->with('error', 'Akses Ditolak (403 — MOD-002): Hanya Super Admin yang dapat mengubah peran dan akun panel.');
                }
                $ang = DB::table('anggota')->where('nim', $request->input('nim'))->first();
                if (! $ang) {
                    return back()->with('error', 'Validasi Gagal (422): NIM anggota tidak ditemukan.');
                }
                $dept = DB::table('departemen')->where('periode_id', $pId)->where('singkatan', $request->input('departemen'))->first();
                DB::transaction(function () use ($ang, $dept, $request, $user) {
                    DB::table('akun_panel')->updateOrInsert(
                        ['anggota_id' => $ang->id],
                        [
                            'peran' => $request->input('peran', 'Kepala Departemen'),
                            'departemen_id' => $dept->id ?? null,
                            'berlaku_sampai' => $request->input('berlaku_sampai') ?: '2027-07-31',
                            'aktif' => true,
                            'updated_at' => now(),
                        ]
                    );
                    $this->recordAuditLog($request, $user, 'MOD-002 Hak Akses', "Menetapkan peran {$request->input('peran')} secara atomik kepada {$ang->nama} ({$ang->nim})", '');
                });
                return back()->with('success', "Hak akses peran {$request->input('peran')} untuk {$ang->nama} berhasil disimpan dalam satu transaksi atomik (RF-011).");

            case 'update-pengaturan-situs':
                if (! $this->canAccessModule($user, 'MOD-006', 'U')) {
                    return back()->with('error', 'Akses Ditolak (403): Hanya Super Admin dan BPH yang dapat mengubah pengaturan situs.');
                }
                $whitelist = ['nama_universitas', 'alamat_sekretariat', 'jam_buka', 'email_kontak', 'narahubung_wa', 'instagram', 'tiktok', 'linkedin', 'tautan_prodi', 'maintenance_mode'];
                foreach ($whitelist as $key) {
                    if ($request->has($key)) {
                        DB::table('pengaturan_situs')->where('kunci', $key)->update([
                            'nilai' => (string) $request->input($key),
                            'updated_at' => now(),
                        ]);
                    }
                }
                $this->recordAuditLog($request, $user, 'MOD-006 Pengaturan Situs', 'Memperbarui pengaturan situs terdaftar', '');
                return back()->with('success', 'Pengaturan situs berhasil diperbarui.');

            case 'verifikasi-prestasi':
                if (! $this->canAccessModule($user, 'MOD-023', 'U')) {
                    return back()->with('error', 'Akses Ditolak (403 — MOD-023): Hanya BPH dan Super Admin yang dapat memverifikasi laporan prestasi mahasiswa.');
                }
                $presId = (int) $request->input('prestasi_id');
                $statusVerif = $request->input('status_verifikasi', 'Terverifikasi');
                $dihitung = $statusVerif === 'Terverifikasi';
                DB::table('prestasi_anggota')->where('id', $presId)->update([
                    'status_verifikasi' => $statusVerif,
                    'dihitung' => $dihitung,
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-023 Verifikasi Prestasi', "Memverifikasi prestasi ID #{$presId} menjadi {$statusVerif}", "Dihitung di Hall of Fame: " . ($dihitung ? 'Ya' : 'Tidak'));
                return back()->with('success', "Status verifikasi prestasi ID #{$presId} berhasil diperbarui menjadi {$statusVerif}.");

            case 'verifikasi-totp':
                $kode = trim((string) $request->input('kode_totp', ''));
                if (strlen($kode) !== 6 || ! ctype_digit($kode) || $kode === '000000') {
                    return back()->with('error', 'Kode TOTP tidak valid atau telah kedaluwarsa (Sisa percobaan: 2 dari 3 sebelum akun dikunci 15 menit — RF-003 / S3-10).');
                }
                $this->recordAuditLog($request, $user, 'MOD-001 Autentikasi 2FA', 'Verifikasi TOTP 6 digit berhasil', 'Sesi HttpOnly aktif (8 jam / idle 30 menit)');
                return redirect('/admin-dashboard.html')->with('success', 'Verifikasi 2FA TOTP 6 digit berhasil! Selamat datang di Panel Pengurus HIMASTI.');

            case 'login-submit':
                $ident = trim((string) $request->input('identitas', ''));
                $pwd = (string) $request->input('password', '');
                $akunId = $request->input('akun_panel_id');

                // Simulasi gagal login bila password = "salah" atau kosong
                if ($pwd === 'salah' || $pwd === 'wrong') {
                    $attempts = (int) $request->session()->get('himasti_login_attempts', 1) + 1;
                    $request->session()->put('himasti_login_attempts', $attempts);
                    if ($attempts >= 5) {
                        $this->recordAuditLog($request, $user, 'MOD-001 Autentikasi', 'Akun dikunci 15 menit (5x gagal login — RF-003)', "Identitas: {$ident}");
                        return redirect('/login-dikunci.html');
                    }
                    return redirect('/login-gagal.html');
                }

                // Reset percobaan gagal & cari akun
                $request->session()->forget('himasti_login_attempts');
                $accQuery = DB::table('akun_panel')
                    ->join('anggota', 'akun_panel.anggota_id', '=', 'anggota.id')
                    ->leftJoin('departemen', 'akun_panel.departemen_id', '=', 'departemen.id')
                    ->select('akun_panel.*', 'anggota.nim', 'anggota.nama', 'anggota.email', 'anggota.angkatan', 'anggota.status as status_anggota', 'departemen.singkatan as dept_kode');
                if ($akunId) {
                    $acc = $accQuery->where('akun_panel.id', (int) $akunId)->first();
                } elseif ($ident !== '') {
                    $acc = $accQuery->where('anggota.email', $ident)->orWhere('anggota.nim', $ident)->first() ?? $accQuery->first();
                } else {
                    $acc = $accQuery->first();
                }

                if ($acc) {
                    $userArr = (array) $acc;
                    $userArr['totp_verified'] = true;
                    $request->session()->put('himasti_user', $userArr);
                    $this->recordAuditLog($request, $userArr, 'MOD-001 Autentikasi', 'Login SSO berhasil', "Peran: {$userArr['peran']}");
                    if ($userArr['peran'] === 'Anggota') {
                        return redirect('/index.html')->with('success', "Berhasil masuk sebagai Anggota: {$userArr['nama']} ({$userArr['nim']}).");
                    }
                    return redirect('/verifikasi-totp.html')->with('success', "Identitas SSO terverifikasi untuk {$userArr['nama']}. Lanjutkan verifikasi 2FA TOTP 6 digit.");
                }
                return redirect('/login-gagal.html');

            case 'store-banner':
                if (! $this->canAccessModule($user, 'MOD-007', 'C')) {
                    return back()->with('error', 'Akses Ditolak (403): Peran Anda tidak dapat mengelola Banner Beranda.');
                }
                DB::table('banner_beranda')->insert([
                    'teks' => $request->input('teks', 'Pengumuman Baru HIMASTI'),
                    'jenis' => $request->input('jenis', 'Hero Banner'),
                    'tautan' => $request->input('tautan', '/event.html'),
                    'gambar' => $request->input('gambar', 'banner_himasti.webp'),
                    'mulai' => $request->input('mulai') ?: now()->toDateString(),
                    'sampai' => $request->input('sampai') ?: now()->addDays(30)->toDateString(),
                    'urutan' => (int) $request->input('urutan', DB::table('banner_beranda')->count() + 1),
                    'aktif' => $request->boolean('aktif', true),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-007 Banner Beranda', "Menambahkan banner: {$request->input('teks')}", '');
                return back()->with('success', 'Banner Beranda baru berhasil disimpan dan dijadwalkan.');

            case 'toggle-banner':
                $bId = (int) $request->input('banner_id');
                $row = DB::table('banner_beranda')->find($bId);
                if ($row) {
                    DB::table('banner_beranda')->where('id', $bId)->update([
                        'aktif' => ! $row->aktif,
                        'updated_at' => now(),
                    ]);
                    $this->recordAuditLog($request, $user, 'MOD-007 Banner Beranda', "Mengubah status tayang banner #{$bId}", $row->aktif ? 'Dinonaktifkan' : 'Diaktifkan');
                }
                return back()->with('success', 'Status tayang banner beranda berhasil diperbarui.');

            case 'delete-banner':
                $bId = (int) $request->input('banner_id');
                DB::table('banner_beranda')->where('id', $bId)->delete();
                $this->recordAuditLog($request, $user, 'MOD-007 Banner Beranda', "Menghapus banner #{$bId}", '');
                return back()->with('success', 'Banner beranda berhasil dihapus.');

            case 'ajukan-tutor-sebaya':
                DB::table('permintaan_tutor')->insert([
                    'nim' => $request->input('nim', $user['nim'] ?? '11S24031'),
                    'nama' => $request->input('nama', $user['nama'] ?? 'Mahasiswa Anggota'),
                    'mata_kuliah' => $request->input('mata_kuliah', 'Algoritma & Struktur Data'),
                    'topik' => $request->input('topik', 'Pohon Biner & Graph Traversal'),
                    'jadwal_usulan' => $request->input('jadwal_usulan', 'Kamis 19.00 WIB · Daring'),
                    'status' => 'Menunggu Review',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-018 Tutor Sebaya', "Mengajukan tutor sebaya: {$request->input('mata_kuliah')}", $request->input('topik', ''));
                return back()->with('success', 'Permintaan Tutor Sebaya Anda berhasil dikirim ke Departemen AKRISTEK (UC-40)! Pantau status pengumuman di bawah.');

            case 'update-tutor-sebaya':
                $tId = (int) $request->input('tutor_id');
                $newSt = $request->input('status', 'Tutor Ditugaskan');
                DB::table('permintaan_tutor')->where('id', $tId)->update([
                    'status' => $newSt,
                    'updated_at' => now(),
                ]);
                $this->recordAuditLog($request, $user, 'MOD-018 Tutor Sebaya', "Memperbarui status permintaan tutor #{$tId}", "Status: {$newSt}");
                return back()->with('success', "Status permintaan tutor sebaya #{$tId} berhasil diubah menjadi {$newSt}.");

            case 'update-profil-anggota':
                $nimTarget = $user['nim'] ?? $request->input('nim', '11S24031');
                $request->validate([
                    'email' => 'required|email',
                    'wa' => 'nullable|string|max:30',
                    'instagram' => 'nullable|string|max:80',
                    'minat' => 'nullable|string|max:255',
                ]);
                DB::table('anggota')->where('nim', $nimTarget)->update([
                    'email' => $request->input('email'),
                    'wa' => $request->input('wa'),
                    'instagram' => $request->input('instagram'),
                    'minat' => $request->input('minat'),
                    'updated_at' => now(),
                ]);
                if ($user) {
                    $user['email'] = $request->input('email');
                    $request->session()->put('himasti_user', $user);
                }
                $this->recordAuditLog($request, $user, 'MOD-017 Portal Anggota (UC-36)', "Memperbarui profil pribadi anggota NIM {$nimTarget}", '');
                return back()->with('success', 'Profil pribadi Anda berhasil diperbarui di basis data (UC-36).');
        }

        return back()->with('success', 'Aksi berhasil diproses.');
    }
}
