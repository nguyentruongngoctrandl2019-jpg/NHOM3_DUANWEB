
<?php

use App\Controllers\AdminManagementController;

return [
    

    // DANH MUC
    [
        'name' => 'admin.categories',
        'method' => 'GET',
        'path' => '/admin/categories',
        'handler' => [AdminManagementController::class, 'categories'],
        'access' => 'categories.manage',
    ],
    [
        'name' => 'admin.categories.save',
        'method' => 'POST',
        'path' => '/admin/categories/save',
        'handler' => [AdminManagementController::class, 'saveCategory'],
        'access' => 'categories.manage',
    ],
    [
        'name' => 'admin.categories.delete',
        'method' => 'POST',
        'path' => '/admin/categories/{id}/delete',
        'handler' => [AdminManagementController::class, 'deleteCategory'],
        'access' => 'categories.manage',
    ],

    // KHO HANG
    [
        'name' => 'admin.inventory',
        'method' => 'GET',
        'path' => '/admin/inventory',
        'handler' => [AdminManagementController::class, 'inventory'],
        'access' => 'inventory.manage',
    ],
    [
        'name' => 'admin.inventory.update',
        'method' => 'POST',
        'path' => '/admin/inventory/{id}/update',
        'handler' => [AdminManagementController::class, 'updateStock'],
        'access' => 'inventory.manage',
    ],

    // NGUOI DUNG
    [
        'name' => 'admin.users',
        'method' => 'GET',
        'path' => '/admin/users',
        'handler' => [AdminManagementController::class, 'users'],
        'access' => 'users.manage',
    ],
    [
        'name' => 'admin.users.lock',
        'method' => 'POST',
        'path' => '/admin/users/{id}/lock',
        'handler' => [AdminManagementController::class, 'lockUser'],
        'access' => 'users.manage',
    ],
];
