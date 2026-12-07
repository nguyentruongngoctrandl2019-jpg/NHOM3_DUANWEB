<?php

<<<<<<< HEAD
declare(strict_types=1);

use App\Support\Auth;

// ==========================================
// 1. KHOI TAO HEADER
// ==========================================

// Ngan header goi lap nhieu lan.
if (defined('CT_HEADER_RENDERED')) {
    return;
}

define('CT_HEADER_RENDERED', true);

// Ham xu ly chuoi an toan.
$headerEscape = static function ($value): string {

    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );

};

// Lay duong dan hien tai.
$headerCurrentPath = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

// Lay tu khoa tim kiem.
$headerKeyword = $_GET['q'] ?? '';

if (!is_string($headerKeyword)) {
    $headerKeyword = '';
}

// Lay danh muc dang chon.
$headerCategory = $_GET['category_id'] ?? '';

if (!is_scalar($headerCategory)) {
    $headerCategory = '';
}

// Kiem tra dang nhap.
$headerLoggedIn = false;

if (class_exists(Auth::class)) {

    $headerLoggedIn = Auth::userId() !== null;

}

// ==========================================
// 2. DANH MUC MENU
// ==========================================

$headerMenus = [

    [
        'name' => 'Trang chủ',
        'url' => '/',
        'category' => '',
    ],

    [
        'name' => 'Tất cả sản phẩm',
        'url' => '/products',
        'category' => '',
    ],

    [
        'name' => 'Điện thoại',
        'url' => '/products?category_id=1',
        'category' => '1',
    ],

    [
        'name' => 'Laptop',
        'url' => '/products?category_id=2',
        'category' => '2',
    ],

    [
        'name' => 'Tivi',
        'url' => '/products?category_id=3',
        'category' => '3',
    ],

    [
        'name' => 'Tủ lạnh',
        'url' => '/products?category_id=4',
        'category' => '4',
    ],

    [
        'name' => 'Máy giặt',
        'url' => '/products?category_id=5',
        'category' => '5',
    ],

];

?>

<style>

    /* ======================================
       1. HEADER TONG THE
    ====================================== */

    .ct-site-header,
    .ct-site-header * {
        box-sizing: border-box;
    }

    .ct-site-header {
        width: 100%;
        font-family: 'Be Vietnam Pro', Arial, sans-serif !important;
        background: #2563eb;
        color: #ffffff;
    }

    .ct-header-container {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding-left: 24px;
        padding-right: 24px;
    }

    .ct-site-header a {
        text-decoration: none;
    }

    /* ======================================
       2. THANH THONG TIN PHIA TREN
    ====================================== */

    .ct-header-top {
        background: #1e40af;
        padding: 9px 0;
    }

    .ct-header-top-inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;

        color: #e0e7ff;
        font-size: 12px;
        font-weight: 400;
    }

    .ct-header-top-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    /* ======================================
       3. HEADER CHINH
    ====================================== */

    .ct-header-main {
        background: #2563eb;
    }

    .ct-header-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 30px;

        padding-top: 25px;
        padding-bottom: 25px;
    }

    /* ======================================
       4. LOGO
    ====================================== */

    .ct-header-logo {
        display: flex;
        align-items: center;
        gap: 12px;

        color: #ffffff !important;

        font-size: 25px;
        font-weight: 800;

        letter-spacing: -0.8px;
        white-space: nowrap;

        transition: color .25s ease;
    }

    .ct-header-logo:hover {
        color: #bfdbfe !important;
    }

    .ct-header-logo-icon {
        width: 38px;
        height: 38px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 9px;

        background: rgba(255,255,255,.15);
    }

    .ct-header-logo-icon svg {
        width: 25px;
        height: 25px;
    }

    /* ======================================
       5. THANH TIM KIEM
    ====================================== */

    .ct-header-search {
        display: flex;
        flex: 1;

        width: 100%;
        max-width: 650px;

        background: #ffffff;

        border: 1px solid transparent;
        border-radius: 10px;

        overflow: hidden;

        transition: box-shadow .25s ease,
                    border-color .25s ease;
    }

    .ct-header-search:focus-within {
        border-color: #93c5fd;

        box-shadow:
            0 0 0 4px rgba(255,255,255,.15);
    }

    .ct-header-search input {
        flex: 1;
        min-width: 0;
        width: 100%;

        padding: 14px 18px;

        font-size: 14px;
        font-weight: 400;

        color: #334155;
        background: #ffffff;

        outline: none;
        border: none;
    }

    .ct-header-search input::placeholder {
        color: #94a3b8;
    }

    .ct-header-search button {
        display: flex;
        justify-content: center;
        align-items: center;

        padding: 12px 20px;

        background: #1e40af;
        color: #ffffff;

        border: none;
        cursor: pointer;

        transition: background .25s ease;
    }

    .ct-header-search button:hover {
        background: #172554;
    }

    .ct-header-search button svg {
        width: 22px;
        height: 22px;
    }

    /* ======================================
       6. TAI KHOAN VA GIO HANG
    ====================================== */

    .ct-header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ct-header-action {
        display: flex;
        align-items: center;

        gap: 8px;
        padding: 11px 12px;

        border-radius: 8px;

        color: #ffffff !important;

        font-size: 14px;
        font-weight: 600;

        white-space: nowrap;

        transition: background .25s ease,
                    color .25s ease;
    }

    .ct-header-action:hover {
        background: rgba(255,255,255,.15);
        color: #ffffff !important;
    }

    .ct-header-action svg {
        width: 25px;
        height: 25px;

        flex-shrink: 0;

        transition: transform .25s ease;
    }

    .ct-header-action:hover svg {
        transform: translateY(-2px);
    }

    /* ======================================
       7. MENU DIEU HUONG
    ====================================== */

    .ct-header-navigation {
        background: #ffffff;

        border-bottom: 1px solid #e2e8f0;

        box-shadow:
            0 3px 10px rgba(15,23,42,.04);
    }

    .ct-header-navigation ul {
        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 8px;

        padding: 0;
        margin: 0;

        list-style: none;
    }

    .ct-header-navigation li {
        flex-shrink: 0;
        margin: 0;
        padding: 0;
    }

    .ct-header-navigation a {
        position: relative;
        display: block;

        padding: 17px 16px;

        font-size: 14px;
        font-weight: 600;

        color: #334155 !important;
        background: transparent !important;

        white-space: nowrap;

        transition: color .25s ease,
                    background .25s ease;
    }

    /* ======================================
       8. MAU RE CHUOT MENU
    ====================================== */

    .ct-header-navigation a:hover,
    .ct-header-navigation a:focus-visible,
    .ct-header-navigation a.is-active {
        color: #2563eb !important;
        background: #eff6ff !important;
    }

    /* GACH CHAN MENU */

    .ct-header-navigation a::after {
        content: "";

        position: absolute;

        bottom: 0;
        left: 50%;

        width: 0;
        height: 3px;

        background: #2563eb;

        border-radius: 4px 4px 0 0;

        transform: translateX(-50%);

        transition: width .25s ease;
    }

    .ct-header-navigation a:hover::after,
    .ct-header-navigation a:focus-visible::after,
    .ct-header-navigation a.is-active::after {
        width: 80%;
    }

    /* ======================================
       9. TABLET
    ====================================== */

    @media (max-width: 1024px) {

        .ct-header-inner {
            flex-wrap: wrap;
            gap: 18px;
        }

        .ct-header-search {
            order: 3;
            flex-basis: 100%;
            max-width: 100%;
        }

        .ct-header-navigation ul {
            overflow-x: auto;
            justify-content: flex-start;
        }

        .ct-header-navigation a {
            padding: 15px 14px;
            font-size: 13px;
        }

        .ct-header-logo {
            font-size: 23px;
        }

    }

    /* ======================================
       10. DIEN THOAI
    ====================================== */

    @media (max-width: 640px) {

        .ct-header-container {
            padding-left: 12px;
            padding-right: 12px;
        }

        .ct-header-top {
            padding: 7px 0;
        }

        .ct-header-top-inner {
            justify-content: center;
            font-size: 10px;
        }

        .ct-header-top-right {
            display: none;
        }

        .ct-header-inner {
            gap: 12px;

            padding-top: 15px;
            padding-bottom: 15px;
        }

        .ct-header-logo {
            font-size: 19px;
            gap: 7px;
        }

        .ct-header-logo-icon {
            display: none;
        }

        .ct-header-actions {
            gap: 4px;
        }

        .ct-header-action {
            font-size: 11px;
            padding: 7px;
            gap: 5px;
        }

        .ct-header-action svg {
            width: 20px;
            height: 20px;
        }

        .ct-header-search input {
            padding: 12px;
            font-size: 13px;
        }

        .ct-header-search button {
            padding: 10px 16px;
        }

        .ct-header-navigation ul {
            overflow-x: auto;
            gap: 0;
        }

        .ct-header-navigation a {
            padding: 13px 14px;
            font-size: 12px;
        }

    }

    @media (max-width: 380px) {

        .ct-header-action span {
            display: none;
        }

    }

</style>

<header class="ct-site-header">

    <!-- ==================================
         THANH THONG TIN PHIA TREN
    =================================== -->

    <div class="ct-header-top">

        <div class="ct-header-container ct-header-top-inner">

=======
use App\Support\Auth;
use App\Support\Csrf;

$isLoggedIn = Auth::userId() !== null;

?>

<header class="site-header">

    <!-- THANH THONG TIN -->
    <div class="header-top">
        <div class="container-custom flex justify-between flex-wrap gap-2">

>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f
            <span>

                CT TECH STORE - Mua sắm công nghệ trực tuyến

            </span>

<<<<<<< HEAD
            <div class="ct-header-top-right">

                <span>Giao hàng toàn quốc</span>

                <span>|</span>

                <span>Hỗ trợ bảo hành</span>

            </div>
=======
            <span>
                Giao hàng toàn quốc | Hỗ trợ bảo hành
            </span>
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

        </div>

    </div>

    <!-- ==================================
         HEADER CHINH
    =================================== -->

    <div class="ct-header-main">

        <div class="ct-header-container ct-header-inner">

            <!-- LOGO -->

            <a href="/" class="ct-header-logo">

                <span class="ct-header-logo-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >

                        <rect
                            x="2"
                            y="3"
                            width="20"
                            height="14"
                            rx="2"
                        />

                        <path d="M8 21h8"/>

                        <path d="M12 17v4"/>

                    </svg>

                </span>

                <span>CT TECH STORE</span>

            </a>

<<<<<<< HEAD
            <!-- TIM KIEM SAN PHAM -->

            <form
                action="/products"
                method="GET"
                class="ct-header-search"
            >
=======
            <!-- TIM KIEM -->
            <form action="/products"
                method="GET"
                class="search-box">
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

                <input
                    type="search"
                    name="q"
                    placeholder="Bạn muốn tìm sản phẩm gì?"
                    value="<?= $headerEscape($headerKeyword) ?>"
                    aria-label="Tìm kiếm sản phẩm"
<<<<<<< HEAD
                    autocomplete="off"
                >
=======
                    maxlength="100">
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

                <button
                    type="submit"
                    aria-label="Tìm kiếm"
                >

<<<<<<< HEAD
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >

                        <circle cx="11" cy="11" r="7"/>

                        <path d="m20 20-4-4"/>
=======
                    <svg width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2">

                        <circle cx="10.5" cy="10.5" r="7" />
                        <path d="m16 16 5 5" />
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

                    </svg>

                </button>

            </form>

            <!-- TAI KHOAN VA GIO HANG -->

<<<<<<< HEAD
            <div class="ct-header-actions">

                <!-- TAI KHOAN -->

                <a
                    href="<?= $headerLoggedIn ? '/orders' : '/login' ?>"
                    class="ct-header-action"
                    aria-label="Tài khoản"
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                    >

                        <circle cx="12" cy="7" r="4"/>

                        <path d="M4 22v-3a8 8 0 0 1 16 0v3"/>
=======
                <?php if ($isLoggedIn): ?>

                    <!-- DA DANG NHAP -->
                    <div class="account-dropdown">

                        <button type="button"
                            class="account-button">
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

                            <svg width="28"
                                height="28"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8">

<<<<<<< HEAD
                    <span>

                        <?= $headerLoggedIn
                            ? 'Đơn hàng'
                            : 'Tài khoản' ?>

                    </span>
=======
                                <circle cx="12" cy="7" r="4" />
                                <path d="M4 22v-3a8 8 0 0 1 16 0v3" />
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

                            </svg>

<<<<<<< HEAD
                <!-- GIO HANG -->

                <a
                    href="/cart"
                    class="ct-header-action"
                    aria-label="Giỏ hàng"
                >

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >

                        <path d="M2 3h3l3 12h11l3-9H6"/>

                        <circle cx="9" cy="20" r="1.5"/>

                        <circle cx="19" cy="20" r="1.5"/>
=======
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
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

                    </svg>

                    <span>Giỏ hàng</span>

                </a>

            </div>

        </div>

    </div>

    <!-- ==================================
         MENU DIEU HUONG
    =================================== -->

    <nav
        class="ct-header-navigation"
        aria-label="Menu chính"
    >

        <div class="ct-header-container">

            <ul>

                <?php foreach ($headerMenus as $headerMenu): ?>

                    <?php

<<<<<<< HEAD
                    $headerActive = false;

                    if ($headerMenu['url'] === '/') {

                        $headerActive =
                            $headerCurrentPath === '/';

                    } elseif ($headerMenu['url'] === '/products') {

                        $headerActive =
                            $headerCurrentPath === '/products'
                            && (string) $headerCategory === '';

                    } else {

                        $headerActive =
                            $headerCurrentPath === '/products'
                            && (string) $headerCategory
                                === $headerMenu['category'];

                    }

                    ?>

                    <li>

                        <a
                            href="<?= $headerEscape($headerMenu['url']) ?>"

                            class="<?= $headerActive ? 'is-active' : '' ?>"

                            <?= $headerActive ? 'aria-current="page"' : '' ?>
                        >

                            <?= $headerEscape($headerMenu['name']) ?>

                        </a>

                    </li>

                <?php endforeach; ?>
=======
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
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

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