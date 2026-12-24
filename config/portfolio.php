<?php

return [
    // The one account allowed to manage projects. Values come from .env.
    'owner' => [
        'name' => env('OWNER_NAME', 'Portfolio Owner'),
        'email' => env('OWNER_EMAIL'),
        'password' => env('OWNER_PASSWORD'),
    ],
];
