<?php

return [

    'defaults' => [
        'guard'     => 'admin',
        'passwords' => 'admins',
    ],

    'guards' => [
        // Guard untuk Admin
        'admin' => [
            'driver'   => 'session',
            'provider' => 'admins',
        ],

        // Guard untuk Pelapor (User)
        'user' => [
            'driver'   => 'session',
            'provider' => 'users',
        ],
    ],

    'providers' => [
        // Provider Admin → model Admin
        'admins' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Admin::class,
        ],

        // Provider Pelapor → model User
        'users' => [
            'driver' => 'eloquent',
            'model'  => App\Models\User::class,
        ],
    ],

    'passwords' => [
        'admins' => [
            'provider' => 'admins',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
        'users' => [
            'provider' => 'users',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];