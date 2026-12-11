<?php

declare(strict_types=1);

use App\Controllers\AdminDashboardController;

return [
    [
        'name' => 'admin.dashboard',
        'method' => 'GET',
        'path' => '/admin/dashboard',
        'handler' => [
            AdminDashboardController::class,
            'index'
        ],
        'access' => 'products.manage',
    ],
];
