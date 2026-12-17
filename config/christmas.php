<?php

return [
    // Where "customer accepted" alerts go. Leave empty to skip the email.
    'notify_email' => env('CHRISTMAS_NOTIFY_EMAIL'),

    // Decoration packages offered to customers. "level" controls which decorations the demo page shows.
    'packages' => [
        'sparkle' => [
            'name' => 'Sparkle',
            'level' => 1,
            'price' => 7500,
            'tagline' => 'Snowfall and twinkling lights',
            'features' => ['Falling snow', 'Twinkling light string', 'Easy on/off after the season'],
        ],
        'festive' => [
            'name' => 'Festive',
            'level' => 2,
            'price' => 12500,
            'tagline' => 'Garlands, ornaments and a Santa hat',
            'features' => ['Everything in Sparkle', 'Pine garlands & hanging ornaments', 'Santa hat on your logo corner', 'Merry Christmas greeting banner'],
        ],
        'magic' => [
            'name' => 'Magic',
            'level' => 3,
            'price' => 20000,
            'tagline' => 'The full Christmas experience',
            'features' => ['Everything in Festive', 'Santa & sleigh flying across', 'Bouncing gift boxes', 'Countdown to Christmas ribbon', 'Priority install within 24 hours'],
        ],
    ],
];
