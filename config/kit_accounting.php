<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kit Accounting (server-to-server only)
    |--------------------------------------------------------------------------
    |
    | Laravel calls Kit partner APIs with an M2M Bearer token. Never expose
    | KIT_ACCOUNTING_M2M_TOKEN to the browser or REACT_APP_* / Vite public env.
    |
    */

    'base_url' => rtrim((string) env('KIT_ACCOUNTING_BASE_URL', 'http://127.0.0.1:3000'), '/'),

    'm2m_token' => (string) env('KIT_ACCOUNTING_M2M_TOKEN', ''),

    /** Mongo company _id pinned in the M2M JWT — used only for local checks / docs. */
    'company_id' => (string) env('KIT_ACCOUNTING_COMPANY_ID', ''),

    'timeout' => (int) env('KIT_ACCOUNTING_HTTP_TIMEOUT', 15),

    'connect_timeout' => (int) env('KIT_ACCOUNTING_CONNECT_TIMEOUT', 5),

];
