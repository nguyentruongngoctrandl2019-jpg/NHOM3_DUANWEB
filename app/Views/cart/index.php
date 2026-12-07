<?php
<<<<<<< HEAD
=======

declare(strict_types=1);

use App\Support\Csrf;

// ==========================================
// 1. KHOI TAO DU LIEU
// ==========================================

$title = 'Giỏ hàng - CT TECH STORE';
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

use App\Support\Csrf;
use App\Support\Money;

$title = 'Giỏ hàng của bạn';
$items = $items ?? [];
<<<<<<< HEAD
$total = $total ?? null;
$error = $error ?? null;

$escape = static fn(mixed $value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$csrfToken = empty($items) ? '' : Csrf::token();
?>

<style>
    .ct-cart {
        max-width: 1180px;
        margin: 28px auto;
        padding: 0 16px;
        color: #172641;
    }

    .ct-cart-head,
    .ct-cart-nav,
    .ct-cart-actions,
    .ct-cart-qty,
    .ct-cart-total {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }

    .ct-cart-head,
    .ct-cart-total {
        justify-content: space-between;
    }

    .ct-cart-head {
        margin-bottom: 18px;
    }

    .ct-cart h1 {
        margin: 0;
        font-size: clamp(24px, 4vw, 32px);
        font-weight: 800;
    }

    .ct-cart h2 {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 750;
    }

    .ct-cart-grid {
        display: grid;
        gap: 16px;
=======

$e = $e ?? static fn($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$money = $money ?? static fn($value): string =>
    number_format((float) $value, 0, ',', '.') . ' đ';

$csrfToken = Csrf::token();

$totalQuantity = 0;
$calculatedTotal = 0;
$canCheckout = !empty($items);

foreach ($items as $item) {

    $qty = max(1, (int) ($item['quantity'] ?? 1));

    $price = (string) (
        $item['price']
        ?? $item['unit_price']
        ?? '0'
    );

    $stock = $item['stock']
        ?? $item['stock_quantity']
        ?? null;

    $totalQuantity += $qty;

    $calculatedTotal += (float) (
        $item['subtotal']
        ?? $item['line_total']
        ?? ((float) $price * $qty)
    );

    if (
        ($stock !== null && $qty > (int) $stock)
        || !(bool) ($item['is_active'] ?? true)
    ) {
        $canCheckout = false;
    }
}

$total = $total ?? $calculatedTotal;

?>

<style>
    .ct-cart-page,
    .ct-cart-page * {
        box-sizing: border-box;
    }

    .ct-cart-page {
        max-width: 1320px;
        margin: auto;
        padding: 30px 20px 60px;
        min-height: 70vh;
        color: #0f172a;
        font-family: Arial, sans-serif;
    }

    .ct-cart-page a {
        text-decoration: none;
    }

    .ct-cart-page button,
    .ct-cart-page input {
        font: inherit;
    }

    .ct-cart-page [hidden] {
        display: none !important;
    }

    /* DUONG DAN */

    .ct-cart-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 14px;
        color: #64748b;
        margin-bottom: 25px;
    }

    .ct-cart-breadcrumb a {
        color: #2563eb;
    }

    .ct-cart-title {
        font-size: 32px;
        font-weight: 800;
        margin: 0 0 10px;
    }

    .ct-cart-subtitle {
        font-size: 15px;
        color: #64748b;
        margin-bottom: 25px;
    }

    /* TIEN TRINH DAT HANG */

    .ct-cart-progress {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 25px;
    }

    .ct-cart-step {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #94a3b8;
        font-size: 14px;
        font-weight: 600;
    }

    .ct-step-number {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .ct-cart-step.active {
        color: #2563eb;
    }

    .ct-cart-step.active .ct-step-number {
        background: #2563eb;
        color: white;
    }

    .ct-step-line {
        flex: 1;
        height: 2px;
        background: #e2e8f0;
    }

    /* BO CUC */

    .ct-cart-layout {
        display: grid;
        grid-template-columns:
            minmax(0, 2fr) minmax(0, 1fr);
        gap: 25px;
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f
        align-items: start;
    }

    .ct-cart-card {
<<<<<<< HEAD
        margin-bottom: 14px;
        padding: 20px;
        border: 1px solid #dce5f2;
        border-radius: 16px;
        background: #fff;
    }

    .ct-cart-product {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 14px;
    }

    .ct-cart-product img {
        width: 80px;
        height: 80px;
        object-fit: contain;
    }

    .ct-cart-nav a,
    .ct-cart-product a,
    .ct-cart-price {
        color: #1d4ed8;
    }

    .ct-cart-price {
        font-weight: 800;
    }

    .ct-cart-qty input[type="number"] {
        width: 78px;
        padding: 8px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
    }

    .ct-cart-button {
        display: inline-block;
        padding: 9px 14px;
        border: 0;
        border-radius: 9px;
        background: #1d4ed8;
        color: #fff;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .ct-cart-button:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .ct-cart-remove {
        background: #b91c1c;
    }

    .ct-cart-checkout {
        margin-top: 16px;
    }

    .ct-cart-warning {
        margin-top: 10px;
        color: #9f1239;
    }

    .ct-cart-line,
    .ct-cart-total {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid #e2e8f0;
    }

    @media (min-width: 900px) {
        .ct-cart-grid {
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
        }
    }
</style>

<section class="ct-cart">
    <div class="ct-cart-head">
        <h1>Giỏ hàng của bạn</h1>

        <div class="ct-cart-nav">
            <a href="/products">Tiếp tục mua sắm</a>
            <a href="/orders">Đơn hàng của tôi</a>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <p class="ct-cart-warning" role="alert"><?= $escape($error) ?></p>
    <?php endif; ?>
=======
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(15, 23, 42, .04);
    }

    .ct-cart-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 23px;
        border-bottom: 1px solid #e2e8f0;
    }

    .ct-cart-card-header h2 {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
    }

    .ct-cart-clear {
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ct-cart-clear:hover {
        color: #2563eb;
    }

    /* SAN PHAM */

    .ct-cart-item {
        display: grid;
        grid-template-columns: 120px minmax(0, 1fr);
        gap: 20px;
        padding: 25px;
        border-bottom: 1px solid #e2e8f0;
    }

    .ct-cart-image {
        width: 120px;
        height: 140px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .ct-cart-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform .3s;
    }

    .ct-cart-image:hover img {
        transform: scale(1.08);
    }

    .ct-cart-placeholder {
        color: #94a3b8;
        text-align: center;
        font-size: 11px;
    }

    .ct-cart-placeholder svg {
        display: block;
        margin: 0 auto 8px;
    }

    .ct-cart-info {
        min-width: 0;
    }

    .ct-cart-name {
        color: #0f172a;
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 8px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .ct-cart-name a {
        color: inherit;
    }

    .ct-cart-name a:hover {
        color: #2563eb;
    }

    .ct-cart-sku {
        color: #64748b;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .ct-cart-price {
        color: #1d4ed8;
        font-size: 21px;
        font-weight: 800;
        margin: 10px 0;
    }

    .ct-cart-stock {
        font-size: 12px;
        font-weight: 600;
        color: #15803d;
        background: #dcfce7;
        border-radius: 5px;
        display: inline-block;
        padding: 5px 10px;
    }

    .ct-cart-stock-warning {
        color: #92400e;
        background: #fef3c7;
        padding: 6px 10px;
        font-size: 12px;
        border-radius: 5px;
        display: inline-block;
    }

    /* SO LUONG */

    .ct-cart-item-controls {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 18px;
    }

    .ct-cart-update-form {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ct-cart-quantity {
        display: flex;
        align-items: center;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        overflow: hidden;
    }

    .ct-cart-quantity button {
        width: 36px;
        height: 38px;
        background: #f1f5f9;
        color: #334155;
        border: none;
        font-size: 20px;
        cursor: pointer;
    }

    .ct-cart-quantity button:hover {
        background: #dbeafe;
        color: #2563eb;
    }

    .ct-cart-quantity button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .ct-cart-quantity input {
        width: 48px;
        height: 38px;
        border: none;
        text-align: center;
        background: white;
        outline: none;
        appearance: textfield;
        -moz-appearance: textfield;
    }

    .ct-cart-quantity input::-webkit-inner-spin-button,
    .ct-cart-quantity input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .ct-cart-update-btn {
        border: none;
        background: #eff6ff;
        color: #2563eb;
        padding: 10px 12px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }

    .ct-cart-remove {
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 5px;
    }

    .ct-cart-remove:hover {
        color: #2563eb;
    }

    .ct-cart-subtotal {
        margin-top: 18px;
        padding-top: 15px;
        border-top: 1px dashed #e2e8f0;
        font-size: 14px;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ct-cart-subtotal strong {
        color: #1d4ed8;
        font-size: 19px;
    }

    .ct-cart-bottom {
        padding: 22px;
    }

    .ct-cart-bottom a {
        color: #2563eb;
        font-size: 14px;
        font-weight: 600;
    }

    /* TONG DON HANG */

    .ct-cart-summary {
        padding: 25px;
        position: sticky;
        top: 20px;
    }

    .ct-cart-summary h2 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 25px;
    }

    .ct-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        color: #64748b;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .ct-summary-row strong {
        color: #0f172a;
    }

    .ct-cart-total {
        padding-top: 22px;
        border-top: 1px solid #e2e8f0;
        margin-top: 22px;
    }

    .ct-cart-total-label {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .ct-cart-total-value {
        color: #1d4ed8;
        font-size: 30px;
        font-weight: 800;
        overflow-wrap: anywhere;
        margin: 0 0 10px;
    }

    .ct-cart-total-note {
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    /* BUTTON */

    .ct-cart-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 15px;
        width: 100%;
        min-height: 52px;
        border: 1px solid #2563eb;
        border-radius: 9px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
        transition: .2s;
    }

    .ct-cart-btn-primary {
        color: white;
        background: #2563eb;
        margin-top: 25px;
    }

    .ct-cart-btn-primary:hover {
        background: #1d4ed8;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
    }

    .ct-cart-btn-outline {
        background: white;
        color: #2563eb;
        margin-top: 12px;
    }

    .ct-cart-btn-outline:hover {
        background: #eff6ff;
    }

    .ct-cart-btn-disabled {
        color: #64748b;
        background: #e2e8f0;
        border-color: #cbd5e1;
        cursor: not-allowed;
        margin-top: 25px;
    }

    .ct-cart-warning {
        padding: 15px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
        font-size: 13px;
        line-height: 1.6;
        border-radius: 8px;
        margin-top: 15px;
    }

    /* CHINH SACH */

    .ct-cart-benefits {
        margin-top: 25px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .ct-cart-benefit {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .ct-cart-benefit:last-child {
        margin-bottom: 0;
    }

    .ct-cart-benefit svg {
        color: #2563eb;
        flex-shrink: 0;
    }

    /* GIO HANG TRONG */

    .ct-cart-empty {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 65px 25px;
        text-align: center;
    }

    .ct-cart-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        margin: 0 auto 25px;
    }

    .ct-cart-empty h2 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .ct-cart-empty p {
        font-size: 15px;
        line-height: 1.7;
        color: #64748b;
    }

    .ct-cart-empty .ct-cart-btn {
        max-width: 260px;
        margin: 25px auto 0;
    }

    /* RESPONSIVE */

    @media (max-width: 950px) {

        .ct-cart-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .ct-cart-summary {
            position: static;
        }

    }

    @media (max-width: 600px) {

        .ct-cart-page {
            padding: 20px 12px 35px;
        }

        .ct-cart-title {
            font-size: 25px;
        }

        .ct-cart-progress {
            padding: 18px 12px;
            gap: 8px;
        }

        .ct-cart-step {
            flex-direction: column;
            gap: 7px;
            font-size: 11px;
            text-align: center;
        }

        .ct-step-number {
            width: 32px;
            height: 32px;
        }

        .ct-cart-item {
            grid-template-columns: 85px minmax(0, 1fr);
            padding: 18px 12px;
            gap: 12px;
        }

        .ct-cart-image {
            width: 85px;
            height: 110px;
            padding: 7px;
        }

        .ct-cart-name {
            font-size: 15px;
        }

        .ct-cart-price {
            font-size: 18px;
        }

        .ct-cart-subtotal strong {
            font-size: 16px;
        }

        .ct-cart-summary {
            padding: 20px;
        }

        .ct-cart-card-header {
            padding: 18px;
        }

        .ct-cart-card-header h2 {
            font-size: 17px;
        }

    }
</style>

<section class="ct-cart-page">

    <!-- DUONG DAN -->

    <nav class="ct-cart-breadcrumb">

        <a href="/">Trang chủ</a>

        <span>›</span>

        <a href="/products">Sản phẩm</a>

        <span>›</span>

        <span>Giỏ hàng</span>

    </nav>

    <h1 class="ct-cart-title">
        Giỏ hàng của bạn
    </h1>
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

    <p class="ct-cart-subtitle">

        Bạn đang có <?= $totalQuantity ?>
        sản phẩm trong giỏ hàng.

    </p>

    <!-- TIEN TRINH DAT HANG -->

    <div class="ct-cart-progress">

        <div class="ct-cart-step active">

            <span class="ct-step-number">1</span>

            Giỏ hàng

        </div>

        <div class="ct-step-line"></div>

        <div class="ct-cart-step">

            <span class="ct-step-number">2</span>

            Thanh toán

        </div>

        <div class="ct-step-line"></div>

        <div class="ct-cart-step">

            <span class="ct-step-number">3</span>

            Hoàn tất

        </div>

    </div>

    <?php if (empty($items)): ?>
<<<<<<< HEAD
        <div class="ct-cart-card">
            <p>Giỏ hàng đang trống.</p>
            <a class="ct-cart-button ct-cart-checkout" href="/products">Xem sản phẩm</a>
=======

        <!-- GIO HANG TRONG -->

        <div class="ct-cart-empty">

            <div class="ct-cart-empty-icon">

                <svg width="65" height="65" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">

                    <path d="M2 3h3l3 12h11l3-9H6" />

                    <circle cx="9" cy="20" r="1.5" />

                    <circle cx="19" cy="20" r="1.5" />

                </svg>

            </div>

            <h2>Giỏ hàng của bạn đang trống</h2>

            <p>

                Bạn chưa có sản phẩm nào trong giỏ hàng.
                <br>
                Hãy khám phá các sản phẩm tại CT Tech Store.

            </p>

            <a href="/products" class="ct-cart-btn ct-cart-btn-primary">

                Khám phá sản phẩm

            </a>

>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f
        </div>
    <?php else: ?>
<<<<<<< HEAD
        <div class="ct-cart-grid">
            <div>
=======

        <div class="ct-cart-layout">

            <!-- DANH SACH SAN PHAM -->

            <div class="ct-cart-card">

                <div class="ct-cart-card-header">

                    <h2>

                        Sản phẩm (<?= count($items) ?>)

                    </h2>

                    <!-- XOA TOAN BO -->

                    <form action="/cart/clear" method="POST" onsubmit="return confirm('Bạn muốn xóa toàn bộ giỏ hàng?');">

                        <input type="hidden" name="_csrf" value="<?= $e($csrfToken) ?>">

                        <button type="submit" class="ct-cart-clear">

                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">

                                <path d="M3 6h18" />
                                <path d="M8 6V4h8v2" />
                                <path d="M5 6l1 15h12l1-15" />
                                <path d="M10 10v7M14 10v7" />

                            </svg>

                            Xóa toàn bộ

                        </button>

                    </form>

                </div>

>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f
                <?php foreach ($items as $item): ?>

                    <?php
<<<<<<< HEAD
                    $id = (int) $item['product_id'];
                    $name = (string) $item['name'];
                    $quantity = (int) $item['quantity'];
                    $stock = (int) $item['stock'];
                    $price = (string) $item['price'];
                    $editable = (bool) $item['available'] && $stock > 0;
                    $unitCents = Money::fromDecimal($price);
                    $image = trim((string) (($item['image_url'] ?? '') ?: ($item['image'] ?? '')));

                    try {
                        $subtotal = Money::toDecimal(Money::addLine(0, $price, $quantity));
                    } catch (\InvalidArgumentException) {
                        $subtotal = null;
                    }
                    ?>

                    <article class="ct-cart-card" data-cart-row data-unit-cents="<?= $unitCents ?>">
                        <div class="ct-cart-product">
                            <?php if (preg_match('~^(?:https?://|/(?!/))~i', $image)): ?>
                                <a href="/products/<?= $id ?>">
                                    <img src="<?= $escape($image) ?>" alt="<?= $escape($name) ?>" width="80" height="80"
                                        loading="lazy">
                                </a>
                            <?php endif; ?>

                            <div>
                                <h2><a href="/products/<?= $id ?>"><?= $escape($name) ?></a></h2>
                                <p class="ct-cart-price">
                                    <?= Money::display($price) ?> / sản phẩm
                                </p>

                                <?php if (!$item['available']): ?>
                                    <p class="ct-cart-warning">Sản phẩm đã ngừng bán.</p>
                                <?php elseif ($stock < $quantity): ?>
                                    <p class="ct-cart-warning">Kho hiện còn <?= $stock ?> sản phẩm.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="ct-cart-actions">
                            <?php if ($editable): ?>
                                <form class="ct-cart-qty" method="post" action="/cart/update" data-cart-quantity>
                                    <input type="hidden" name="_csrf" value="<?= $escape($csrfToken) ?>">
                                    <input type="hidden" name="product_id" value="<?= $id ?>">
=======

                    $id = (int) (
                        $item['product_id']
                        ?? $item['id']
                        ?? 0
                    );

                    $name = (string) (
                        $item['name']
                        ?? $item['product_name']
                        ?? 'Sản phẩm'
                    );

                    $sku = (string) ($item['sku'] ?? '');

                    $price = (string) (
                        $item['price']
                        ?? $item['unit_price']
                        ?? '0'
                    );

                    $quantity = max(
                        1,
                        (int) ($item['quantity'] ?? 1)
                    );

                    $stock = $item['stock']
                        ?? $item['stock_quantity']
                        ?? null;

                    $isActive = (bool) (
                        $item['is_active'] ?? true
                    );

                    $subtotal = $item['subtotal']
                        ?? $item['line_total']
                        ?? ((float) $price * $quantity);

                    // Lay hinh anh tu database.
            
                    $image = trim((string) (
                        $item['image'] ?? ''
                    ));

                    if ($image === '') {

                        $image = trim((string) (
                            $item['image_url'] ?? ''
                        ));

                    }

                    // Xu ly duong dan anh noi bo.
            
                    if (
                        $image !== ''
                        && !preg_match(
                            '~^https?://~i',
                            $image
                        )
                        && !str_starts_with($image, '/')
                    ) {

                        $image = str_contains($image, '/')
                            ? '/' . $image
                            : '/assets/images/' . $image;

                    }

                    ?>

                    <article class="ct-cart-item">

                        <!-- HINH ANH -->

                        <a href="/products/<?= $id ?>" class="ct-cart-image">

                            <?php if ($image !== ''): ?>

                                <img src="<?= $e($image) ?>" alt="<?= $e($name) ?>" loading="lazy"
                                    onerror="this.hidden=true;this.nextElementSibling.hidden=false;">

                            <?php endif; ?>

                            <div class="ct-cart-placeholder" <?= $image !== '' ? 'hidden' : '' ?>>

                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5">

                                    <rect x="3" y="3" width="18" height="18" rx="2" />

                                    <circle cx="8.5" cy="8.5" r="1.5" />

                                    <path d="M21 15l-5-5L5 21" />

                                </svg>

                                Chưa có ảnh

                            </div>

                        </a>

                        <!-- THONG TIN SAN PHAM -->

                        <div class="ct-cart-info">

                            <h3 class="ct-cart-name">

                                <a href="/products/<?= $id ?>">

                                    <?= $e($name) ?>

                                </a>

                            </h3>

                            <?php if ($sku !== ''): ?>

                                <div class="ct-cart-sku">

                                    Mã sản phẩm: <?= $e($sku) ?>

                                </div>

                            <?php endif; ?>

                            <!-- GIA BAN -->

                            <p class="ct-cart-price">

                                <?= $money($price) ?>

                            </p>

                            <!-- TON KHO -->

                            <?php if (!$isActive): ?>

                                <span class="ct-cart-stock-warning">

                                    Sản phẩm đã ngừng kinh doanh

                                </span>

                            <?php elseif (
                                $stock !== null
                                && (int) $stock <= 0
                            ): ?>

                                <span class="ct-cart-stock-warning">

                                    Sản phẩm đã hết hàng

                                </span>

                            <?php elseif (
                                $stock !== null
                                && $quantity > (int) $stock
                            ): ?>

                                <span class="ct-cart-stock-warning">

                                    Chỉ còn <?= (int) $stock ?> sản phẩm

                                </span>

                            <?php elseif ($stock !== null): ?>

                                <span class="ct-cart-stock">

                                    Còn hàng

                                </span>

                            <?php endif; ?>

                            <!-- THAO TAC GIO HANG -->

                            <div class="ct-cart-item-controls">

                                <!-- CAP NHAT SO LUONG -->

                                <form action="/cart/update" method="POST" class="ct-cart-update-form">

                                    <input type="hidden" name="_csrf" value="<?= $e($csrfToken) ?>">

                                    <input type="hidden" name="product_id" value="<?= $id ?>">

                                    <div class="ct-cart-quantity">

                                        <button type="button" class="ct-cart-minus" aria-label="Giảm số lượng">

                                            −

                                        </button>

                                        <input type="number" name="quantity" value="<?= $quantity ?>" min="1" step="1"
                                            aria-label="Số lượng sản phẩm" <?= $stock !== null
                                                ? 'max="' . max(1, (int) $stock) . '"'
                                                : '' ?> required>

                                        <button type="button" class="ct-cart-plus" aria-label="Tăng số lượng">

                                            +

                                        </button>

                                    </div>

                                    <button type="submit" class="ct-cart-update-btn">

                                        Cập nhật

                                    </button>

                                </form>

                                <!-- XOA SAN PHAM -->

                                <form action="/cart/remove" method="POST"
                                    onsubmit="return confirm('Bạn muốn xóa sản phẩm này?');">

                                    <input type="hidden" name="_csrf" value="<?= $e($csrfToken) ?>">

                                    <input type="hidden" name="product_id" value="<?= $id ?>">

                                    <button type="submit" class="ct-cart-remove">

                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8">

                                            <path d="M3 6h18" />
                                            <path d="M8 6V4h8v2" />
                                            <path d="M5 6l1 15h12l1-15" />
                                            <path d="M10 10v7M14 10v7" />

                                        </svg>

                                        Xóa

                                    </button>

                                </form>

                            </div>

                            <!-- THANH TIEN -->

                            <div class="ct-cart-subtotal">

                                <span>Thành tiền:</span>

                                <strong>

                                    <?= $money((string) $subtotal) ?>

                                </strong>

                            </div>

                        </div>

                    </article>
>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f

                                    <label for="cart-qty-<?= $id ?>">Số lượng</label>
                                    <input id="cart-qty-<?= $id ?>" type="number" name="quantity" value="<?= $quantity ?>" min="1"
                                        max="<?= min(1000000, $stock) ?>" required>

                                    <button type="submit" class="ct-cart-button">Cập nhật</button>
                                </form>
                            <?php else: ?>
                                <span>Số lượng <?= $quantity ?></span>
                            <?php endif; ?>

                            <form method="post" action="/cart/remove">
                                <input type="hidden" name="_csrf" value="<?= $escape($csrfToken) ?>">
                                <input type="hidden" name="product_id" value="<?= $id ?>">

                                <button type="submit" class="ct-cart-button ct-cart-remove">
                                    Xóa sản phẩm
                                </button>
                            </form>
                        </div>

                        <p class="ct-cart-line">
                            Thành tiền
                            <strong class="ct-cart-price" data-cart-line-total>
                                <?= $subtotal === null ? '—' : Money::display($subtotal) ?>
                            </strong>
                        </p>
                    </article>
                <?php endforeach; ?>
<<<<<<< HEAD
            </div>

            <aside class="ct-cart-card">
                <h2>Tổng đơn hàng</h2>

                <div class="ct-cart-total">
                    <span>Tạm tính</span>
                    <strong class="ct-cart-price" id="ct-cart-grand-total" aria-live="polite">
                        <?= $total === null ? '—' : Money::display((string) $total) ?>
=======

                <div class="ct-cart-bottom">

                    <a href="/products">

                        ← Tiếp tục mua sắm

                    </a>

                </div>

            </div>

            <!-- TONG DON HANG -->

            <aside class="ct-cart-card ct-cart-summary">

                <h2>Tổng đơn hàng</h2>

                <div class="ct-summary-row">

                    <span>Số loại sản phẩm</span>

                    <strong><?= count($items) ?></strong>

                </div>

                <div class="ct-summary-row">

                    <span>Tổng số lượng</span>

                    <strong><?= $totalQuantity ?></strong>

                </div>

                <div class="ct-summary-row">

                    <span>Tạm tính</span>

                    <strong>

                        <?= $money((string) $total) ?>

>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f
                    </strong>

                </div>

<<<<<<< HEAD
                <a class="ct-cart-button ct-cart-checkout" id="ct-cart-checkout" href="/checkout">
                    Tiến hành thanh toán
                </a>

                <p class="ct-cart-warning" id="ct-cart-feedback" role="status"></p>
            </aside>
=======
                <div class="ct-summary-row">

                    <span>Phí vận chuyển</span>

                    <strong>Tính khi thanh toán</strong>

                </div>

                <div class="ct-cart-total">

                    <p class="ct-cart-total-label">

                        Tổng tiền tạm tính

                    </p>

                    <p class="ct-cart-total-value">

                        <?= $money((string) $total) ?>

                    </p>

                    <p class="ct-cart-total-note">

                        Chưa bao gồm phí vận chuyển.

                    </p>

                </div>

                <?php if ($canCheckout): ?>

                    <a href="/checkout" class="ct-cart-btn ct-cart-btn-primary">

                        Tiến hành thanh toán

                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">

                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />

                        </svg>

                    </a>

                <?php else: ?>

                    <button type="button" class="ct-cart-btn ct-cart-btn-disabled" disabled>

                        Chưa thể thanh toán

                    </button>

                    <div class="ct-cart-warning">

                        Vui lòng kiểm tra lại số lượng tồn kho
                        hoặc xóa sản phẩm đã ngừng kinh doanh.

                    </div>

                <?php endif; ?>

                <a href="/products" class="ct-cart-btn ct-cart-btn-outline">

                    Tiếp tục mua sắm

                </a>

                <!-- CHINH SACH -->

                <div class="ct-cart-benefits">

                    <div class="ct-cart-benefit">

                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">

                            <path d="M12 2l9 4v6c0 5-9 10-9 10S3 17 3 12V6z" />

                            <path d="m8 12 3 3 5-6" />

                        </svg>

                        Bảo hành theo từng sản phẩm

                    </div>

                    <div class="ct-cart-benefit">

                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">

                            <path d="M2 4h13v13H2z" />

                            <path d="M15 8h4l3 4v5h-7" />

                            <circle cx="6" cy="19" r="2" />

                            <circle cx="18" cy="19" r="2" />

                        </svg>

                        Hỗ trợ giao hàng

                    </div>

                    <div class="ct-cart-benefit">

                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">

                            <rect x="2" y="5" width="20" height="14" rx="2" />

                            <circle cx="12" cy="12" r="3" />

                        </svg>

                        Thanh toán khi nhận hàng (COD)

                    </div>

                    <div class="ct-cart-benefit">

                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">

                            <path d="M3 14v-3a9 9 0 0118 0v3" />

                            <rect x="3" y="12" width="4" height="7" rx="2" />

                            <rect x="17" y="12" width="4" height="7" rx="2" />

                        </svg>

                        Hỗ trợ và tư vấn khách hàng

                    </div>

                </div>

            </aside>

>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f
        </div>
    <?php endif; ?>
</section>

<script>
<<<<<<< HEAD
    (() => {
        const cart = document.querySelector('.ct-cart');
        const checkout = document.getElementById('ct-cart-checkout');
        const grandTotal = document.getElementById('ct-cart-grand-total');
        const feedback = document.getElementById('ct-cart-feedback');

        if (!cart || !checkout || !grandTotal || !feedback) return;

        const rows = [...cart.querySelectorAll('[data-cart-row]')];
        const forms = [...cart.querySelectorAll('[data-cart-quantity]')];
        const formatter = new Intl.NumberFormat('vi-VN');
        const moneyLimit = BigInt('<?= Money::MAX ?>');
        let saving = false;

        function formatMoney(cents) {
            const whole = formatter.format(cents / 100n);
            const fraction = cents % 100n;

            return fraction === 0n
                ? whole + ' ₫'
                : whole + ',' + String(fraction).padStart(2, '0') + ' ₫';
        }

        function recalculate() {
            let total = 0n;
            let valid = true;

            for (const row of rows) {
                const input = row.querySelector('[data-cart-quantity] input[name="quantity"]');
                const output = row.querySelector('[data-cart-line-total]');

                if (!input) {
                    valid = false;
                    continue;
                }

                if (!input.validity.valid || !/^[1-9]\d*$/.test(input.value)) {
                    output.textContent = '—';
                    valid = false;
                    continue;
                }

                const line = BigInt(row.dataset.unitCents) * BigInt(input.value);
                output.textContent = line <= moneyLimit ? formatMoney(line) : '—';
                total += line;
            }

            valid = valid && total <= moneyLimit;
            grandTotal.textContent = valid ? formatMoney(total) : '—';

            return valid;
        }

        for (const form of forms) {
            form.elements.quantity.addEventListener('input', () => {
                feedback.textContent = '';
                recalculate();
            });
        }

        checkout.addEventListener('click', async (event) => {
            event.preventDefault();

            if (saving) return;

            if (!recalculate()) {
                forms.find((form) => !form.checkValidity())?.reportValidity();
                feedback.textContent =
                    'Hãy nhập số lượng trong giới hạn tồn kho và xóa sản phẩm không còn bán.';
                return;
            }

            const changes = forms
                .filter((form) => form.elements.quantity.value !== form.elements.quantity.defaultValue)
                .map((form) => ({ form, data: new FormData(form) }));

            if (changes.length === 0) {
                window.location.assign(checkout.href);
                return;
            }

            saving = true;
            feedback.textContent = 'Đang lưu số lượng đã chọn…';

            const controls = [...cart.querySelectorAll('form input, form button')]
                .filter((control) => !control.disabled);

            for (const control of controls) {
                control.disabled = true;
            }

            try {
                for (const { form, data } of changes) {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: data,
                        credentials: 'same-origin',
                    });

                    const destination = new URL(response.url);

                    if (!response.ok || destination.pathname !== '/cart') {
                        throw new Error('Không lưu được số lượng.');
                    }

                    form.elements.quantity.defaultValue = String(data.get('quantity'));
                }

                window.location.assign(checkout.href);
            } catch {
                feedback.textContent =
                    'Một số số lượng chưa được lưu. Hãy kiểm tra tồn kho hoặc đăng nhập lại rồi thử lại.';
            } finally {
                saving = false;

                for (const control of controls) {
                    control.disabled = false;
                }
            }
        });
    })();
=======

    (() => {

        // =====================================
        // TANG GIAM SO LUONG SAN PHAM
        // =====================================

        const forms = document.querySelectorAll(
            '.ct-cart-update-form'
        );

        forms.forEach(form => {

            const input = form.querySelector(
                'input[name="quantity"]'
            );

            const minus = form.querySelector(
                '.ct-cart-minus'
            );

            const plus = form.querySelector(
                '.ct-cart-plus'
            );

            if (!input || !minus || !plus) {
                return;
            }

            const min = 1;

            const max = input.max
                ? Number(input.max)
                : Number.MAX_SAFE_INTEGER;

            function getQuantity() {

                const value = parseInt(input.value, 10);

                return Number.isFinite(value)
                    ? Math.max(min, value)
                    : min;

            }

            function normalizeQuantity() {

                const value = Math.min(
                    max,
                    getQuantity()
                );

                input.value = value;

                return value;

            }

            function updateButtons() {

                const value = getQuantity();

                minus.disabled = value <= min;

                plus.disabled = value >= max;

            }

            minus.addEventListener('click', () => {

                const current = getQuantity();

                if (current <= min) {
                    return;
                }

                input.value = Math.max(
                    min,
                    Math.min(max, current - 1)
                );

                form.requestSubmit();

            });

            plus.addEventListener('click', () => {

                const current = getQuantity();

                if (current >= max) {
                    return;
                }

                input.value = Math.min(
                    max,
                    current + 1
                );

                form.requestSubmit();

            });

            input.addEventListener('input', () => {

                updateButtons();

            });

            input.addEventListener('change', () => {

                normalizeQuantity();

                updateButtons();

            });

            form.addEventListener('submit', () => {

                normalizeQuantity();

            });

            updateButtons();

        });

    })();

>>>>>>> 9f5a0ef371828568724e99c1e50dc64d4f5a0c0f
</script>