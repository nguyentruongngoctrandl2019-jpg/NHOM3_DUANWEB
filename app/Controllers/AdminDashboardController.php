<?php

namespace App\Controllers;

use App\Support\Http;
use PDO;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class AdminDashboardController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Trang tổng quan quản trị.
     */
    public function index(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {

        // Thống kê tổng quan.
        $stats = [
            'products' => $this->count(
                "SELECT COUNT(*) FROM products WHERE deleted_at IS NULL"
            ),

            'categories' => $this->count(
                "SELECT COUNT(*) FROM categories WHERE deleted_at IS NULL"
            ),

            'orders' => $this->count(
                "SELECT COUNT(*) FROM orders WHERE deleted_at IS NULL"
            ),

            'users' => $this->count(
                "SELECT COUNT(*) FROM users WHERE deleted_at IS NULL"
            ),

            // Sản phẩm có số lượng tồn kho <= 5.
            'lowStock' => $this->count(
                "SELECT COUNT(*)
                 FROM products p
                 LEFT JOIN (
                     SELECT product_id, SUM(quantity) AS total_quantity
                     FROM inventory
                     WHERE deleted_at IS NULL
                     GROUP BY product_id
                 ) i ON i.product_id = p.id
                 WHERE p.deleted_at IS NULL
                 AND COALESCE(i.total_quantity, 0) <= 5"
            ),

            // Tổng doanh thu đơn hàng hoàn thành.
            'revenue' => $this->getRevenue(),
        ];

        // Lấy 8 đơn hàng mới nhất.
        $recentOrders = [];

        try {
            $sql = "
                SELECT
                    public_id,
                    recipient_name,
                    status,
                    grand_total,
                    created_at
                FROM orders
                WHERE deleted_at IS NULL
                ORDER BY created_at DESC
                LIMIT 8
            ";

            $stmt = $this->db->query($sql);

            $recentOrders = $stmt->fetchAll(
                PDO::FETCH_ASSOC
            );

        } catch (\Throwable $e) {
            error_log(
                'Dashboard recent orders: ' . $e->getMessage()
            );
        }

        // Trả dữ liệu sang giao diện.
        return Http::view('admin/dashboard', [
            'pageTitle' => 'Tổng quan quản trị',
            'stats' => $stats,
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * Thực hiện truy vấn đếm dữ liệu.
     */
    private function count(string $sql): int
    {
        try {
            return (int) $this->db
                ->query($sql)
                ->fetchColumn();

        } catch (\Throwable $e) {
            error_log(
                'Dashboard count: ' . $e->getMessage()
            );

            return 0;
        }
    }

    /**
     * Tính tổng doanh thu.
     */
    private function getRevenue(): float
    {
        try {
            $sql = "
                SELECT COALESCE(SUM(grand_total), 0)
                FROM orders
                WHERE status = 'completed'
                AND deleted_at IS NULL
            ";

            return (float) $this->db
                ->query($sql)
                ->fetchColumn();

        } catch (\Throwable $e) {
            error_log(
                'Dashboard revenue: ' . $e->getMessage()
            );

            return 0;
        }
    }
}
