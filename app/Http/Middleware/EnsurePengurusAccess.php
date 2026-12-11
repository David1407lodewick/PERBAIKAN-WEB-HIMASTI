<?php

namespace App\Http\Middleware;

use App\Models\AkunPengurus;
use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Penegakan RBAC Server-Side untuk seluruh rute Panel Pengurus.
 */
class EnsurePengurusAccess
{
    public function handle(Request $request, Closure $next, ?string $modul = null): Response
    {
        $akunId = $request->session()->get('pengurus_id');
        if (! $akunId) {
            return redirect()->route('login', ['tab' => 'pengurus'])
                ->with('error', 'Silakan masuk menggunakan Akun Pengurus untuk mengakses Panel Pengurus.');
        }

        $akun = AkunPengurus::with('divisi')->find($akunId);
        if (! $akun || $akun->status !== 'Aktif') {
            $request->session()->forget('pengurus_id');
            return redirect()->route('auth.session_expired');
        }

        if ($modul !== null && ! $akun->bolehAkses($modul)) {
            return Inertia::render('himasti/Auth/Forbidden', [
                'pesan' => 'Peran Anda (' . $akun->peran . ') tidak memiliki hak akses ke modul ini.',
            ])->toResponse($request)->setStatusCode(403);
        }

        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            if ($modul !== null && ! $akun->bolehKelola($modul)) {
                return Inertia::render('himasti/Auth/Forbidden', [
                    'pesan' => 'Peran Anda (' . $akun->peran . ') hanya memiliki akses lihat (hanya baca) pada modul ini.',
                ])->toResponse($request)->setStatusCode(403);
            }
        }

        $request->attributes->set('pengurus', $akun);

        return $next($request);
    }
}
