
<?php

use App\Controllers\AdminProductController;

return [
    // Danh sách sản phẩm
    [
        'name' => 'admin.products.index',
        'method' => 'GET',
        'path' => '/admin/products',
        'handler' => [AdminProductController::class, 'index'],
        'access' => 'products.manage',
    ],

    // Hiển thị form thêm sản phẩm
    [
        'name' => 'admin.products.create',
        'method' => 'GET',
        'path' => '/admin/products/create',
        'handler' => [AdminProductController::class, 'create'],
        'access' => 'products.manage',
    ],

    // Lưu sản phẩm mới
    [
        'name' => 'admin.products.store',
        'method' => 'POST',
        'path' => '/admin/products/create',
        'handler' => [AdminProductController::class, 'store'],
        'access' => 'products.manage',
    ],

    // Hiển thị form sửa sản phẩm
    [
        'name' => 'admin.products.edit',
        'method' => 'GET',
        'path' => '/admin/products/{id}/edit',
        'handler' => [AdminProductController::class, 'edit'],
        'access' => 'products.manage',
    ],

    // Cập nhật sản phẩm
    [
        'name' => 'admin.products.update',
        'method' => 'POST',
        'path' => '/admin/products/{id}/edit',
        'handler' => [AdminProductController::class, 'update'],
        'access' => 'products.manage',
    ],

    // Ngừng kinh doanh sản phẩm
    [
        'name' => 'admin.products.disable',
        'method' => 'POST',
        'path' => '/admin/products/{id}/disable',
        'handler' => [AdminProductController::class, 'disable'],
        'access' => 'products.manage',
    ],

    // Điều chỉnh tồn kho
    [
        'name' => 'admin.products.stock',
        'method' => 'POST',
        'path' => '/admin/products/{id}/stock',
        'handler' => [AdminProductController::class, 'adjustStock'],
        'access' => 'products.manage',
    ],
];
