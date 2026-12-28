<?php

return [
    // Temporary CrowAutomobile compatibility pair; new clients use SMS Client tokens.
    'sms_purchases' => ['token' => env('SMS_PURCHASE_TOKEN')],
    'sms_api' => ['token' => env('SMS_API_TOKEN')],

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],


    'support' => [
        // Staff alert address for new tickets / client replies (set SUPPORT_NOTIFY_EMAIL in .env).
        'notify_email' => env('SUPPORT_NOTIFY_EMAIL', 'hello@crow.lk'),
    ],


];
