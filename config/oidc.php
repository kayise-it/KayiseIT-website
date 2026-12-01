<?php

$appUrl = rtrim((string) env('APP_URL', 'http://127.0.0.1:8002'), '/');

return [
    /*
    | Local defaults use APP_URL / localhost. In production set:
    |   APP_URL=https://kayiseit.com
    |   OIDC_ISSUER=https://auth.kayiseit.com/realms/kayise
    |   OIDC_REDIRECT_URI / OIDC_POST_LOGOUT_REDIRECT_URI (or rely on APP_URL)
    | and register the same redirect URIs on the IdP client.
    */
    'enabled' => (bool) env('OIDC_ENABLED', true),
    'issuer' => rtrim((string) env('OIDC_ISSUER', 'http://localhost:8080/realms/kayise'), '/'),
    'client_id' => env('OIDC_CLIENT_ID', 'website-bff'),
    'client_secret' => env('OIDC_CLIENT_SECRET', 'change-me-website-bff'),
    'redirect_uri' => env('OIDC_REDIRECT_URI', $appUrl.'/auth/oidc/callback'),
    'post_logout_redirect_uri' => env('OIDC_POST_LOGOUT_REDIRECT_URI', $appUrl.'/'),
    'scopes' => 'openid email profile',
    'auto_provision' => (bool) env('OIDC_AUTO_PROVISION', false),
];
