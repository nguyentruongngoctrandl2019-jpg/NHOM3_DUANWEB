<?php

declare(strict_types=1);

use App\Controllers\AdminOrderController;
use App\Controllers\OrderController;

return [
    [
        'name' => 'orders.index',
        'method' => 'GET',
        'path' => '/orders',
        'handler' => [OrderController::class, 'index'],
        'access' => 'login',
    ],
    [
        'name' => 'orders.show',
        'method' => 'GET',
        'path' => '/orders/{publicId}',
        'handler' => [OrderController::class, 'show'],
        'access' => 'login',
    ],
    [
        'name' => 'orders.cancel',
        'method' => 'POST',
        'path' => '/orders/{publicId}/cancel',
        'handler' => [OrderController::class, 'cancel'],
        'access' => 'login',
    ],
    [
        'name' => 'admin.orders',
        'method' => 'GET',
        'path' => '/admin/orders',
        'handler' => [AdminOrderController::class, 'index'],
        'access' => 'orders.manage',
    ],
    [
        'name' => 'admin.orders.status',
        'method' => 'POST',
        'path' => '/admin/orders/{publicId}/status',
        'handler' => [AdminOrderController::class, 'status'],
        'access' => 'orders.manage',
    ],
];