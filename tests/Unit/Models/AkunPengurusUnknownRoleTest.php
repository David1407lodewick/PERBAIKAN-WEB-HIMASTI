<?php
namespace Tests\Unit\Models;

use App\Models\AkunPengurus;
use Tests\TestCase;

class AkunPengurusUnknownRoleTest extends TestCase
{
    public function test_role_tidak_dikenal_tidak_mendapatkan_hak_kelola(): void
    {
        $akun = new AkunPengurus();
        $akun->peran = 'Role Tidak Dikenal';
        $akun->status = 'Aktif';

        $this->assertFalse(
            $akun->bolehKelola('keuangan'),
            'Role tidak dikenal tidak boleh mengelola modul keuangan.'
        );

        $this->assertFalse(
            $akun->bolehKelola('modul_tidak_dikenal'),
            'Role tidak dikenal tidak boleh mengelola modul yang tidak terdaftar.'
        );
    }
}