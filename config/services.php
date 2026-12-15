<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'oidc' => [
        'enabled' => filter_var(env('OIDC_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
        'issuer' => rtrim((string) env('OIDC_ISSUER', env('SSO_ISSUER', 'https://sdi.del.ac.id/api/openId')), '/'),
        'authorize_url' => env('OIDC_AUTHORIZE_URL', env('SSO_AUTHORIZATION_URL')),
        'token_url' => env('OIDC_TOKEN_URL', env('SSO_TOKEN_URL')),
        'userinfo_url' => env('OIDC_USERINFO_URL', env('SSO_USERINFO_URL')),
        'jwks_url' => env('OIDC_JWKS_URL', env('SSO_JWKS_URL')),
        'client_id' => env('OIDC_CLIENT_ID', env('SSO_CLIENT_ID')),
        'client_secret' => env('OIDC_CLIENT_SECRET', env('SSO_CLIENT_SECRET')),
        'redirect_uri' => env('OIDC_REDIRECT_URI', env('SSO_REDIRECT_URI')),
        'scopes' => env('OIDC_SCOPES', 'openid profile email groups'),
        'require_nonce' => filter_var(env('OIDC_REQUIRE_NONCE', false), FILTER_VALIDATE_BOOLEAN),
        'informatika_nim_prefixes' => array_values(array_filter(array_map('trim', explode(',', (string) env('OIDC_INFORMATIKA_NIM_PREFIXES', '11S'))))),
        'informatika_username_prefixes' => array_values(array_filter(array_map('trim', explode(',', (string) env('OIDC_INFORMATIKA_USERNAME_PREFIXES', 'ifs'))))),
        'cache_ttl' => (int) env('OIDC_CACHE_TTL', 3600),
    ],

    'users_service' => [
        'base_url' => rtrim((string) env('USERS_SERVICE_BASE_URL', env('API_USERS_URL', 'https://service-users.del.ac.id/api/v1')), '/'),
        'token' => env('USERS_SERVICE_TOKEN'),
        'timeout' => (int) env('USERS_SERVICE_TIMEOUT', 10),
        'informatika_prodi_ids' => array_values(array_filter(array_map('trim', explode(',', (string) env('USERS_SERVICE_INFORMATIKA_PRODI_IDS', ''))))),
    ],

];
