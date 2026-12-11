<?php

return [
    'upload_max_kilobytes' => (int) env('ACADEMIC_ROUTINE_UPLOAD_MAX_KB', 1024),
    'upload_max_rows' => (int) env('ACADEMIC_ROUTINE_UPLOAD_MAX_ROWS', 500),
    'free_window_day_start' => '08:00',
    'free_window_day_end' => '20:00',
];
