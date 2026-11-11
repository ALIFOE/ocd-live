<?php

return [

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

    // Agrégateur Mobile Money (T-Money, Flooz, cartes). Activer avec OCD_PAYMENT_DRIVER=cinetpay.
    'cinetpay' => [
        'api_key' => env('CINETPAY_API_KEY'),
        'site_id' => env('CINETPAY_SITE_ID'),
        'secret_key' => env('CINETPAY_SECRET_KEY'),
        'base_url' => env('CINETPAY_BASE_URL', 'https://api-checkout.cinetpay.com/v2'),
    ],

    // WhatsApp Business Cloud API (Meta). Sans jeton, les messages sont seulement journalisés.
    'whatsapp' => [
        'enabled' => (bool) env('WHATSAPP_ENABLED', false),
        'token' => env('WHATSAPP_TOKEN'),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'version' => env('WHATSAPP_API_VERSION', 'v21.0'),
        // Modèles approuvés par Meta (obligatoires hors fenêtre de 24 h), par événement.
        'templates' => [
            'admin_alert' => env('WHATSAPP_TPL_ADMIN_ALERT'),
            'confirmed' => env('WHATSAPP_TPL_CONFIRMED'),
            'reminder' => env('WHATSAPP_TPL_REMINDER'),
            'payment_received' => env('WHATSAPP_TPL_PAYMENT_RECEIVED'),
            'refused' => env('WHATSAPP_TPL_REFUSED'),
            'cancelled' => env('WHATSAPP_TPL_CANCELLED'),
            'rescheduled' => env('WHATSAPP_TPL_RESCHEDULED'),
        ],
    ],

    // Application mobile (Flutter) : version minimale exigée et liens des stores.
    'mobile' => [
        'min_version' => env('MOBILE_MIN_VERSION', '1.0.0'),
        'store_urls' => [
            'android' => env('MOBILE_PLAY_STORE_URL'),
            'ios' => env('MOBILE_APP_STORE_URL'),
        ],
    ],

];
