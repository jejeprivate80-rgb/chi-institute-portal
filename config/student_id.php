<?php
/*
|--------------------------------------------------------------------------
| Student ID generation (single configurable source of truth)
|--------------------------------------------------------------------------
| The institute's wording allows more than one reading of the ID format, so
| every rule lives here and App\Support\StudentId is the only place that
| builds an ID. Changing the scheme below is the only change needed.
|
| Confirmed scheme (option "a"):  YYYY + DD + NNN
|   2024 03 001  -> first Computer Science student admitted in 2024
|   2024 04 001  -> first Engineering student admitted in 2024
|   2024 05 001  -> first Business student admitted in 2024
|
| Alternatives kept switchable:
|   scheme "compact" : YYYY + DD + N            (7 digits, max 10 per dept-year)
|   scheme "block"   : YYYY + NNN from a per-department block start
|                       (CS 030..329, ENG 330..629, BUS 630..929)
*/
return [
    // 'standard' (YYYY+DD+NNN) | 'compact' (YYYY+DD+N) | 'block' (YYYY+NNN)
    'scheme' => env('STUDENT_ID_SCHEME', 'standard'),

    // Department code used inside the ID.
    'dept_codes' => [
        'CS'  => '03',
        'ENG' => '04',
        'BUS' => '05',
    ],

    // First academic year of the current academic year (2026/2027).
    // Year level 1 -> 2026, level 2 -> 2025, level 3 -> 2024, level 4 -> 2023,
    // level 5 -> 2022.  yearPart = base_year - (level - 1)
    'base_year' => 2026,

    // Serial numbering.
    'serial_digits' => 3,
    'serial_start'  => 1,

    // Used by the "block" scheme only.
    'block_start' => [
        'CS'  => 30,
        'ENG' => 40,
        'BUS' => 50,
    ],
    'block_size' => 300,
];
