<?php

/*
|--------------------------------------------------------------------------
| Zarin Creative – site settings
|--------------------------------------------------------------------------
|
| Company details shown across the website (header, footer, contact page,
| structured data). Every value can be overridden from the .env file so the
| same codebase works in local, staging and production environments.
|
*/

return [

    'name' => env('ZARIN_NAME', 'Zarin Creative'),

    'tagline' => 'Strategy. Design. Content. Digital.',

    'description' => 'Zarin Creative brings strategy, design, storytelling and digital technology together to transform ideas into memorable brand experiences.',

    'partner' => [
        'name' => 'CHANI Technologies',
        'url' => env('ZARIN_PARTNER_URL'),
    ],

    'contact' => [
        // Public contact details. Leave empty to hide them on the website.
        'email' => env('ZARIN_EMAIL'),
        'phone' => env('ZARIN_PHONE'),
        'whatsapp' => env('ZARIN_WHATSAPP'), // International format, digits only, e.g. 255700000000
        'location' => env('ZARIN_LOCATION', 'Tanzania'),

        // Where new contact-form enquiries are delivered.
        'inbox' => env('ZARIN_INBOX_EMAIL', env('ZARIN_EMAIL')),
    ],

    'social' => array_filter([
        'instagram' => env('ZARIN_INSTAGRAM'),
        'linkedin' => env('ZARIN_LINKEDIN'),
        'facebook' => env('ZARIN_FACEBOOK'),
        'x' => env('ZARIN_X'),
    ]),

    // Options offered in the "What can we help with?" field on the contact form.
    'enquiry_topics' => [
        'strategy' => 'Strategy & marketing',
        'brand-identity' => 'Brand identity & graphic design',
        'social-media' => 'Social media & campaigns',
        'content' => 'Photography & film',
        'digital' => 'Website or digital product',
        'other' => 'Something else',
    ],

];
