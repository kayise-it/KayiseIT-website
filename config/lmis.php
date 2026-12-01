<?php

return [

    /*
    |--------------------------------------------------------------------------
    | LMIS partner API (server-to-server only)
    |--------------------------------------------------------------------------
    |
    | Learners SoT lives on LMIS. Laravel calls partner routes with an M2M
    | Bearer token. Never expose LMIS_M2M_TOKEN to the browser.
    |
    | Programme outbox sync may still use SiteSetting credentials; partner
    | learner reads prefer these env values (Kit-style).
    |
    */

    'base_url' => rtrim((string) env('LMIS_BASE_URL', 'http://127.0.0.1:3002'), '/'),

    /** Staff UI (Next.js) — dashboard “managed in LMIS” deep links */
    'web_url' => rtrim((string) env('LMIS_WEB_URL', 'http://localhost:3010'), '/'),

    'm2m_token' => (string) env('LMIS_M2M_TOKEN', ''),

    /*
    | Optional mirror of LMIS_PARTNER_INSTITUTION_ID for docs/diagnostics only.
    | Tenant scoping is enforced on LMIS; Website never sends this as authority.
    */
    'partner_institution_id' => (string) env('LMIS_PARTNER_INSTITUTION_ID', '2dd9b7ea-3835-466e-8846-e125c2945b29'),

    'timeout' => (int) env('LMIS_HTTP_TIMEOUT', 10),

    'connect_timeout' => (int) env('LMIS_CONNECT_TIMEOUT', 5),

    'max_attempts' => (int) env('LMIS_MAX_ATTEMPTS', 10),

];
