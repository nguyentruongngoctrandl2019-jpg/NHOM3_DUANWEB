
<?php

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

    [
        'name' => 'admin.home',
        'method' => 'GET',
        'path' => '/admin',
        'handler' => [
            AdminDashboardController::class,
            'index'
        ],
        'access' => 'products.manage',
    ],
];
