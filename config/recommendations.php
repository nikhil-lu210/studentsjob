<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Recommendation weights
    |--------------------------------------------------------------------------
    |
    | Overall score = (skills score * skills_weight) + (preferences score * preferences_weight).
    | Each part is already 0-100. Change these two numbers to reweight the ranking.
    | The dissertation starts at 60% skills and 40% preferences.
    |
    */

    'skills_weight' => 0.60,

    'preferences_weight' => 0.40,

];
