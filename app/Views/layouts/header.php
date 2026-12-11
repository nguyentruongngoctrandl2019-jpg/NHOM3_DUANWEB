<?php

declare(strict_types=1);

use App\Support\Auth;
use App\Support\Csrf;

$headerEscape = static fn(string $value): string =>
    htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$headerPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$headerKeyword = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$headerCategory = is_string($_GET['category'] ?? null) ? trim($_GET['category']) : '';

$headerLoggedIn = Auth::userId() !== null;

$headerCartCount = 0;
if (isset($_SESSION['guest_cart']) && is_array($_SESSION['guest_cart'])) {
    foreach ($_SESSION['guest_cart'] as $item) {
        $headerCartCount += max(0, (int) ($item['quantity'] ?? 0));
    }
}

$loginHref = '/login';
if (!in_array($headerPath, ['/login', '/register'], true)) {
    $query = $_SERVER['QUERY_STRING'] ?? '';
    $redirectTarget = $headerPath . ($query !== '' ? '?' . $query : '');
    $loginHref = '/login?redirect=' . rawurlencode($redirectTarget);
}

$headerMenus = [
    ['home', '', 'Trang chủ', '/'],
    ['all', '', 'Tất cả sản phẩm', '/products'],
    ['cat', 'dien-thoai', 'Điện thoại', '/products?category=dien-thoai'],
    ['cat', 'laptop', 'Laptop', '/products?category=laptop'],
    ['cat', 'man-hinh', 'Màn hình', '/products?category=man-hinh'],
    ['cat', 'tai-nghe', 'Tai nghe', '/products?category=tai-nghe'],
    ['cat', 'ban-phim', 'Bàn phím', '/products?category=ban-phim'],
    ['cat', 'phu-kien', 'Phụ kiện', '/products?category=phu-kien'],
];
?>

<style>
    .ct-site-header,
    .ct-site-header * {
        box-sizing: border-box;
    }

    .ct-site-header {
        --ct-primary: #1d4ed8;
        --ct-primary-dark: #1e3a8a;
        --ct-topbar-bg: #0f172a;
        --ct-surface: #ffffff;
        --ct-border: #e2e8f0;
        --ct-text-main: #0f172a;
        --ct-text-muted: #475569;
        --ct-accent: #facc15;

        position: sticky;
        top: 0;
        z-index: 50;
        width: 100%;
        background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 55%, #2563eb 100%);
        color: var(--ct-surface);
        font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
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

    /* Top bar */
    .ct-header-top {
        background: var(--ct-topbar-bg);
        color: #cbd5e1;
        font-size: 12px;
        line-height: 1.4;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    .ct-header-top-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        min-height: 34px;
        padding-block: 6px;
    }

    .ct-header-top-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .ct-header-top-dot {
        width: 6px;
        height: 6px;
        border-radius: 999px;
        background: #38bdf8;
        flex-shrink: 0;
    }

    /* Main header row */
    .ct-header-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding-block: 16px;
    }

    .ct-header-logo {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        color: var(--ct-surface);
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .ct-header-logo-mark {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
    }

    .ct-header-logo svg {
        width: 21px;
        height: 21px;
    }

    /* Search bar */
    .ct-header-search {
        display: flex;
        align-items: center;
        flex: 1;
        min-width: 0;
        max-width: 620px;
        height: 44px;
        padding: 3px;
        background: var(--ct-surface);
        border-radius: 11px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.14);
        transition: box-shadow 0.18s ease;
    }

    .ct-header-search:focus-within {
        box-shadow: 0 0 0 3px rgba(147, 197, 253, 0.65), 0 8px 20px rgba(15, 23, 42, 0.18);
    }

    .ct-header-search input {
        flex: 1;
        min-width: 0;
        height: 100%;
        padding: 0 14px;
        border: 0;
        background: transparent;
        color: var(--ct-text-main);
        font: inherit;
        font-size: 14px;
        outline: none;
    }

    .ct-header-search input::placeholder {
        color: #64748b;
    }

    .ct-header-search input::-webkit-search-cancel-button {
        cursor: pointer;
    }

    .ct-header-search button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 100%;
        border: 0;
        border-radius: 8px;
        background: var(--ct-primary);
        color: var(--ct-surface);
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.15s ease, transform 0.1s ease;
    }

    .ct-header-search button:hover {
        background: var(--ct-primary-dark);
    }

    .ct-header-search button:active {
        transform: scale(0.97);
    }

    .ct-header-search svg {
        width: 19px;
        height: 19px;
    }

    /* Actions (Account + Cart) */
    .ct-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .ct-header-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 42px;
        padding: 0 14px;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.10);
        color: var(--ct-surface);
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
        flex-shrink: 0;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .ct-header-action:hover,
    .ct-header-account[open]>.ct-header-action {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(255, 255, 255, 0.38);
    }

    .ct-header-action svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .ct-header-account {
        position: relative;
        display: inline-flex;
        align-items: center;
    }

    .ct-header-account summary {
        list-style: none;
        cursor: pointer;
        user-select: none;
    }

    .ct-header-account summary::-webkit-details-marker {
        display: none;
    }

    .ct-caret {
        width: 15px !important;
        height: 15px !important;
        opacity: 0.85;
        transition: transform 0.18s ease;
    }

    .ct-header-account[open] .ct-caret {
        transform: rotate(180deg);
    }

    .ct-cart-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        padding-inline: 6px;
        border-radius: 999px;
        background: var(--ct-accent);
        color: var(--ct-text-main);
        font-size: 11px;
        font-weight: 800;
        line-height: 1;
    }

    /* Account dropdown */
    .ct-header-account-menu {
        position: absolute;
        z-index: 60;
        top: calc(100% + 8px);
        right: 0;
        width: 228px;
        padding: 6px;
        border: 1px solid var(--ct-border);
        border-radius: 12px;
        background: var(--ct-surface);
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.16);
    }

    .ct-header-account-label {
        padding: 6px 12px 8px;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 4px;
    }

    .ct-header-account-menu form {
        margin: 4px 0 0;
        padding-top: 4px;
        border-top: 1px solid #f1f5f9;
    }

    .ct-header-account-menu a,
    .ct-header-account-menu button {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 9px 12px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #1e293b;
        font: inherit;
        font-size: 13.5px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: background-color 0.14s ease, color 0.14s ease;
    }

    .ct-header-account-menu a:hover {
        background: #eff6ff;
        color: var(--ct-primary);
    }

    .ct-header-account-menu button:hover {
        background: #fef2f2;
        color: #dc2626;
    }

    /* Category navigation bar */
    .ct-header-navigation {
        background: var(--ct-surface);
        border-bottom: 1px solid var(--ct-border);
    }

    .ct-header-navigation ul {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin: 0;
        padding: 0;
        overflow-x: auto;
        list-style: none;
        scrollbar-width: none;
    }

    .ct-header-navigation ul::-webkit-scrollbar {
        display: none;
    }

    .ct-header-navigation li {
        flex-shrink: 0;
    }

    .ct-header-navigation a {
        display: block;
        padding: 12px 2px;
        border-bottom: 2.5px solid transparent;
        color: var(--ct-text-muted);
        font-size: 13.5px;
        font-weight: 600;
        white-space: nowrap;
        transition: color 0.15s ease, border-color 0.15s ease;
    }

    .ct-header-navigation a:hover {
        color: var(--ct-text-main);
    }

    .ct-header-navigation a[aria-current="page"] {
        border-bottom-color: var(--ct-primary);
        color: var(--ct-primary);
        font-weight: 700;
    }

    @media (max-width: 900px) {
        .ct-header-inner {
            flex-wrap: wrap;
            gap: 12px;
            padding-block: 14px;
        }

        .ct-header-search {
            flex: 1 0 100%;
            max-width: none;
            order: 3;
            height: 42px;
        }
    }

    @media (max-width: 540px) {
        .ct-header-container {
            padding-inline: 14px;
        }

        .ct-header-top-inner {
            flex-wrap: wrap;
            gap: 2px 12px;
            font-size: 11.5px;
        }

        .ct-header-logo {
            font-size: 17px;
            gap: 8px;
        }

        .ct-header-logo-mark {
            width: 34px;
            height: 34px;
        }

        .ct-header-action {
            height: 38px;
            padding: 0 10px;
            font-size: 12.5px;
            gap: 6px;
        }

        .ct-header-navigation ul {
            gap: 16px;
        }
    }
</style>

<header class="ct-site-header" id="ctSiteHeader">
    <div class="ct-header-top">
        <div class="ct-header-container ct-header-top-inner">
            <span class="ct-header-top-item">
                <span class="ct-header-top-dot" aria-hidden="true"></span>
                <span>CT TECH STORE — Thiết bị &amp; phụ kiện công nghệ chính hãng</span>
            </span>
            <span class="ct-header-top-item">Giao hàng toàn quốc &bull; Bảo hành uy tín</span>
        </div>
    </div>

    <div class="ct-header-container ct-header-inner">
        <a href="/" class="ct-header-logo">
            <span class="ct-header-logo-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="2" y="3" width="20" height="14" rx="2" />
                    <path d="M8 21h8m-4-4v4" />
                </svg>
            </span>
            <span>CT TECH STORE</span>
        </a>

        <form action="/products" method="get" class="ct-header-search" role="search">
            <?php if ($headerCategory !== '' && $headerPath === '/products'): ?>
                <input type="hidden" name="category" value="<?= $headerEscape($headerCategory) ?>">
            <?php endif; ?>

            <input type="search" name="q" value="<?= $headerEscape($headerKeyword) ?>"
                placeholder="Tìm laptop, điện thoại, màn hình, tai nghe..." aria-label="Tìm kiếm sản phẩm"
                autocomplete="off">

            <button type="submit" aria-label="Tìm kiếm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                    aria-hidden="true">
                    <circle cx="10.5" cy="10.5" r="7" />
                    <path d="m16 16 5 5" />
                </svg>
            </button>
        </form>

        <div class="ct-header-actions">
            <details class="ct-header-account" data-header-dropdown>
                <summary class="ct-header-action">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                        aria-hidden="true">
                        <circle cx="12" cy="7" r="4" />
                        <path d="M4 22v-3a8 8 0 0 1 16 0v3" />
                    </svg>
                    <span>Tài khoản</span>
                    <svg class="ct-caret" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z"
                            clip-rule="evenodd" />
                    </svg>
                </summary>

<<<<<<< HEAD
                <div class="ct-header-account-menu">
                    <?php if ($headerLoggedIn): ?>
                        <div class="ct-header-account-label">Tài khoản của bạn</div>
                        <a href="/orders">Đơn hàng của tôi</a>
=======
               
        
<div class="ct-header-account-menu">
>>>>>>> 2d9a64d798e72a0518b5aa2f5abf4c95d75acd3a

    <?php if ($headerLoggedIn): ?>

        <?php if (Auth::can('products.manage') || Auth::can('orders.manage')): ?>
            <a href="/admin/products">Trang quản trị Admin</a>
        <?php endif; ?>

        <?php if (Auth::can('products.manage')): ?>
            <a href="/admin/products">Quản lý sản phẩm</a>
        <?php endif; ?>

        <?php if (Auth::can('orders.manage')): ?>
            <a href="/admin/orders">Quản lý đơn hàng</a>
        <?php endif; ?>

        <form action="/logout" method="post">
            <input
                type="hidden"
                name="_csrf"
                value="<?= $headerEscape(Csrf::token()) ?>"
            >
            <button type="submit">Đăng xuất</button>
        </form>

    <?php else: ?>

        <a href="/login">Đăng nhập</a>
        <a href="/register">Đăng ký</a>

    <?php endif; ?>

</div>
</details>

<<<<<<< HEAD
                        <form action="/logout" method="post">
                            <input type="hidden" name="_csrf" value="<?= $headerEscape(Csrf::token()) ?>">
                            <button type="submit">Đăng xuất</button>
                        </form>
                    <?php else: ?>
                        <div class="ct-header-account-label">Chào mừng bạn</div>
                        <a href="<?= $headerEscape($loginHref) ?>">Đăng nhập</a>
                        <a href="/register">Đăng ký tài khoản</a>
                    <?php endif; ?>
                </div>
            </details>
=======
>>>>>>> 2d9a64d798e72a0518b5aa2f5abf4c95d75acd3a

            <a href="/cart" class="ct-header-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 3h3l3 12h11l3-9H6" />
                    <circle cx="9" cy="20" r="1.5" />
                    <circle cx="19" cy="20" r="1.5" />
                </svg>
                <span>Giỏ hàng</span>
                <?php if ($headerCartCount > 0): ?>
                    <span class="ct-cart-badge"><?= $headerCartCount ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>

    <nav class="ct-header-navigation" aria-label="Danh mục sản phẩm">
        <div class="ct-header-container">
            <ul>
                <?php foreach ($headerMenus as [$type, $slug, $label, $url]): ?>
                    <?php
                    $headerActive = match ($type) {
                        'home' => $headerPath === '/',
                        'all' => $headerPath === '/products' && $headerCategory === '',
                        'cat' => $headerPath === '/products' && $headerCategory === $slug,
                        default => false,
                    };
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

<script>
    (() => {
        const dropdown = document.querySelector('#ctSiteHeader [data-header-dropdown]');
        if (!dropdown) return;

        document.addEventListener('click', (event) => {
            if (dropdown.open && !dropdown.contains(event.target)) {
                dropdown.open = false;
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && dropdown.open) {
                dropdown.open = false;
            }
        });
    })();
</script>