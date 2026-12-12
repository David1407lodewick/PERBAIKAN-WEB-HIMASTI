<?php

namespace App\Http\Middleware;

use App\Models\AkunPengurus;
use App\Models\Anggota;
use App\Models\PengaturanSitus;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'site' => fn () => $this->resolveSite(),
            'contactSettings' => fn () => SiteSetting::allCached(),
            'currentAnggota' => fn () => $this->resolveAnggota($request),
            'currentPengurus' => fn () => $this->resolvePengurus($request),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'csrfToken' => fn () => csrf_token(),
            'appName' => config('app.name', 'Website HIMASTI IT Del'),
            'currentYear' => (int) date('Y'),
        ];
    }

    private function resolveSite(): array
    {
        try {
            if (Schema::hasTable('pengaturan_situs')) {
                $s = PengaturanSitus::aktif();
                return [
                    'nama_situs' => $s->nama_situs ?: 'HIMASTI IT Del',
                    'logo_url' => $s->image_url ?: asset('img/himasti-logo.png'),
                    'tentang' => $s->tentang,
                    'visi' => $s->visi,
                    'misi' => $s->misi,
                    'no_whatsapp_store' => $s->no_whatsapp_store,
                ];
            }
        } catch (\Throwable $e) {
            // fallback
        }

        return [
            'nama_situs' => 'HIMASTI IT Del',
            'logo_url' => asset('img/himasti-logo.png'),
            'tentang' => null,
            'visi' => null,
            'misi' => null,
            'no_whatsapp_store' => null,
        ];
    }

    private function resolveAnggota(Request $request): ?array
    {
        $id = $request->session()->get('anggota_id');
        if (! $id) {
            return null;
        }
        $a = Anggota::with('kelas')->find($id);
        if (! $a) {
            return null;
        }
        return [
            'id' => $a->id,
            'nim' => $a->nim,
            'nama' => $a->nama,
            'angkatan' => $a->angkatan,
            'kelas' => $a->kelas?->kode,
            'program_studi' => $a->program_studi,
            'email' => $a->email,
            'no_hp' => $a->no_hp,
            'bio' => $a->bio,
            'status' => $a->status ?? Anggota::STATUS_AKTIF,
            'image_url' => $a->image_url,
        ];
    }

    private function resolvePengurus(Request $request): ?array
    {
        $id = $request->session()->get('pengurus_id');
        if (! $id) {
            return null;
        }
        $p = AkunPengurus::with('divisi')->find($id);
        if (! $p || $p->status !== 'Aktif') {
            return null;
        }
        return [
            'id' => $p->id,
            'nama' => $p->nama,
            'username' => $p->username,
            'peran' => $p->peran,
            'divisi_id' => $p->divisi_id,
            'divisi_nama' => $p->divisi?->nama,
            'adalah_akademik' => $p->adalahKetuaDivisiPendidikan(),
            'allowed_modules' => $p->allowedModules(),
            'editable_modules' => $p->editableModules(),
        ];
    }
}
