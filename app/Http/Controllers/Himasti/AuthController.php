<?php

namespace App\Http\Controllers\Himasti;

use App\Http\Controllers\Controller;
use App\Models\AkunPengurus;
use App\Models\Anggota;
use App\Services\Sdi\AnggotaSyncService;
use App\Services\Sdi\OidcService;
use App\Services\Sdi\ServiceUsersClient;
use App\Services\Sdi\ServiceUsersException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function __construct(
        private OidcService $oidcService,
        private ServiceUsersClient $usersClient,
        private AnggotaSyncService $anggotaSyncService,
    ) {}

    private const SDI_DIRECTORY = [
        '11S24031' => ['nama' => 'Erwin Juliandi Manurung', 'angkatan' => 2024, 'program_studi' => 'Informatika', 'email' => 'ifs24031@students.del.ac.id'],
        '11S24012' => ['nama' => 'Johan Christian Simanjuntak', 'angkatan' => 2024, 'program_studi' => 'Informatika', 'email' => 'ifs24012@students.del.ac.id'],
        '11S24019' => ['nama' => 'Yohana Grace Sihombing', 'angkatan' => 2024, 'program_studi' => 'Informatika', 'email' => 'ifs24019@students.del.ac.id'],
        '11S23005' => ['nama' => 'Dian Pratiwi Hutagalung', 'angkatan' => 2023, 'program_studi' => 'Informatika', 'email' => 'ifs23005@students.del.ac.id'],
        '11S23018' => ['nama' => 'Leona Natalia Tambunan', 'angkatan' => 2023, 'program_studi' => 'Informatika', 'email' => 'ifs23018@students.del.ac.id'],
        '11S22011' => ['nama' => 'David Parulian Napitupulu', 'angkatan' => 2022, 'program_studi' => 'Informatika', 'email' => 'ifs22011@students.del.ac.id'],
        '12S24001' => ['nama' => 'Togar Simbolon', 'angkatan' => 2024, 'program_studi' => 'Sistem Informasi', 'email' => 'iss24001@students.del.ac.id'],
        '14S24002' => ['nama' => 'Maruli Nababan', 'angkatan' => 2024, 'program_studi' => 'Teknik Elektro', 'email' => 'els24002@students.del.ac.id'],
    ];

    public function showLogin(Request $request)
    {
        $tab = $request->query('tab', 'anggota');
        return Inertia::render('himasti/Auth/Login', [
            'activeTab' => in_array($tab, ['anggota', 'pengurus'], true) ? $tab : 'anggota',
            'state' => 'normal',
            'sisaPercobaan' => null,
            'sisaMenit' => null,
            'errorMsg' => null,
            'oidcEnabled' => $this->oidcService->isEnabled(),
        ]);
    }

    public function redirectOpenId(Request $request)
    {
        if (! $this->oidcService->isConfigured()) {
            return redirect()->route('login', ['tab' => 'anggota'])
                ->with('error', 'Autentikasi OpenID Connect SDI IT Del belum aktif atau belum dikonfigurasi pada server.');
        }

        try {
            $redirectUri = trim((string) config('services.oidc.redirect_uri', '')) ?: route('sso.callback');
            $authPayload = $this->oidcService->createAuthSessionPayload($redirectUri);
            $authorizeUrl = $this->oidcService->buildAuthorizationUrl($authPayload);

            $request->session()->put('oidc_auth', [
                'state' => $authPayload['state'],
                'nonce' => $authPayload['nonce'],
                'code_verifier' => $authPayload['code_verifier'],
                'redirect_uri' => $authPayload['redirect_uri'],
                'created_at' => time(),
            ]);
            // Pastikan sesi PKCE/state tersimpan sebelum 302 redirect ke IdP
            $request->session()->save();

            return redirect()->away($authorizeUrl);
        } catch (\Throwable $e) {
            Log::warning('OIDC redirect failed', ['reason' => $e->getMessage()]);
            return redirect()->route('login', ['tab' => 'anggota'])
                ->with('error', 'Tidak dapat memulai login SDI IT Del: ' . $e->getMessage());
        }
    }

    public function callbackOpenId(Request $request)
    {
        // Ambil & langsung hapus state/nonce/code_verifier dari session (sekali pakai)
        $oidcSession = $request->session()->pull('oidc_auth');
        $request->session()->save();

        $intent = is_array($oidcSession) ? (string) ($oidcSession['intent'] ?? 'login') : 'login';
        $errorRedirectRoute = $intent === 'admin_sync' ? 'admin.anggota' : 'login';
        $errorRedirectParams = $intent === 'admin_sync' ? [] : ['tab' => 'anggota'];

        $error = trim((string) $request->query('error', ''));
        if ($error !== '') {
            $desc = trim((string) $request->query('error_description', ''));
            return redirect()->route($errorRedirectRoute, $errorRedirectParams)
                ->with('error', 'Login SDI IT Del dibatalkan atau gagal: ' . ($desc !== '' ? $desc : $error));
        }

        $queryState = (string) $request->query('state', '');
        $code = trim((string) $request->query('code', ''));

        if (
            ! is_array($oidcSession)
            || empty($oidcSession['state'])
            || empty($oidcSession['nonce'])
            || empty($oidcSession['code_verifier'])
            || empty($oidcSession['redirect_uri'])
            || $queryState === ''
            || ! hash_equals((string) $oidcSession['state'], $queryState)
            || (time() - (int) ($oidcSession['created_at'] ?? 0)) > 900
        ) {
            return redirect()->route($errorRedirectRoute, $errorRedirectParams)
                ->with('error', 'Sesi autentikasi SDI tidak valid atau sudah kedaluwarsa. Silakan ulangi proses masuk.');
        }

        if ($code === '') {
            return redirect()->route($errorRedirectRoute, $errorRedirectParams)
                ->with('error', 'Kode otorisasi OIDC tidak ditemukan pada respons callback SDI.');
        }

        try {
            $tokens = $this->oidcService->exchangeCodeForToken(
                $code,
                (string) $oidcSession['code_verifier'],
                (string) $oidcSession['redirect_uri']
            );

            $idClaims = $this->oidcService->validateIdToken(
                (string) $tokens['id_token'],
                (string) $oidcSession['nonce']
            );

            $accessToken = trim((string) ($tokens['access_token'] ?? ''));

            if ($intent === 'admin_sync') {
                return $this->handleAdminSyncCallback($request, $oidcSession, $accessToken);
            }

            $userInfo = $accessToken !== '' ? $this->oidcService->fetchUserInfo($accessToken) : [];

            $serviceUser = [];
            if ($accessToken !== '') {
                try {
                    $serviceUser = $this->usersClient->me($accessToken);
                } catch (\Throwable $e) {
                    Log::info('Service Users /users/me unavailable during OIDC callback, falling back', [
                        'reason' => $e->getMessage(),
                    ]);
                }
            }

            if ($serviceUser === [] && $this->usersClient->hasServiceToken()) {
                $lookupIdentifier = (string) ($userInfo['nim']
                    ?? $idClaims['nim']
                    ?? $userInfo['preferred_username']
                    ?? $idClaims['preferred_username']
                    ?? $idClaims['sub']
                    ?? '');
                if (trim($lookupIdentifier) !== '') {
                    try {
                        $serviceUser = $this->usersClient->scanIdentifier($lookupIdentifier) ?? [];
                    } catch (\Throwable $e) {
                        Log::info('Service Users scanIdentifier fallback skipped', ['reason' => $e->getMessage()]);
                    }
                }
            }

            $email = mb_strtolower(trim((string) (
                $serviceUser['email']
                ?? $userInfo['email']
                ?? $idClaims['email']
                ?? ''
            )));

            $username = trim((string) (
                $serviceUser['username']
                ?? $userInfo['preferred_username']
                ?? $userInfo['username']
                ?? $idClaims['preferred_username']
                ?? $idClaims['username']
                ?? ($email !== '' ? explode('@', $email)[0] : '')
            ));

            $aliasRaw = $serviceUser['alias'] ?? $userInfo['alias'] ?? $idClaims['alias'] ?? null;
            $alias = $aliasRaw !== null ? trim((string) $aliasRaw) : null;

            $nim = strtoupper(trim((string) (
                $serviceUser['nim']
                ?? $userInfo['nim']
                ?? $idClaims['nim']
                ?? ''
            )));

            if ($nim === '' && $email !== '') {
                $byEmail = Anggota::whereRaw('LOWER(email) = ?', [$email])->first();
                if ($byEmail) {
                    $nim = strtoupper(trim((string) $byEmail->nim));
                }
            }

            if ($nim === '' && preg_match('/^(11[A-Z]\d{4,}|\d{2}[A-Z]\d{4,})$/i', $username)) {
                $nim = strtoupper($username);
            }

            [$eligible, $rejectReason] = $this->anggotaSyncService->checkInformatikaEligibility(
                $idClaims,
                $userInfo,
                $serviceUser,
                $nim,
                $username,
                $alias
            );

            if (! $eligible) {
                return redirect()->route('login', ['tab' => 'anggota'])
                    ->with('error', $rejectReason);
            }

            if ($nim === '') {
                return redirect()->route('login', ['tab' => 'anggota'])
                    ->with('error', 'Data NIM tidak ditemukan pada akun SDI Anda sehingga akses ke Portal Anggota tidak dapat diproses.');
            }

            $nama = trim((string) (
                $serviceUser['name']
                ?? $userInfo['name']
                ?? $idClaims['name']
                ?? $username
                ?: $nim
            ));

            if ($email === '') {
                $email = strtolower($username !== '' ? $username : $nim) . '@students.del.ac.id';
            }

            $angkatan = $this->anggotaSyncService->resolveAngkatan($idClaims, $userInfo, $serviceUser, $nim);
            $sdiPhoto = trim((string) (
                $serviceUser['photo']
                ?? $userInfo['picture']
                ?? $userInfo['photo']
                ?? $idClaims['picture']
                ?? ''
            ));

            $anggota = Anggota::where('nim', $nim)->first();
            if (! $anggota && $email !== '') {
                $anggota = Anggota::whereRaw('LOWER(email) = ?', [$email])->first();
            }

            if ($anggota) {
                if (! $anggota->adalahAktif()) {
                    return redirect()->route('login', ['tab' => 'anggota'])
                        ->with('error', 'Akses Portal Anggota hanya diperuntukkan bagi Anggota berstatus Aktif. Status keanggotaan Anda saat ini: ' . $anggota->status . '.');
                }

                $updates = [
                    'nim' => $nim,
                    'nama' => $nama,
                    'angkatan' => $angkatan,
                    'program_studi' => 'Informatika',
                    'email' => $email,
                    'terakhir_login' => Carbon::now(),
                ];

                if ($this->anggotaSyncService->shouldSyncExternalPhoto($anggota->foto, $sdiPhoto)) {
                    $updates['foto'] = $sdiPhoto;
                }

                $anggota->update($updates);
            } else {
                $createData = [
                    'nim' => $nim,
                    'nama' => $nama,
                    'angkatan' => $angkatan,
                    'program_studi' => 'Informatika',
                    'email' => $email,
                    'status' => Anggota::STATUS_AKTIF,
                    'terakhir_login' => Carbon::now(),
                ];

                if ($this->anggotaSyncService->shouldSyncExternalPhoto(null, $sdiPhoto)) {
                    $createData['foto'] = $sdiPhoto;
                }

                $anggota = Anggota::create($createData);
            }

            $request->session()->regenerate();
            $request->session()->forget('pengurus_id');
            $request->session()->put('anggota_id', $anggota->id);
            if ($accessToken !== '') {
                $request->session()->put('oidc_access_token', $accessToken);
            }

            return redirect()->route('portal.dashboard')
                ->with('success', 'Selamat datang, ' . $anggota->nama . ' (' . $anggota->nim . ').');
        } catch (\Throwable $e) {
            Log::warning('OIDC callback failed', ['reason' => $e->getMessage()]);
            return redirect()->route('login', ['tab' => 'anggota'])
                ->with('error', $e->getMessage() ?: 'Autentikasi OpenID Connect SDI IT Del gagal.');
        }
    }

    public function loginAnggota(Request $request)
    {
        if ($this->oidcService->isEnabled()) {
            return redirect()->route('login', ['tab' => 'anggota'])
                ->with('error', 'Autentikasi anggota menggunakan OpenID Connect SDI IT Del. Silakan gunakan tombol "Masuk dengan Akun SDI IT Del".');
        }

        $data = $request->validate([
            'sdi_identifier' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'max:120'],
        ], [
            'sdi_identifier.required' => 'NIM atau email SDI wajib diisi.',
            'password.required' => 'Kata sandi SDI wajib diisi.',
        ]);

        $idRaw = trim($data['sdi_identifier']);
        $idUpper = strtoupper($idRaw);

        $sdiRecord = null;
        if (isset(self::SDI_DIRECTORY[$idUpper])) {
            $sdiRecord = array_merge(['nim' => $idUpper], self::SDI_DIRECTORY[$idUpper]);
        } else {
            foreach (self::SDI_DIRECTORY as $nim => $info) {
                if (strcasecmp($info['email'], $idRaw) === 0 || strcasecmp(explode('@', $info['email'])[0], $idRaw) === 0) {
                    $sdiRecord = array_merge(['nim' => $nim], $info);
                    break;
                }
            }
        }

        if (! $sdiRecord) {
            $existing = Anggota::where('nim', $idUpper)->orWhere('email', $idRaw)->first();
            if ($existing) {
                $sdiRecord = [
                    'nim' => $existing->nim,
                    'nama' => $existing->nama,
                    'angkatan' => $existing->angkatan,
                    'program_studi' => $existing->program_studi,
                    'email' => $existing->email,
                ];
            }
        }

        if (! $sdiRecord || ! in_array($data['password'], ['himasti123', 'sdi123', 'del123'], true)) {
            return redirect()->route('login', ['tab' => 'anggota'])
                ->withInput($request->only('sdi_identifier'))
                ->with('error', 'Akun SDI atau kata sandi tidak sesuai. Silakan periksa kembali data masuk Anda.');
        }

        if (strcasecmp($sdiRecord['program_studi'], 'Informatika') !== 0) {
            return redirect()->route('login', ['tab' => 'anggota'])
                ->withInput($request->only('sdi_identifier'))
                ->with('error', 'Akses ditolak: Portal Anggota HIMASTI hanya dapat diakses oleh mahasiswa Program Studi Informatika IT Del. Prodi terdeteksi: ' . $sdiRecord['program_studi'] . '.');
        }

        $anggota = Anggota::where('nim', $sdiRecord['nim'])->first();
        if ($anggota) {
            // Tugas 2: Anggota Tidak Aktif & Alumni tidak dapat memakai fitur khusus anggota aktif
            if (! $anggota->adalahAktif()) {
                return redirect()->route('login', ['tab' => 'anggota'])
                    ->withInput($request->only('sdi_identifier'))
                    ->with('error', 'Akses Portal Anggota hanya diperuntukkan bagi Anggota berstatus Aktif. Status keanggotaan Anda saat ini: ' . $anggota->status . '.');
            }
            $anggota->update([
                'nama' => $sdiRecord['nama'],
                'angkatan' => $sdiRecord['angkatan'],
                'program_studi' => 'Informatika',
                'email' => $sdiRecord['email'],
                'terakhir_login' => Carbon::now(),
            ]);
        } else {
            $anggota = Anggota::create([
                'nim' => $sdiRecord['nim'],
                'nama' => $sdiRecord['nama'],
                'angkatan' => $sdiRecord['angkatan'],
                'program_studi' => 'Informatika',
                'email' => $sdiRecord['email'],
                'status' => Anggota::STATUS_AKTIF,
                'terakhir_login' => Carbon::now(),
            ]);
        }

        $request->session()->regenerate();
        $request->session()->forget('pengurus_id');
        $request->session()->put('anggota_id', $anggota->id);

        return redirect()->route('portal.dashboard')
            ->with('success', 'Selamat datang, ' . $anggota->nama . ' (' . $anggota->nim . ').');
    }

    public function loginPengurus(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string', 'max:120'],
        ], [
            'username.required' => 'Username pengurus wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $akun = AkunPengurus::with('divisi')->where('username', trim($data['username']))->first();

        if (! $akun) {
            return Inertia::render('himasti/Auth/Login', [
                'activeTab' => 'pengurus',
                'state' => 'gagal',
                'sisaPercobaan' => 4,
                'sisaMenit' => null,
                'oldUsername' => $data['username'],
                'errorMsg' => 'Username atau kata sandi salah.',
                'oidcEnabled' => $this->oidcService->isEnabled(),
            ]);
        }

        if ($akun->status !== 'Aktif') {
            return Inertia::render('himasti/Auth/Login', [
                'activeTab' => 'pengurus',
                'state' => 'gagal',
                'sisaPercobaan' => null,
                'sisaMenit' => null,
                'oldUsername' => $data['username'],
                'errorMsg' => 'Akun pengurus Anda berstatus Nonaktif. Hubungi Super Admin atau BPH.',
                'oidcEnabled' => $this->oidcService->isEnabled(),
            ]);
        }

        if ($akun->sedangDikunci()) {
            return Inertia::render('himasti/Auth/Login', [
                'activeTab' => 'pengurus',
                'state' => 'dikunci',
                'sisaPercobaan' => 0,
                'sisaMenit' => $akun->sisaMenitKunci(),
                'oldUsername' => $data['username'],
                'errorMsg' => 'Akun Anda terkunci sementara selama ' . $akun->sisaMenitKunci() . ' menit karena 5 kali gagal login berturut-turut.',
                'oidcEnabled' => $this->oidcService->isEnabled(),
            ]);
        }

        if ($akun->dikunci_sampai !== null && $akun->dikunci_sampai->isPast()) {
            $akun->gagal_login = 0;
            $akun->dikunci_sampai = null;
        }

        if (! Hash::check($data['password'], $akun->password_hash)) {
            $akun->gagal_login = (int) $akun->gagal_login + 1;
            if ($akun->gagal_login >= 5) {
                $akun->dikunci_sampai = Carbon::now()->addMinutes(15);
                $akun->save();

                return Inertia::render('himasti/Auth/Login', [
                    'activeTab' => 'pengurus',
                    'state' => 'dikunci',
                    'sisaPercobaan' => 0,
                    'sisaMenit' => 15,
                    'oldUsername' => $data['username'],
                    'errorMsg' => 'Akun dikunci selama 15 menit setelah 5 kali percobaan login gagal.',
                    'oidcEnabled' => $this->oidcService->isEnabled(),
                ]);
            }

            $akun->save();
            $sisa = max(0, 5 - $akun->gagal_login);

            return Inertia::render('himasti/Auth/Login', [
                'activeTab' => 'pengurus',
                'state' => 'gagal',
                'sisaPercobaan' => $sisa,
                'sisaMenit' => null,
                'oldUsername' => $data['username'],
                'errorMsg' => "Username atau kata sandi salah. Sisa percobaan sebelum terkunci: {$sisa} dari 5.",
                'oidcEnabled' => $this->oidcService->isEnabled(),
            ]);
        }

        $akun->gagal_login = 0;
        $akun->dikunci_sampai = null;
        $akun->save();

        $request->session()->regenerate();
        $request->session()->put('pengurus_id', $akun->id);
        $akun->catatLog('Login dan Akun', 'Login Pengurus', "Login berhasil sebagai {$akun->peran} ({$akun->username}).");

        return redirect()->route('admin.dashboard')
            ->with('success', 'Berhasil masuk sebagai ' . $akun->nama . ' (' . $akun->peran . ').');
    }

    public function logout(Request $request)
    {
        if ($pid = $request->session()->get('pengurus_id')) {
            if ($akun = AkunPengurus::find($pid)) {
                $akun->catatLog('Login dan Akun', 'Logout Pengurus', "Pengurus {$akun->username} keluar dari sistem.");
            }
        }
        $request->session()->forget(['anggota_id', 'pengurus_id', 'oidc_access_token', 'oidc_auth']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Anda telah keluar dari sistem HIMASTI.');
    }

    public function showLoginGagal()
    {
        return Inertia::render('himasti/Auth/Login', [
            'activeTab' => 'pengurus',
            'state' => 'gagal',
            'sisaPercobaan' => 3,
            'sisaMenit' => null,
            'oldUsername' => '',
            'errorMsg' => 'Username atau kata sandi salah. Sisa percobaan sebelum akun terkunci: 3 dari 5.',
            'oidcEnabled' => $this->oidcService->isEnabled(),
        ]);
    }

    public function showLoginDikunci()
    {
        return Inertia::render('himasti/Auth/Login', [
            'activeTab' => 'pengurus',
            'state' => 'dikunci',
            'sisaPercobaan' => 0,
            'sisaMenit' => 15,
            'oldUsername' => '',
            'errorMsg' => 'Akun terkunci sementara selama 15 menit karena 5 kali percobaan login gagal berturut-turut.',
            'oidcEnabled' => $this->oidcService->isEnabled(),
        ]);
    }

    public function showSessionExpired()
    {
        return Inertia::render('himasti/Auth/Login', [
            'activeTab' => 'pengurus',
            'state' => 'expired',
            'sisaPercobaan' => null,
            'sisaMenit' => null,
            'oldUsername' => '',
            'errorMsg' => 'Sesi login Anda telah berakhir demi keamanan. Silakan masuk kembali untuk melanjutkan.',
            'oidcEnabled' => $this->oidcService->isEnabled(),
        ]);
    }

    public function showForbidden(Request $request)
    {
        return Inertia::render('himasti/Auth/Forbidden', [
            'pesan' => 'Anda tidak memiliki izin untuk mengakses halaman atau modul ini.',
        ])->toResponse($request)->setStatusCode(403);
    }

    /**
     * Tangani callback OIDC khusus untuk menghubungkan sesi SDI admin & menyinkronkan data anggota,
     * tanpa mengubah sesi login pengurus yang sedang aktif.
     *
     * @param array<string, mixed> $oidcSession
     */
    private function handleAdminSyncCallback(Request $request, array $oidcSession, string $accessToken)
    {
        $sessionPengurusId = (int) $request->session()->get('pengurus_id', 0);
        $expectedPengurusId = (int) ($oidcSession['pengurus_id'] ?? 0);

        $akun = $sessionPengurusId > 0 ? AkunPengurus::find($sessionPengurusId) : null;
        if (! $akun || $sessionPengurusId !== $expectedPengurusId || $akun->status !== 'Aktif' || ! $akun->bolehKelola('anggota')) {
            return redirect()->route('login', ['tab' => 'pengurus'])
                ->with('error', 'Sesi pengurus tidak valid atau tidak memiliki izin mengelola Data Anggota.');
        }

        if ($accessToken === '') {
            return redirect()->route('admin.anggota')
                ->with('error', 'Server SDI tidak mengembalikan access_token yang dapat digunakan untuk sinkronisasi.');
        }

        $request->session()->put('oidc_access_token', $accessToken);
        $request->session()->save();

        try {
            $result = $this->anggotaSyncService->syncFromServiceUsers($accessToken, [
                'angkatan' => $oidcSession['angkatan'] ?? null,
                'include_alumni' => (bool) ($oidcSession['include_alumni'] ?? true),
            ]);

            $akun->catatLog(
                'Data Anggota',
                'Sinkronisasi Anggota dari SDI',
                "Berhasil menyinkronkan {$result['filtered_informatika']} data S1 Informatika ({$result['created']} baru, {$result['updated']} diperbarui)."
            );

            $msg = "Akun SDI terhubung & sinkronisasi selesai: {$result['filtered_informatika']} anggota S1 Informatika diproses ({$result['created']} baru, {$result['updated']} diperbarui).";
            if (! empty($result['warnings'])) {
                $msg .= ' Catatan: ' . implode(' ', $result['warnings']);
            }

            return redirect()->route('admin.anggota')->with('success', $msg);
        } catch (ServiceUsersException $e) {
            if ($e->getCode() === 401) {
                $request->session()->forget('oidc_access_token');
            }
            return redirect()->route('admin.anggota')
                ->with('error', 'Akun SDI terhubung, namun penarikan data Service Users gagal: ' . $e->getMessage());
        }
    }
}
