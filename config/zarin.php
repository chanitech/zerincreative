<?php

/*
|--------------------------------------------------------------------------
| ZARIN Creative – site settings
|--------------------------------------------------------------------------
|
| Company details shown across the website (footer, contact page, structured
| data).
|
*/

return [

    'name' => 'ZARIN Creative',

    'tagline' => 'Integrated Creative & Digital Solutions',

    'description' => 'ZARIN Creative brings strategy, design, content and digital together to help businesses build brands, communicate value and grow.',

    'email' => 'info@zarincreative.co.tz',

    'whatsapp_url' => 'https://wa.me/message/3OJWTD2V6MGZM1',

    'instagram_url' => 'https://www.instagram.com/zarin.creative',

    'location' => 'Zanzibar, Tanzania',

    // Where contact-form enquiries are emailed.
    'inbox' => env('ZARIN_INBOX_EMAIL') ?: 'info@zarincreative.co.tz',

    // Choices on the enquiry form in addition to the services in the database.
    'extra_enquiry_options' => ['Integrated project', 'ShulePRO', 'Not sure yet'],

    'budgets' => [
        'Below TZS 500,000',
        'TZS 500,000 to 2,000,000',
        'TZS 2,000,000 to 5,000,000',
        'TZS 5,000,000 to 10,000,000',
        'Above TZS 10,000,000',
    ],

];
