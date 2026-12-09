<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Student applications live
    |--------------------------------------------------------------------------
    |
    | When false (default), the detail page shows that applications are not
    | open yet. When true, the UI acknowledges the switch — but ApplyToJob
    | still refuses to claim success until applications are persisted.
    |
    */

    'live' => (bool) env('STUDENT_APPLICATIONS_LIVE', false),

];
