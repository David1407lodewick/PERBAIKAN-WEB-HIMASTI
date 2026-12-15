<?php
namespace Tests\Unit\Models;

use App\Models\Aspirasi;
use Tests\TestCase;

class AspirasiNamaPengirimTest extends TestCase
{
    public function test_aspirasi_nonanonim_menampilkan_nama_dan_nim_anggota(): void
    {
        $aspirasi = new Aspirasi();

        $aspirasi->anonim = false;

        $anggota = new \stdClass();
        $anggota->nama = 'David Simbolon';
        $anggota->nim = '11S24001';

        $aspirasi->setRelation('anggota', $anggota);

        $this->assertSame(
            'David Simbolon (11S24001)',
            $aspirasi->namaPengirimAman()
        );
    }

    public function test_aspirasi_nonanonim_tanpa_relasi_menampilkan_label_anggota(): void
    {
        $aspirasi = new Aspirasi();

        $aspirasi->anonim = false;
        $aspirasi->setRelation('anggota', null);

        $this->assertSame(
            'Anggota',
            $aspirasi->namaPengirimAman()
        );
    }
}