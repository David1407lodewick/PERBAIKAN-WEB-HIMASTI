<?php
namespace Tests\Unit\Models;

use App\Models\AkunPengurus;
use Tests\TestCase;

class AkunPengurusTanpaPermissionTest extends TestCase
{
    public function test_role_tidak_memiliki_hak_kelola_modul_keuangan(): void
    {
        $akun = new AkunPengurus();
        $akun->peran = 'Ketua Divisi';
        $akun->status = 'Aktif';

        $this->assertFalse(
            $akun->bolehKelola('keuangan'),
            'Ketua Divisi tidak boleh mengelola modul keuangan.'
        );
    }
}