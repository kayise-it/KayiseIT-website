<?php

return [

    /*
    | Company party details. One source: config/company.php (the letterhead).
    | company.php is loaded first (alphabetical), so this read sees it.
    */
    'company' => config('company'),

    /*
    | Create a draft contract automatically when a staff member is added.
    */
    'auto_draft_on_create' => (bool) env('CONTRACT_AUTO_DRAFT', true),

    /*
    | Address encoded in the signing QR. Leave empty to use this computer's
    | address on the local network, so a phone on the same Wi-Fi can open it.
    */
    'sign_host' => env('CONTRACT_SIGN_HOST'),

    /*
    | Public https origin for a phone that is not on this network, for example
    | a temporary tunnel. The QR and the copyable link use it. That host is
    | allowed to open the signature pad only.
    */
    'sign_origin' => env('CONTRACT_SIGN_ORIGIN'),

    /*
    | How long the employee has to accept before the offer lapses and they are
    | recorded as "not interested". A reminder goes out when this many hours remain.
    */
    'response_window_hours' => (int) env('CONTRACT_RESPONSE_HOURS', 72),
    'reminder_hours_before_expiry' => (int) env('CONTRACT_REMINDER_HOURS', 24),

    /*
    | An archived contract stays on file for this many years, then the record
    | and its signature files are removed.
    */
    'archive_years' => 5,

    /*
    | Copy of every contract notification goes here (leave blank to disable).
    */
    'notify_email' => env('CONTRACT_NOTIFY_EMAIL', env('MAIL_FROM_ADDRESS')),

    'types' => [
        'fixed_term' => 'Fixed term',
        'permanent' => 'Permanent',
        'part_time' => 'Part-time fixed term',
        'internship' => 'Internship / learnership',
    ],

    /*
    | Leave types. "cycle_months" is the leave cycle; "days" the entitlement per
    | cycle (annual uses the contract's annual_leave_days when one exists).
    */
    'leave_types' => [
        'annual' => ['label' => 'Annual leave', 'days' => 15, 'cycle_months' => 12, 'paid' => true],
        'sick' => ['label' => 'Sick leave', 'days' => 30, 'cycle_months' => 36, 'paid' => true],
        'family_responsibility' => ['label' => 'Family responsibility leave', 'days' => 3, 'cycle_months' => 12, 'paid' => true],
        'maternity' => ['label' => 'Maternity leave', 'days' => null, 'cycle_months' => null, 'paid' => false],
        'parental' => ['label' => 'Parental leave', 'days' => 10, 'cycle_months' => 12, 'paid' => false],
        'study' => ['label' => 'Study / exam leave', 'days' => null, 'cycle_months' => null, 'paid' => true],
        'unpaid' => ['label' => 'Unpaid leave', 'days' => null, 'cycle_months' => null, 'paid' => false],
    ],
];
