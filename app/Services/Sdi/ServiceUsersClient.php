<?php

namespace App\Services\Sdi;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Client Service Users API IT Del (Read-Only).
 * Membungkus 12 endpoint read-only dengan wrapper standar { status, message, data }.
 */
class ServiceUsersClient
{
    public function baseUrl(): string
    {
        return rtrim(trim((string) config('services.users_service.base_url', 'https://service-users.del.ac.id/api/v1')), '/');
    }

    public function hasServiceToken(): bool
    {
        return trim((string) config('services.users_service.token', '')) !== '';
    }

    /**
     * 4.1 GET /users/me — Profil user pemilik token.
     *
     * @return array<string, mixed>
     */
    public function me(?string $token = null): array
    {
        $data = $this->request('GET', '/users/me', [], $token);
        return is_array($data['user'] ?? null) ? $data['user'] : [];
    }

    /**
     * 4.2 GET /users/{user_id} — Detail user berdasarkan UUID.
     *
     * @return array<string, mixed>|null
     */
    public function findById(string $userId, ?string $token = null): ?array
    {
        $id = rawurlencode(trim($userId));
        $data = $this->request('GET', "/users/{$id}", [], $token);
        return is_array($data['user'] ?? null) ? $data['user'] : null;
    }

    /**
     * 4.3 GET /users/username/{username} — Detail user berdasarkan username.
     *
     * @return array<string, mixed>|null
     */
    public function findByUsername(string $username, ?string $token = null): ?array
    {
        $uname = rawurlencode(strtolower(trim($username)));
        $data = $this->request('GET', "/users/username/{$uname}", [], $token);
        return is_array($data['user'] ?? null) ? $data['user'] : null;
    }

    /**
     * 4.4 GET /users/name/{users_id} — Hanya id + name (ringan) untuk banyak UUID.
     *
     * @param array<int, string> $userIds
     * @return array<int, array<string, mixed>>
     */
    public function getNamesByIds(array $userIds, ?string $token = null): array
    {
        $cleaned = $this->cleanCsvList($userIds);
        if ($cleaned === []) {
            return [];
        }
        $idsPath = implode(',', array_map('rawurlencode', $cleaned));
        $data = $this->request('GET', "/users/name/{$idsPath}", [], $token);
        return is_array($data['users'] ?? null) ? $data['users'] : [];
    }

    /**
     * 4.5 GET /users — Daftar user (opsional search, alias, limit).
     *
     * @param array{search?: string, alias?: string|array<int, string>, limit?: int} $filters
     * @return array<int, array<string, mixed>>
     */
    public function listUsers(array $filters = [], ?string $token = null): array
    {
        $query = [];
        if (! empty($filters['search'])) {
            $query['search'] = trim((string) $filters['search']);
        }
        if (! empty($filters['alias'])) {
            $query['alias'] = is_array($filters['alias'])
                ? implode(',', $this->cleanCsvList($filters['alias']))
                : trim((string) $filters['alias']);
        }
        if (! empty($filters['limit'])) {
            $query['limit'] = (int) $filters['limit'];
        }

        $data = $this->request('GET', '/users', ['query' => $query], $token);
        return is_array($data['users'] ?? null) ? $data['users'] : [];
    }

    /**
     * 4.6 GET /users/online — Daftar user yang sedang online.
     *
     * @return array<int, array<string, mixed>>
     */
    public function onlineUsers(?string $token = null): array
    {
        $data = $this->request('GET', '/users/online', [], $token);
        return is_array($data['users'] ?? null) ? $data['users'] : [];
    }

    /**
     * 4.7 GET /users/mahasiswa — Daftar mahasiswa dengan pagination & filter prodi/angkatan.
     *
     * @param array{page?: int, perPage?: int, search?: string, angkatan?: int|string, cisProdiIds?: string|array<int, int|string>, familyConnected?: bool|string} $filters
     * @return array<string, mixed>
     */
    public function listMahasiswa(array $filters = [], ?string $token = null): array
    {
        $query = array_filter([
            'page' => isset($filters['page']) ? (int) $filters['page'] : null,
            'perPage' => isset($filters['perPage']) ? (int) $filters['perPage'] : null,
            'search' => isset($filters['search']) && trim((string) $filters['search']) !== '' ? trim((string) $filters['search']) : null,
            'angkatan' => isset($filters['angkatan']) && $filters['angkatan'] !== '' ? (string) $filters['angkatan'] : null,
            'cisProdiIds' => ! empty($filters['cisProdiIds'])
                ? (is_array($filters['cisProdiIds']) ? implode(',', $this->cleanCsvList($filters['cisProdiIds'])) : trim((string) $filters['cisProdiIds']))
                : null,
            'familyConnected' => $filters['familyConnected'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        return $this->request('GET', '/users/mahasiswa', ['query' => $query], $token);
    }

    /**
     * Helper khusus HIMASTI untuk mengambil daftar mahasiswa S1 Informatika dengan cisProdiIds opsional dari .env.
     *
     * @param array<string, mixed> $filters
     * @return array<string, mixed>
     */
    public function listMahasiswaInformatika(array $filters = [], ?string $token = null): array
    {
        $prodiIds = (array) config('services.users_service.informatika_prodi_ids', []);
        if (empty($filters['cisProdiIds']) && ! empty($prodiIds)) {
            $filters['cisProdiIds'] = $prodiIds;
        }

        return $this->listMahasiswa($filters, $token);
    }

    /**
     * 4.8 POST /users/request — Bulk ambil profil berdasarkan daftar UUID.
     *
     * @param array<int, string> $userIds
     * @return array<int, array<string, mixed>>
     */
    public function requestByUserIds(array $userIds, bool $withPrivate = false, ?string $token = null): array
    {
        $cleaned = $this->cleanCsvList($userIds);
        if ($cleaned === []) {
            return [];
        }

        $body = ['user_ids' => implode(',', $cleaned)];
        if ($withPrivate) {
            $body['with_private'] = true;
        }

        $data = $this->request('POST', '/users/request', ['json' => $body], $token);
        return is_array($data['users'] ?? null) ? $data['users'] : [];
    }

    /**
     * 4.9 POST /users/request-by-usernames — Bulk ambil profil berdasarkan daftar username (normalized lowercase).
     *
     * @param array<int, string> $usernames
     * @return array<int, array<string, mixed>>
     */
    public function requestByUsernames(array $usernames, bool $withPrivate = false, ?string $token = null): array
    {
        $cleaned = array_map('strtolower', $this->cleanCsvList($usernames));
        if ($cleaned === []) {
            return [];
        }

        $body = ['usernames' => implode(',', $cleaned)];
        if ($withPrivate) {
            $body['with_private'] = true;
        }

        $data = $this->request('POST', '/users/request-by-usernames', ['json' => $body], $token);
        return is_array($data['users'] ?? null) ? $data['users'] : [];
    }

    /**
     * 4.10 POST /users/request-by-nim-list — Bulk ambil profil berdasarkan daftar NIM (normalized uppercase).
     *
     * @param array<int, string> $nimList
     * @return array<int, array<string, mixed>>
     */
    public function requestByNimList(array $nimList, bool $withPrivate = false, ?string $token = null): array
    {
        $cleaned = array_map('strtoupper', $this->cleanCsvList($nimList));
        if ($cleaned === []) {
            return [];
        }

        $body = ['nim_lists' => implode(',', $cleaned)];
        if ($withPrivate) {
            $body['with_private'] = true;
        }

        $data = $this->request('POST', '/users/request-by-nim-list', ['json' => $body], $token);
        return is_array($data['users'] ?? null) ? $data['users'] : [];
    }

    /**
     * 4.11 GET /users/identifier/{identifier}/scan — Cari 1 pengguna by username / NIM / RFID / UUID.
     *
     * @return array<string, mixed>|null
     */
    public function scanIdentifier(string $identifier, ?string $token = null): ?array
    {
        $encoded = rawurlencode(trim($identifier));
        $data = $this->request('GET', "/users/identifier/{$encoded}/scan", [], $token);
        return is_array($data['user'] ?? null) ? $data['user'] : null;
    }

    /**
     * 4.12 POST /users/identifiers — Bulk ambil pengguna berdasarkan campuran identifier.
     *
     * @param array<int, string> $identifiers
     * @return array<int, array<string, mixed>>
     */
    public function requestByIdentifiers(array $identifiers, bool $withPrivate = false, ?string $token = null): array
    {
        $cleaned = $this->cleanCsvList($identifiers);
        if ($cleaned === []) {
            return [];
        }

        $body = ['identifiers' => implode(',', $cleaned)];
        if ($withPrivate) {
            $body['with_private'] = true;
        }

        $data = $this->request('POST', '/users/identifiers', ['json' => $body], $token);
        return is_array($data['users'] ?? null) ? $data['users'] : [];
    }

    /**
     * @param array{query?: array<string, mixed>, json?: array<string, mixed>} $options
     * @return array<string, mixed>
     */
    private function request(string $method, string $path, array $options = [], ?string $token = null): array
    {
        $bearer = trim((string) ($token ?? config('services.users_service.token', '')));
        if ($bearer === '') {
            throw new ServiceUsersException('Token autentikasi Service Users IT Del belum tersedia.', 401, 'fail');
        }

        $url = $this->baseUrl() . '/' . ltrim($path, '/');
        $timeout = max(3, (int) config('services.users_service.timeout', 10));

        $pending = Http::withToken($bearer)->acceptJson()->timeout($timeout);

        /** @var Response $response */
        $response = match (strtoupper($method)) {
            'GET' => $pending->get($url, $options['query'] ?? []),
            'POST' => $pending->asJson()->post($url, $options['json'] ?? []),
            default => throw new ServiceUsersException("HTTP method {$method} tidak didukung pada client read-only.", 405, 'error'),
        };

        $json = $response->json();

        if (! is_array($json)) {
            throw new ServiceUsersException(
                'Respons Service Users API tidak valid (HTTP ' . $response->status() . ').',
                $response->status(),
                $response->serverError() ? 'error' : 'fail'
            );
        }

        $apiStatus = (string) ($json['status'] ?? ($response->successful() ? 'success' : 'error'));
        $apiMessage = (string) ($json['message'] ?? 'Permintaan ke Service Users API gagal.');

        if (! $response->successful() || $apiStatus !== 'success') {
            throw new ServiceUsersException($apiMessage, $response->status(), $apiStatus);
        }

        return is_array($json['data'] ?? null) ? $json['data'] : [];
    }

    /**
     * @param array<int, mixed> $items
     * @return array<int, string>
     */
    private function cleanCsvList(array $items): array
    {
        return array_values(array_filter(array_map(
            fn ($item) => trim((string) $item),
            $items
        ), fn ($item) => $item !== ''));
    }
}
