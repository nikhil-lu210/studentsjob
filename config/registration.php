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

    /*
    |--------------------------------------------------------------------------
    | Rejection message template
    |--------------------------------------------------------------------------
    |
    | Placeholders: :label :email
    | Used for unapproved domains and already-registered emails (default path).
    |
    */

    'rejection_message' => 'Use your university student email address to create an account. If you need help, contact :label at :email.',

];
