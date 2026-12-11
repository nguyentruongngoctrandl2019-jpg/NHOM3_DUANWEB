<?php

declare(strict_types=1);

use App\Controllers\AdminOrderController;
use App\Controllers\OrderController;

return [
    // Khách hàng xem danh sách đơn hàng
    [
        'name' => 'orders.index',
        'method' => 'GET',
        'path' => '/orders',
        'handler' => [OrderController::class, 'index'],
        'access' => 'login',
    ],

    // Khách hàng xem chi tiết đơn hàng
    [
        'name' => 'orders.show',
        'method' => 'GET',
        'path' => '/orders/{publicId}',
        'handler' => [OrderController::class, 'show'],
        'access' => 'login',
    ],

    // Khách hàng hủy đơn hàng
    [
        'name' => 'orders.cancel',
        'method' => 'POST',
        'path' => '/orders/{publicId}/cancel',
        'handler' => [OrderController::class, 'cancel'],
        'access' => 'login',
    ],

    // Admin xem danh sách đơn hàng
    [
        'name' => 'admin.orders',
        'method' => 'GET',
        'path' => '/admin/orders',
        'handler' => [AdminOrderController::class, 'index'],
        'access' => 'orders.manage',
    ],

    // Admin cập nhật trạng thái đơn hàng
    [
        'name' => 'admin.orders.status',
        'method' => 'POST',
        'path' => '/admin/orders/{publicId}/status',
        'handler' => [AdminOrderController::class, 'status'],
        'access' => 'orders.manage',
    ],
];
