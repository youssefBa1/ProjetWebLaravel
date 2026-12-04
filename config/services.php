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

    'tmdb' => [
        'base_url' => env('TMDB_BASE_URL', 'https://api.themoviedb.org/3'),
        'api_key' => env('TMDB_API_KEY'),
        'read_access_token' => env('TMDB_READ_ACCESS_TOKEN'),
        'language' => env('TMDB_LANGUAGE', 'fr-FR'),
        'cache_ttl' => (int) env('TMDB_CACHE_TTL', 300),
    ],

    'musicbrainz' => [
        'base_url' => env('MUSICBRAINZ_BASE_URL', 'https://musicbrainz.org/ws/2'),
        'user_agent' => env('MUSICBRAINZ_USER_AGENT', 'CultPeak/1.0 (contact@example.com)'),
        'cache_ttl' => (int) env('MUSICBRAINZ_CACHE_TTL', 900),
    ],

    'cover_art_archive' => [
        'base_url' => env('COVER_ART_ARCHIVE_BASE_URL', 'https://coverartarchive.org'),
    ],

];
