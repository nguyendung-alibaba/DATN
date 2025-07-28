<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | Dùng để lưu thông tin cấu hình cho các dịch vụ bên thứ ba như:
    | gửi email (Postmark, AWS SES, Resend), gửi thông báo (Slack).
    |
    */

    // Dịch vụ gửi mail Postmark
    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    // Dịch vụ gửi mail của AWS (SES)
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // Dịch vụ gửi mail Resend (dễ tích hợp, đơn giản)
    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    // Gửi thông báo lên Slack thông qua bot
    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
