<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Auth;
use App\Support\Http;
use PDO;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class AdminDashboardController
{
    public function __construct(private PDO $db)
    {
    }

    public function index(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {

        // Kiểm tra đăng nhập.
        if (Auth::userId() === null) {
            return Http::redirect('/login');
        }

        // Kiểm tra quyền quản trị.
        if (
            !Auth::can('products.manage')
            && !Auth::can('orders.manage')
        ) {
            return Http::error(
                403,
                'Bạn không có quyền truy cập trang quản trị.'
            );
        }

        // 1. Tổng số sản phẩm.
        $totalProducts = (int) $this->db->query(
            "SELECT COUNT(*)
             FROM products
             WHERE deleted_at IS NULL"
        )->fetchColumn();

        // 2. Tổng số danh mục.
        $totalCategories = (int) $this->db->query(
            "SELECT COUNT(*)
             FROM categories
             WHERE deleted_at IS NULL"
        )->fetchColumn();

        // 3. Tổng số đơn hàng.
        $totalOrders = (int) $this->db->query(
            "SELECT COUNT(*)
             FROM orders
             WHERE deleted_at IS NULL"
        )->fetchColumn();

        // 4. Tổng số tài khoản người dùng.
        $totalUsers = (int) $this->db->query(
            "SELECT COUNT(*)
             FROM users
             WHERE deleted_at IS NULL"
        )->fetchColumn();

        // 5. Doanh thu từ đơn hàng đã hoàn thành.
        $totalRevenue = (float) $this->db->query(
            "SELECT COALESCE(SUM(grand_total), 0)
             FROM orders
             WHERE deleted_at IS NULL
             AND status = 'completed'"
        )->fetchColumn();

        // 6. Tổng giá trị của tất cả đơn hàng.
        $orderValue = (float) $this->db->query(
            "SELECT COALESCE(SUM(grand_total), 0)
             FROM orders
             WHERE deleted_at IS NULL"
        )->fetchColumn();

        // 7. Danh sách 5 đơn hàng mới nhất.
        $stmt = $this->db->query(
            "SELECT
                public_id AS order_code,
                recipient_name AS customer_name,
                status,
                grand_total,
                created_at
             FROM orders
             WHERE deleted_at IS NULL
             ORDER BY created_at DESC
             LIMIT 5"
        );

        $recentOrders = $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );

        // 8. Trả dữ liệu sang giao diện Dashboard.
        return Http::view(
            'admin/dashboard',
            [
                'pageTitle' => 'Tổng quan quản trị',
                'totalProducts' => $totalProducts,
                'totalCategories' => $totalCategories,
                'totalOrders' => $totalOrders,
                'totalUsers' => $totalUsers,
                'totalRevenue' => $totalRevenue,
                'orderValue' => $orderValue,
                'recentOrders' => $recentOrders,
            ]
        );
    }
}
