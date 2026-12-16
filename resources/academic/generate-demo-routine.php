<?php

$days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

$programs = [
    ['MSc', 'ISDI', 'Information Systems & Digital Innovation', 3, [
        ['501', 'Research Methods'], ['502', 'Digital Strategy'], ['503', 'Data Analytics'],
        ['504', 'Enterprise Systems'], ['505', 'UX Research'], ['506', 'Cloud Architectures'],
        ['507', 'AI for Business'], ['508', 'Cybersecurity Fundamentals'],
    ]],
    ['BSc', 'CSC', 'Computer Science', 6, [
        ['201', 'Programming I'], ['202', 'Programming II'], ['210', 'Discrete Mathematics'],
        ['220', 'Data Structures'], ['230', 'Databases'], ['240', 'Operating Systems'],
        ['250', 'Computer Networks'], ['310', 'Software Engineering'], ['320', 'Web Development'],
        ['330', 'Mobile Development'], ['340', 'Machine Learning'], ['350', 'Algorithms'],
    ]],
    ['BBA', 'BUS', 'Business Administration', 6, [
        ['101', 'Principles of Management'], ['110', 'Microeconomics'], ['120', 'Macroeconomics'],
        ['130', 'Marketing Fundamentals'], ['140', 'Financial Accounting'], ['150', 'Organizational Behavior'],
        ['210', 'Business Law'], ['220', 'Operations Management'], ['230', 'Strategic Management'],
        ['240', 'Entrepreneurship'],
    ]],
    ['LLB', 'LAW', 'Law', 6, [
        ['101', 'Introduction to Law'], ['110', 'Constitutional Law'], ['120', 'Criminal Law'],
        ['130', 'Contract Law'], ['140', 'European Union Law'], ['210', 'Commercial Law'],
        ['220', 'Property Law'], ['230', 'International Law'],
    ]],
    ['BSc', 'PSY', 'Psychology', 6, [
        ['101', 'Introduction to Psychology'], ['110', 'Developmental Psychology'],
        ['120', 'Social Psychology'], ['130', 'Cognitive Psychology'],
        ['210', 'Research Methods in Psychology'], ['220', 'Clinical Psychology'],
        ['230', 'Neuropsychology'],
    ]],
    ['BSc', 'NUR', 'Nursing', 6, [
        ['101', 'Fundamentals of Nursing'], ['110', 'Anatomy & Physiology'], ['120', 'Pharmacology'],
        ['130', 'Medical-Surgical Nursing'], ['210', 'Pediatric Nursing'],
        ['220', 'Community Health Nursing'], ['230', 'Mental Health Nursing'],
    ]],
    ['BSc', 'ARC', 'Architecture', 8, [
        ['101', 'Design Studio I'], ['110', 'Architectural History'], ['120', 'Building Technology'],
        ['130', 'Urban Design'], ['210', 'Design Studio II'], ['220', 'Sustainable Architecture'],
        ['230', 'Construction Management'],
    ]],
    ['BBA', 'TOU', 'Hospitality & Tourism', 6, [
        ['101', 'Intro to Tourism'], ['110', 'Hotel Operations'], ['120', 'Event Management'],
        ['130', 'Tourism Marketing'], ['210', 'Revenue Management'], ['220', 'Sustainable Tourism'],
    ]],
    ['BSc', 'ACC', 'Accounting & Finance', 6, [
        ['101', 'Financial Accounting I'], ['110', 'Managerial Accounting'], ['120', 'Corporate Finance'],
        ['130', 'Taxation'], ['210', 'Auditing'], ['220', 'Investment Analysis'],
        ['230', 'International Finance'],
    ]],
    ['BBA', 'MKT', 'Marketing', 6, [
        ['101', 'Principles of Marketing'], ['110', 'Consumer Behavior'], ['120', 'Digital Marketing'],
        ['130', 'Brand Management'], ['210', 'Marketing Research'], ['220', 'International Marketing'],
        ['230', 'Social Media Strategy'],
    ]],
];

$rooms = [
    'Room A101', 'Room A102', 'Room B201', 'Room B202', 'Room C301',
    'Lab L1', 'Lab L2', 'Lab Soft', 'Studio 1', 'Studio 2',
    'Lecture Hall 1', 'Lecture Hall 2', 'Seminar S1', 'Seminar S2', 'Online Sync',
];

$slots = [
    ['08:00', '09:30'], ['09:45', '11:15'], ['11:30', '13:00'],
    ['13:15', '14:45'], ['15:00', '16:30'], ['16:45', '18:15'], ['18:30', '20:00'],
];

$rows = [];
$roomIdx = 0;

foreach ($programs as [$degree, $prefix, $progName, $semesterCount, $courses]) {
    foreach ($courses as $i => [$num, $title]) {
        // Spread subjects across teaching semesters (exclude final no-class semester when count > 1).
        $teachingSemesters = max(1, $semesterCount - 1);
        $semesterNumber = ($i % $teachingSemesters) + 1;

        $day = $days[($i + crc32($prefix.$num)) % count($days)];
        $slot = $slots[($i + strlen($prefix)) % count($slots)];
        $rows[] = [
            $day,
            $slot[0],
            $slot[1],
            $degree,
            $progName,
            $semesterNumber,
            $prefix.$num,
            $title,
            $rooms[$roomIdx % count($rooms)],
        ];
        $roomIdx++;

        if ($i % 2 === 0) {
            $day2 = $days[($i + 3) % count($days)];
            $slot2 = $slots[($i + 2) % count($slots)];
            if ($day2 !== $day || $slot2[0] !== $slot[0]) {
                $rows[] = [
                    $day2,
                    $slot2[0],
                    $slot2[1],
                    $degree,
                    $progName,
                    $semesterNumber,
                    $prefix.$num,
                    $title,
                    $rooms[$roomIdx % count($rooms)],
                ];
                $roomIdx++;
            }
        }
    }
}

$order = array_flip($days);
usort($rows, function (array $a, array $b) use ($order): int {
    return [$order[$a[0]] ?? 9, $a[1], $a[4], $a[5], $a[6]]
        <=> [$order[$b[0]] ?? 9, $b[1], $b[4], $b[5], $b[6]];
});

$dir = __DIR__;
$header = ['day', 'start_time', 'end_time', 'degree', 'program', 'semester_number', 'subject_code', 'subject', 'location'];
$targets = [
    $dir.'/class-routine-demo.v2.csv',
    $dir.'/class-routine-demo.csv',
];

foreach ($targets as $path) {
    $handle = @fopen($path, 'w');
    if ($handle === false) {
        echo "Skipped (locked): {$path}\n";

        continue;
    }
    fputcsv($handle, $header);
    foreach ($rows as $row) {
        fputcsv($handle, $row);
    }
    fclose($handle);
    echo 'Wrote '.count($rows)." rows to {$path}\n";
}
