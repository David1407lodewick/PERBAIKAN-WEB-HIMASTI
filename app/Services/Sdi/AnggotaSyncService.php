<?php

namespace App\Services\Sdi;

use App\Models\Anggota;
use Illuminate\Support\Facades\DB;

/**
 * Layanan sinkronisasi data Anggota HIMASTI (khusus S1 Informatika)
 * dari Service Users API IT Del ke tabel lokal `anggota`.
 */
class AnggotaSyncService
{
    public function __construct(
        private ServiceUsersClient $usersClient,
    ) {}

    /**
     * Tarik daftar mahasiswa & alumni S1 Informatika dari Service Users API,
     * lalu simpan/perbarui ke tabel `anggota` tanpa merusak status `Tidak Aktif`
     * maupun pembagian kelas lokal.
     *
     * @param array{angkatan?: int|string|null, include_alumni?: bool, search?: string|null, prodi_ids?: array<int, string>} $options
     * @return array{
     *     fetched: int,
     *     filtered_informatika: int,
     *     created: int,
     *     updated: int,
     *     skipped_non_informatika: int,
     *     skipped_invalid: int,
     *     status_counts: array{Aktif: int, 'Tidak Aktif': int, Alumni: int},
     *     warnings: array<int, string>
     * }
     */
    public function syncFromServiceUsers(string $token, array $options = []): array
    {
        $angkatanFilter = isset($options['angkatan']) && trim((string) $options['angkatan']) !== ''
            ? trim((string) $options['angkatan'])
            : null;
        $includeAlumni = array_key_exists('include_alumni', $options) ? (bool) $options['include_alumni'] : true;
        $search = isset($options['search']) && trim((string) $options['search']) !== ''
            ? trim((string) $options['search'])
            : null;
        $prodiIds = $options['prodi_ids'] ?? null;

        $recordsByNim = [];
        $fetchedTotal = 0;
        $skippedNonInformatika = 0;
        $skippedInvalid = 0;
        $warnings = [];

        $mahasiswaOk = false;
        $alumniOk = false;
        $lastMahasiswaError = null;

        // 1. Ambil seluruh mahasiswa aktif/terdaftar (pagination)
        $page = 1;
        $perPage = 100;
        $maxPages = 50;

        try {
            do {
                $filters = [
                    'page' => $page,
                    'perPage' => $perPage,
                ];
                if ($angkatanFilter !== null) {
                    $filters['angkatan'] = $angkatanFilter;
                }
                if ($search !== null) {
                    $filters['search'] = $search;
                }
                if (is_array($prodiIds) && $prodiIds !== []) {
                    $filters['cisProdiIds'] = $prodiIds;
                }

                $payload = $this->usersClient->listMahasiswaInformatika($filters, $token);
                $mahasiswaOk = true;

                $users = $this->extractUsersList($payload);
                $count = count($users);
                $fetchedTotal += $count;

                foreach ($users as $user) {
                    if (! is_array($user)) {
                        continue;
                    }
                    $this->collectRecord($user, Anggota::STATUS_AKTIF, $recordsByNim, $skippedNonInformatika, $skippedInvalid);
                }

                $totalPages = $this->extractTotalPages($payload);
                if ($totalPages !== null) {
                    if ($page >= $totalPages) {
                        break;
                    }
                } elseif ($count < $perPage) {
                    break;
                }

                $page++;
            } while ($page <= $maxPages);
        } catch (ServiceUsersException $e) {
            $lastMahasiswaError = $e;
        }

        // 2. Ambil daftar Alumni (jika diminta) per prefix angkatan (mis. ifs14..ifs26)
        // agar tidak terpotong batas `limit` ketika bercampur dengan alumni prodi lain di GET /users.
        if ($includeAlumni) {
            try {
                $alumniSearches = $this->buildAlumniSearchQueries($angkatanFilter, $search);

                foreach ($alumniSearches as $searchTerm) {
                    $alumniFilters = [
                        'alias' => 'Alumni',
                        'limit' => 200,
                    ];
                    if ($searchTerm !== '') {
                        $alumniFilters['search'] = $searchTerm;
                    }

                    $alumniUsers = $this->usersClient->listUsers($alumniFilters, $token);
                    $alumniOk = true;
                    $fetchedTotal += count($alumniUsers);

                    foreach ($alumniUsers as $user) {
                        if (! is_array($user)) {
                            continue;
                        }
                        if ($angkatanFilter !== null) {
                            $yr = $this->resolveAngkatan([], [], $user, $this->extractNim($user));
                            if ((string) $yr !== $angkatanFilter) {
                                continue;
                            }
                        }
                        $this->collectRecord($user, Anggota::STATUS_ALUMNI, $recordsByNim, $skippedNonInformatika, $skippedInvalid);
                    }
                }
            } catch (ServiceUsersException $e) {
                if (! $mahasiswaOk || $e->getCode() === 401) {
                    throw $lastMahasiswaError ?? $e;
                }
                $warnings[] = 'Daftar Alumni tidak dapat diambil (' . $e->getMessage() . '). Sinkronisasi mahasiswa tetap dijalankan.';
            }
        } elseif (! $mahasiswaOk && $lastMahasiswaError !== null) {
            throw $lastMahasiswaError;
        }

        if (! $mahasiswaOk && $lastMahasiswaError !== null && ! $alumniOk) {
            throw $lastMahasiswaError;
        }
        if (! $mahasiswaOk && $lastMahasiswaError !== null) {
            if ($lastMahasiswaError->getCode() === 401) {
                throw $lastMahasiswaError;
            }
            $warnings[] = 'Daftar Mahasiswa tidak dapat diambil (' . $lastMahasiswaError->getMessage() . ').';
        }

        $created = 0;
        $updated = 0;

        DB::transaction(function () use ($recordsByNim, &$created, &$updated) {
            foreach ($recordsByNim as $record) {
                $nim = $record['nim'];
                $email = $record['email'];
                $targetStatus = $record['status'];

                $existing = Anggota::where('nim', $nim)->first();
                if (! $existing && $email !== '') {
                    $byEmail = Anggota::whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
                    // Gunakan kecocokan email hanya jika NIM belum diisi atau sama
                    if ($byEmail && (trim((string) $byEmail->nim) === '' || strcasecmp($byEmail->nim, $nim) === 0)) {
                        $existing = $byEmail;
                    }
                }

                if ($existing) {
                    // Hormati status `Tidak Aktif` yang ditandai manual oleh admin selama masih berstatus Mahasiswa di SDI;
                    // jika sudah lulus (`Alumni`) di SDI, perbarui ke `Alumni`.
                    $finalStatus = $targetStatus;
                    if ($existing->status === Anggota::STATUS_TIDAK_AKTIF && $targetStatus === Anggota::STATUS_AKTIF) {
                        $finalStatus = Anggota::STATUS_TIDAK_AKTIF;
                    }

                    $updates = [
                        'nim' => $nim,
                        'nama' => $record['nama'],
                        'angkatan' => $record['angkatan'],
                        'program_studi' => 'Informatika',
                        'email' => $email,
                        'status' => $finalStatus,
                    ];

                    if ($existing->no_hp === null && $record['no_hp'] !== null) {
                        $updates['no_hp'] = $record['no_hp'];
                    }

                    if ($this->shouldSyncExternalPhoto($existing->foto, $record['foto'])) {
                        $updates['foto'] = $record['foto'];
                    }

                    $existing->fill($updates);
                    if ($existing->isDirty()) {
                        $existing->save();
                        $updated++;
                    }
                } else {
                    $createData = [
                        'nim' => $nim,
                        'nama' => $record['nama'],
                        'angkatan' => $record['angkatan'],
                        'program_studi' => 'Informatika',
                        'email' => $email,
                        'no_hp' => $record['no_hp'],
                        'status' => $targetStatus,
                    ];

                    if ($this->shouldSyncExternalPhoto(null, $record['foto'])) {
                        $createData['foto'] = $record['foto'];
                    }

                    Anggota::create($createData);
                    $created++;
                }
            }
        });

        return [
            'fetched' => $fetchedTotal,
            'filtered_informatika' => count($recordsByNim),
            'created' => $created,
            'updated' => $updated,
            'skipped_non_informatika' => $skippedNonInformatika,
            'skipped_invalid' => $skippedInvalid,
            'status_counts' => [
                Anggota::STATUS_AKTIF => Anggota::where('status', Anggota::STATUS_AKTIF)->count(),
                Anggota::STATUS_TIDAK_AKTIF => Anggota::where('status', Anggota::STATUS_TIDAK_AKTIF)->count(),
                Anggota::STATUS_ALUMNI => Anggota::where('status', Anggota::STATUS_ALUMNI)->count(),
            ],
            'warnings' => $warnings,
        ];
    }

    /**
     * Validasi apakah suatu record pengguna SDI/Service Users termasuk S1 Informatika IT Del.
     *
     * @param array<string, mixed> $idClaims
     * @param array<string, mixed> $userInfo
     * @param array<string, mixed> $serviceUser
     * @return array{0: bool, 1: string}
     */
    public function checkInformatikaEligibility(
        array $idClaims,
        array $userInfo,
        array $serviceUser,
        string $nim,
        string $username,
        ?string $alias,
        bool $allowAlumni = false
    ): array {
        if ($alias !== null && $alias !== '') {
            $allowedAliases = $allowAlumni ? ['Mahasiswa', 'Alumni'] : ['Mahasiswa'];
            $matched = false;
            foreach ($allowedAliases as $allowed) {
                if (strcasecmp($alias, $allowed) === 0) {
                    $matched = true;
                    break;
                }
            }
            if (! $matched) {
                $expectedText = $allowAlumni ? 'Mahasiswa/Alumni Informatika IT Del' : 'Mahasiswa Informatika IT Del';
                return [false, "Akses ditolak: Portal Anggota HIMASTI hanya untuk {$expectedText} (status SDI terdeteksi: {$alias})."];
            }
        }

        // 1. Cek klaim eksplisit prodi terlebih dahulu
        $sources = [$serviceUser, $userInfo, $idClaims];
        $prodiKeys = ['program_studi', 'prodi', 'major', 'department', 'study_program', 'jurusan'];
        foreach ($sources as $src) {
            foreach ($prodiKeys as $key) {
                $val = $src[$key] ?? null;
                if (is_array($val)) {
                    $val = $val['name'] ?? $val['nama'] ?? $val['prodi'] ?? null;
                }
                if (is_string($val) && trim($val) !== '') {
                    if (stripos($val, 'informatika') !== false) {
                        return [true, ''];
                    }
                    return [false, 'Akses ditolak: Portal Anggota HIMASTI hanya dapat diakses oleh mahasiswa Program Studi Informatika IT Del. Prodi terdeteksi: ' . trim($val) . '.'];
                }
            }
        }

        // Cek groups jika menyertakan informasi prodi Informatika
        foreach ($sources as $src) {
            $groups = $src['groups'] ?? null;
            if (is_array($groups)) {
                foreach ($groups as $grp) {
                    $g = is_string($grp) ? strtolower(trim($grp)) : '';
                    if ($g !== '' && str_contains($g, 'informatika')) {
                        return [true, ''];
                    }
                }
            }
        }

        // 2. Fallback pola resmi S1 Informatika IT Del: prefix NIM (11S) atau prefix username (ifs)
        $nimUpper = strtoupper(trim($nim));
        $nimPrefixes = (array) config('services.oidc.informatika_nim_prefixes', ['11S']);
        foreach ($nimPrefixes as $prefix) {
            $p = strtoupper(trim((string) $prefix));
            if ($p !== '' && $nimUpper !== '' && str_starts_with($nimUpper, $p)) {
                return [true, ''];
            }
        }

        // Jika NIM tersedia dengan format standar IT Del namun bukan prefix Informatika, tolak sebelum cek username
        if ($nimUpper !== '' && preg_match('/^[0-9]{2}[A-Z]/', $nimUpper)) {
            return [false, 'Akses ditolak: Portal Anggota HIMASTI hanya dapat diakses oleh mahasiswa Program Studi S1 Informatika IT Del.'];
        }

        $usernameLower = strtolower(trim($username));
        $userPrefixes = (array) config('services.oidc.informatika_username_prefixes', ['ifs']);
        foreach ($userPrefixes as $prefix) {
            $p = strtolower(trim((string) $prefix));
            if ($p !== '' && $usernameLower !== '' && str_starts_with($usernameLower, $p)) {
                return [true, ''];
            }
        }

        return [false, 'Akses ditolak: Portal Anggota HIMASTI hanya dapat diakses oleh mahasiswa Program Studi S1 Informatika IT Del.'];
    }

    public function resolveAngkatan(array $idClaims, array $userInfo, array $serviceUser, string $nim): int
    {
        foreach ([$serviceUser, $userInfo, $idClaims] as $src) {
            $raw = $src['angkatan'] ?? null;
            if (is_numeric($raw)) {
                $yr = (int) $raw;
                if ($yr >= 2000 && $yr <= 2099) {
                    return $yr;
                }
            }
        }

        // Contoh format NIM IT Del: 11S23005 -> 2023
        if (preg_match('/^[0-9]{2}[A-Za-z]([0-9]{2})/', $nim, $m)) {
            return 2000 + (int) $m[1];
        }

        // Contoh username IT Del: ifs23005 / if118001 -> 2023 / 2018
        foreach ([$serviceUser, $userInfo, $idClaims] as $src) {
            $uname = trim((string) ($src['username'] ?? $src['preferred_username'] ?? ''));
            if (preg_match('/^[a-zA-Z]+([0-9]{2})[0-9]{3,}$/', $uname, $m)) {
                return 2000 + (int) $m[1];
            }
        }

        return (int) date('Y');
    }

    public function shouldSyncExternalPhoto(?string $currentFoto, string $sdiPhoto): bool
    {
        if ($sdiPhoto === '' || (! str_starts_with($sdiPhoto, 'https://') && ! str_starts_with($sdiPhoto, 'http://'))) {
            return false;
        }

        $existing = trim((string) ($currentFoto ?? ''));
        if ($existing === '') {
            return true;
        }

        // Jangan timpa jika sudah ada foto upload lokal; perbarui hanya jika masih berupa URL eksternal
        return str_starts_with($existing, 'http://') || str_starts_with($existing, 'https://');
    }

    /**
     * @param array<string, mixed> $user
     * @param array<string, array<string, mixed>> $recordsByNim
     */
    private function collectRecord(
        array $user,
        string $defaultStatus,
        array &$recordsByNim,
        int &$skippedNonInformatika,
        int &$skippedInvalid
    ): void {
        $aliasRaw = $user['alias'] ?? null;
        $alias = $aliasRaw !== null ? trim((string) $aliasRaw) : null;
        $username = trim((string) ($user['username'] ?? ''));
        $nim = $this->extractNim($user);

        if ($nim === '') {
            $skippedInvalid++;
            return;
        }

        [$eligible] = $this->checkInformatikaEligibility([], [], $user, $nim, $username, $alias, true);
        if (! $eligible) {
            $skippedNonInformatika++;
            return;
        }

        $status = $defaultStatus;
        if ($alias !== null && strcasecmp($alias, 'Alumni') === 0) {
            $status = Anggota::STATUS_ALUMNI;
        } elseif ($alias !== null && strcasecmp($alias, 'Mahasiswa') === 0) {
            $status = Anggota::STATUS_AKTIF;
        }

        $nama = trim((string) ($user['name'] ?? $username ?: $nim));
        $email = mb_strtolower(trim((string) ($user['email'] ?? '')));
        if ($email === '') {
            $email = strtolower($username !== '' ? $username : $nim) . '@students.del.ac.id';
        }

        $foto = trim((string) ($user['photo'] ?? ''));
        $noHp = isset($user['whatsapp']) && trim((string) $user['whatsapp']) !== ''
            ? trim((string) $user['whatsapp'])
            : null;
        $angkatan = $this->resolveAngkatan([], [], $user, $nim);

        if (isset($recordsByNim[$nim])) {
            // Prioritaskan status Alumni jika salah satu sumber menandai Alumni
            if ($status === Anggota::STATUS_ALUMNI) {
                $recordsByNim[$nim]['status'] = Anggota::STATUS_ALUMNI;
            }
            if ($recordsByNim[$nim]['foto'] === '' && $foto !== '') {
                $recordsByNim[$nim]['foto'] = $foto;
            }
            if ($recordsByNim[$nim]['no_hp'] === null && $noHp !== null) {
                $recordsByNim[$nim]['no_hp'] = $noHp;
            }
            return;
        }

        $recordsByNim[$nim] = [
            'nim' => $nim,
            'nama' => $nama,
            'angkatan' => $angkatan,
            'email' => $email,
            'foto' => $foto,
            'no_hp' => $noHp,
            'status' => $status,
        ];
    }

    /**
     * @param array<string, mixed> $user
     */
    private function extractNim(array $user): string
    {
        $nim = strtoupper(trim((string) ($user['nim'] ?? '')));
        if ($nim !== '') {
            return $nim;
        }

        $username = strtoupper(trim((string) ($user['username'] ?? '')));
        if ($username !== '' && preg_match('/^[0-9]{2}[A-Z][0-9]{4,}$/', $username)) {
            return $username;
        }

        return '';
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<int, mixed>
     */
    private function extractUsersList(array $payload): array
    {
        foreach (['users', 'mahasiswa', 'items', 'rows'] as $key) {
            if (isset($payload[$key]) && is_array($payload[$key])) {
                return $payload[$key];
            }
        }

        return [];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function extractTotalPages(array $payload): ?int
    {
        $paging = $payload['pagination'] ?? $payload['meta'] ?? $payload;
        if (! is_array($paging)) {
            return null;
        }

        foreach (['totalPages', 'total_pages', 'lastPage', 'last_page'] as $key) {
            if (isset($paging[$key]) && is_numeric($paging[$key])) {
                return max(1, (int) $paging[$key]);
            }
        }

        return null;
    }

    /**
     * Bangun daftar kata kunci pencarian Alumni per prefix angkatan (mis. ifs14, ifs15, ...)
     * agar setiap query `GET /users?alias=Alumni&search=...` hanya mengembalikan alumni Informatika
     * satu angkatan (~40-65 orang) dan tidak terpotong batas `limit`.
     *
     * @return array<int, string>
     */
    private function buildAlumniSearchQueries(?string $angkatanFilter, ?string $search): array
    {
        if ($search !== null) {
            return [$search];
        }

        $prefixes = (array) config('services.oidc.informatika_username_prefixes', ['ifs']);
        $cleanPrefixes = array_values(array_filter(array_map(
            fn ($p) => strtolower(trim((string) $p)),
            $prefixes
        ), fn ($p) => $p !== ''));

        if ($cleanPrefixes === []) {
            $cleanPrefixes = ['ifs'];
        }

        if ($angkatanFilter !== null && preg_match('/^(?:19|20)?([0-9]{2})$/', $angkatanFilter, $m)) {
            $yy = $m[1];
            return array_map(fn ($p) => $p . $yy, $cleanPrefixes);
        }

        $queries = [];
        $currentYear = max(2026, (int) date('Y'));
        for ($yr = 2014; $yr <= $currentYear; $yr++) {
            $yy = substr((string) $yr, -2);
            foreach ($cleanPrefixes as $prefix) {
                $queries[] = $prefix . $yy;
            }
        }

        return $queries;
    }
}
