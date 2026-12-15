<?php
namespace Tests\Unit\Models;

use App\Models\AkunPengurus;
use Tests\TestCase;

class AkunPengurusBolehAksesTest extends TestCase
{
    public function test_akun_aktif_dapat_mengakses_modul_yang_diizinkan(): void
    {
        $akun = new AkunPengurus();
        $akun->peran = 'BPH';
        $akun->status = 'Aktif';

        $this->assertTrue(
            $akun->bolehAkses('dashboard'),
            'Akun aktif seharusnya dapat mengakses modul dashboard.'
        );
    }

    public function test_akun_nonaktif_tidak_dapat_mengakses_modul(): void
    {
        $akun = new AkunPengurus();
        $akun->peran = 'BPH';
        $akun->status = 'Nonaktif';

        $this->assertFalse(
            $akun->bolehAkses('dashboard'),
            'Akun nonaktif tidak boleh mengakses modul dashboard.'
        );
    }

    public function test_modul_yang_tidak_terdaftar_ditolak(): void
    {
        $akun = new AkunPengurus();
        $akun->peran = 'BPH';
        $akun->status = 'Aktif';

        $this->assertFalse(
            $akun->bolehAkses('modul_tidak_dikenal'),
            'Modul yang tidak terdaftar tidak boleh diakses.'
        );
    }
}