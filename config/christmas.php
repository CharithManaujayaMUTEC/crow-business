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
            'tagline' => 'Snowfall, glowing lights and snowy hills',
            'features' => ['Depth snowfall with gentle wind', 'Glowing string lights', 'Snowy hills with sparkles', 'Easy on/off after the season'],
        ],
        'festive' => [
            'name' => 'Festive',
            'level' => 2,
            'price' => 12500,
            'tagline' => 'Holly garlands, snowy pines and ornaments',
            'features' => ['Everything in Sparkle', 'Holly & pine corner garlands with bells', 'Snow-capped Christmas trees', 'Swinging glass ornaments', 'Merry Christmas greeting banner'],
        ],
        'magic' => [
            'name' => 'Magic',
            'level' => 3,
            'price' => 20000,
            'tagline' => 'The full Christmas experience',
            'features' => ['Everything in Festive', 'Santa & sleigh flying across', 'Wrapped gifts under the trees', 'Live countdown to Christmas', 'Priority install within 24 hours'],
        ],
    ],
];
