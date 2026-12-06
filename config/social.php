<?php

return [

    /*
    | Social posting owned by this website. Credentials stay in .env.
    | Register the OAuth redirect on Meta, X, and LinkedIn.
    | SOCIAL_OAUTH_REDIRECT_URI overrides the default {APP_URL}/dashboard/social/callback.
    */

    'oauth_redirect_uri' => rtrim((string) env('SOCIAL_OAUTH_REDIRECT_URI', ''), '/'),

    'meta' => [
        'app_id' => (string) env('SOCIAL_META_APP_ID', ''),
        'app_secret' => (string) env('SOCIAL_META_APP_SECRET', ''),
        'graph_version' => (string) env('SOCIAL_META_GRAPH_VERSION', 'v25.0'),
    ],

    'x' => [
        'client_id' => (string) env('SOCIAL_X_CLIENT_ID', ''),
        'client_secret' => (string) env('SOCIAL_X_CLIENT_SECRET', ''),
    ],

    'linkedin' => [
        'client_id' => (string) env('SOCIAL_LINKEDIN_CLIENT_ID', ''),
        'client_secret' => (string) env('SOCIAL_LINKEDIN_CLIENT_SECRET', ''),
    ],

    /*
    | Public base that serves storage/app/public/social, without a trailing slash.
    | Example: https://www.kayiseit.com/storage/social
    | Instagram fetches media from this URL. Leave empty until it is public.
    */
    'media_base_url' => rtrim((string) env('SOCIAL_MEDIA_BASE_URL', ''), '/'),

    'linkedin_api_version' => '202607',

];
