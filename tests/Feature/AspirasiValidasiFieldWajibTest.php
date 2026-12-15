<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Aspirasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AspirasiValidasiFieldWajibTest extends TestCase
{
    use RefreshDatabase;

    private function buatAnggota(): Anggota
    {
        return Anggota::create([
            'nim' => '11S24001',
            'nama' => 'Anggota Pengujian',
            'angkatan' => 2024,
            'program_studi' => 'Informatika',
            'email' => 'anggota.test@example.com',
            'status' => 'Aktif',
        ]);
    }

    public function test_data_aspirasi_lengkap_berhasil_disimpan(): void
    {
        $anggota = $this->buatAnggota();

        $response = $this
            ->withSession(['anggota_id' => $anggota->id])
            ->from('/portal/aspirasi')
            ->post(route('portal.aspirasi.kirim'), [
                'kategori' => 'Akademik',
                'judul' => 'Pengujian aspirasi',
                'isi' => 'Isi aspirasi untuk pengujian.',
                'anonim' => false,
            ]);

        $response->assertRedirect('/portal/aspirasi');

        $this->assertDatabaseHas('aspirasi', [
            'anggota_id' => $anggota->id,
            'kategori' => 'Akademik',
            'judul' => 'Pengujian aspirasi',
            'isi' => 'Isi aspirasi untuk pengujian.',
        ]);
    }

    public function test_field_wajib_kosong_ditolak(): void
    {
        $anggota = $this->buatAnggota();

        $dataValid = [
            'kategori' => 'Akademik',
            'judul' => 'Pengujian aspirasi',
            'isi' => 'Isi aspirasi untuk pengujian.',
        ];

        foreach (['kategori', 'judul', 'isi'] as $field) {
            $data = $dataValid;
            $data[$field] = '';

            $response = $this
                ->withSession(['anggota_id' => $anggota->id])
                ->from('/portal/aspirasi')
                ->post(route('portal.aspirasi.kirim'), $data);

            $response->assertSessionHasErrors($field);
        }

        $this->assertDatabaseCount('aspirasi', 0);
    }
    public function test_isi_aspirasi_yang_hanya_berisi_spasi_ditolak(): void
    {
        $anggota = $this->buatAnggota();

        $response = $this
            ->withSession(['anggota_id' => $anggota->id])
            ->from('/portal/aspirasi')
            ->post(route('portal.aspirasi.kirim'), [
                'kategori' => 'Akademik',
                'judul' => 'Pengujian whitespace',
                'isi' => '     ',
            ]);

        $response->assertSessionHasErrors('isi');

        $this->assertDatabaseCount('aspirasi', 0);
    }
}//add test 
//tresttt again 