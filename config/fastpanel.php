<?php

declare(strict_types=1);

use App\Panelume\Resources\OrderResource;
use App\Panelume\Resources\PostResource;
use App\Panelume\Resources\UserResource;

return [
    'prefix' => 'admin',
    'middleware' => ['web', 'auth'],
    'mode' => 'full',
    // Configure existing integer user IDs deliberately; installation grants none.
    'admin_user_ids' => [],
    'public_operations' => [],
    'panels' => [
        'admin' => [
            'access_policy' => 'gate',
            'prefix' => 'admin',
            'middleware' => ['web', 'auth'],
            'resources' => [UserResource::class, PostResource::class, OrderResource::class],
            'mode' => 'full',
            'auth' => ['enabled' => true, 'guards' => ['web']],
            'channel_guards' => ['web' => ['web']],
            'public_operations' => [],
        ],
    ],
    'resources' => [
        UserResource::class,
        PostResource::class,
        OrderResource::class,
    ],
];
