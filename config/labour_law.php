<?php

/**
 * Pinned South African employment-law figures used when a contract is drafted.
 *
 * Update this file when a new Government Gazette changes the national minimum
 * wage or the BCEA earnings threshold. Drafts pick the row in force on the
 * contract start date. A contract that has already been approved keeps the
 * snapshot stored on it, so a later gazette does not rewrite a signed text.
 */
return [

    /*
    | National Minimum Wage Act 9 of 2018, section 6(5).
    | Newest row first is not required; the row with the latest effective date
    | on or before the contract start date is used.
    */
    'nmw' => [
        [
            'effective' => '2026-03-01',
            'hourly' => 30.23,
            'gazette' => 'Government Notice R.7083 in Government Gazette 54075 of 3 February 2026',
            'effective_label' => '1 March 2026',
        ],
        [
            'effective' => '2025-03-01',
            'hourly' => 28.79,
            'gazette' => 'the national minimum wage of R28.79 per hour published under Government Notice 52053 of 4 February 2025, as the rate replaced from 1 March 2026',
            'effective_label' => '1 March 2025',
        ],
    ],

    /*
    | BCEA section 6(3) earnings threshold. "Earnings" is regular annual
    | remuneration before tax, medical aid and retirement deductions. It
    | excludes employer contributions to those benefits, subsistence and
    | transport allowances, achievement awards and overtime.
    | This app only has a basic salary, so earnings are twelve times that salary.
    */
    'thresholds' => [
        [
            'effective' => '2026-05-01',
            'annual' => 269600.90,
            'gazette' => 'Government Notice 7384 in Government Gazette 54544 of 17 April 2026',
            'effective_label' => '1 May 2026',
        ],
        [
            'effective' => '2025-04-01',
            'annual' => 261748.45,
            'gazette' => 'the earnings threshold of R261,748.45 per annum in force from 1 April 2025, as the amount replaced by Government Notice 7384 in Government Gazette 54544 of 17 April 2026',
            'effective_label' => '1 April 2025',
        ],
    ],

    /*
    | LRA section 198B(2)(b). Headcount is counted from employees unless
    | LABOUR_HEADCOUNT is set. The under-two-years exemption is used only when
    | LABOUR_OPERATIONS_STARTED is set, because a missing date must not be
    | treated as a young business.
    */
    'employer' => [
        'headcount' => env('LABOUR_HEADCOUNT'),
        'operations_started' => env('LABOUR_OPERATIONS_STARTED'),
        'divided_from_existing_business' => (bool) env('LABOUR_DIVIDED_FROM_EXISTING', false),
        'conducts_more_than_one_business' => (bool) env('LABOUR_MORE_THAN_ONE_BUSINESS', false),
    ],

    /*
    | LRA section 198B(4). The wording is the justifiable reason written into
    | the contract. A reason that is not on this list is rejected.
    */
    'fixed_term_reasons' => [
        'temporary_absence' => 'the Employee is replacing another employee who is temporarily absent from work',
        'temporary_increase' => 'there is a temporary increase in the volume of work which is not expected to endure beyond 12 months',
        'training' => 'the Employee is a student or recent graduate employed in order to be trained or to gain work experience',
        'project' => 'the Employee is employed to work exclusively on a specific project that has a limited or defined duration',
        'work_permit' => 'the Employee is a non-citizen who has been granted a work permit for a defined period',
        'seasonal' => 'the work is seasonal',
        'public_works' => 'the Employee is employed for the purpose of an official public works scheme or similar public job creation scheme',
        'external_funding' => 'the position is funded by an external source for a limited period',
        'retirement' => 'the Employee has reached the normal or agreed retirement age applicable in the business',
    ],

    /*
    | Roles whose customer connection or product knowledge will support a
    | six-month non-solicitation restraint. A ban on working in the industry
    | is not used. Internships never get a restraint.
    */
    'customer_slugs' => [
        'business-developer',
        'sales-consultant',
        'business-advisor',
        'project-manager',
        'programme-manager',
        'founder-ceo',
    ],
    'technical_slugs' => [
        'iot-specialist',
    ],

    'probation_months_max' => 6,

    /*
    | SARS employees' tax for the 2027 year of assessment (1 March 2026 to
    | 28 February 2027). The rates for the year starting 1 March 2027 are not
    | published yet. Payroll from that date uses the new tables when SARS issues them.
    | https://www.sars.gov.za/tax-rates/income-tax/rates-of-tax-for-individuals/
    */
    'paye' => [
        'year_label' => 'the 2027 year of assessment (1 March 2026 to 28 February 2027)',
        'primary_rebate' => 17820,
        'secondary_rebate' => 9765,
        'tertiary_rebate' => 3249,
        'brackets' => [
            ['up_to' => 245100, 'rate' => 0.18, 'base' => 0, 'above' => 0],
            ['up_to' => 383100, 'rate' => 0.26, 'base' => 44118, 'above' => 245100],
            ['up_to' => 530200, 'rate' => 0.31, 'base' => 79998, 'above' => 383100],
            ['up_to' => 695800, 'rate' => 0.36, 'base' => 125599, 'above' => 530200],
            ['up_to' => 887000, 'rate' => 0.39, 'base' => 185215, 'above' => 695800],
            ['up_to' => 1878600, 'rate' => 0.41, 'base' => 259783, 'above' => 887000],
            ['up_to' => null, 'rate' => 0.45, 'base' => 666339, 'above' => 1878600],
        ],
    ],

    /*
    | Unemployment Insurance Contributions Act 4 of 2002, section 6.
    | Ceiling from 1 June 2021: Government Gazette 44641 of 28 May 2021.
    | Confirmed on the SARS UIF page as still R17,712 a month.
    */
    'uif' => [
        'employee_rate' => 0.01,
        'employer_rate' => 0.01,
        'monthly_ceiling' => 17712.00,
        'gazette' => 'Government Gazette 44641 of 28 May 2021',
    ],

    /*
    | Skills Development Levies Act 9 of 1999, section 3. Employer levy, not a
    | deduction from the employee. Exempt when the annual leviable amount is
    | R500,000 or less (section 4(b)).
    */
    'sdl' => [
        'rate' => 0.01,
        'annual_exemption' => 500000,
    ],
];
