<?php
namespace Tests\Unit\Models;

use App\Models\Aspirasi;
use Tests\TestCase;

class AspirasiAnonimTest extends TestCase
{
    public function test_aspirasi_anonim_menyembunyikan_identitas_pengirim(): void
    {
        $aspirasi = new Aspirasi();

        $aspirasi->anonim = true;

        $this->assertSame(
            'Anonim (Identitas Disembunyikan)',
            $aspirasi->namaPengirimAman()
        );
    }
}