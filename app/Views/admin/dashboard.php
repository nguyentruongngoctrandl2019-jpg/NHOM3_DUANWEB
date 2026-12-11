<<<<<<< HEAD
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
=======

<?php
// Dữ liệu nhận từ Controller.
// Nếu Controller chưa truyền dữ liệu thì mặc định hiển thị 0.
$totalProducts = $totalProducts ?? 0;
$totalOrders = $totalOrders ?? 0;
$totalCustomers = $totalCustomers ?? 0;
$totalRevenue = $totalRevenue ?? 0;
$recentOrders = $recentOrders ?? [];

// Hàm định dạng tiền Việt Nam
function formatVND($amount) {
    return number_format((float)$amount, 0, ',', '.') . 'đ';
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CT TECH STORE</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
            color: #263247;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #10243e;
            color: white;
            position: fixed;
            height: 100vh;
            padding: 25px 16px;
            overflow-y: auto;
        }

        .logo {
            font-size: 21px;
            font-weight: 800;
            padding: 0 12px 30px;
            color: white;
        }

        .logo span {
            color: #38bdf8;
        }

        .menu-title {
            font-size: 11px;
            color: #91a4bb;
            font-weight: 700;
            margin: 20px 12px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #c5d2e2;
            padding: 13px 14px;
            margin-bottom: 6px;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #1d4268;
            color: white;
        }

        .menu a.active {
            border-left: 3px solid #38bdf8;
        }

        .menu i {
            width: 18px;
            text-align: center;
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 25px 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .page-title h1 {
            font-size: 25px;
            color: #172b45;
            margin-bottom: 7px;
        }

        .page-title p {
            color: #8995a7;
            font-size: 13px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 16px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #dbeafe;
            color: #2563eb;
            display: grid;
            place-items: center;
            font-size: 16px;
        }

        .admin-name {
            font-size: 13px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 11px;
            color: #8995a7;
            margin-top: 4px;
        }

        /* STATISTICS */
        .section-heading {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 17px;
            color: #263247;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            font-size: 19px;
        }

        .blue { background: #e0efff; color: #2674d9; }
        .green { background: #dcfce7; color: #16a34a; }
        .orange { background: #ffedd5; color: #ea580c; }
        .purple { background: #f0e7ff; color: #8b5cf6; }

        .stat-label {
            color: #8793a5;
            font-size: 12px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 800;
            color: #172b45;
            margin-top: 9px;
        }

        .stat-note {
            font-size: 11px;
            color: #16a34a;
            margin-top: 9px;
        }

        /* CONTENT */
        .content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .panel {
            background: white;
            border-radius: 13px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .panel-header h3 {
            font-size: 15px;
        }

        .panel-header a {
            font-size: 12px;
            color: #2878dc;
            text-decoration: none;
        }

        .chart-placeholder {
            height: 210px;
            background: linear-gradient(180deg, #eff6ff, #fff);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: #8493a8;
            gap: 10px;
            font-size: 13px;
        }

        .chart-placeholder i {
            font-size: 35px;
            color: #60a5fa;
        }

        .quick-links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .quick-link {
            text-decoration: none;
            color: #334155;
            background: #f7f9fc;
            border: 1px solid #edf0f5;
            padding: 17px 12px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .quick-link:hover {
            background: #eaf3ff;
            border-color: #bfdbfe;
            color: #2563eb;
        }

        .quick-link i {
            display: block;
            font-size: 20px;
            margin-bottom: 12px;
            color: #2878dc;
        }

        /* TABLE */
        .table-panel {
            background: white;
            padding: 22px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            font-size: 11px;
            color: #8995a7;
            background: #f8fafc;
            padding: 14px 12px;
            font-weight: 700;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f5;
            font-size: 12px;
            color: #475569;
        }

        .order-code {
            color: #2563eb;
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff7ed;
            color: #ea580c;
            font-size: 10px;
            font-weight: 700;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #94a3b8;
        }

        .footer {
            text-align: center;
            color: #9aa5b5;
            font-size: 11px;
            padding: 25px 0 5px;
        }

        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 65px;
                padding: 20px 8px;
            }

            .logo {
                font-size: 0;
                padding: 10px 8px 25px;
            }

            .logo span {
                font-size: 20px;
            }

            .menu-title,
            .menu a span {
                display: none;
            }

            .menu a {
                justify-content: center;
                padding: 14px 5px;
            }

            .menu i {
                font-size: 17px;
            }

            .main {
                margin-left: 65px;
                width: calc(100% - 65px);
                padding: 18px 12px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
            }

            .admin-info {
                padding: 7px;
            }

            .admin-info > div:last-child {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

    <!-- MENU BÊN TRÁI -->
    <aside class="sidebar">

        <div class="logo">
            CT <span>TECH STORE</span>
        </div>

        <div class="menu-title">Quản lý chính</div>

        <nav class="menu">
            <a href="/admin/dashboard" class="active">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Tổng quan</span>
            </a>

            <a href="/admin/products">
                <i class="fa-solid fa-box"></i>
                <span>Sản phẩm</span>
            </a>

            <a href="/admin/categories">
                <i class="fa-solid fa-list"></i>
                <span>Danh mục</span>
            </a>

            <a href="/admin/orders">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>Đơn hàng</span>
            </a>

            <a href="/admin/customers">
                <i class="fa-solid fa-users"></i>
                <span>Khách hàng</span>
            </a>
        </nav>

        <div class="menu-title">Quản lý cửa hàng</div>

        <nav class="menu">
            <a href="/admin/inventory">
                <i class="fa-solid fa-warehouse"></i>
                <span>Kho hàng</span>
            </a>

            <a href="/admin/warranties">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Bảo hành</span>
            </a>

            <a href="/admin/reports">
                <i class="fa-solid fa-chart-line"></i>
                <span>Thống kê</span>
            </a>
        </nav>

        <div class="menu-title">Hệ thống</div>

        <nav class="menu">
            <a href="/">
                <i class="fa-solid fa-house"></i>
                <span>Về website</span>
            </a>

            <a href="/logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Đăng xuất</span>
            </a>
        </nav>

    </aside>

    <!-- NỘI DUNG CHÍNH -->
    <main class="main">

        <header class="topbar">

            <div class="page-title">
                <h1>Tổng quan quản trị</h1>
                <p>Chào mừng bạn đến với hệ thống quản lý CT TECH STORE.</p>
            </div>

            <div class="admin-info">
                <div class="admin-avatar">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <div class="admin-name">Quản trị viên</div>
                    <div class="admin-role">Administrator</div>
                </div>
            </div>

        </header>

        <h2 class="section-heading">Tổng quan kinh doanh</h2>

        <!-- CÁC THẺ THỐNG KÊ -->
        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Tổng doanh thu</span>
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                </div>
                <div class="stat-value">
                    <?= htmlspecialchars(formatVND($totalRevenue)) ?>
                </div>
                <div class="stat-note">Doanh thu ghi nhận từ hệ thống</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Tổng đơn hàng</span>
                    <div class="stat-icon green">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                </div>
                <div class="stat-value">
                    <?= number_format((int)$totalOrders) ?>
                </div>
                <div class="stat-note">Số đơn hàng trong hệ thống</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Tổng sản phẩm</span>
                    <div class="stat-icon orange">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                </div>
                <div class="stat-value">
                    <?= number_format((int)$totalProducts) ?>
                </div>
                <div class="stat-note">Sản phẩm đang được quản lý</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
    <span class="stat-label">Tài khoản người dùng</span>                   
     <div class="stat-icon purple">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="stat-value">
        <?= number_format((int)($totalUsers ?? 0)) ?>                </div>
                <div class="stat-note">Tài khoản khách hàng</div>
            </div>

        </section>

        <!-- BIỂU ĐỒ VÀ TRUY CẬP NHANH -->
        <section class="content-grid">

            <div class="panel">
                <div class="panel-header">
                    <h3>Thống kê hoạt động</h3>
                    <span style="font-size:11px;color:#94a3b8">
                        Tổng quan
                    </span>
                </div>

                <div class="chart-placeholder">
                    <i class="fa-solid fa-chart-column"></i>
                    <strong>Biểu đồ thống kê</strong>
                    <span>Chưa có dữ liệu biểu đồ được kết nối</span>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h3>Truy cập nhanh</h3>
                </div>

                <div class="quick-links">
                    <a href="/admin/products" class="quick-link">
                        <i class="fa-solid fa-box"></i>
                        Quản lý sản phẩm
                    </a>

                    <a href="/admin/orders" class="quick-link">
                        <i class="fa-solid fa-receipt"></i>
                        Quản lý đơn hàng
                    </a>

                    <a href="/admin/customers" class="quick-link">
                        <i class="fa-solid fa-user-group"></i>
                        Quản lý khách hàng
                    </a>

                    <a href="/admin/inventory" class="quick-link">
                        <i class="fa-solid fa-warehouse"></i>
                        Quản lý kho hàng
                    </a>
                </div>
            </div>

        </section>

        <!-- BẢNG ĐƠN HÀNG -->
        <section class="table-panel">

            <div class="panel-header">
                <h3>Đơn hàng gần đây</h3>
                <a href="/admin/orders">Xem tất cả</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>MÃ ĐƠN</th>
                        <th>KHÁCH HÀNG</th>
                        <th>NGÀY ĐẶT</th>
                        <th>TỔNG TIỀN</th>
                        <th>TRẠNG THÁI</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($recentOrders)): ?>

                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td class="order-code">
                                    <?= htmlspecialchars($order['order_code'] ?? $order['id'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($order['customer_name'] ?? 'Khách hàng') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($order['created_at'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(formatVND($order['grand_total'] ?? 0)) ?>
                                </td>

                                <td>
                                    <span class="status">
                                        <?= htmlspecialchars($order['status'] ?? 'Chưa xác định') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty">
                                <i class="fa-solid fa-inbox"></i>
                                <p style="margin-top:10px">
                                    Chưa có dữ liệu đơn hàng để hiển thị.
                                </p>
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>

        </section>

        <footer class="footer">
            © <?= date('Y') ?> CT TECH STORE - Hệ thống quản trị website bán hàng điện máy.
        </footer>

    </main>

</div>

</body>
</html>
>>>>>>> 2d9a64d798e72a0518b5aa2f5abf4c95d75acd3a
