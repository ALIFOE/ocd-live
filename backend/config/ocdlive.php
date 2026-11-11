<?php

/*
|--------------------------------------------------------------------------
| OCD Live — règles métier
|--------------------------------------------------------------------------
| Tout ce que Bovann Group peut vouloir ajuster sans toucher au code.
| Les heures sont saisies dans le fuseau du studio (Lomé, UTC+0) et
| stockées en UTC en base.
*/

return [

    'brand' => env('OCD_BRAND', 'OCD Live'),
    'operator' => env('OCD_OPERATOR', 'Bovann Group'),
    'channel' => env('OCD_CHANNEL', 'House of Challenge'),

    'studio_timezone' => env('OCD_STUDIO_TZ', 'Africa/Lome'),
    'currency' => env('OCD_CURRENCY', 'XOF'),

    // Date d'ouverture des réservations annoncée dans la vidéo.
    'opens_on' => env('OCD_BOOKING_OPENS_ON', '2026-12-01'),

    // Jusqu'où le calendrier est réservable, et délai minimum avant un live.
    'horizon_days' => (int) env('OCD_BOOKING_HORIZON_DAYS', 90),
    'min_notice_hours' => (int) env('OCD_MIN_NOTICE_HOURS', 24),

    // Une séance = 1 h 30 ; tampon de mise en place entre deux séances.
    'session_minutes' => (int) env('OCD_SESSION_MINUTES', 90),
    'buffer_minutes' => (int) env('OCD_BUFFER_MINUTES', 30),

    // Durée de blocage d'un créneau pendant le paiement.
    'hold_minutes' => (int) env('OCD_HOLD_MINUTES', 10),

    // Rappels automatiques avant le live (en minutes).
    'reminders' => [
        'j3' => 3 * 24 * 60,
        'j1' => 24 * 60,
        'h2' => 2 * 60,
    ],

    'contact' => [
        'phone' => env('OCD_CONTACT_PHONE', '+228 00 00 00 00'),
        'whatsapp' => env('OCD_CONTACT_WHATSAPP', '22800000000'),
        'email' => env('OCD_CONTACT_EMAIL', 'contact@ocdlive.tg'),
        'address' => env('OCD_CONTACT_ADDRESS', 'Studio OCD Live, Lomé, Togo'),
        'hours' => env('OCD_CONTACT_HOURS', 'Lundi – samedi, 8 h – 20 h'),
    ],

    'social' => [
        'facebook' => env('OCD_SOCIAL_FACEBOOK', '#'),
        'tiktok' => env('OCD_SOCIAL_TIKTOK', '#'),
        'youtube' => env('OCD_SOCIAL_YOUTUBE', '#'),
        'instagram' => env('OCD_SOCIAL_INSTAGRAM', '#'),
    ],

    // Destinataires internes des alertes « nouvelle réservation ».
    'admin_notifications' => [
        'email' => env('OCD_ADMIN_EMAIL', 'reservations@ocdlive.tg'),
        'whatsapp' => env('OCD_ADMIN_WHATSAPP'),
    ],

    'payments' => [
        // manual = numéro Mobile Money affiché + référence saisie + validation admin.
        // cinetpay = agrégateur (T-Money, Flooz, carte) dès que le compte marchand est ouvert.
        'driver' => env('OCD_PAYMENT_DRIVER', 'manual'),

        'manual' => [
            'account_name' => env('OCD_MOMO_ACCOUNT_NAME', 'Bovann Group'),
            'tmoney' => env('OCD_MOMO_TMONEY', '+228 90 00 00 00'),
            'flooz' => env('OCD_MOMO_FLOOZ', '+228 99 00 00 00'),
        ],
    ],

    'modes' => [
        'presentiel' => 'En présentiel (studio à Lomé)',
        'distance' => 'À distance (Afrique & monde)',
    ],

    // Pays proposés dans le formulaire (ISO 3166-1 alpha-2).
    'countries' => [
        'TG' => 'Togo',
        'BJ' => 'Bénin',
        'GH' => 'Ghana',
        'CI' => "Côte d'Ivoire",
        'BF' => 'Burkina Faso',
        'SN' => 'Sénégal',
        'ML' => 'Mali',
        'NE' => 'Niger',
        'NG' => 'Nigeria',
        'CM' => 'Cameroun',
        'CF' => 'Centrafrique',
        'GA' => 'Gabon',
        'CG' => 'Congo',
        'CD' => 'RD Congo',
        'FR' => 'France',
        'BE' => 'Belgique',
        'DE' => 'Allemagne',
        'CA' => 'Canada',
        'US' => 'États-Unis',
        'OTHER' => 'Autre pays',
    ],
];
