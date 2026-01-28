<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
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

    'zimra' => [
        'base_url' => env('ZIMRA_BASE_URL'),
        'receipt_endpoint' => env('ZIMRA_RECEIPT_ENDPOINT', '/receipts/submit'),
        'credit_endpoint' => env('ZIMRA_CREDIT_ENDPOINT', '/api/taxinfo/submit-credit-note'),
        'debit_endpoint' => env('ZIMRA_DEBIT_ENDPOINT', '/api/taxinfo/submit-debit-note'),
        'token' => env('ZIMRA_TOKEN'),
    ],

];
