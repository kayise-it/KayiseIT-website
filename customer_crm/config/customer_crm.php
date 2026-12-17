<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Source of truth
    |--------------------------------------------------------------------------
    |
    | This package owns CRM identity (leads + customers). Kit Accounting stores
    | CRM customer_id + customer_snapshot on invoices — no AR customer stubs.
    |
    */

    'table' => 'clients',

    /*
    |--------------------------------------------------------------------------
    | Pipeline statuses (migrated from Kit Accounting leads)
    |--------------------------------------------------------------------------
    */

    'pipeline_statuses' => [
        'new',
        'contacted',
        'qualified',
        'won',
        'lost',
        'archived',
    ],

    'record_kinds' => [
        'lead',
        'client',
    ],

    'priorities' => [
        'low',
        'medium',
        'high',
    ],

    /*
    |--------------------------------------------------------------------------
    | Partner M2M (Kit / Vine Hub / Dilton / KAYISE OS)
    |--------------------------------------------------------------------------
    |
    | Prefer a minted HS256 JWT (typ=m2m, aud=customer-crm). A static bearer
    | token is also accepted for local/dev when JWT secret is unset.
    | Claim shape: iss, aud, sub, typ|token_use, company_id, exp (see M2mClaims).
    |
    */

    'm2m' => [
        'jwt_secret' => env('CUSTOMER_CRM_M2M_JWT_SECRET'),
        'static_token' => env('CUSTOMER_CRM_M2M_TOKEN'),
        'audience' => env('CUSTOMER_CRM_M2M_AUD', 'customer-crm'),
        'algorithm' => 'HS256',
        'issuer' => env('CUSTOMER_CRM_M2M_ISS', env('OIDC_ISSUER')),
        'expected_iss' => env('CUSTOMER_CRM_M2M_EXPECTED_ISS', env('OIDC_ISSUER')),
        'allowed_ips' => array_values(array_filter(array_map(
            'trim',
            explode(',', (string) env('CUSTOMER_CRM_ALLOWED_IPS', ''))
        ))),
    ],

    'rate_limit' => env('CUSTOMER_CRM_M2M_RATE_LIMIT', '60,1'),

    /*
    |--------------------------------------------------------------------------
    | Kayise IT commission (gross profit × cash collected)
    |--------------------------------------------------------------------------
    |
    | CRM owns attribution + payable commission events. Kit / billing systems
    | report invoice totals, delivery cost (GP), and payments via staff or M2M.
    | Rates are of gross profit (revenue − delivery cost), never of revenue.
    |
    | Bands are marginal and fill once per deal, in order, as cash clears.
    | Above large_deal_gp the quotation carries a written tail rate.
    |
    */

    'commission' => [
        'currency' => 'ZAR',
        'vat_exclusive' => true,

        /** Marginal rates on collected gross profit of one deal. */
        'gp_bands' => [
            ['up_to' => 20000, 'rate' => 0.15],
            ['up_to' => 45000, 'rate' => 0.10],
            ['up_to' => 250000, 'rate' => 0.12],
        ],

        /** Written on the quotation before it is issued, for GP above large_deal_gp. */
        'tail_rates' => [
            'originated' => 0.05,
            'led' => 0.04,
            'company' => 0.03,
        ],

        'large_deal_gp' => 250000,

        /** Lead who closed with an assistant, then the assistant. */
        'split' => [
            'lead' => 0.60,
            'support' => 0.40,
        ],

        'recurring_months' => 12,

        'profit_pool' => [
            'enabled' => true,
            'share_of_surplus' => 0.075,
            'quarterly_gp_target' => (float) env('CUSTOMER_CRM_QUARTERLY_GP_TARGET', 0),
        ],

        'deal_types' => [
            'new_client',
            'upsell',
            'recurring',
            'strategic',
        ],

        'attribution_modes' => [
            'solo',
            'split',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Signed webhooks (Kit outbox → CRM)
    |--------------------------------------------------------------------------
    */
    'webhooks' => [
        'secret' => env('CUSTOMER_CRM_WEBHOOK_SECRET', env('CRM_WEBHOOK_SECRET')),
    ],

];
