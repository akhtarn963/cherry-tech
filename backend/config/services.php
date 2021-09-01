<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */

    /* 'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN', 'mg.cherrytech.tswtech.sg'),
        'secret' => env('MAILGUN_SECRET', 'key-16949bb437c645ae61d1418c1df0492b'),
    ], */
    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN', 'mg.cherrypay.cherrytech.sg'),
        'secret' => env('MAILGUN_SECRET', 'c13c14448628d48cff747ae5412adf8a-156db0f1-b95adb32'),
    ],

    'ses' => [
        'key' => env('SES_KEY'),
        'secret' => env('SES_SECRET'),
        'region' => 'us-east-1',
    ],

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],

    'stripe' => [
        'model' => App\User::class,
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
    ],

];
