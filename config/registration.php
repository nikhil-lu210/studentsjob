<?php

return [

    /*
    |--------------------------------------------------------------------------
    | App-wide registration support contact
    |--------------------------------------------------------------------------
    |
    | Shown when a university email is rejected and no inactive institution
    | match supplies its own support contact. Do not hard-code a university.
    |
    */

    'support_email' => env('REGISTRATION_SUPPORT_EMAIL', 'careers@example.edu'),

    'support_label' => env('REGISTRATION_SUPPORT_LABEL', 'the careers office'),

    'placeholder_support_email' => 'careers@example.edu',

    /*
    |--------------------------------------------------------------------------
    | Rejection message template
    |--------------------------------------------------------------------------
    |
    | Placeholders: :label :email
    | Used for unapproved domains and already-registered emails (default path).
    |
    */

    'rejection_message' => 'Use your university student email address to create an account. Already registered? Sign in or reset your password. If you need help, contact :label at :email.',

    /*
    |--------------------------------------------------------------------------
    | Registration rate limits (failed attempts only)
    |--------------------------------------------------------------------------
    */

    'rate_limits' => [
        'ip' => [
            'max_attempts' => (int) env('REGISTRATION_RATE_LIMIT_IP_MAX', 60),
            'decay_seconds' => (int) env('REGISTRATION_RATE_LIMIT_IP_DECAY', 600),
        ],
        'email' => [
            'max_attempts' => (int) env('REGISTRATION_RATE_LIMIT_EMAIL_MAX', 5),
            'decay_seconds' => (int) env('REGISTRATION_RATE_LIMIT_EMAIL_DECAY', 1800),
        ],
    ],

    'rate_limit_message' => 'Too many tries from this connection. Please wait a few minutes, then try again.',

    /*
    |--------------------------------------------------------------------------
    | Domains that must never be approved (admin form + gate helper)
    |--------------------------------------------------------------------------
    */

    'blocked_public_suffixes' => [
        'ac.cy',
        'co.uk',
        'org.uk',
        'gov.uk',
        'ac.uk',
        'com.au',
        'edu.au',
        'co.nz',
        'org.nz',
        'co.za',
        'com',
        'org',
        'net',
        'edu',
        'gov',
        'info',
        'biz',
    ],

    'blocked_free_mail_domains' => [
        'gmail.com',
        'googlemail.com',
        'yahoo.com',
        'yahoo.co.uk',
        'outlook.com',
        'hotmail.com',
        'live.com',
        'msn.com',
        'icloud.com',
        'me.com',
        'mac.com',
        'aol.com',
        'proton.me',
        'protonmail.com',
        'gmx.com',
        'gmx.net',
        'mail.com',
        'yandex.com',
        'zoho.com',
    ],

];
