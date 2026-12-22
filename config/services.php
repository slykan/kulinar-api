<?php

$firebaseCredentials = env('FIREBASE_CREDENTIALS', storage_path('app/private/firebase-service-account.json'));
$firebaseProjectId = env('FIREBASE_PROJECT_ID');
if (! $firebaseProjectId && is_readable($firebaseCredentials)) {
    // u config cache ide samo javni project ID, privatni ključ ostaje u datoteci
    $firebaseProjectId = json_decode(file_get_contents($firebaseCredentials), true)['project_id'] ?? null;
}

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

    // Sign in with Apple: Services ID (web), bundle ID (iOS), .p8 ključ izvan gita; bez ključa gumb se ne prikazuje
    'apple' => [
        'client_id' => env('APPLE_CLIENT_ID'),
        'bundle_id' => env('APPLE_BUNDLE_ID', 'com.kulinar.app'),
        'team_id' => env('APPLE_TEAM_ID'),
        'key_id' => env('APPLE_KEY_ID'),
        'key_path' => env('APPLE_KEY_PATH', storage_path('app/private/apple-signin.p8')),
    ],

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_REDIRECT_URI', 'http://kulinar.test/api/auth/google/callback'),
    ],

    'firebase' => [
        'project_id' => $firebaseProjectId,
        'credentials' => $firebaseCredentials,
    ],

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret'   => env('TURNSTILE_SECRET_KEY'),
    ],

    // Puls: tajna za provjeru poziva /s/podaci (ID posjetitelja), ista kao u postavkama stranice na Pulsu
    'puls' => ['veza_tajna' => env('PULS_VEZA_TAJNA')],

];
