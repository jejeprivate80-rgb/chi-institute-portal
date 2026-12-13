<?php
return [
    'name_ar' => 'معهد القاهرة العالي للهندسة وعلوم الحاسب والإدارة',
    'name_short_ar' => 'معهد القاهرة العالي',
    'name_en' => 'Cairo Higher Institute for Engineering, Computer Science and Management',
    'short' => 'CHI',

    // Contact details shown on the login page. The phone number is supplied by
    // the institute; override it from the environment once she confirms it.
    'whatsapp' => env('CHI_WHATSAPP', '201031834750'),
    'phone' => env('CHI_PHONE', '+20 103 183 4750'),
    'phone_display' => env('CHI_PHONE_DISPLAY', '0103 183 4750'),
    'email' => env('CHI_EMAIL', 'info@chi.edu.eg'),
    'address_ar' => 'القاهرة، مصر',

    'academic_year' => '2026/2027',
    'max_credit_hours' => 16,
    'pass_mark' => 50,

    // Where uploaded PDFs live (public disk path, works on shared hosting
    // without storage:link).
    'upload_dir' => 'uploads',
];
