<?php

use App\Support\Csrf;

$categories = $categories ?? [];

$e = static fn($value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
?>

<style>
    .admin-page {
        display: flex;
        min-height: calc(100vh - 40px);
        background: #f1f5f9;
        color: #1e293b;
        font-family: Arial, sans-serif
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
        margin-bottom: 5px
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
        justify-content: space-between
    }

    .admin-content {
        padding: 30px
    }

    .admin-heading {
        margin-bottom: 24px
    }

    .admin-heading h1 {
        font-size: 27px;
        margin: 0 0 8px
    }

    .admin-heading p,
    .admin-muted {
        color: #64748b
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
        border-bottom: 1px solid #e2e8f0
    }

    .admin-panel-head h2 {
        font-size: 17px;
        margin: 0
    }

    .admin-panel-body {
        padding: 22px
    }

    .admin-form {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 14px;
        align-items: end
    }

    .admin-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px
    }

    .admin-field input {
        width: 100%;
        padding: 11px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        box-sizing: border-box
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

    .admin-btn-danger {
        background: #fee2e2;
        color: #b91c1c
    }

    .admin-table-wrap {
        overflow-x: auto
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 720px
    }

    .admin-table th,
    .admin-table td {
        padding: 13px 12px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px
    }

    .admin-table th {
        background: #f8fafc;
        color: #475569
    }

    .admin-inline-form {
        display: flex;
        gap: 7px;
        align-items: center
    }

    .admin-inline-form input {
        min-width: 110px;
        width: 100%;
        padding: 8px;
        border: 1px solid #cbd5e1;
        border-radius: 5px
    }

    .admin-actions {
        display: flex;
        gap: 7px;
        flex-wrap: wrap
    }

    .admin-count {
        display: inline-block;
        padding: 5px 9px;
        background: #dbeafe;
        color: #1d4ed8;
        border-radius: 20px
    }

    @media(max-width:850px) {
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

        .admin-form {
            grid-template-columns: 1fr
        }
    }
</style>

<div class="admin-page">
    <aside class="admin-sidebar">
        <div class="admin-brand">CT <span>TECH</span> STORE</div>
        <div class="admin-caption">HỆ THỐNG QUẢN TRỊ</div>
        <nav class="admin-nav">
            <a href="/admin/dashboard">▦ Tổng quan</a>
            <a href="/admin/products">▣ Sản phẩm</a>
            <a class="active" href="/admin/categories">▤ Danh mục</a>
            <a href="/admin/inventory">▥ Kho hàng</a>
            <a href="/admin/orders">▧ Đơn hàng</a>
            <a href="/admin/users">♙ Người dùng</a>
            <a href="/">⌂ Về website</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <strong>Quản lý danh mục</strong>
            <span class="admin-muted">CT TECH STORE / Admin</span>
        </header>

        <section class="admin-content">
            <div class="admin-heading">
                <h1>Quản lý danh mục</h1>
                <p>Thêm mới, chỉnh sửa và quản lý danh mục sản phẩm.</p>
            </div>

            <div class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Thêm danh mục mới</h2>
                </div>
                <div class="admin-panel-body">
                    <form action="/admin/categories/save" method="post" class="admin-form">
                        <?php require $csrf; ?>

                        <div class="admin-field">
                            <label for="category-name">Tên danh mục</label>
                            <input id="category-name" type="text" name="name"
                                maxlength="150" required placeholder="Ví dụ: Điện thoại">
                        </div>

                        <div class="admin-field">
                            <label for="category-slug">Đường dẫn (slug)</label>
                            <input id="category-slug" type="text" name="slug"
                                maxlength="170" required placeholder="vi-du: dien-thoai">
                        </div>

                        <button type="submit" class="admin-btn">+ Thêm danh mục</button>
                    </form>
                </div>
            </div>

            <div class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Danh sách danh mục (<?= count($categories) ?>)</h2>
                </div>

                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên danh mục</th>
                                <th>Slug</th>
                                <th>Số sản phẩm</th>
                                <th>Ngày tạo</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($categories)): ?>
                                <tr>
                                    <td colspan="6" class="admin-muted">Chưa có danh mục nào.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><?= (int)($category['id'] ?? 0) ?></td>
                                        <td>
                                            <form class="admin-inline-form"
                                                action="/admin/categories/save" method="post">
                                                <?php require $csrf; ?>
                                                <input type="hidden" name="id"
                                                    value="<?= (int)$category['id'] ?>">
                                                <input type="text" name="name" required maxlength="150"
                                                    value="<?= $e($category['name'] ?? '') ?>"
                                                    aria-label="Tên danh mục">
                                        </td>
                                        <td>
                                            <input type="text" name="slug" required maxlength="170"
                                                value="<?= $e($category['slug'] ?? '') ?>"
                                                aria-label="Slug danh mục">
                                        </td>
                                        <td><span class="admin-count"><?= (int)($category['product_count'] ?? 0) ?></span></td>
                                        <td><?= $e($category['created_at'] ?? '') ?></td>
                                        <td>
                                            <div class="admin-actions">
                                                <button type="submit" class="admin-btn">Lưu</button>
                                                </form>

                                                <form action="/admin/categories/<?= (int)$category['id'] ?>/delete"
                                                    method="post"
                                                    onsubmit="return confirm('Bạn có chắc muốn ẩn danh mục này?')">
                                                    <?php require $csrf; ?>
                                                    <button type="submit" class="admin-btn admin-btn-danger">
                                                        Ẩn
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</div>