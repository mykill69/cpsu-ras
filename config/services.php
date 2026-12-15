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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],


    /*
    | Cloudflare Turnstile on the login form. Get keys (free) at
    | dash.cloudflare.com > Turnstile. Leaving the keys empty turns the check off.
    */
    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],

    'cpsu_one' => [
        'frame_ancestors' => env('CPSU_ONE_FRAME_ANCESTORS'),
        // `?:` (not env's default) so an empty CPSU_ONE_URL= in .env still means CPSU ONE's real address.
        'url' => env('CPSU_ONE_URL') ?: 'https://one.cpsu.edu.ph',
        'code' => env('CPSU_ONE_SYSTEM_CODE'),
        'public_key' => env('CPSU_ONE_PUBLIC_KEY'), // optional override; normally left empty
    ],

];
