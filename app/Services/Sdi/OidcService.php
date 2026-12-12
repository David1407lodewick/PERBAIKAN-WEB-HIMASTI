<?php

namespace App\Services\Sdi;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Layanan OpenID Connect (Authorization Code + PKCE S256) untuk autentikasi Akun SDI IT Del.
 */
class OidcService
{
    private const JWT_ALGORITHMS = [
        'RS256' => ['type' => 'RSA', 'openssl' => OPENSSL_ALGO_SHA256],
        'RS384' => ['type' => 'RSA', 'openssl' => OPENSSL_ALGO_SHA384],
        'RS512' => ['type' => 'RSA', 'openssl' => OPENSSL_ALGO_SHA512],
        'ES256' => ['type' => 'EC', 'openssl' => OPENSSL_ALGO_SHA256, 'partLen' => 32],
        'ES384' => ['type' => 'EC', 'openssl' => OPENSSL_ALGO_SHA384, 'partLen' => 48],
        'ES512' => ['type' => 'EC', 'openssl' => OPENSSL_ALGO_SHA512, 'partLen' => 66],
    ];

    public function isEnabled(): bool
    {
        return (bool) config('services.oidc.enabled', false);
    }

    public function isConfigured(): bool
    {
        if (! $this->isEnabled()) {
            return false;
        }

        $clientId = trim((string) config('services.oidc.client_id', ''));
        if ($clientId === '') {
            return false;
        }

        $issuer = $this->issuer();
        $hasManualEndpoints = ! empty(config('services.oidc.authorize_url'))
            && ! empty(config('services.oidc.token_url'));

        return $issuer !== '' || $hasManualEndpoints;
    }

    public function issuer(): string
    {
        return rtrim(trim((string) config('services.oidc.issuer', '')), '/');
    }

    /**
     * Resolve endpoint OIDC dari konfigurasi manual atau discovery OpenID Connect.
     *
     * @return array{issuer: string, authorization_endpoint: string, token_endpoint: string, userinfo_endpoint: ?string, jwks_uri: ?string}
     */
    public function resolveEndpoints(bool $forceRefresh = false): array
    {
        $issuer = $this->issuer();
        $manualAuthorize = trim((string) config('services.oidc.authorize_url', ''));
        $manualToken = trim((string) config('services.oidc.token_url', ''));
        $manualUserInfo = trim((string) config('services.oidc.userinfo_url', ''));
        $manualJwks = trim((string) config('services.oidc.jwks_url', ''));

        if ($manualAuthorize !== '' && $manualToken !== '') {
            return [
                'issuer' => $issuer,
                'authorization_endpoint' => $manualAuthorize,
                'token_endpoint' => $manualToken,
                'userinfo_endpoint' => $manualUserInfo !== '' ? $manualUserInfo : ($issuer !== '' ? "{$issuer}/userinfo" : null),
                'jwks_uri' => $manualJwks !== '' ? $manualJwks : ($issuer !== '' ? "{$issuer}/jwks" : null),
            ];
        }

        if ($issuer === '') {
            throw new RuntimeException('Konfigurasi OIDC belum lengkap: issuer atau endpoint authorize/token belum diisi.');
        }

        $cacheKey = 'sdi_oidc_discovery_' . md5($issuer);
        $ttl = max(60, (int) config('services.oidc.cache_ttl', 3600));

        if (! $forceRefresh) {
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && ! empty($cached['authorization_endpoint']) && ! empty($cached['token_endpoint'])) {
                return $this->applyManualOverrides($cached, $issuer, $manualAuthorize, $manualToken, $manualUserInfo, $manualJwks);
            }
        }

        $discoveryUrl = "{$issuer}/.well-known/openid-configuration";
        $response = Http::acceptJson()->timeout(10)->get($discoveryUrl);

        if (! $response->successful()) {
            throw new RuntimeException('Gagal mengambil metadata OpenID Connect (discovery) dari IdP SDI.');
        }

        $meta = $response->json();
        if (! is_array($meta) || empty($meta['authorization_endpoint']) || empty($meta['token_endpoint'])) {
            throw new RuntimeException('Metadata discovery OpenID Connect dari IdP SDI tidak valid.');
        }

        $resolved = [
            'issuer' => rtrim((string) ($meta['issuer'] ?? $issuer), '/'),
            'authorization_endpoint' => (string) $meta['authorization_endpoint'],
            'token_endpoint' => (string) $meta['token_endpoint'],
            'userinfo_endpoint' => ! empty($meta['userinfo_endpoint']) ? (string) $meta['userinfo_endpoint'] : "{$issuer}/userinfo",
            'jwks_uri' => ! empty($meta['jwks_uri']) ? (string) $meta['jwks_uri'] : "{$issuer}/jwks",
        ];

        Cache::put($cacheKey, $resolved, $ttl);

        return $this->applyManualOverrides($resolved, $issuer, $manualAuthorize, $manualToken, $manualUserInfo, $manualJwks);
    }

    /**
     * Buat parameter sesi PKCE (S256), state, dan nonce untuk disimpan sebelum redirect 302.
     *
     * @return array{state: string, nonce: string, code_verifier: string, code_challenge: string, code_challenge_method: string, redirect_uri: string}
     */
    public function createAuthSessionPayload(string $redirectUri): array
    {
        $state = $this->base64UrlEncode(random_bytes(32));
        $nonce = $this->base64UrlEncode(random_bytes(32));
        $codeVerifier = $this->base64UrlEncode(random_bytes(32));
        $codeChallenge = $this->base64UrlEncode(hash('sha256', $codeVerifier, true));

        return [
            'state' => $state,
            'nonce' => $nonce,
            'code_verifier' => $codeVerifier,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'redirect_uri' => $redirectUri,
        ];
    }

    /**
     * Bangun URL Authorization Endpoint beserta query PKCE (S256), state, dan nonce.
     */
    public function buildAuthorizationUrl(array $authPayload): string
    {
        $endpoints = $this->resolveEndpoints();
        $clientId = trim((string) config('services.oidc.client_id', ''));
        $scopes = trim((string) config('services.oidc.scopes', 'openid email profile groups'));

        if ($clientId === '') {
            throw new RuntimeException('OIDC_CLIENT_ID belum dikonfigurasi.');
        }

        $params = [
            'response_type' => 'code',
            'client_id' => $clientId,
            'redirect_uri' => $authPayload['redirect_uri'],
            'scope' => $scopes !== '' ? $scopes : 'openid email profile',
            'state' => $authPayload['state'],
            'nonce' => $authPayload['nonce'],
            'code_challenge' => $authPayload['code_challenge'],
            'code_challenge_method' => 'S256',
        ];

        $separator = str_contains($endpoints['authorization_endpoint'], '?') ? '&' : '?';

        return $endpoints['authorization_endpoint'] . $separator . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * Tukar authorization code dengan token pada Token Endpoint (POST form-urlencoded).
     *
     * @return array<string, mixed>
     */
    public function exchangeCodeForToken(string $code, string $codeVerifier, string $redirectUri): array
    {
        $endpoints = $this->resolveEndpoints();
        $clientId = trim((string) config('services.oidc.client_id', ''));
        $clientSecret = (string) config('services.oidc.client_secret', '');

        if ($clientId === '') {
            throw new RuntimeException('OIDC_CLIENT_ID belum dikonfigurasi.');
        }

        $form = [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $redirectUri,
            'client_id' => $clientId,
            'code_verifier' => $codeVerifier,
        ];

        if (trim($clientSecret) !== '') {
            $form['client_secret'] = $clientSecret;
        }

        $response = Http::asForm()
            ->acceptJson()
            ->timeout(15)
            ->post($endpoints['token_endpoint'], $form);

        if ($response->status() === 415) {
            $response = Http::asJson()
                ->acceptJson()
                ->timeout(15)
                ->post($endpoints['token_endpoint'], $form);
        }

        $json = $response->json();

        if (! $response->successful() || ! is_array($json)) {
            $errCode = is_array($json) ? ($json['error'] ?? 'token_exchange_failed') : 'http_' . $response->status();
            Log::warning('OIDC token exchange failed', ['error' => $errCode, 'status' => $response->status()]);
            throw new RuntimeException('Pertukaran kode autentikasi SDI gagal. Silakan coba masuk kembali.');
        }

        if (empty($json['id_token'])) {
            throw new RuntimeException('Respons token OIDC tidak menyertakan id_token.');
        }

        return $json;
    }

    /**
     * Validasi signature JWT via JWKS serta klaim iss, aud, exp, nbf, dan nonce pada id_token.
     *
     * @return array<string, mixed>
     */
    public function validateIdToken(string $idToken, string $expectedNonce): array
    {
        $parts = explode('.', $idToken);
        if (count($parts) !== 3) {
            throw new RuntimeException('Format ID Token OIDC tidak valid.');
        }

        [$headerB64, $payloadB64, $signatureB64] = $parts;

        $header = json_decode($this->base64UrlDecode($headerB64), true);
        $claims = json_decode($this->base64UrlDecode($payloadB64), true);
        $signature = $this->base64UrlDecode($signatureB64);

        if (! is_array($header) || ! is_array($claims) || $signature === '') {
            throw new RuntimeException('Payload atau header ID Token OIDC tidak dapat dibaca.');
        }

        $alg = (string) ($header['alg'] ?? '');
        if ($alg === '' || strcasecmp($alg, 'none') === 0 || ! isset(self::JWT_ALGORITHMS[$alg])) {
            throw new RuntimeException('Algoritma signature ID Token tidak didukung atau tidak aman.');
        }

        $algMeta = self::JWT_ALGORITHMS[$alg];
        $kid = isset($header['kid']) ? (string) $header['kid'] : null;

        $jwk = $this->findSigningJwk($kid, $algMeta['type'], $alg);
        if (! $jwk) {
            throw new RuntimeException('Kunci publik penandatangan (JWKS) IdP SDI tidak ditemukan.');
        }

        $pem = $this->jwkToPem($jwk);
        $signingInput = "{$headerB64}.{$payloadB64}";
        $rawSig = $algMeta['type'] === 'EC'
            ? $this->ecdsaConcatToDer($signature, $algMeta['partLen'])
            : $signature;

        $verified = openssl_verify($signingInput, $rawSig, $pem, $algMeta['openssl']);
        if ($verified !== 1) {
            throw new RuntimeException('Verifikasi tanda tangan digital ID Token SDI gagal.');
        }

        $endpoints = $this->resolveEndpoints();
        $expectedIssuer = rtrim((string) ($endpoints['issuer'] ?: $this->issuer()), '/');
        $tokenIssuer = rtrim((string) ($claims['iss'] ?? ''), '/');

        if ($expectedIssuer === '' || ! hash_equals($expectedIssuer, $tokenIssuer)) {
            throw new RuntimeException('Issuer pada ID Token tidak sesuai dengan IdP SDI.');
        }

        $clientId = trim((string) config('services.oidc.client_id', ''));
        $aud = $claims['aud'] ?? null;
        $audList = is_array($aud) ? array_map('strval', $aud) : [$aud !== null ? (string) $aud : ''];

        if ($clientId === '' || ! in_array($clientId, $audList, true)) {
            throw new RuntimeException('Audience (aud) pada ID Token tidak sesuai dengan Client ID aplikasi.');
        }

        $now = time();
        $leeway = 60;

        if (! isset($claims['exp']) || ! is_numeric($claims['exp']) || ((int) $claims['exp'] + $leeway) < $now) {
            throw new RuntimeException('ID Token SDI sudah kedaluwarsa.');
        }

        if (isset($claims['nbf']) && is_numeric($claims['nbf']) && ((int) $claims['nbf'] - $leeway) > $now) {
            throw new RuntimeException('ID Token SDI belum berlaku.');
        }

        $requireNonce = (bool) config('services.oidc.require_nonce', false);
        $hasTokenNonce = array_key_exists('nonce', $claims) && trim((string) $claims['nonce']) !== '';

        if ($hasTokenNonce) {
            if ($expectedNonce === '' || ! hash_equals($expectedNonce, (string) $claims['nonce'])) {
                throw new RuntimeException('Nonce pada ID Token tidak cocok dengan sesi autentikasi.');
            }
        } elseif ($requireNonce) {
            throw new RuntimeException('Nonce pada ID Token tidak ditemukan atau tidak cocok dengan sesi autentikasi.');
        }

        return $claims;
    }

    /**
     * Ambil klaim tambahan dari UserInfo endpoint (opsional, tidak menggagalkan login jika error).
     *
     * @return array<string, mixed>
     */
    public function fetchUserInfo(string $accessToken): array
    {
        if (trim($accessToken) === '') {
            return [];
        }

        try {
            $endpoints = $this->resolveEndpoints();
            $userInfoUrl = $endpoints['userinfo_endpoint'] ?? null;
            if (! $userInfoUrl) {
                return [];
            }

            $response = Http::withToken($accessToken)
                ->acceptJson()
                ->timeout(10)
                ->get($userInfoUrl);

            if (! $response->successful()) {
                Log::warning('OIDC userinfo request returned non-2xx status', ['status' => $response->status()]);
                return [];
            }

            $json = $response->json();
            if (! is_array($json)) {
                return [];
            }

            // Parser fleksibel jika IdP membungkus klaim dalam envelope data/user
            $claims = $json;
            if (isset($json['data']) && is_array($json['data'])) {
                $claims = array_merge($claims, $json['data']);
                if (isset($json['data']['user']) && is_array($json['data']['user'])) {
                    $claims = array_merge($claims, $json['data']['user']);
                }
            }
            if (isset($json['user']) && is_array($json['user'])) {
                $claims = array_merge($claims, $json['user']);
            }

            return $claims;
        } catch (\Throwable $e) {
            Log::warning('OIDC userinfo fetch skipped due to exception', ['reason' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Ambil JWKS dari IdP SDI dengan cache dan retry jika kid baru muncul (key rotation).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getJwks(bool $forceRefresh = false): array
    {
        $endpoints = $this->resolveEndpoints();
        $jwksUri = $endpoints['jwks_uri'] ?? null;

        if (! $jwksUri) {
            throw new RuntimeException('Endpoint JWKS OIDC tidak tersedia.');
        }

        $cacheKey = 'sdi_oidc_jwks_' . md5($jwksUri);
        $ttl = max(60, (int) config('services.oidc.cache_ttl', 3600));

        if (! $forceRefresh) {
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && ! empty($cached)) {
                return $cached;
            }
        }

        $response = Http::acceptJson()->timeout(10)->get($jwksUri);
        if (! $response->successful()) {
            throw new RuntimeException('Gagal mengambil JWKS dari IdP SDI.');
        }

        $json = $response->json();
        $keys = is_array($json['keys'] ?? null) ? $json['keys'] : [];

        if (empty($keys)) {
            throw new RuntimeException('Daftar kunci publik JWKS dari IdP SDI kosong.');
        }

        Cache::put($cacheKey, $keys, $ttl);

        return $keys;
    }

    private function applyManualOverrides(
        array $endpoints,
        string $issuer,
        string $authorize,
        string $token,
        string $userInfo,
        string $jwks
    ): array {
        if ($authorize !== '') {
            $endpoints['authorization_endpoint'] = $authorize;
        }
        if ($token !== '') {
            $endpoints['token_endpoint'] = $token;
        }
        if ($userInfo !== '') {
            $endpoints['userinfo_endpoint'] = $userInfo;
        } elseif (empty($endpoints['userinfo_endpoint']) && $issuer !== '') {
            $endpoints['userinfo_endpoint'] = "{$issuer}/userinfo";
        }
        if ($jwks !== '') {
            $endpoints['jwks_uri'] = $jwks;
        } elseif (empty($endpoints['jwks_uri']) && $issuer !== '') {
            $endpoints['jwks_uri'] = "{$issuer}/jwks";
        }

        return $endpoints;
    }

    private function findSigningJwk(?string $kid, string $expectedKty, string $alg): ?array
    {
        $keys = $this->getJwks(false);
        $matched = $this->selectKeyFromSet($keys, $kid, $expectedKty, $alg);

        if (! $matched && $kid !== null) {
            // Key rotation: refresh cache sekali jika kid belum ada di cache
            $keys = $this->getJwks(true);
            $matched = $this->selectKeyFromSet($keys, $kid, $expectedKty, $alg);
        }

        return $matched;
    }

    private function selectKeyFromSet(array $keys, ?string $kid, string $expectedKty, string $alg): ?array
    {
        foreach ($keys as $key) {
            if (! is_array($key)) {
                continue;
            }
            if (isset($key['use']) && $key['use'] !== 'sig') {
                continue;
            }
            if ($kid !== null && ($key['kid'] ?? null) !== $kid) {
                continue;
            }
            if (isset($key['kty']) && $key['kty'] !== $expectedKty) {
                continue;
            }
            if (isset($key['alg']) && $key['alg'] !== $alg) {
                continue;
            }
            return $key;
        }

        return null;
    }

    private function jwkToPem(array $jwk): string
    {
        if (! empty($jwk['x5c'][0]) && is_string($jwk['x5c'][0])) {
            $cert = "-----BEGIN CERTIFICATE-----\n"
                . chunk_split($jwk['x5c'][0], 64, "\n")
                . "-----END CERTIFICATE-----\n";
            $pub = openssl_pkey_get_public($cert);
            if ($pub !== false) {
                $details = openssl_pkey_get_details($pub);
                if (! empty($details['key'])) {
                    return $details['key'];
                }
            }
        }

        $kty = (string) ($jwk['kty'] ?? '');
        if ($kty === 'RSA') {
            if (empty($jwk['n']) || empty($jwk['e'])) {
                throw new RuntimeException('Kunci RSA JWKS tidak memiliki modulus (n) atau eksponen (e).');
            }
            $modulus = $this->base64UrlDecode((string) $jwk['n']);
            $exponent = $this->base64UrlDecode((string) $jwk['e']);

            $rsaPubKey = $this->asn1Sequence(
                $this->asn1Integer($modulus) . $this->asn1Integer($exponent)
            );
            // OID 1.2.840.113549.1.1.1 (rsaEncryption) + NULL
            $algoId = "\x30\x0d\x06\x09\x2a\x86\x48\x86\xf7\x0d\x01\x01\x01\x05\x00";
            $spki = $this->asn1Sequence($algoId . $this->asn1BitString($rsaPubKey));

            return "-----BEGIN PUBLIC KEY-----\n"
                . chunk_split(base64_encode($spki), 64, "\n")
                . "-----END PUBLIC KEY-----\n";
        }

        if ($kty === 'EC') {
            $crv = (string) ($jwk['crv'] ?? '');
            $curveOids = [
                'P-256' => "\x06\x08\x2a\x86\x48\xce\x3d\x03\x01\x07",
                'P-384' => "\x06\x05\x2b\x81\x04\x00\x22",
                'P-521' => "\x06\x05\x2b\x81\x04\x00\x23",
            ];
            if (! isset($curveOids[$crv]) || empty($jwk['x']) || empty($jwk['y'])) {
                throw new RuntimeException('Kunci EC JWKS tidak valid atau kurva tidak didukung.');
            }
            $point = "\x04"
                . $this->base64UrlDecode((string) $jwk['x'])
                . $this->base64UrlDecode((string) $jwk['y']);
            // OID 1.2.840.10045.2.1 (ecPublicKey) + curve OID
            $algoId = $this->asn1Sequence("\x06\x07\x2a\x86\x48\xce\x3d\x02\x01" . $curveOids[$crv]);
            $spki = $this->asn1Sequence($algoId . $this->asn1BitString($point));

            return "-----BEGIN PUBLIC KEY-----\n"
                . chunk_split(base64_encode($spki), 64, "\n")
                . "-----END PUBLIC KEY-----\n";
        }

        throw new RuntimeException('Tipe kunci JWKS tidak didukung.');
    }

    private function ecdsaConcatToDer(string $sig, int $partLen): string
    {
        if (strlen($sig) !== $partLen * 2) {
            return $sig;
        }
        $r = substr($sig, 0, $partLen);
        $s = substr($sig, $partLen, $partLen);

        return $this->asn1Sequence($this->asn1Integer($r) . $this->asn1Integer($s));
    }

    private function asn1Length(int $len): string
    {
        if ($len <= 0x7f) {
            return chr($len);
        }
        $temp = ltrim(pack('N', $len), "\x00");
        return chr(0x80 | strlen($temp)) . $temp;
    }

    private function asn1Integer(string $value): string
    {
        $trimmed = ltrim($value, "\x00");
        if ($trimmed === '') {
            $trimmed = "\x00";
        } elseif ((ord($trimmed[0]) & 0x80) !== 0) {
            $trimmed = "\x00" . $trimmed;
        }

        return "\x02" . $this->asn1Length(strlen($trimmed)) . $trimmed;
    }

    private function asn1BitString(string $value): string
    {
        $data = "\x00" . $value;
        return "\x03" . $this->asn1Length(strlen($data)) . $data;
    }

    private function asn1Sequence(string $value): string
    {
        return "\x30" . $this->asn1Length(strlen($value)) . $value;
    }

    public function base64UrlEncode(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }

    public function base64UrlDecode(string $encoded): string
    {
        $padded = strtr($encoded, '-_', '+/');
        $mod = strlen($padded) % 4;
        if ($mod !== 0) {
            $padded .= str_repeat('=', 4 - $mod);
        }

        $decoded = base64_decode($padded, true);
        return $decoded === false ? '' : $decoded;
    }
}
