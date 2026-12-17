<?php

/*
|--------------------------------------------------------------------------
| Église Baptiste SHALOM — règles techniques
|--------------------------------------------------------------------------
| Réglages techniques du site (réservations, paiements, contacts).
| Les textes de l'église se trouvent dans config/eglise.php.
| Les heures sont saisies dans le fuseau du site (Lomé, UTC+0) et
| stockées en UTC en base.
*/

return [

    'brand' => env('OCD_BRAND', 'Église Baptiste SHALOM'),
    'operator' => env('OCD_OPERATOR', 'Association AGAPE'),
    'channel' => env('OCD_CHANNEL', 'Convention Baptiste du Togo'),

    'studio_timezone' => env('OCD_STUDIO_TZ', 'Africa/Lome'),
    'currency' => env('OCD_CURRENCY', 'XOF'),

    // Date d'ouverture des inscriptions en ligne.
    'opens_on' => env('OCD_BOOKING_OPENS_ON', '2026-12-01'),

    // Jusqu'où le calendrier est réservable, et délai minimum avant une session.
    'horizon_days' => (int) env('OCD_BOOKING_HORIZON_DAYS', 90),
    'min_notice_hours' => (int) env('OCD_MIN_NOTICE_HOURS', 24),

    // Durée d'une session et tampon entre deux sessions.
    'session_minutes' => (int) env('OCD_SESSION_MINUTES', 90),
    'buffer_minutes' => (int) env('OCD_BUFFER_MINUTES', 30),

    // Durée de blocage d'un créneau pendant le paiement.
    'hold_minutes' => (int) env('OCD_HOLD_MINUTES', 10),

    // Rappels automatiques avant une session (en minutes).
    'reminders' => [
        'j3' => 3 * 24 * 60,
        'j1' => 24 * 60,
        'h2' => 2 * 60,
    ],

    'contact' => [
        'phone' => env('OCD_CONTACT_PHONE', '+228 00 00 00 00'),
        'whatsapp' => env('OCD_CONTACT_WHATSAPP', '22800000000'),
        'email' => env('OCD_CONTACT_EMAIL', 'contact@eglise-shalom.tg'),
        'address' => env('OCD_CONTACT_ADDRESS', '[Adresse exacte à compléter], Lomé, Togo'),
        'hours' => env('OCD_CONTACT_HOURS', 'Dimanche 8 h – 10 h 30 · Mercredi 18 h – 19 h 30'),
    ],

    'social' => [
        'facebook' => env('OCD_SOCIAL_FACEBOOK', '#'),
        'tiktok' => env('OCD_SOCIAL_TIKTOK', '#'),
        'youtube' => env('OCD_SOCIAL_YOUTUBE', '#'),
        'instagram' => env('OCD_SOCIAL_INSTAGRAM', '#'),
    ],

    // Destinataires internes des alertes « nouvelle inscription ».
    'admin_notifications' => [
        'email' => env('OCD_ADMIN_EMAIL', 'inscriptions@eglise-shalom.tg'),
        'whatsapp' => env('OCD_ADMIN_WHATSAPP'),
    ],

    'payments' => [
        // manual = numéro Mobile Money affiché + référence saisie + validation admin.
        // cinetpay = agrégateur (T-Money, Flooz, carte) dès que le compte marchand est ouvert.
        'driver' => env('OCD_PAYMENT_DRIVER', 'manual'),

        'manual' => [
            'account_name' => env('OCD_MOMO_ACCOUNT_NAME', 'Association AGAPE'),
            'tmoney' => env('OCD_MOMO_TMONEY', '+228 90 00 00 00'),
            'flooz' => env('OCD_MOMO_FLOOZ', '+228 99 00 00 00'),
        ],
    ],

    'modes' => [
        'presentiel' => 'Sur place (au temple)',
        'distance' => 'En ligne (visioconférence)',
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
