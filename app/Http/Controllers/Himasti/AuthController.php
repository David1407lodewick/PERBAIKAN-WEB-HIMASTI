<?php

namespace App\Http\Controllers\Himasti;

use App\Http\Controllers\Controller;
use App\Models\AkunPengurus;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AuthController extends Controller
{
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
        ]);
    }

    public function loginAnggota(Request $request)
    {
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
        $request->session()->forget(['anggota_id', 'pengurus_id']);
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
        ]);
    }

    public function showForbidden(Request $request)
    {
        return Inertia::render('himasti/Auth/Forbidden', [
            'pesan' => 'Anda tidak memiliki izin untuk mengakses halaman atau modul ini.',
        ])->toResponse($request)->setStatusCode(403);
    }
}
