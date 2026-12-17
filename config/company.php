<?php

/*
| Official KAYISE IT details, taken from resources/letterhead/source/KIT_Template.dotx.
| Header lines are the text in the default-header artwork. Footer lines are the
| text in word/footer2.xml. The template does not contain an email address;
| email is the address already published with this telephone number.
*/

return [

    'name' => 'KAYISE IT',
    'legal_name' => 'KAYISE IT (Pty) Limited',
    'registration' => '2015/184122/07',
    'vat' => '9321663180',

    'header_address' => [
        'Office 2, Second Floor, Nelbro Building,',
        '39B Brown Street, Nelspruit,',
        '1200',
    ],

    // Single line used where a contract needs one address. From the header artwork.
    'address' => 'Office 2, Second Floor, Nelbro Building, 39B Brown Street, Nelspruit, 1200',

    // Office list. First entry drives letterhead/footer; all feed Place of work.
    // lat/lng/place_id come from Google Places when an address is selected in Settings.
    'addresses' => [
        [
            'label' => 'Nelspruit',
            'lines' => [
                'Office 2, Second Floor, Nelbro Building,',
                '39B Brown Street, Nelspruit,',
                '1200',
            ],
            'lat' => null,
            'lng' => null,
            'place_id' => null,
        ],
    ],

    // Exact footer line from word/footer2.xml, including the space before the comma.
    'footer_address' => '39B Brown Street, Nelspruit , South Africa, 1200',

    'city' => 'Nelspruit',
    'phone' => '+27 87 702 2625',
    'email' => 'info@kayiseit.co.za',
    'website' => 'www.kayiseit.com',
    'website_url' => 'https://www.kayiseit.com',

    'directors' => ['Thando Hlophe'],
    'signatory_name' => 'Thando Vuyani Hlophe',
    'signatory_capacity' => 'Chief Executive Officer and Director',

    // Footer rule in word/footer2.xml (w:color). Header artwork bar measures #59BB55.
    'brand_green' => '#00B050',
    'header_green' => '#59BB55',

    'logo_path' => public_path('images/letterhead/kayise-logo.png'),
    'watermark_path' => public_path('images/letterhead/kayise-watermark.png'),
    // Public paths. Absolute URLs are added with asset() once the app has booted
    // (config files load before the URL generator has a request).
    'logo_public' => 'images/letterhead/kayise-logo.png',
    'watermark_public' => 'images/letterhead/kayise-watermark.png',

];
