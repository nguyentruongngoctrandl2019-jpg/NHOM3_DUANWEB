<?php

use App\Support\Auth;
use App\Support\Csrf;

$isLoggedIn = Auth::userId() !== null;

?>

<header class="site-header">

    <!-- THANH THONG TIN -->
    <div class="header-top">
        <div class="container-custom flex justify-between flex-wrap gap-2">

            <span>
                CT TECH STORE - Mua sắm công nghệ trực tuyến
            </span>

            <span>
                Giao hàng toàn quốc | Hỗ trợ bảo hành
            </span>

        </div>
    </div>

    <!-- HEADER CHINH -->
    <div class="header-main">

        <div class="container-custom header-inner">

            <!-- LOGO -->
            <a href="/" class="logo">
                CT TECH STORE
            </a>

            <!-- TIM KIEM -->
            <form action="/products"
                method="GET"
                class="search-box">

                <input
                    type="search"
                    name="q"
                    placeholder="Bạn muốn tìm sản phẩm gì?"
                    aria-label="Tìm kiếm sản phẩm"
                    maxlength="100">

                <button type="submit" aria-label="Tìm kiếm">

                    <svg width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2">

                        <circle cx="10.5" cy="10.5" r="7" />
                        <path d="m16 16 5 5" />

                    </svg>

                </button>

            </form>

            <!-- TAI KHOAN VA GIO HANG -->
            <div class="header-actions">

                <?php if ($isLoggedIn): ?>

                    <!-- DA DANG NHAP -->
                    <div class="account-dropdown">

                        <button type="button"
                            class="account-button">

                            <svg width="28"
                                height="28"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8">

                                <circle cx="12" cy="7" r="4" />
                                <path d="M4 22v-3a8 8 0 0 1 16 0v3" />

                            </svg>

                            <span>Tài khoản</span>

                        </button>

                        <div class="account-menu">

                            <a href="/cart">
                                Giỏ hàng của tôi
                            </a>

                            <?php if (Auth::can('products.manage')): ?>

                                <a href="/admin/products">
                                    Quản lý sản phẩm
                                </a>

                            <?php endif; ?>

                            <?php if (Auth::can('orders.manage')): ?>

                                <a href="/admin/orders">
                                    Quản lý đơn hàng
                                </a>

                            <?php endif; ?>

                            <form action="/logout" method="POST">

                                <?php if (isset($csrf)): ?>

                                    <?php require $csrf; ?>

                                <?php else: ?>

                                    <input
                                        type="hidden"
                                        name="_csrf"
                                        value="<?= htmlspecialchars(
                                                    Csrf::token(),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>">

                                <?php endif; ?>

                                <button type="submit"
                                    class="logout-button">
                                    Đăng xuất
                                </button>

                            </form>

                        </div>

                    </div>

                <?php else: ?>

                    <!-- CHUA DANG NHAP -->
                    <a href="/login">

                        <svg width="28"
                            height="28"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8">

                            <circle cx="12" cy="7" r="4" />
                            <path d="M4 22v-3a8 8 0 0 1 16 0v3" />

                        </svg>

                        <span>Đăng nhập</span>

                    </a>

                <?php endif; ?>

                <!-- GIO HANG -->
                <a href="/cart">

                    <svg width="28"
                        height="28"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <path d="M2 3h3l3 12h11l3-9H6" />

                        <circle cx="9" cy="20" r="1.5" />

                        <circle cx="19" cy="20" r="1.5" />

                    </svg>

                    <span>Giỏ hàng</span>

                </a>

            </div>

        </div>

    </div>

    <!-- MENU DIEU HUONG -->
    <nav class="navigation">

        <div class="container-custom">

            <ul>

                <li>
                    <a href="/">Trang chủ</a>
                </li>

                <li>
                    <a href="/products">Tất cả sản phẩm</a>
                </li>

                <?php if (!empty($categories)): ?>

                    <?php foreach ($categories as $category): ?>

                        <li>

                            <a href="/products?category=<?= (int) $category['id'] ?>">

                                <?= htmlspecialchars(
                                    $category['name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </a>

                        </li>

                    <?php endforeach; ?>

                <?php else: ?>

                    <li>
                        <a href="/products">Điện thoại</a>
                    </li>

                    <li>
                        <a href="/products">Laptop</a>
                    </li>

                    <li>
                        <a href="/products">Tivi</a>
                    </li>

                    <li>
                        <a href="/products">Tủ lạnh</a>
                    </li>

                    <li>
                        <a href="/products">Máy giặt</a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </nav>

</header>

<style>
    .account-dropdown {
        position: relative;
    }

    .account-button {
        display: flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        border: none;
        color: white;
        font-weight: 600;
        cursor: pointer;
    }

    .account-menu {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        min-width: 220px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        z-index: 999;
    }

    .account-dropdown:hover .account-menu,
    .account-dropdown:focus-within .account-menu {
        display: block;
    }

    .header-actions .account-menu a {
        display: block;
        padding: 12px;
        color: #334155;
        font-size: 14px;
        border-radius: 6px;
    }

    .header-actions .account-menu a:hover {
        background: #eff6ff;
        color: #2563eb;
    }

    .logout-button {
        width: 100%;
        padding: 12px;
        text-align: left;
        background: transparent;
        border: none;
        color: #2563eb;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        border-radius: 6px;
    }

    .logout-button:hover {
        background: #eff6ff;
    }
</style>