<?php

use App\Support\Csrf;

$stats = $stats ?? [];

$recentOrders = is_array($recentOrders ?? null)
    ? $recentOrders
    : [];
$e = static fn($value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$money = static fn($value): string => number_format(
    (float) $value,
    0,
    ',',
    '.'
) . ' ₫';

$statusLabels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'processing' => 'Đang xử lý',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy',
];
?>

<style>
    .admin-page {
        display: flex;
        min-height: calc(100vh - 40px);
        background: #f1f5f9;
        font-family: Arial, sans-serif;
        color: #1e293b
    }

    .admin-sidebar {
        width: 245px;
        flex-shrink: 0;
        background: #14243d;
        padding: 25px 16px;
        color: #fff
    }

    .admin-brand {
        text-align: center;
        font-size: 21px;
        font-weight: 800;
        margin-bottom: 5px;
        color: #fff
    }

    .admin-brand span {
        color: #60a5fa
    }

    .admin-caption {
        text-align: center;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 30px
    }

    .admin-nav a {
        display: block;
        padding: 13px 15px;
        margin: 5px 0;
        color: #cbd5e1;
        text-decoration: none;
        border-radius: 7px
    }

    .admin-nav a:hover,
    .admin-nav a.active {
        background: #2563eb;
        color: #fff
    }

    .admin-main {
        flex: 1;
        min-width: 0
    }

    .admin-topbar {
        background: #fff;
        padding: 20px 30px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center
    }

    .admin-topbar strong {
        font-size: 17px
    }

    .admin-content {
        padding: 30px
    }

    .admin-heading {
        margin-bottom: 25px
    }

    .admin-heading h1 {
        font-size: 27px;
        margin: 0 0 8px
    }

    .admin-heading p {
        margin: 0;
        color: #64748b
    }

    .admin-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px
    }

    .admin-stat {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 22px
    }

    .admin-stat span {
        color: #64748b;
        font-size: 13px
    }

    .admin-stat strong {
        display: block;
        font-size: 27px;
        margin-top: 12px
    }

    .admin-stat small {
        display: block;
        color: #94a3b8;
        margin-top: 7px
    }

    .admin-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        margin-bottom: 22px;
        overflow: hidden
    }

    .admin-panel-head {
        padding: 20px 22px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px
    }

    .admin-panel-head h2 {
        font-size: 17px;
        margin: 0
    }

    .admin-panel-body {
        padding: 20px 22px
    }

    .admin-table-wrap {
        overflow-x: auto
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px
    }

    .admin-table th,
    .admin-table td {
        padding: 14px 12px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px
    }

    .admin-table th {
        background: #f8fafc;
        color: #475569
    }

    .admin-table tr:last-child td {
        border-bottom: 0
    }

    .admin-btn {
        display: inline-block;
        border: 0;
        border-radius: 6px;
        padding: 10px 14px;
        background: #2563eb;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        cursor: pointer
    }

    .admin-btn-light {
        background: #e2e8f0;
        color: #334155
    }

    .admin-muted {
        color: #64748b
    }

    .admin-pill {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 12px
    }

    .admin-shortcuts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px
    }

    .admin-shortcut {
        padding: 18px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        text-decoration: none;
        color: #1e293b;
        background: #fff
    }

    .admin-shortcut strong {
        display: block;
        margin-bottom: 7px
    }

    .admin-shortcut span {
        font-size: 13px;
        color: #64748b
    }

    @media(max-width:1000px) {
        .admin-grid {
            grid-template-columns: repeat(2, 1fr)
        }
    }

    @media(max-width:700px) {
        .admin-page {
            display: block
        }

        .admin-sidebar {
            width: auto
        }

        .admin-nav {
            display: grid;
            grid-template-columns: repeat(2, 1fr)
        }

        .admin-content {
            padding: 16px
        }

        .admin-topbar {
            padding: 16px
        }

        .admin-shortcuts {
            grid-template-columns: 1fr
        }
    }
</style>

<div class="admin-page">
    <aside class="admin-sidebar">
        <div class="admin-brand">CT <span>TECH</span> STORE</div>
        <div class="admin-caption">HỆ THỐNG QUẢN TRỊ</div>

        <nav class="admin-nav">
            <a class="active" href="/admin/dashboard">▦ Tổng quan</a>
            <a href="/admin/products">▣ Sản phẩm</a>
            <a href="/admin/categories">▤ Danh mục</a>
            <a href="/admin/inventory">▥ Kho hàng</a>
            <a href="/admin/orders">▧ Đơn hàng</a>
            <a href="/admin/users">♙ Người dùng</a>
            <a href="/">⌂ Về website</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <strong>Tổng quan hệ thống</strong>
            <span class="admin-muted">CT TECH STORE / Admin</span>
        </header>

        <section class="admin-content">
            <div class="admin-heading">
                <h1>Tổng quan Admin</h1>
                <p>Theo dõi tình hình hoạt động của cửa hàng.</p>
            </div>

            <div class="admin-grid">
                <div class="admin-stat">
                    <span>Tổng sản phẩm</span>
                    <strong><?= number_format((int)($stats['products'] ?? 0)) ?></strong>
                    <small>Sản phẩm đang quản lý</small>
                </div>

                <div class="admin-stat">
                    <span>Danh mục</span>
                    <strong><?= number_format((int)($stats['categories'] ?? 0)) ?></strong>
                    <small>Danh mục sản phẩm</small>
                </div>

                <div class="admin-stat">
                    <span>Đơn hàng</span>
                    <strong><?= number_format((int)($stats['orders'] ?? 0)) ?></strong>
                    <small>Tổng đơn hàng trong hệ thống</small>
                </div>

                <div class="admin-stat">
                    <span>Người dùng</span>
                    <strong><?= number_format((int)($stats['users'] ?? 0)) ?></strong>
                    <small>Tài khoản đang hoạt động</small>
                </div>
            </div>

            <div class="admin-grid">
                <div class="admin-stat">
                    <span>Sản phẩm sắp hết</span>
                    <strong><?= number_format((int)($stats['lowStock'] ?? 0)) ?></strong>
                    <small>Tồn kho từ 5 sản phẩm trở xuống</small>
                </div>

                <div class="admin-stat">
                    <span>Doanh thu hoàn thành</span>
                    <strong style="font-size:21px">
                        <?= $money($stats['revenue'] ?? 0) ?>
                    </strong>
                    <small>Đơn có trạng thái completed</small>
                </div>
            </div>

            <div class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Đơn hàng gần đây</h2>
                    <a class="admin-btn" href="/admin/orders">Xem tất cả</a>
                </div>

                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Mã đơn hàng</th>
                                <th>Ngày tạo</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOrders)): ?>
                                <tr>
                                    <td colspan="4" class="admin-muted">Chưa có đơn hàng.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td><?= $e($order['public_id'] ?? '') ?></td>
                                        <td><?= $e($order['created_at'] ?? '') ?></td>
                                        <td><?= $money($order['grand_total'] ?? 0) ?></td>
                                        <td>
                                            <span class="admin-pill">
                                                <?= $e($statusLabels[$order['status'] ?? ''] ?? ($order['status'] ?? 'Không rõ')) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Truy cập nhanh</h2>
                </div>
                <div class="admin-panel-body">
                    <div class="admin-shortcuts">
                        <a class="admin-shortcut" href="/admin/categories">
                            <strong>Quản lý danh mục</strong>
                            <span>Thêm, sửa và ẩn danh mục sản phẩm.</span>
                        </a>
                        <a class="admin-shortcut" href="/admin/inventory">
                            <strong>Quản lý kho hàng</strong>
                            <span>Theo dõi và điều chỉnh số lượng tồn kho.</span>
                        </a>
                        <a class="admin-shortcut" href="/admin/users">
                            <strong>Quản lý người dùng</strong>
                            <span>Xem và quản lý trạng thái tài khoản.</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>