<?php

namespace App\Http\Middleware;

use App\Models\Anggota;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memastikan pengguna login sebagai Anggota HIMASTI (Mahasiswa S1 Informatika berstatus Aktif).
 * Anggota berstatus Tidak Aktif atau Alumni tidak dapat mengakses layanan khusus anggota aktif.
 */
class EnsureAnggotaAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $anggotaId = $request->session()->get('anggota_id');
        if (! $anggotaId) {
            return redirect()->route('login', ['tab' => 'anggota'])
                ->with('error', 'Silakan masuk menggunakan Akun SDI Mahasiswa Informatika untuk mengakses Portal Anggota.');
        }

        $anggota = Anggota::with('kelas')->find($anggotaId);
        if (! $anggota || strcasecmp($anggota->program_studi, 'Informatika') !== 0) {
            $request->session()->forget('anggota_id');
            return redirect()->route('auth.session_expired');
        }

        if (! $anggota->adalahAktif()) {
            $request->session()->forget('anggota_id');
            return redirect()->route('login', ['tab' => 'anggota'])
                ->with('error', 'Akses Portal Anggota hanya tersedia untuk Anggota berstatus Aktif. Status keanggotaan Anda saat ini: ' . $anggota->status . '.');
        }

        $request->attributes->set('anggota', $anggota);

        return $next($request);
    }
}
