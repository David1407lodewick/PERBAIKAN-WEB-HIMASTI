<?php

namespace App\Console\Commands;

use App\Services\Sdi\AnggotaSyncService;
use App\Services\Sdi\ServiceUsersException;
use Illuminate\Console\Command;

class SyncAnggotaSdiCommand extends Command
{
    protected $signature = 'himasti:sync-anggota
        {--token= : Token Bearer Service Users / OIDC JWT (opsional, default USERS_SERVICE_TOKEN di .env)}
        {--angkatan= : Filter angkatan tertentu, misal 2024}
        {--prodi-ids= : Daftar cisProdiIds dipisah koma (override .env)}
        {--no-alumni : Lewati penarikan data alumni}';

    protected $description = 'Sinkronkan daftar Anggota & Alumni S1 Informatika HIMASTI dari Service Users API IT Del.';

    public function handle(AnggotaSyncService $syncService): int
    {
        $token = trim((string) ($this->option('token') ?: config('services.users_service.token', '')));
        if ($token === '') {
            $this->error('Token belum tersedia. Isi USERS_SERVICE_TOKEN di .env, berikan --token=..., atau lakukan sinkronisasi melalui /admin/anggota setelah menghubungkan akun SDI.');
            return self::FAILURE;
        }

        $prodiOpt = trim((string) ($this->option('prodi-ids') ?? ''));
        $prodiIds = $prodiOpt !== ''
            ? array_values(array_filter(array_map('trim', explode(',', $prodiOpt))))
            : [];

        $options = [
            'angkatan' => $this->option('angkatan'),
            'include_alumni' => ! (bool) $this->option('no-alumni'),
            'prodi_ids' => $prodiIds,
        ];

        $this->info('Menarik data mahasiswa & alumni S1 Informatika dari Service Users API IT Del...');

        try {
            $result = $syncService->syncFromServiceUsers($token, $options);
        } catch (ServiceUsersException $e) {
            $this->error('Gagal sinkronisasi (' . $e->getApiStatus() . ' HTTP ' . $e->getCode() . '): ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->table(
            ['Metrik', 'Jumlah'],
            [
                ['Data diambil dari SDI', $result['fetched']],
                ['Lolos filter S1 Informatika', $result['filtered_informatika']],
                ['Anggota baru ditambahkan', $result['created']],
                ['Anggota diperbarui', $result['updated']],
                ['Dilewati (non-Informatika)', $result['skipped_non_informatika']],
                ['Dilewati (NIM tidak lengkap)', $result['skipped_invalid']],
                ['Total Aktif (DB)', $result['status_counts']['Aktif'] ?? 0],
                ['Total Tidak Aktif (DB)', $result['status_counts']['Tidak Aktif'] ?? 0],
                ['Total Alumni (DB)', $result['status_counts']['Alumni'] ?? 0],
            ]
        );

        foreach ($result['warnings'] as $warning) {
            $this->warn($warning);
        }

        $this->info('Sinkronisasi anggota HIMASTI selesai.');
        return self::SUCCESS;
    }
}
