<?php
namespace Tests\Unit\Models;

use App\Models\AkunPengurus;
use Tests\TestCase;

class AkunPengurusDenganPermissionTest extends TestCase
{
    public function test_role_dengan_permission_dapat_mengelola_modul(): void
    {
        $akun = new AkunPengurus();
        $akun->peran = 'Bendahara';
        $akun->status = 'Aktif';

        $this->assertTrue(
            $akun->bolehKelola('keuangan'),
            'Bendahara aktif seharusnya dapat mengelola modul keuangan.'
        );
    }
}