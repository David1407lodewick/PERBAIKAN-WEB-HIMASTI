<?php

namespace Tests\Feature;

use App\Models\AkunPengurus;
use App\Models\Anggota;
use App\Services\Sdi\AnggotaSyncService;
use App\Services\Sdi\OidcService;
use App\Services\Sdi\ServiceUsersClient;
use App\Services\Sdi\ServiceUsersException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SdiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private string $privateKeyPem = '';
    private array $jwk = [];
    private string $kid = 'test-sdi-key-1';

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();

        // Generate RSA-2048 keypair nyata untuk menandatangani & memverifikasi id_token RS256 via JWKS
        $pkeyArgs = [
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];
        $bundledCnf = dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf';
        if (file_exists($bundledCnf)) {
            $pkeyArgs['config'] = $bundledCnf;
        }

        $res = openssl_pkey_new($pkeyArgs);
        $this->assertNotFalse($res, 'OpenSSL gagal membuat RSA keypair untuk pengujian.');
        openssl_pkey_export($res, $privPem, null, $pkeyArgs);
        $details = openssl_pkey_get_details($res);

        $this->privateKeyPem = $privPem;
        $this->jwk = [
            'kty' => 'RSA',
            'use' => 'sig',
            'alg' => 'RS256',
            'kid' => $this->kid,
            'n' => $this->base64UrlEncode($details['rsa']['n']),
            'e' => $this->base64UrlEncode($details['rsa']['e']),
        ];

        config([
            'services.oidc.enabled' => true,
            'services.oidc.issuer' => 'https://sdi.del.ac.id/api/openId',
            'services.oidc.authorize_url' => '',
            'services.oidc.token_url' => '',
            'services.oidc.userinfo_url' => '',
            'services.oidc.jwks_url' => '',
            'services.oidc.client_id' => 'himasti-web-client',
            'services.oidc.client_secret' => 'super-secret-client-value',
            'services.oidc.redirect_uri' => 'http://localhost/auth/openid/callback',
            'services.oidc.scopes' => 'openid email profile groups',
            'services.oidc.informatika_nim_prefixes' => ['11S'],
            'services.oidc.informatika_username_prefixes' => ['ifs'],
            'services.users_service.base_url' => 'https://service-users.del.ac.id/api/v1',
            'services.users_service.token' => 'itdel_service_secret_token',
            'services.users_service.informatika_prodi_ids' => ['1', '11'],
        ]);
    }

    public function test_login_page_menampilkan_mode_oidc_tanpa_membocorkan_kredensial(): void
    {
        $response = $this->get('/login?tab=anggota')->assertStatus(200);
        $page = $response->viewData('page');
        $body = $response->getContent();

        $this->assertTrue($page['props']['oidcEnabled'] ?? false);
        $this->assertStringNotContainsString('super-secret-client-value', $body);
        $this->assertStringNotContainsString('itdel_service_secret_token', $body);
    }

    public function test_oidc_redirect_menyimpan_pkce_s256_state_nonce_ke_session_sebelum_redirect(): void
    {
        Http::fake([
            'https://sdi.del.ac.id/api/openId/.well-known/openid-configuration' => Http::response([
                'issuer' => 'https://sdi.del.ac.id/api/openId',
                'authorization_endpoint' => 'https://sdi.del.ac.id/api/openId/authorize',
                'token_endpoint' => 'https://sdi.del.ac.id/api/openId/token',
                'userinfo_endpoint' => 'https://sdi.del.ac.id/api/openId/userinfo',
                'jwks_uri' => 'https://sdi.del.ac.id/api/openId/jwks',
            ], 200),
        ]);

        $response = $this->get('/auth/openid/redirect')->assertStatus(302);
        $location = (string) $response->headers->get('Location');

        $this->assertStringStartsWith('https://sdi.del.ac.id/api/openId/authorize?', $location);

        parse_str((string) parse_url($location, PHP_URL_QUERY), $query);

        $oidcSession = session('oidc_auth');
        $this->assertIsArray($oidcSession);
        $this->assertNotEmpty($oidcSession['state']);
        $this->assertNotEmpty($oidcSession['nonce']);
        $this->assertNotEmpty($oidcSession['code_verifier']);
        $this->assertGreaterThanOrEqual(43, strlen($oidcSession['code_verifier']));

        $expectedChallenge = $this->base64UrlEncode(hash('sha256', $oidcSession['code_verifier'], true));

        $this->assertSame('code', $query['response_type'] ?? null);
        $this->assertSame('himasti-web-client', $query['client_id'] ?? null);
        $this->assertSame('http://localhost/auth/openid/callback', $query['redirect_uri'] ?? null);
        $this->assertSame('openid email profile groups', $query['scope'] ?? null);
        $this->assertSame($oidcSession['state'], $query['state'] ?? null);
        $this->assertSame($oidcSession['nonce'], $query['nonce'] ?? null);
        $this->assertSame($expectedChallenge, $query['code_challenge'] ?? null);
        $this->assertSame('S256', $query['code_challenge_method'] ?? null);
        $this->assertStringNotContainsString($oidcSession['code_verifier'], $location);
    }

    public function test_oidc_callback_gagal_jika_ada_error_atau_state_tidak_cocok(): void
    {
        $this->withSession([
            'oidc_auth' => [
                'state' => 'state-valid',
                'nonce' => 'nonce-valid',
                'code_verifier' => 'verifier-valid',
                'redirect_uri' => 'http://localhost/auth/openid/callback',
                'created_at' => time(),
            ],
        ])->get('/auth/openid/callback?error=access_denied&error_description=User+cancelled')
            ->assertRedirect('/login?tab=anggota')
            ->assertSessionHas('error');

        $this->assertNull(session('oidc_auth'));
        $this->assertNull(session('anggota_id'));

        $this->withSession([
            'oidc_auth' => [
                'state' => 'state-valid',
                'nonce' => 'nonce-valid',
                'code_verifier' => 'verifier-valid',
                'redirect_uri' => 'http://localhost/auth/openid/callback',
                'created_at' => time(),
            ],
        ])->get('/auth/openid/callback?code=abc123&state=state-salah')
            ->assertRedirect('/login?tab=anggota')
            ->assertSessionHas('error');

        $this->assertNull(session('oidc_auth'));
        $this->assertNull(session('anggota_id'));
    }

    public function test_oidc_callback_menolak_id_token_dengan_signature_atau_nonce_tidak_valid(): void
    {
        $nonce = 'nonce-tampered-123';
        $idToken = $this->signJwt([
            'iss' => 'https://sdi.del.ac.id/api/openId',
            'aud' => 'himasti-web-client',
            'sub' => 'user-uuid-1',
            'nonce' => $nonce,
            'exp' => time() + 300,
        ]);

        // Rusak signature JWT
        $parts = explode('.', $idToken);
        $parts[2] = strrev($parts[2]);
        $tamperedJwt = implode('.', $parts);

        $this->fakeOidcHttp($tamperedJwt, []);

        $this->withSession([
            'oidc_auth' => [
                'state' => 'state-ok',
                'nonce' => $nonce,
                'code_verifier' => 'verifier-ok',
                'redirect_uri' => 'http://localhost/auth/openid/callback',
                'created_at' => time(),
            ],
        ])->get('/auth/openid/callback?code=valid-code&state=state-ok')
            ->assertRedirect('/login?tab=anggota')
            ->assertSessionHas('error');

        $this->assertNull(session('anggota_id'));
        $this->assertNull(session('oidc_auth'));

        // Nonce tidak cocok harus selalu ditolak
        $wrongNonceJwt = $this->signJwt([
            'iss' => 'https://sdi.del.ac.id/api/openId',
            'aud' => 'himasti-web-client',
            'sub' => 'user-uuid-1',
            'nonce' => 'nonce-berbeda',
            'exp' => time() + 300,
        ]);
        $this->fakeOidcHttp($wrongNonceJwt, []);

        $this->withSession([
            'oidc_auth' => [
                'state' => 'state-nonce-check',
                'nonce' => 'nonce-harus-sama',
                'code_verifier' => 'verifier-ok',
                'redirect_uri' => 'http://localhost/sso/callback',
                'created_at' => time(),
            ],
        ])->get('/sso/callback?code=valid-code&state=state-nonce-check')
            ->assertRedirect('/login?tab=anggota')
            ->assertSessionHas('error');

        $this->assertNull(session('anggota_id'));

        // Route /sso/callback sukses bila id_token valid tanpa klaim nonce dan require_nonce=false
        config(['services.oidc.require_nonce' => false]);
        $noNonceJwt = $this->signJwt([
            'iss' => 'https://sdi.del.ac.id/api/openId',
            'aud' => 'himasti-web-client',
            'sub' => 'user-uuid-sso',
            'exp' => time() + 300,
        ]);
        $this->fakeOidcHttp($noNonceJwt, [
            'id' => 'user-uuid-sso',
            'name' => 'Andi Informatics',
            'username' => 'ifs24055',
            'email' => 'ifs24055@students.del.ac.id',
            'alias' => 'Mahasiswa',
            'nim' => '11S24055',
        ]);

        $this->withSession([
            'oidc_auth' => [
                'state' => 'state-sso-route',
                'nonce' => 'nonce-session-only',
                'code_verifier' => 'verifier-sso',
                'redirect_uri' => 'http://localhost/sso/callback',
                'created_at' => time(),
            ],
        ])->get('/sso/callback?code=valid-sso&state=state-sso-route')
            ->assertRedirect('/portal/dashboard')
            ->assertSessionHas('success');
        $this->assertDatabaseHas('anggota', ['nim' => '11S24055']);
    }

    public function test_oidc_callback_sukses_jit_provisioning_mahasiswa_informatika_dan_menolak_non_informatika_atau_non_aktif(): void
    {
        $nonce = 'nonce-if-2024';
        $idTokenIf = $this->signJwt([
            'iss' => 'https://sdi.del.ac.id/api/openId',
            'aud' => 'himasti-web-client',
            'sub' => 'uuid-if-01',
            'preferred_username' => 'ifs24099',
            'email' => 'ifs24099@students.del.ac.id',
            'name' => 'Maria Clara Sitorus',
            'nonce' => $nonce,
            'exp' => time() + 300,
        ]);

        $this->fakeOidcHttp($idTokenIf, [
            'id' => 'uuid-if-01',
            'name' => 'Maria Clara Sitorus',
            'username' => 'ifs24099',
            'email' => 'ifs24099@students.del.ac.id',
            'alias' => 'Mahasiswa',
            'nim' => '11S24099',
            'photo' => 'https://service-users.del.ac.id/img/users/user-if-01.png',
        ]);

        $this->withSession([
            'oidc_auth' => [
                'state' => 'state-if',
                'nonce' => $nonce,
                'code_verifier' => 'verifier-if-secret',
                'redirect_uri' => 'http://localhost/auth/openid/callback',
                'created_at' => time(),
            ],
        ])->get('/auth/openid/callback?code=code-if-1&state=state-if')
            ->assertRedirect('/portal/dashboard')
            ->assertSessionHas('success');

        // Data sementara OIDC langsung terhapus setelah callback
        $this->assertNull(session('oidc_auth'));

        $anggota = Anggota::where('nim', '11S24099')->firstOrFail();
        $this->assertSame('Maria Clara Sitorus', $anggota->nama);
        $this->assertSame(2024, $anggota->angkatan);
        $this->assertSame('Informatika', $anggota->program_studi);
        $this->assertSame(Anggota::STATUS_AKTIF, $anggota->status);
        $this->assertSame('https://service-users.del.ac.id/img/users/user-if-01.png', $anggota->foto);
        $this->assertSame($anggota->id, session('anggota_id'));

        // Verifikasi token exchange mengirim code_verifier & client_secret melalui form-urlencoded
        Http::assertSent(function (HttpClientRequest $req) {
            if ($req->url() !== 'https://sdi.del.ac.id/api/openId/token') {
                return false;
            }
            $data = $req->data();
            return ($data['grant_type'] ?? null) === 'authorization_code'
                && ($data['code'] ?? null) === 'code-if-1'
                && ($data['code_verifier'] ?? null) === 'verifier-if-secret'
                && ($data['client_secret'] ?? null) === 'super-secret-client-value'
                && ($data['redirect_uri'] ?? null) === 'http://localhost/auth/openid/callback';
        });

        // Pastikan foto upload lokal TIDAK ditimpa saat login ulang via OIDC
        $anggota->update(['foto' => 'profil/local-custom-photo.jpg']);
        $nonce2 = 'nonce-if-2';
        $idTokenIf2 = $this->signJwt([
            'iss' => 'https://sdi.del.ac.id/api/openId',
            'aud' => 'himasti-web-client',
            'sub' => 'uuid-if-01',
            'nonce' => $nonce2,
            'exp' => time() + 300,
        ]);
        $this->fakeOidcHttp($idTokenIf2, [
            'id' => 'uuid-if-01',
            'name' => 'Maria Clara Sitorus',
            'username' => 'ifs24099',
            'email' => 'ifs24099@students.del.ac.id',
            'alias' => 'Mahasiswa',
            'nim' => '11S24099',
            'photo' => 'https://service-users.del.ac.id/img/users/new-external.png',
        ]);
        $this->withSession([
            'oidc_auth' => [
                'state' => 'state-if-2',
                'nonce' => $nonce2,
                'code_verifier' => 'verifier-if-2',
                'redirect_uri' => 'http://localhost/auth/openid/callback',
                'created_at' => time(),
            ],
        ])->get('/auth/openid/callback?code=code-if-2&state=state-if-2')
            ->assertRedirect('/portal/dashboard');
        $this->assertSame('profil/local-custom-photo.jpg', $anggota->fresh()->foto);

        // Pastikan portal dashboard tidak membocorkan oidc_access_token ke frontend props
        $portalResp = $this->get('/portal/dashboard')->assertStatus(200);
        $this->assertStringNotContainsString('oidc-access-token-xyz', $portalResp->getContent());

        // Tolak mahasiswa Non-Informatika (mis. 12S Sistem Informasi)
        $this->flushSession();
        $nonceSi = 'nonce-si';
        $idTokenSi = $this->signJwt([
            'iss' => 'https://sdi.del.ac.id/api/openId',
            'aud' => 'himasti-web-client',
            'sub' => 'uuid-si-01',
            'nonce' => $nonceSi,
            'exp' => time() + 300,
        ]);
        $this->fakeOidcHttp($idTokenSi, [
            'id' => 'uuid-si-01',
            'name' => 'Budi SI',
            'username' => 'iss24001',
            'email' => 'iss24001@students.del.ac.id',
            'alias' => 'Mahasiswa',
            'nim' => '12S24001',
        ]);
        $this->withSession([
            'oidc_auth' => [
                'state' => 'state-si',
                'nonce' => $nonceSi,
                'code_verifier' => 'verifier-si',
                'redirect_uri' => 'http://localhost/auth/openid/callback',
                'created_at' => time(),
            ],
        ])->get('/auth/openid/callback?code=code-si&state=state-si')
            ->assertRedirect('/login?tab=anggota')
            ->assertSessionHas('error');
        $this->assertNull(session('anggota_id'));
        $this->assertDatabaseMissing('anggota', ['nim' => '12S24001']);

        // Tolak anggota berstatus Alumni / Tidak Aktif meski mahasiswa Informatika
        $anggota->update(['status' => Anggota::STATUS_ALUMNI]);
        $nonceAlumni = 'nonce-alumni';
        $idTokenAlumni = $this->signJwt([
            'iss' => 'https://sdi.del.ac.id/api/openId',
            'aud' => 'himasti-web-client',
            'sub' => 'uuid-if-01',
            'nonce' => $nonceAlumni,
            'exp' => time() + 300,
        ]);
        $this->fakeOidcHttp($idTokenAlumni, [
            'id' => 'uuid-if-01',
            'name' => 'Maria Clara Sitorus',
            'username' => 'ifs24099',
            'email' => 'ifs24099@students.del.ac.id',
            'alias' => 'Mahasiswa',
            'nim' => '11S24099',
        ]);
        $this->withSession([
            'oidc_auth' => [
                'state' => 'state-alumni',
                'nonce' => $nonceAlumni,
                'code_verifier' => 'verifier-alumni',
                'redirect_uri' => 'http://localhost/auth/openid/callback',
                'created_at' => time(),
            ],
        ])->get('/auth/openid/callback?code=code-alumni&state=state-alumni')
            ->assertRedirect('/login?tab=anggota')
            ->assertSessionHas('error');
        $this->assertNull(session('anggota_id'));
    }

    public function test_service_users_client_menangani_endpoint_read_only_dan_wrapper_status(): void
    {
        Http::fake([
            'https://service-users.del.ac.id/api/v1/users/me' => Http::response([
                'status' => 'success',
                'message' => 'Berhasil mengambil data.',
                'data' => [
                    'user' => ['id' => 'u-1', 'nim' => '11S23005', 'name' => 'Dian Pratiwi', 'alias' => 'Mahasiswa'],
                ],
            ], 200),
            'https://service-users.del.ac.id/api/v1/users/mahasiswa*' => Http::response([
                'status' => 'success',
                'message' => 'OK',
                'data' => [
                    'users' => [['id' => 'u-1', 'nim' => '11S23005', 'name' => 'Dian Pratiwi']],
                    'pagination' => ['page' => 1, 'perPage' => 50, 'total' => 1],
                ],
            ], 200),
            'https://service-users.del.ac.id/api/v1/users/request-by-nim-list' => Http::response([
                'status' => 'success',
                'message' => 'OK',
                'data' => [
                    'users' => [['id' => 'u-1', 'nim' => '11S23005', 'whatsapp' => '08123456789']],
                ],
            ], 200),
            'https://service-users.del.ac.id/api/v1/users/identifier/unknown/scan' => Http::response([
                'status' => 'fail',
                'message' => 'Informasi pengguna tidak ditemukan.',
            ], 404),
            'https://service-users.del.ac.id/api/v1/users/online' => Http::response([
                'status' => 'error',
                'message' => 'Terjadi kesalahan pada server.',
            ], 500),
        ]);

        /** @var ServiceUsersClient $client */
        $client = app(ServiceUsersClient::class);

        $me = $client->me();
        $this->assertSame('11S23005', $me['nim']);

        $mhs = $client->listMahasiswaInformatika(['angkatan' => 2023]);
        $this->assertCount(1, $mhs['users']);
        Http::assertSent(fn (HttpClientRequest $r) => str_contains($r->url(), 'cisProdiIds=1%2C11') && str_contains($r->url(), 'angkatan=2023'));

        $bulkNim = $client->requestByNimList(['11s23005'], true);
        $this->assertSame('08123456789', $bulkNim[0]['whatsapp']);
        Http::assertSent(function (HttpClientRequest $r) {
            return $r->url() === 'https://service-users.del.ac.id/api/v1/users/request-by-nim-list'
                && ($r->data()['nim_lists'] ?? null) === '11S23005'
                && ($r->data()['with_private'] ?? null) === true;
        });

        try {
            $client->scanIdentifier('unknown');
            $this->fail('Seharusnya melempar ServiceUsersException untuk status fail 404.');
        } catch (ServiceUsersException $e) {
            $this->assertSame(404, $e->httpStatus);
            $this->assertSame('fail', $e->apiStatus);
        }

        try {
            $client->onlineUsers();
            $this->fail('Seharusnya melempar ServiceUsersException untuk status error 500.');
        } catch (ServiceUsersException $e) {
            $this->assertSame(500, $e->httpStatus);
            $this->assertSame('error', $e->apiStatus);
        }
    }

    public function test_sinkronisasi_anggota_sdi_hanya_menyimpan_informatika_memetakan_status_dan_menjaga_tidak_aktif(): void
    {
        // Simulasikan USERS_SERVICE_TOKEN kosong (mengandalkan oidc_access_token sesi user)
        config(['services.users_service.token' => '']);

        $superAdmin = AkunPengurus::create([
            'nama' => 'Admin Uji',
            'username' => 'admin_sync_test',
            'password_hash' => Hash::make('secret123'),
            'peran' => 'Super Admin',
            'status' => 'Aktif',
        ]);

        // Anggota sudah ada dengan status Tidak Aktif & foto lokal
        Anggota::create([
            'nim' => '11S23001',
            'nama' => 'Nama Lama',
            'angkatan' => 2023,
            'program_studi' => 'Informatika',
            'email' => 'ifs23001@students.del.ac.id',
            'foto' => 'profil/custom-lokal.jpg',
            'status' => Anggota::STATUS_TIDAK_AKTIF,
        ]);

        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake([
            'https://service-users.del.ac.id/api/v1/users/mahasiswa*' => Http::response([
                'status' => 'success',
                'message' => 'Berhasil',
                'data' => [
                    'users' => [
                        [
                            'id' => 'u-1',
                            'name' => 'Budi Santoso',
                            'username' => 'ifs23001',
                            'email' => 'ifs23001@students.del.ac.id',
                            'alias' => 'Mahasiswa',
                            'nim' => '11S23001',
                            'photo' => 'https://service-users.del.ac.id/img/budi.png',
                        ],
                        [
                            'id' => 'u-2',
                            'name' => 'Siti Informatika',
                            'username' => 'ifs24010',
                            'email' => 'ifs24010@students.del.ac.id',
                            'alias' => 'Mahasiswa',
                            'nim' => '11S24010',
                            'photo' => 'https://service-users.del.ac.id/img/siti.png',
                        ],
                        [
                            'id' => 'u-3',
                            'name' => 'Mahasiswa SI (Harus Dilewati)',
                            'username' => 'iss24001',
                            'email' => 'iss24001@students.del.ac.id',
                            'alias' => 'Mahasiswa',
                            'nim' => '12S24001',
                        ],
                        [
                            'id' => 'u-4',
                            'name' => 'Dosen (Harus Dilewati)',
                            'username' => 'dosen01',
                            'email' => 'dosen01@del.ac.id',
                            'alias' => 'Dosen',
                            'nim' => '11S99999',
                        ],
                    ],
                    'pagination' => ['totalPages' => 1],
                ],
            ], 200),
            'https://service-users.del.ac.id/api/v1/users?*' => Http::response([
                'status' => 'success',
                'message' => 'Berhasil',
                'data' => [
                    'users' => [
                        [
                            'id' => 'u-5',
                            'name' => 'Alumni Informatika',
                            'username' => 'ifs19002',
                            'email' => 'ifs19002@del.ac.id',
                            'alias' => 'Alumni',
                            'nim' => '11S19002',
                            'photo' => 'https://service-users.del.ac.id/img/alumni.png',
                        ],
                        [
                            'id' => 'u-6',
                            'name' => 'Alumni TE (Harus Dilewati)',
                            'username' => 'els19002',
                            'email' => 'els19002@del.ac.id',
                            'alias' => 'Alumni',
                            'nim' => '14S19002',
                        ],
                    ],
                ],
            ], 200),
        ]);

        // Pastikan page /admin/anggota tidak membocorkan nilai token ke props frontend
        $pageRes = $this->withSession([
            'pengurus_id' => $superAdmin->id,
            'oidc_access_token' => 'secret-oidc-session-jwt-value',
        ])->get('/admin/anggota')->assertStatus(200);
        $this->assertStringNotContainsString('secret-oidc-session-jwt-value', $pageRes->getContent());
        $this->assertTrue($pageRes->viewData('page')['props']['sdiSync']['hasToken'] ?? false);

        // Jalankan sinkronisasi lewat endpoint admin
        $this->withSession([
            'pengurus_id' => $superAdmin->id,
            'oidc_access_token' => 'secret-oidc-session-jwt-value',
        ])->post('/admin/anggota/sync-sdi', [
            'include_alumni' => true,
        ])->assertRedirect()->assertSessionHas('success');

        // 11S23001 tetap Tidak Aktif & foto lokal tidak tertimpa, namun nama diperbarui
        $existing = Anggota::where('nim', '11S23001')->firstOrFail();
        $this->assertSame(Anggota::STATUS_TIDAK_AKTIF, $existing->status);
        $this->assertSame('Budi Santoso', $existing->nama);
        $this->assertSame('profil/custom-lokal.jpg', $existing->foto);

        // Mahasiswa baru & Alumni Informatika masuk dengan status tepat
        $this->assertDatabaseHas('anggota', [
            'nim' => '11S24010',
            'status' => Anggota::STATUS_AKTIF,
            'angkatan' => 2024,
        ]);
        $this->assertDatabaseHas('anggota', [
            'nim' => '11S19002',
            'status' => Anggota::STATUS_ALUMNI,
            'angkatan' => 2019,
        ]);

        // Prodi lain & Dosen tidak boleh tersimpan
        $this->assertDatabaseMissing('anggota', ['nim' => '12S24001']);
        $this->assertDatabaseMissing('anggota', ['nim' => '14S19002']);
        $this->assertDatabaseMissing('anggota', ['nim' => '11S99999']);

        // Halaman publik /anggota menampilkan Aktif, Tidak Aktif, dan Alumni dari tabel anggota
        $publicRes = $this->get('/anggota')->assertStatus(200);
        $ringkasan = $publicRes->viewData('page')['props']['ringkasanAnggota'] ?? [];
        $this->assertSame(1, $ringkasan['Aktif'] ?? null);
        $this->assertSame(1, $ringkasan['Tidak Aktif'] ?? null);
        $this->assertSame(1, $ringkasan['Alumni'] ?? null);

        // Command Artisan juga berjalan dengan --token
        $this->artisan('himasti:sync-anggota', ['--token' => 'cli-bearer-token'])
            ->assertExitCode(0);
    }

    public function test_admin_connect_sdi_menyinkronkan_anggota_tanpa_keluar_dari_sesi_pengurus_dan_rbac_ditegakkan(): void
    {
        config(['services.users_service.token' => '']);

        $superAdmin = AkunPengurus::create([
            'nama' => 'Admin OIDC',
            'username' => 'admin_oidc_connect',
            'password_hash' => Hash::make('secret123'),
            'peran' => 'Super Admin',
            'status' => 'Aktif',
        ]);

        $mphViewOnly = AkunPengurus::create([
            'nama' => 'MPH Lihat',
            'username' => 'mph_view_only',
            'password_hash' => Hash::make('secret123'),
            'peran' => 'MPH',
            'status' => 'Aktif',
        ]);

        // Role Mode Lihat (MPH) dilarang menghubungkan SDI atau POST sync (403)
        $this->withSession(['pengurus_id' => $mphViewOnly->id])
            ->get('/admin/anggota/connect-sdi')
            ->assertStatus(403);
        $this->withSession(['pengurus_id' => $mphViewOnly->id])
            ->post('/admin/anggota/sync-sdi')
            ->assertStatus(403);

        $idToken = $this->signJwt([
            'iss' => 'https://sdi.del.ac.id/api/openId',
            'aud' => 'himasti-web-client',
            'sub' => 'admin-sdi-sub',
            'exp' => time() + 300,
        ]);

        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake([
            'https://sdi.del.ac.id/api/openId/.well-known/openid-configuration' => Http::response([
                'issuer' => 'https://sdi.del.ac.id/api/openId',
                'authorization_endpoint' => 'https://sdi.del.ac.id/api/openId/authorize',
                'token_endpoint' => 'https://sdi.del.ac.id/api/openId/token',
                'userinfo_endpoint' => 'https://sdi.del.ac.id/api/openId/userinfo',
                'jwks_uri' => 'https://sdi.del.ac.id/api/openId/jwks',
            ], 200),
            'https://sdi.del.ac.id/api/openId/token' => Http::response([
                'token_type' => 'Bearer',
                'access_token' => 'fresh-admin-sync-token',
                'id_token' => $idToken,
            ], 200),
            'https://sdi.del.ac.id/api/openId/jwks' => Http::response(['keys' => [$this->jwk]], 200),
            'https://service-users.del.ac.id/api/v1/users/mahasiswa*' => Http::response([
                'status' => 'success',
                'message' => 'OK',
                'data' => [
                    'users' => [
                        [
                            'id' => 'u-sync-1',
                            'name' => 'Grace Sihombing',
                            'username' => 'ifs24019',
                            'email' => 'ifs24019@students.del.ac.id',
                            'alias' => 'Mahasiswa',
                            'nim' => '11S24019',
                        ],
                    ],
                    'pagination' => ['totalPages' => 1],
                ],
            ], 200),
            'https://service-users.del.ac.id/api/v1/users?*' => Http::response([
                'status' => 'success',
                'message' => 'OK',
                'data' => ['users' => []],
            ], 200),
        ]);

        // 1. Klik Hubungkan SDI menyimpan intent admin_sync
        $redirectRes = $this->withSession(['pengurus_id' => $superAdmin->id])
            ->get('/admin/anggota/connect-sdi')
            ->assertStatus(302);

        $this->assertStringStartsWith('https://sdi.del.ac.id/api/openId/authorize?', (string) $redirectRes->headers->get('Location'));
        $oidcAuth = session('oidc_auth');
        $this->assertSame('admin_sync', $oidcAuth['intent'] ?? null);

        // 2. Callback menjalankan sync & tetap login sebagai pengurus tanpa jadi anggota
        $this->withSession([
            'pengurus_id' => $superAdmin->id,
            'oidc_auth' => $oidcAuth,
        ])->get('/auth/openid/callback?code=sync-code&state=' . urlencode($oidcAuth['state']))
            ->assertRedirect('/admin/anggota')
            ->assertSessionHas('success');

        $this->assertSame($superAdmin->id, session('pengurus_id'));
        $this->assertNull(session('anggota_id'));
        $this->assertSame('fresh-admin-sync-token', session('oidc_access_token'));
        $this->assertDatabaseHas('anggota', [
            'nim' => '11S24019',
            'status' => Anggota::STATUS_AKTIF,
        ]);
    }

    public function test_sinkronisasi_alumni_menarik_per_angkatan_agar_tidak_terpotong_limit(): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake(function (HttpClientRequest $request) {
            $url = $request->url();
            if (str_contains($url, '/users/mahasiswa')) {
                return Http::response([
                    'status' => 'success',
                    'message' => 'OK',
                    'data' => ['users' => [], 'pagination' => ['totalPages' => 1]],
                ], 200);
            }

            if (str_contains($url, '/users')) {
                parse_str((string) parse_url($url, PHP_URL_QUERY), $q);
                $search = (string) ($q['search'] ?? '');
                if ($search === 'ifs14') {
                    return Http::response([
                        'status' => 'success',
                        'message' => 'OK',
                        'data' => [
                            'users' => [[
                                'id' => 'a-14',
                                'name' => 'Alumni 2014',
                                'username' => 'ifs14002',
                                'email' => 'ifs14002@students.del.ac.id',
                                'alias' => 'Alumni',
                                'nim' => '11S14002',
                            ]],
                        ],
                    ], 200);
                }
                if ($search === 'ifs22') {
                    return Http::response([
                        'status' => 'success',
                        'message' => 'OK',
                        'data' => [
                            'users' => [[
                                'id' => 'a-22',
                                'name' => 'Alumni 2022',
                                'username' => 'ifs22001',
                                'email' => 'ifs22001@students.del.ac.id',
                                'alias' => 'Alumni',
                                'nim' => '11S22001',
                            ]],
                        ],
                    ], 200);
                }

                return Http::response([
                    'status' => 'success',
                    'message' => 'OK',
                    'data' => ['users' => []],
                ], 200);
            }

            return Http::response([], 404);
        });

        $syncService = app(AnggotaSyncService::class);
        $result = $syncService->syncFromServiceUsers('bearer-test', ['include_alumni' => true]);

        $this->assertSame(2, $result['filtered_informatika']);
        $this->assertDatabaseHas('anggota', ['nim' => '11S14002', 'status' => Anggota::STATUS_ALUMNI, 'angkatan' => 2014]);
        $this->assertDatabaseHas('anggota', ['nim' => '11S22001', 'status' => Anggota::STATUS_ALUMNI, 'angkatan' => 2022]);

        Http::assertSent(fn (HttpClientRequest $r) => str_contains($r->url(), 'search=ifs14'));
        Http::assertSent(fn (HttpClientRequest $r) => str_contains($r->url(), 'search=ifs22'));
    }

    private function fakeOidcHttp(string $idToken, array $serviceUserMe): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake([
            'https://sdi.del.ac.id/api/openId/.well-known/openid-configuration' => Http::response([
                'issuer' => 'https://sdi.del.ac.id/api/openId',
                'authorization_endpoint' => 'https://sdi.del.ac.id/api/openId/authorize',
                'token_endpoint' => 'https://sdi.del.ac.id/api/openId/token',
                'userinfo_endpoint' => 'https://sdi.del.ac.id/api/openId/userinfo',
                'jwks_uri' => 'https://sdi.del.ac.id/api/openId/jwks',
            ], 200),
            'https://sdi.del.ac.id/api/openId/token' => Http::response([
                'token_type' => 'Bearer',
                'expires_in' => 3600,
                'access_token' => 'oidc-access-token-xyz',
                'id_token' => $idToken,
            ], 200),
            'https://sdi.del.ac.id/api/openId/jwks' => Http::response([
                'keys' => [$this->jwk],
            ], 200),
            'https://sdi.del.ac.id/api/openId/userinfo' => Http::response([
                'sub' => $serviceUserMe['id'] ?? 'sub-default',
                'email' => $serviceUserMe['email'] ?? null,
                'name' => $serviceUserMe['name'] ?? null,
                'preferred_username' => $serviceUserMe['username'] ?? null,
            ], 200),
            'https://service-users.del.ac.id/api/v1/users/me' => Http::response([
                'status' => 'success',
                'message' => 'Berhasil mengambil data.',
                'data' => ['user' => $serviceUserMe],
            ], 200),
        ]);
    }

    private function signJwt(array $claims): string
    {
        $header = $this->base64UrlEncode(json_encode([
            'typ' => 'JWT',
            'alg' => 'RS256',
            'kid' => $this->kid,
        ], JSON_THROW_ON_ERROR));

        $payload = $this->base64UrlEncode(json_encode($claims, JSON_THROW_ON_ERROR));
        $signingInput = "{$header}.{$payload}";

        openssl_sign($signingInput, $signature, $this->privateKeyPem, OPENSSL_ALGO_SHA256);

        return "{$signingInput}." . $this->base64UrlEncode($signature);
    }

    private function base64UrlEncode(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }
}
