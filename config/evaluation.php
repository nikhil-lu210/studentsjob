<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Load-test account export
    |--------------------------------------------------------------------------
    |
    | Written by the load-evaluation seeder so each JMeter virtual user can
    | sign in with a different synthetic account. The file is generated on
    | the machine that holds the evaluation database.
    |
    */

    'load_accounts_csv' => env(
        'LOAD_ACCOUNTS_CSV',
        base_path('evaluation/jmeter/data/accounts.csv'),
    ),

];
