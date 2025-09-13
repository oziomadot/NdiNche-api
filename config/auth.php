<?php

return [
'defaults' => [
    'guard' => 'staff', // Set 'staff' as default if that's what you want
    'passwords' => 'staff',
],

'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],

      'api' => [
        'driver' => 'sanctum',
        'provider' => 'users',
    ],

    // ADD THIS
    'staff' => [
        'driver' => 'session',
        'provider' => 'staffs',
    ],
],

'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],

    // ADD THIS
    'staffs' => [
        'driver' => 'eloquent',
        'model' => App\Models\Staff::class,
    ],
],

'passwords' => [
    'users' => [
        'provider' => 'users',
        'table' => 'password_resets',
        'expire' => 60,
        'throttle' => 60,
    ],

    // ADD THIS IF USING PASSWORD RESETS FOR STAFF
    'staff' => [
        'provider' => 'staff',
        'table' => 'password_resets',
        'expire' => 60,
        'throttle' => 60,
    ],
],


];
