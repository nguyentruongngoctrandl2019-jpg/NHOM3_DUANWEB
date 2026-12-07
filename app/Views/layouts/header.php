<?php

declare(strict_types=1);

use App\Support\Auth;
use App\Support\Csrf;

$headerEscape = static fn(string $value): string =>
    htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$headerPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$headerKeyword = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
$headerCategory = is_string($_GET['category'] ?? null) ? $_GET['category'] : '';

$headerLoggedIn = Auth::userId() !== null;

$headerMenus = [
    ['', 'Trang chủ', '/'],
    ['', 'Tất cả sản phẩm', '/products'],
    ['dien-thoai', 'Điện thoại', '/products?category=dien-thoai'],
    ['laptop', 'Laptop', '/products?category=laptop'],
    ['man-hinh', 'Màn hình', '/products?category=man-hinh'],
    ['tai-nghe', 'Tai nghe', '/products?category=tai-nghe'],
    ['ban-phim', 'Bàn phím', '/products?category=ban-phim'],
    ['phu-kien', 'Phụ kiện', '/products?category=phu-kien'],
];
?>

<style>
    .ct-site-header,
    .ct-site-header * {
        box-sizing: border-box;
    }

    .ct-site-header {
        width: 100%;
        background: #2563eb;
        color: #fff;
        font-family: 'Be Vietnam Pro', Arial, sans-serif;
    }

    .ct-site-header a {
        text-decoration: none;
    }

    .ct-header-container {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding-inline: 24px;
    }

    .ct-header-top {
        padding-block: 9px;
        background: #1e40af;
        color: #e0e7ff;
        font-size: 12px;
    }

    .ct-header-top-inner,
    .ct-header-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .ct-header-top-inner {
        gap: 15px;
    }

    .ct-header-inner {
        gap: 30px;
        padding-block: 25px;
    }

    .ct-header-logo,
    .ct-header-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #fff;
        white-space: nowrap;
    }

    .ct-header-logo {
        font-size: 25px;
        font-weight: 800;
    }

    .ct-header-action {
        font-size: 14px;
        font-weight: 700;
    }

    .ct-header-logo svg,
    .ct-header-action svg,
    .ct-header-search svg {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
    }

    .ct-header-search {
        display: flex;
        flex: 1;
        min-width: 0;
        max-width: 650px;
        overflow: hidden;
        background: #fff;
        border-radius: 10px;
    }

    .ct-header-search:focus-within {
        outline: 2px solid #bfdbfe;
        outline-offset: 3px;
    }

    .ct-header-search input {
        flex: 1;
        min-width: 0;
        padding: 14px 18px;
        border: 0;
        background: #fff;
        color: #334155;
        font: inherit;
    }

    .ct-header-search button {
        display: grid;
        place-items: center;
        padding-inline: 18px;
        border: 0;
        background: #1e40af;
        color: #fff;
        cursor: pointer;
    }

    .ct-header-search button:hover {
        background: #172e80;
    }

    .ct-header-actions {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .ct-header-account {
        position: relative;
    }

    .ct-header-account summary {
        list-style: none;
        cursor: pointer;
    }

    .ct-header-account summary::-webkit-details-marker {
        display: none;
    }

    .ct-header-account-menu {
        position: absolute;
        z-index: 20;
        top: calc(100% + 10px);
        right: 0;
        width: 220px;
        padding: 8px;
        border: 1px solid #dbe3ef;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 8px 25px #17264126;
    }

    .ct-header-account-menu form {
        margin: 0;
    }

    .ct-header-account-menu a,
    .ct-header-account-menu button {
        display: block;
        width: 100%;
        padding: 10px 12px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: #334155;
        font: inherit;
        font-size: 14px;
        text-align: left;
        cursor: pointer;
    }

    .ct-header-account-menu a:hover,
    .ct-header-account-menu button:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .ct-header-navigation {
        background: #fff;
        box-shadow: 0 4px 12px #17264114;
    }

    .ct-header-navigation ul {
        display: flex;
        justify-content: space-between;
        gap: 18px;
        margin: 0;
        padding: 0;
        overflow-x: auto;
        list-style: none;
    }

    .ct-header-navigation a {
        display: block;
        padding: 14px 4px;
        border-bottom: 2px solid transparent;
        color: #172641;
        font-weight: 700;
        white-space: nowrap;
    }

    .ct-header-navigation a:hover,
    .ct-header-navigation a[aria-current="page"] {
        border-bottom-color: #2563eb;
        color: #1d4ed8;
    }

    @media (max-width: 860px) {
        .ct-header-inner {
            flex-wrap: wrap;
            gap: 16px;
            padding-block: 18px;
        }

        .ct-header-search {
            flex: 1 0 100%;
            max-width: none;
            order: 1;
        }
    }

    @media (max-width: 480px) {
        .ct-header-container {
            padding-inline: 14px;
        }

        .ct-header-top-inner {
            flex-wrap: wrap;
            gap: 5px 12px;
        }

        .ct-header-logo {
            font-size: 19px;
        }

        .ct-header-actions {
            gap: 12px;
        }
    }
</style>

<header class="ct-site-header">
    <div class="ct-header-top">
        <div class="ct-header-container ct-header-top-inner">
            <span>CT TECH STORE - Mua sắm công nghệ trực tuyến</span>
            <span>Giao hàng toàn quốc | Hỗ trợ bảo hành</span>
        </div>
    </div>

    <div class="ct-header-container ct-header-inner">
        <a href="/" class="ct-header-logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                aria-hidden="true">
                <rect x="2" y="3" width="20" height="14" rx="2" />
                <path d="M8 21h8m-4-4v4" />
            </svg>
            <span>CT TECH STORE</span>
        </a>

        <form action="/products" method="get" class="ct-header-search" role="search">
            <input type="search" name="q" value="<?= $headerEscape($headerKeyword) ?>"
                placeholder="Bạn muốn tìm sản phẩm gì?" aria-label="Tìm kiếm sản phẩm">

            <button type="submit" aria-label="Tìm kiếm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    aria-hidden="true">
                    <circle cx="10.5" cy="10.5" r="7" />
                    <path d="m16 16 5 5" />
                </svg>
            </button>
        </form>

        <div class="ct-header-actions">
            <details class="ct-header-account">
                <summary class="ct-header-action">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        aria-hidden="true">
                        <circle cx="12" cy="7" r="4" />
                        <path d="M4 22v-3a8 8 0 0 1 16 0v3" />
                    </svg>
                    <span>Tài khoản</span>
                </summary>

                <div class="ct-header-account-menu">
                    <?php if ($headerLoggedIn): ?>
                        <a href="/orders">Đơn hàng của tôi</a>

                        <?php if (Auth::can('products.manage')): ?>
                            <a href="/admin/products">Quản lý sản phẩm</a>
                        <?php endif; ?>

                        <?php if (Auth::can('orders.manage')): ?>
                            <a href="/admin/orders">Quản lý đơn hàng</a>
                        <?php endif; ?>

                        <form action="/logout" method="post">
                            <input type="hidden" name="_csrf" value="<?= $headerEscape(Csrf::token()) ?>">
                            <button type="submit">Đăng xuất</button>
                        </form>
                    <?php else: ?>
                        <a href="/login">Đăng nhập</a>
                        <a href="/register">Đăng ký</a>
                    <?php endif; ?>
                </div>
            </details>

            <a href="/cart" class="ct-header-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 3h3l3 12h11l3-9H6" />
                    <circle cx="9" cy="20" r="1.5" />
                    <circle cx="19" cy="20" r="1.5" />
                </svg>
                <span>Giỏ hàng</span>
            </a>
        </div>
    </div>

    <nav class="ct-header-navigation" aria-label="Menu chính">
        <div class="ct-header-container">
            <ul>
                <?php foreach ($headerMenus as [$slug, $label, $url]): ?>
                    <?php
                    $headerActive = $url === '/'
                        ? $headerPath === '/'
                        : $headerPath === '/products' && $headerCategory === $slug;
                    ?>
                    <li>
                        <a href="<?= $headerEscape($url) ?>" <?= $headerActive ? ' aria-current="page"' : '' ?>>
                            <?= $headerEscape($label) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>
</header>