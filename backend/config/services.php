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
        'domain' => env('MAILGUN_DOMAIN', 'sandbox27bd83ac53fb47ecae6b387713baa313.mailgun.org'),
        'secret' => env('MAILGUN_SECRET', '5e05f1208f837a63e616a98f712bf85d-9ad3eb61-1ca09dcb'),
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
