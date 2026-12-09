<?php

namespace Database\Seeders;

use App\Models\AkunPengurus;
use App\Models\Anggota;
use App\Models\Kelas;
use App\Models\PembayaranKasKelas;
use App\Models\PeriodeKas;
use App\Models\TransaksiKeuangan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class KasKelasSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Master 8 Kelas Resmi S1 Informatika
        $defaultKelas = [
            ['kode' => '11IF1', 'nama' => 'Kelas 11IF1', 'angkatan' => 2025, 'urutan' => 1],
            ['kode' => '11IF2', 'nama' => 'Kelas 11IF2', 'angkatan' => 2025, 'urutan' => 2],
            ['kode' => '12IF1', 'nama' => 'Kelas 12IF1', 'angkatan' => 2024, 'urutan' => 3],
            ['kode' => '12IF2', 'nama' => 'Kelas 12IF2', 'angkatan' => 2024, 'urutan' => 4],
            ['kode' => '13IF1', 'nama' => 'Kelas 13IF1', 'angkatan' => 2023, 'urutan' => 5],
            ['kode' => '13IF2', 'nama' => 'Kelas 13IF2', 'angkatan' => 2023, 'urutan' => 6],
            ['kode' => '14IF1', 'nama' => 'Kelas 14IF1', 'angkatan' => 2022, 'urutan' => 7],
            ['kode' => '14IF2', 'nama' => 'Kelas 14IF2', 'angkatan' => 2022, 'urutan' => 8],
        ];

        $kelasMap = [];
        foreach ($defaultKelas as $k) {
            $kelas = Kelas::updateOrCreate(
                ['kode' => $k['kode']],
                ['nama' => $k['nama'], 'angkatan' => $k['angkatan'], 'aktif' => true, 'urutan' => $k['urutan']]
            );
            $kelasMap[$k['kode']] = $kelas;
        }

        // 2. Pastikan anggota terdaftar terhubung ke kelas + contoh status Aktif, Tidak Aktif, Alumni
        $assignKelas = [
            '11S24031' => ['kelas' => '12IF1', 'status' => Anggota::STATUS_AKTIF],
            '11S24012' => ['kelas' => '12IF1', 'status' => Anggota::STATUS_AKTIF],
            '11S24019' => ['kelas' => '12IF2', 'status' => Anggota::STATUS_AKTIF],
            '11S23005' => ['kelas' => '13IF1', 'status' => Anggota::STATUS_AKTIF],
            '11S23018' => ['kelas' => '13IF2', 'status' => Anggota::STATUS_AKTIF],
            '11S22011' => ['kelas' => '14IF1', 'status' => Anggota::STATUS_AKTIF],
        ];

        foreach ($assignKelas as $nim => $cfg) {
            Anggota::where('nim', $nim)->update([
                'kelas_id' => $kelasMap[$cfg['kelas']]->id ?? null,
                'status' => $cfg['status'],
            ]);
        }

        // Tambah contoh anggota berstatus Alumni dan Tidak Aktif agar filter publik & admin langsung terlihat
        Anggota::updateOrCreate(
            ['nim' => '11S20004'],
            [
                'nama' => 'Daniel Hasibuan',
                'angkatan' => 2020,
                'kelas_id' => null,
                'program_studi' => 'Informatika',
                'email' => 'ifs20004@students.del.ac.id',
                'no_hp' => '081264012004',
                'bio' => 'Alumni S1 Informatika IT Del angkatan 2020, Software Engineer.',
                'status' => Anggota::STATUS_ALUMNI,
            ]
        );

        Anggota::updateOrCreate(
            ['nim' => '11S21015'],
            [
                'nama' => 'Martha Simorangkir',
                'angkatan' => 2021,
                'kelas_id' => null,
                'program_studi' => 'Informatika',
                'email' => 'ifs21015@students.del.ac.id',
                'no_hp' => '081264012115',
                'bio' => 'Alumni S1 Informatika IT Del angkatan 2021.',
                'status' => Anggota::STATUS_ALUMNI,
            ]
        );

        Anggota::updateOrCreate(
            ['nim' => '11S22029'],
            [
                'nama' => 'Reinhard Lumbanraja',
                'angkatan' => 2022,
                'kelas_id' => $kelasMap['14IF2']->id ?? null,
                'program_studi' => 'Informatika',
                'email' => 'ifs22029@students.del.ac.id',
                'no_hp' => '081264012229',
                'bio' => 'Sedang cuti akademik.',
                'status' => Anggota::STATUS_TIDAK_AKTIF,
            ]
        );

        // 3. Seed 3 Periode Kas Bulanan contoh (September, Oktober, November 2026) — Desember 2026 disiapkan kosong untuk demo/uji Bendahara
        $bendahara = AkunPengurus::where('peran', 'Bendahara')->first()
            ?? AkunPengurus::first();

        $samplePeriods = [
            ['nama' => 'September 2026', 'bulan' => 9, 'tahun' => 2026, 'nominal' => 100000, 'tenggat' => '2026-09-25', 'paid' => ['11IF1', '11IF2', '12IF1', '12IF2', '13IF1', '13IF2', '14IF1', '14IF2']],
            ['nama' => 'Oktober 2026', 'bulan' => 10, 'tahun' => 2026, 'nominal' => 100000, 'tenggat' => '2026-10-25', 'paid' => ['11IF1', '11IF2', '12IF1', '12IF2', '13IF1', '14IF1']],
            ['nama' => 'November 2026', 'bulan' => 11, 'tahun' => 2026, 'nominal' => 100000, 'tenggat' => '2026-11-25', 'paid' => ['11IF1', '12IF1', '12IF2', '13IF2', '14IF2']],
        ];

        foreach ($samplePeriods as $sp) {
            $periode = PeriodeKas::firstOrCreate(
                ['bulan' => $sp['bulan'], 'tahun' => $sp['tahun']],
                [
                    'nama' => $sp['nama'],
                    'nominal_per_kelas' => $sp['nominal'],
                    'tenggat_bayar' => $sp['tenggat'],
                ]
            );

            foreach ($kelasMap as $kode => $kelas) {
                $existing = PembayaranKasKelas::where('periode_kas_id', $periode->id)
                    ->where('kelas_id', $kelas->id)
                    ->first();

                if ($existing) {
                    continue;
                }

                $isPaid = in_array($kode, $sp['paid'], true);
                $trxId = null;
                $tglBayar = null;

                if ($isPaid && $bendahara) {
                    $tglBayar = Carbon::create($sp['tahun'], $sp['bulan'], min(20, 8 + $kelas->urutan))->toDateString();
                    $trx = TransaksiKeuangan::create([
                        'tanggal' => $tglBayar,
                        'jenis' => 'Pemasukan',
                        'kategori' => 'Uang Kas',
                        'nominal' => $sp['nominal'],
                        'keterangan' => "Kas {$kode} – {$sp['nama']}",
                        'bukti' => null,
                        'dicatat_oleh' => $bendahara->id,
                    ]);
                    $trxId = $trx->id;
                }

                PembayaranKasKelas::create([
                    'periode_kas_id' => $periode->id,
                    'kelas_id' => $kelas->id,
                    'status' => $isPaid ? PembayaranKasKelas::STATUS_SUDAH : PembayaranKasKelas::STATUS_BELUM,
                    'tanggal_bayar' => $tglBayar,
                    'nominal' => $isPaid ? $sp['nominal'] : 0,
                    'catatan' => $isPaid ? 'Pembayaran kas kelas diterima bendahara' : null,
                    'transaksi_keuangan_id' => $trxId,
                    'dicatat_oleh' => $isPaid ? $bendahara?->id : null,
                ]);
            }
        }
    }
}
