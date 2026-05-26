<?php

use App\Models\Access\User\User;

return [



    'guards' => [

        'api' => [

            'driver' => 'token',

            'provider' => 'users',

        ],

    ],
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => User::class,
        ],
    ],
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets', // or password_resets
            'expire' => 60,
            'throttle' => 60,
        ],
    ],
    'password_timeout' => 10800,




];

