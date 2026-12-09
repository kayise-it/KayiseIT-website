<?php

return [

    /*
    | Public hosts that serve this MCP over HTTPS.
    | Loopback (localhost, 127.0.0.1, ::1) is allowed only when APP_ENV is local or testing.
    */

    'production_hosts' => ['kayiseit.com', 'www.kayiseit.com'],

    'loopback_hosts' => ['localhost', '127.0.0.1', '::1'],

    /*
    | Extra hosts for a local tunnel or MAMP vhost. Ignored when APP_ENV is production.
    */

    'extra_hosts' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('MCP_EXTRA_HOSTS', ''))
    ))),

    'protocol_versions' => ['2025-03-26', '2024-11-05'],

    'protocol_version' => '2025-03-26',

    'read_abilities' => ['catalog:read', 'staff:read', 'crm:read'],

];
