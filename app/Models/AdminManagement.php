<?php

namespace App\Models;

use PDO;
use RuntimeException;

final class AdminManagement
{
    public function __construct(private PDO $db)
    {
    }

    // =========================
    // 1. THONG KE DASHBOARD
    // =========================
    public function dashboard(): array
    {
        $stats = [];

        $stats['products'] = (int) $this->db
            ->query("SELECT COUNT(*) FROM products WHERE deleted_at IS NULL")
            ->fetchColumn();

        $stats['categories'] = (int) $this->db
            ->query("SELECT COUNT(*) FROM categories WHERE deleted_at IS NULL")
            ->fetchColumn();

        $stats['users'] = (int) $this->db
            ->query("SELECT COUNT(*) FROM users WHERE deleted_at IS NULL")
            ->fetchColumn();

        $stats['orders'] = (int) $this->db
            ->query("SELECT COUNT(*) FROM orders WHERE deleted_at IS NULL")
            ->fetchColumn();

        $stats['lowStock'] = (int) $this->db
            ->query("SELECT COUNT(*) FROM inventory WHERE quantity <= 5 AND deleted_at IS NULL")
            ->fetchColumn();

        $stats['revenue'] = (float) $this->db
            ->query("SELECT COALESCE(SUM(grand_total), 0) FROM orders WHERE status = 'completed' AND deleted_at IS NULL")
            ->fetchColumn();

        $stats['recentOrders'] = $this->db
            ->query("SELECT public_id, status, grand_total, created_at FROM orders WHERE deleted_at IS NULL ORDER BY created_at DESC LIMIT 8")
            ->fetchAll(PDO::FETCH_ASSOC);

        return $stats;
    }

    // =========================
    // 2. QUAN LY DANH MUC
    // =========================
    public function categories(): array
    {
        $sql = "SELECT c.id, c.name, c.slug, c.created_at,
                COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p
                    ON p.category_id = c.id
                    AND p.deleted_at IS NULL
                WHERE c.deleted_at IS NULL
                GROUP BY c.id, c.name, c.slug, c.created_at
                ORDER BY c.id DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveCategory(
        string $name,
        string $slug,
        ?int $id = null
    ): void {
        if ($name === '' || $slug === '') {
            throw new RuntimeException('Vui lòng nhập đầy đủ thông tin.');
        }

        if ($id === null) {
            $sql = "INSERT INTO categories (name, slug)
                    VALUES (:name, :slug)";
        } else {
            $sql = "UPDATE categories
                    SET name = :name, slug = :slug
                    WHERE id = :id AND deleted_at IS NULL";
        }

        $stmt = $this->db->prepare($sql);

        $data = [
            'name' => $name,
            'slug' => $slug
        ];

        if ($id !== null) {
            $data['id'] = $id;
        }

        $stmt->execute($data);
    }

    public function deleteCategory(int $id): void
    {
        $check = $this->db->prepare(
            "SELECT COUNT(*) FROM products
             WHERE category_id = ? AND deleted_at IS NULL"
        );
        $check->execute([$id]);

        if ((int) $check->fetchColumn() > 0) {
            throw new RuntimeException(
                'Danh mục đang có sản phẩm, không thể ẩn.'
            );
        }

        $stmt = $this->db->prepare(
            "UPDATE categories
             SET deleted_at = NOW()
             WHERE id = ? AND deleted_at IS NULL"
        );

        $stmt->execute([$id]);
    }

    // =========================
    // 3. QUAN LY KHO HANG
    // =========================
    public function inventory(): array
    {
        $sql = "SELECT
                    p.id,
                    p.sku,
                    p.name,
                    COALESCE(i.quantity, 0) AS quantity,
                    c.name AS category_name
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id
                LEFT JOIN inventory i
                    ON i.product_id = p.id
                    AND i.deleted_at IS NULL
                WHERE p.deleted_at IS NULL
                ORDER BY quantity ASC, p.name ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStock(
        int $productId,
        int $quantity,
        int $userId,
        string $reason = 'Điều chỉnh tồn kho'
    ): void {
        if ($quantity < 0) {
            throw new RuntimeException('Số lượng không được âm.');
        }

        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                "SELECT quantity FROM inventory
                 WHERE product_id = ? AND deleted_at IS NULL
                 FOR UPDATE"
            );
            $stmt->execute([$productId]);

            $old = $stmt->fetchColumn();

            if ($old === false) {
                $oldQuantity = 0;

                $insert = $this->db->prepare(
                    "INSERT INTO inventory (product_id, quantity, created_by, updated_by)
                     VALUES (?, ?, ?, ?)"
                );

                $insert->execute([
                    $productId,
                    $quantity,
                    $userId,
                    $userId
                ]);
            } else {
                $oldQuantity = (int) $old;

                $update = $this->db->prepare(
                    "UPDATE inventory
                     SET quantity = ?, updated_by = ?
                     WHERE product_id = ? AND deleted_at IS NULL"
                );

                $update->execute([
                    $quantity,
                    $userId,
                    $productId
                ]);
            }

            $change = $quantity - $oldQuantity;

            if ($change !== 0) {
                $movement = $this->db->prepare(
                    "INSERT INTO stock_movements
                    (product_id, movement_type, quantity_change, reason, created_by)
                    VALUES (?, 'adjustment', ?, ?, ?)"
                );

                $movement->execute([
                    $productId,
                    $change,
                    $reason,
                    $userId
                ]);
            }

            $this->db->commit();

        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // =========================
    // 4. QUAN LY NGUOI DUNG
    // =========================
    public function users(): array
    {
        $sql = "SELECT
                    u.id,
                    u.email,
                    u.created_at,
                    u.locked_until,
                    GROUP_CONCAT(r.code SEPARATOR ', ') AS roles
                FROM users u
                LEFT JOIN user_has_roles ur
                    ON ur.user_id = u.id
                    AND ur.deleted_at IS NULL
                LEFT JOIN roles r
                    ON r.id = ur.role_id
                    AND r.deleted_at IS NULL
                WHERE u.deleted_at IS NULL
                GROUP BY u.id, u.email, u.created_at, u.locked_until
                ORDER BY u.id DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setUserLock(int $id, bool $locked): void
    {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET locked_until = ?
             WHERE id = ? AND deleted_at IS NULL"
        );

        $stmt->execute([
            $locked ? date('Y-m-d H:i:s', strtotime('+100 years')) : null,
            $id
        ]);
    }
}
