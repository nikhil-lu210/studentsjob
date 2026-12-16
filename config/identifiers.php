<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identifier hashing key
    |--------------------------------------------------------------------------
    |
    | Dedicated secret for HMAC-SHA256 of normalized passport and residence
    | document numbers. Do not use APP_KEY — rotate this independently.
    |
    */

    'hash_key' => env('IDENTIFIER_HASH_KEY'),

];
