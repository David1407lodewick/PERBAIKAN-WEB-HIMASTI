<?php
namespace Tests\Unit\Models;

use App\Models\AkunPengurus;
use Tests\TestCase;

class AkunPengurusHakLihatKelolaTest extends TestCase
{
    public function test_ketua_divisi_aktif_boleh_melihat_tetapi_tidak_boleh_mengelola_keuangan(): void
    {
        $akun = new AkunPengurus();

        $akun->status = 'Aktif';
        $akun->peran = 'Ketua Divisi';

        $this->assertTrue(
            $akun->bolehAkses('keuangan'),
            'Ketua Divisi aktif seharusnya boleh melihat modul keuangan.'
        );

        $this->assertFalse(
            $akun->bolehKelola('keuangan'),
            'Ketua Divisi seharusnya tidak boleh mengelola modul keuangan.'
        );
    }
}