<?php
namespace Tests\Unit\Models;

use App\Models\AkunPengurus;
use Tests\TestCase;

class AkunPengurusRoleTest extends TestCase
{
    public function test_enam_role_memiliki_hak_kelola_sesuai_aturannya(): void
    {
        $roleDanModul = [
            'Super Admin' => 'akun_pengurus',
            'BPH' => 'hasil_rapat',
            'Bendahara' => 'keuangan',
            'Ketua Divisi' => 'proker',
            'MPH' => 'aspirasi',
            'Panitia Pemira' => 'pemira',
        ];

        foreach ($roleDanModul as $role => $modul) {
            $akun = new AkunPengurus();
            $akun->peran = $role;
            $akun->status = 'Aktif';

            $this->assertTrue(
                $akun->bolehKelola($modul),
                "Role {$role} seharusnya dapat mengelola modul {$modul}."
            );
        }
    }
}