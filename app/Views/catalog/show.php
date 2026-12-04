<?php

declare(strict_types=1);

use App\Support\Csrf;

$product = $product ?? [];

$title = ($product['name'] ?? 'Chi tiết sản phẩm')
    . ' - CT TECH STORE';

$e = $e ?? static fn($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$money = $money ?? static fn($value): string =>
    number_format((float) $value, 0, ',', '.') . ' đ';

// Lay du lieu san pham.
$id = (int) ($product['id'] ?? 0);
$name = (string) ($product['name'] ?? '');
$price = (float) ($product['price'] ?? 0);

$stock = max(0, (int) (
    $product['stock']
    ?? $product['quantity']
    ?? 0
));

$sku = (string) ($product['sku'] ?? '');
$description = (string) ($product['description'] ?? '');
$warranty = (int) ($product['warranty_months'] ?? 0);

$categoryName = (string) (
    $product['category_name'] ?? 'Điện máy'
);

// Uu tien hinh anh trong database.
$image = trim((string) ($product['image'] ?? ''));

if ($image === '') {
    $image = trim((string) ($product['image_url'] ?? ''));
}

// Xu ly duong dan anh.
if (
    $image !== ''
    && !preg_match('~^https?://~i', $image)
    && !str_starts_with($image, '/')
) {
    $image = str_contains($image, '/')
        ? '/' . $image
        : '/assets/images/' . $image;
}

$canBuy = $id > 0 && $stock > 0
    && (bool) ($product['is_active'] ?? true);

?>

<style>
    .ct-detail,
    .ct-detail * {
        box-sizing: border-box;
    }

    .ct-detail {
        max-width: 1320px;
        margin: 0 auto;
        padding: 25px 20px 60px;
        color: #0f172a;
        font-family: Arial, sans-serif;
    }

    .ct-detail a {
        text-decoration: none;
    }

    .ct-detail button,
    .ct-detail input {
        font: inherit;
    }

    .ct-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 14px;
        margin-bottom: 25px;
        color: #64748b;
    }

    .ct-breadcrumb a {
        color: #2563eb;
    }

    .ct-breadcrumb a:hover {
        text-decoration: underline;
    }

    .ct-heading {
        font-size: clamp(24px, 3vw, 32px);
        font-weight: 800;
        line-height: 1.4;
        margin: 0 0 15px;
        color: #0f172a;
    }

    .ct-heading-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        color: #64748b;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .ct-category {
        background: #eff6ff;
        color: #1d4ed8;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
    }

    .ct-product-grid {
        display: grid;
        grid-template-columns:
            minmax(0, 1.05fr) minmax(0, 1fr);
        gap: 25px;
        align-items: start;
    }

    .ct-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 3px 15px rgba(15, 23, 42, .04);
        min-width: 0;
    }

    .ct-gallery {
        position: relative;
    }

    .ct-main-image {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 440px;
        padding: 30px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }

    .ct-main-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        cursor: zoom-in;
        transition: transform .35s ease;
    }

    .ct-main-image img:hover {
        transform: scale(1.06);
    }

    .ct-image-label {
        position: absolute;
        top: 14px;
        left: 14px;
        padding: 7px 12px;
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        z-index: 2;
    }

    .ct-placeholder {
        color: #94a3b8;
        text-align: center;
    }

    .ct-placeholder svg {
        display: block;
        margin: 0 auto 12px;
    }

    .ct-thumbnail-list {
        display: flex;
        gap: 12px;
        margin-top: 15px;
    }

    .ct-thumbnail {
        width: 85px;
        height: 85px;
        padding: 8px;
        background: white;
        border: 2px solid #2563eb;
        border-radius: 9px;
        cursor: pointer;
    }

    .ct-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .ct-gallery-note {
        text-align: center;
        color: #64748b;
        font-size: 13px;
        margin: 15px 0 0;
    }

    .ct-price-box {
        background: linear-gradient(135deg,
                #eff6ff,
                #f8fafc);
        border: 1px solid #dbeafe;
        border-radius: 12px;
        padding: 23px;
        margin-bottom: 20px;
    }

    .ct-price-label {
        font-size: 14px;
        color: #64748b;
        margin: 0 0 9px;
    }

    .ct-price {
        color: #1d4ed8;
        font-size: clamp(28px, 4vw, 37px);
        line-height: 1.3;
        font-weight: 800;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .ct-price-note {
        color: #64748b;
        font-size: 13px;
        margin: 8px 0 0;
    }

    .ct-stock {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 13px;
        border-radius: 7px;
        font-size: 14px;
        font-weight: 600;
    }

    .ct-stock-available {
        background: #dcfce7;
        color: #15803d;
    }

    .ct-stock-unavailable {
        background: #f1f5f9;
        color: #64748b;
    }

    .ct-stock-dot {
        width: 8px;
        height: 8px;
        background: currentColor;
        border-radius: 50%;
    }

    .ct-short-description {
        line-height: 1.8;
        color: #475569;
        font-size: 15px;
        margin: 18px 0;
        overflow-wrap: anywhere;
    }

    .ct-section-label {
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 15px;
    }

    .ct-benefits {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin: 20px 0;
    }

    .ct-benefit {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        line-height: 1.5;
        color: #334155;
    }

    .ct-benefit svg {
        width: 25px;
        height: 25px;
        color: #2563eb;
        flex-shrink: 0;
    }

    .ct-quantity-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 15px;
        margin: 22px 0;
    }

    .ct-quantity-row label {
        font-weight: 600;
        font-size: 15px;
    }

    .ct-quantity-control {
        display: flex;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        overflow: hidden;
    }

    .ct-quantity-control button {
        width: 43px;
        height: 44px;
        border: 0;
        background: #f1f5f9;
        color: #1e293b;
        cursor: pointer;
        font-size: 22px;
    }

    .ct-quantity-control button:hover {
        background: #dbeafe;
    }

    .ct-quantity-control button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .ct-quantity-control input {
        width: 65px;
        min-width: 0;
        text-align: center;
        background: white;
        border: 0;
        outline: none;
        color: #0f172a;
        appearance: textfield;
        -moz-appearance: textfield;
    }

    .ct-quantity-control input::-webkit-inner-spin-button,
    .ct-quantity-control input::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .ct-stock-note {
        font-size: 13px;
        color: #64748b;
    }

    .ct-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        border-top: 1px solid #e2e8f0;
        padding: 20px 0;
        font-size: 15px;
    }

    .ct-total strong {
        color: #1d4ed8;
        font-size: 23px;
    }

    .ct-actions {
        display: grid;
        grid-template-columns: 1.3fr 1fr;
        gap: 12px;
    }

    .ct-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 55px;
        padding: 14px;
        border-radius: 9px;
        border: 1px solid #2563eb;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        text-align: center;
        transition: .2s ease;
    }

    .ct-btn svg {
        width: 22px;
        height: 22px;
        flex-shrink: 0;
    }

    .ct-btn-primary {
        background: #2563eb;
        color: #ffffff;
    }

    .ct-btn-primary:hover {
        background: #1d4ed8;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
    }

    .ct-btn-outline {
        color: #2563eb;
        background: #ffffff;
    }

    .ct-btn-outline:hover {
        background: #eff6ff;
    }

    .ct-btn-disabled {
        width: 100%;
        border-color: #cbd5e1;
        background: #e2e8f0;
        color: #64748b;
        cursor: not-allowed;
    }

    .ct-continue {
        display: inline-block;
        margin-top: 20px;
        color: #2563eb;
        font-size: 14px;
        font-weight: 600;
    }

    .ct-content-grid {
        display: grid;
        grid-template-columns:
            minmax(0, 1.5fr) minmax(0, 1fr);
        gap: 25px;
        margin-top: 25px;
        align-items: start;
    }

    .ct-card-title {
        font-size: 21px;
        font-weight: 700;
        margin: 0 0 22px;
        padding-left: 13px;
        border-left: 4px solid #2563eb;
        color: #0f172a;
    }

    .ct-description-content {
        font-size: 15px;
        color: #475569;
        line-height: 1.9;
        overflow-wrap: anywhere;
    }

    .ct-description-content h3 {
        color: #0f172a;
        font-size: 18px;
        margin: 25px 0 12px;
        font-weight: 700;
    }

    .ct-highlight-list {
        padding: 0;
        margin: 15px 0;
        list-style: none;
    }

    .ct-highlight-list li {
        position: relative;
        padding: 9px 0 9px 26px;
    }

    .ct-highlight-list li::before {
        content: "✓";
        position: absolute;
        left: 0;
        color: #2563eb;
        font-weight: bold;
    }

    .ct-spec-table {
        border-collapse: collapse;
        width: 100%;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .ct-spec-table th,
    .ct-spec-table td {
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        padding: 15px 12px;
        vertical-align: top;
        line-height: 1.6;
    }

    .ct-spec-table th {
        width: 42%;
        color: #64748b;
        font-weight: 500;
    }

    .ct-spec-table td {
        color: #1e293b;
        font-weight: 600;
    }

    .ct-spec-table tr:nth-child(odd) {
        background: #f8fafc;
    }

    .ct-service-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-top: 25px;
    }

    .ct-service-item {
        text-align: center;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 25px 15px;
    }

    .ct-service-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        margin: 0 auto 15px;
    }

    .ct-service-icon svg {
        width: 27px;
        height: 27px;
    }

    .ct-service-item h3 {
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .ct-service-item p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
        line-height: 1.6;
    }

    .ct-empty {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 15px;
        border: 1px solid #e2e8f0;
    }

    .ct-empty p {
        color: #64748b;
        margin: 20px 0;
    }

    /* HOP THOAI PHONG TO ANH */

    .ct-image-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        padding: 30px;
        background: rgba(15, 23, 42, .9);
        align-items: center;
        justify-content: center;
        display: none;
    }

    .ct-image-modal.is-open {
        display: flex;
    }

    .ct-modal-content {
        position: relative;
        background: white;
        border-radius: 15px;
        width: min(850px, 100%);
        max-height: 90vh;
        padding: 25px;
    }

    .ct-modal-content img {
        display: block;
        width: 100%;
        height: 70vh;
        object-fit: contain;
    }

    .ct-modal-close {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 40px;
        height: 40px;
        border: 0;
        border-radius: 50%;
        background: #f1f5f9;
        font-size: 25px;
        color: #0f172a;
        cursor: pointer;
    }

    .ct-detail [hidden] {
        display: none !important;
    }

    /* RESPONSIVE */

    @media (max-width: 1000px) {

        .ct-product-grid,
        .ct-content-grid {
            grid-template-columns: 1fr;
        }

        .ct-service-grid {
            grid-template-columns: repeat(2, 1fr);
        }

    }

    @media (max-width: 600px) {

        .ct-detail {
            padding: 20px 12px 35px;
        }

        .ct-card {
            padding: 17px;
        }

        .ct-main-image {
            height: 300px;
            padding: 20px;
        }

        .ct-actions {
            grid-template-columns: 1fr;
        }

        .ct-benefits {
            grid-template-columns: 1fr;
        }

        .ct-service-grid {
            gap: 10px;
        }

        .ct-price-box {
            padding: 17px;
        }

        .ct-card-title {
            font-size: 19px;
        }

        .ct-spec-table th,
        .ct-spec-table td {
            padding: 12px 8px;
        }

    }
</style>

<section class="ct-detail">

    <?php if (empty($product)): ?>

        <!-- KHONG TIM THAY SAN PHAM -->

        <div class="ct-empty">

            <h1 class="ct-heading">
                Không tìm thấy sản phẩm
            </h1>

            <p>
                Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.
            </p>

            <a href="/products" class="ct-btn ct-btn-primary">
                Quay lại danh sách sản phẩm
            </a>

        </div>

    <?php else: ?>

        <!-- BREADCRUMB -->

        <nav class="ct-breadcrumb" aria-label="Đường dẫn">

            <a href="/">Trang chủ</a>

            <span>›</span>

            <a href="/products">Sản phẩm</a>

            <span>›</span>

            <span><?= $e($categoryName) ?></span>

            <span>›</span>

            <span><?= $e($name) ?></span>

        </nav>

        <!-- TEN SAN PHAM -->

        <h1 class="ct-heading">
            <?= $e($name) ?>
        </h1>

        <div class="ct-heading-meta">

            <span class="ct-category">
                <?= $e($categoryName) ?>
            </span>

            <span>
                Mã sản phẩm: <?= $e($sku) ?>
            </span>

            <span>
                Bảo hành: <?= $warranty ?> tháng
            </span>

        </div>

        <!-- KHU VUC CHI TIET -->

        <div class="ct-product-grid">

            <!-- HINH ANH SAN PHAM -->

            <div class="ct-card ct-gallery">

                <div class="ct-main-image">

                    <span class="ct-image-label">
                        CT TECH STORE
                    </span>

                    <?php if ($image !== ''): ?>

                        <img id="ctProductImage" src="<?= $e($image) ?>" alt="<?= $e($name) ?>" tabindex="0" role="button"
                            aria-label="Phóng to hình ảnh">

                    <?php endif; ?>

                    <div id="ctImagePlaceholder" class="ct-placeholder" <?= $image !== '' ? 'hidden' : '' ?>>

                        <svg width="95" height="95" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.2">
                            <rect x="3" y="3" width="18" height="18" rx="2" />

                            <circle cx="8.5" cy="8.5" r="1.5" />

                            <path d="M21 15l-5-5L5 21" />

                        </svg>

                        Chưa có hình ảnh sản phẩm

                    </div>

                </div>

                <?php if ($image !== ''): ?>

                    <div class="ct-thumbnail-list" id="ctThumbnailList">

                        <button type="button" class="ct-thumbnail" id="ctOpenThumbnail" aria-label="Xem ảnh sản phẩm">

                            <img src="<?= $e($image) ?>" alt="<?= $e($name) ?>">

                        </button>

                    </div>

                    <p class="ct-gallery-note" id="ctGalleryNote">

                        Nhấn vào ảnh để xem kích thước lớn

                    </p>

                <?php endif; ?>

            </div>

            <!-- THONG TIN MUA HANG -->

            <div class="ct-card">

                <!-- GIA BAN -->

                <div class="ct-price-box">

                    <p class="ct-price-label">
                        Giá bán tại CT Tech Store
                    </p>

                    <p class="ct-price">
                        <?= $money($price) ?>
                    </p>

                    <p class="ct-price-note">
                        Đơn vị tính: VNĐ / sản phẩm
                    </p>

                </div>

                <!-- TRANG THAI TON KHO -->

                <?php if ($canBuy): ?>

                    <span class="ct-stock ct-stock-available">

                        <span class="ct-stock-dot"></span>

                        Còn hàng - <?= $stock ?> sản phẩm

                    </span>

                <?php else: ?>

                    <span class="ct-stock ct-stock-unavailable">

                        <span class="ct-stock-dot"></span>

                        <?= $stock > 0
                            ? 'Tạm ngừng kinh doanh'
                            : 'Tạm hết hàng' ?>

                    </span>

                <?php endif; ?>

                <!-- MO TA NGAN -->

                <p class="ct-short-description">

                    <?= nl2br($e(
                        $description !== ''
                        ? $description
                        : 'Thông tin sản phẩm đang được cập nhật.'
                    )) ?>

                </p>

                <!-- CHINH SACH -->

                <div class="ct-benefits">

                    <div class="ct-benefit">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 2l9 4v6c0 5-9 10-9 10S3 17 3 12V6z" />
                            <path d="m8 12 3 3 5-6" />
                        </svg>

                        <span>
                            Bảo hành <?= $warranty ?> tháng
                        </span>

                    </div>

                    <div class="ct-benefit">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="2" y="5" width="20" height="14" rx="2" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>

                        <span>
                            Thanh toán COD
                        </span>

                    </div>

                    <div class="ct-benefit">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M2 4h13v13H2z" />
                            <path d="M15 8h4l3 4v5h-7" />
                            <circle cx="6" cy="19" r="2" />
                            <circle cx="18" cy="19" r="2" />
                        </svg>

                        <span>
                            Hỗ trợ giao hàng
                        </span>

                    </div>

                    <div class="ct-benefit">

                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 14v-3a9 9 0 0118 0v3" />
                            <rect x="3" y="12" width="4" height="7" rx="2" />
                            <rect x="17" y="12" width="4" height="7" rx="2" />
                            <path d="M17 19c0 2-2 3-5 3" />
                        </svg>

                        <span>
                            Hỗ trợ khách hàng
                        </span>

                    </div>

                </div>

                <!-- FORM GIO HANG -->

                <?php if ($canBuy): ?>

                    <form action="/cart/add" method="POST" id="ctCartForm" data-price="<?= $e($price) ?>">

                        <!-- CSRF -->

                        <?php if (isset($csrf)): ?>

                            <?php require $csrf; ?>

                        <?php else: ?>

                            <input type="hidden" name="_csrf" value="<?= $e(Csrf::token()) ?>">

                        <?php endif; ?>

                        <input type="hidden" name="product_id" value="<?= $id ?>">

                        <!-- CHON SO LUONG -->

                        <div class="ct-quantity-row">

                            <label for="productQuantity">
                                Số lượng:
                            </label>

                            <div class="ct-quantity-control">

                                <button type="button" id="decreaseQuantity" aria-label="Giảm số lượng">
                                    −
                                </button>

                                <input type="number" name="quantity" id="productQuantity" value="1" min="1" max="<?= $stock ?>"
                                    step="1" required>

                                <button type="button" id="increaseQuantity" aria-label="Tăng số lượng">
                                    +
                                </button>

                            </div>

                            <span class="ct-stock-note">
                                Còn <?= $stock ?> sản phẩm
                            </span>

                        </div>

                        <!-- TONG TIEN -->

                        <div class="ct-total">

                            <span>Tạm tính:</span>

                            <strong id="ctTotalPrice" aria-live="polite">
                                <?= $money($price) ?>
                            </strong>

                        </div>

                        <!-- NUT MUA HANG -->

                        <div class="ct-actions">

                            <button type="submit" class="ct-btn ct-btn-primary">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2 3h3l3 12h11l3-9H6" />
                                    <circle cx="9" cy="20" r="1.5" />
                                    <circle cx="19" cy="20" r="1.5" />
                                </svg>

                                Thêm vào giỏ hàng

                            </button>

                            <a href="/cart" class="ct-btn ct-btn-outline">
                                Xem giỏ hàng
                            </a>

                        </div>

                    </form>

                <?php else: ?>

                    <button type="button" class="ct-btn ct-btn-disabled" disabled>
                        Sản phẩm chưa thể đặt mua
                    </button>

                <?php endif; ?>

                <a href="/products" class="ct-continue">

                    ← Tiếp tục mua sắm

                </a>

            </div>

        </div>

        <!-- MO TA VA THONG SO SAN PHAM -->

        <div class="ct-content-grid">

            <!-- MO TA SAN PHAM -->

            <article class="ct-card">

                <h2 class="ct-card-title">
                    Đặc điểm và mô tả sản phẩm
                </h2>

                <div class="ct-description-content">

                    <h3>
                        <?= $e($name) ?>
                    </h3>

                    <p>

                        <?= nl2br($e(
                            $description !== ''
                            ? $description
                            : 'Thông tin chi tiết đang được cập nhật.'
                        )) ?>

                    </p>

                    <h3>Thông tin nổi bật</h3>

                    <ul class="ct-highlight-list">

                        <li>
                            Danh mục:
                            <?= $e($categoryName) ?>
                        </li>

                        <li>
                            Mã sản phẩm:
                            <?= $e($sku) ?>
                        </li>

                        <li>
                            Thời gian bảo hành:
                            <?= $warranty ?> tháng
                        </li>

                        <li>
                            Hỗ trợ đặt hàng trực tuyến
                        </li>

                        <li>
                            Thanh toán khi nhận hàng
                        </li>

                    </ul>

                    <h3>Thông tin mua hàng</h3>

                    <p>

                        Khách hàng có thể lựa chọn số lượng,
                        thêm sản phẩm vào giỏ hàng và thực hiện
                        đặt hàng trực tuyến tại CT Tech Store.

                    </p>

                </div>

            </article>

            <!-- THONG SO SAN PHAM -->

            <aside class="ct-card">

                <h2 class="ct-card-title">
                    Thông tin sản phẩm
                </h2>

                <table class="ct-spec-table">

                    <tbody>

                        <tr>

                            <th scope="row">Tên sản phẩm</th>

                            <td><?= $e($name) ?></td>

                        </tr>

                        <tr>

                            <th scope="row">Mã SKU</th>

                            <td><?= $e($sku) ?></td>

                        </tr>

                        <tr>

                            <th scope="row">Danh mục</th>

                            <td><?= $e($categoryName) ?></td>

                        </tr>

                        <tr>

                            <th scope="row">Giá bán</th>

                            <td><?= $money($price) ?></td>

                        </tr>

                        <tr>

                            <th scope="row">Bảo hành</th>

                            <td><?= $warranty ?> tháng</td>

                        </tr>

                        <tr>

                            <th scope="row">Tồn kho</th>

                            <td><?= $stock ?> sản phẩm</td>

                        </tr>

                        <tr>

                            <th scope="row">Tình trạng</th>

                            <td>

                                <?= $canBuy
                                    ? 'Có thể đặt mua'
                                    : 'Chưa thể đặt mua' ?>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </aside>

        </div>

        <!-- DICH VU CUA HANG -->

        <div class="ct-service-grid">

            <div class="ct-service-item">

                <div class="ct-service-icon">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 2l9 4v6c0 5-9 10-9 10S3 17 3 12V6z" />
                        <path d="m8 12 3 3 5-6" />
                    </svg>

                </div>

                <h3>Bảo hành sản phẩm</h3>

                <p>
                    Theo thời hạn bảo hành từng sản phẩm.
                </p>

            </div>

            <div class="ct-service-item">

                <div class="ct-service-icon">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M2 4h13v13H2z" />
                        <path d="M15 8h4l3 4v5h-7" />
                        <circle cx="6" cy="19" r="2" />
                        <circle cx="18" cy="19" r="2" />
                    </svg>

                </div>

                <h3>Hỗ trợ giao hàng</h3>

                <p>
                    Đặt hàng trực tuyến thuận tiện.
                </p>

            </div>

            <div class="ct-service-item">

                <div class="ct-service-icon">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>

                </div>

                <h3>Thanh toán linh hoạt</h3>

                <p>
                    Hỗ trợ thanh toán khi nhận hàng.
                </p>

            </div>

            <div class="ct-service-item">

                <div class="ct-service-icon">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 14v-3a9 9 0 0118 0v3" />
                        <rect x="3" y="12" width="4" height="7" rx="2" />
                        <rect x="17" y="12" width="4" height="7" rx="2" />
                    </svg>

                </div>

                <h3>Tư vấn khách hàng</h3>

                <p>
                    Hỗ trợ lựa chọn sản phẩm phù hợp.
                </p>

            </div>

        </div>

        <!-- POPUP XEM ANH -->

        <div class="ct-image-modal" id="ctImageModal" role="dialog" aria-modal="true" aria-label="Hình ảnh sản phẩm"
            aria-hidden="true">

            <div class="ct-modal-content">

                <button type="button" class="ct-modal-close" id="ctCloseModal" aria-label="Đóng hình ảnh">
                    ×
                </button>

                <img id="ctModalImage" alt="<?= $e($name) ?>">

            </div>

        </div>

    <?php endif; ?>

</section>

<script>
    (() => {

        // =====================================
        // 1. TANG GIAM SO LUONG
        // =====================================

        const quantity = document.getElementById(
            'productQuantity'
        );

        const decrease = document.getElementById(
            'decreaseQuantity'
        );

        const increase = document.getElementById(
            'increaseQuantity'
        );

        const total = document.getElementById(
            'ctTotalPrice'
        );

        const form = document.getElementById(
            'ctCartForm'
        );

        if (
            quantity &&
            decrease &&
            increase &&
            total &&
            form
        ) {

            const maxStock = Number(quantity.max);
            const unitPrice = Number(form.dataset.price);

            const formatter = new Intl.NumberFormat(
                'vi-VN', {
                maximumFractionDigits: 0
            }
            );

            function normalizeQuantity() {

                let value = parseInt(quantity.value, 10);

                if (!Number.isFinite(value)) {
                    value = 1;
                }

                return Math.max(
                    1,
                    Math.min(maxStock, value)
                );

            }

            function updateTotal() {

                const value = normalizeQuantity();

                quantity.value = value;

                total.textContent =
                    formatter.format(unitPrice * value) +
                    ' đ';

                decrease.disabled = value <= 1;

                increase.disabled = value >= maxStock;

            }

            decrease.addEventListener('click', () => {

                quantity.value =
                    normalizeQuantity() - 1;

                updateTotal();

            });

            increase.addEventListener('click', () => {

                quantity.value =
                    normalizeQuantity() + 1;

                updateTotal();

            });

            quantity.addEventListener(
                'change',
                updateTotal
            );

            quantity.addEventListener('input', () => {

                if (quantity.value !== '') {
                    updateTotal();
                }

            });

            form.addEventListener(
                'submit',
                updateTotal
            );

            updateTotal();

        }

        // =====================================
        // 2. XU LY HINH ANH BI LOI
        // =====================================

        const image = document.getElementById(
            'ctProductImage'
        );

        const placeholder = document.getElementById(
            'ctImagePlaceholder'
        );

        const thumbnails = document.getElementById(
            'ctThumbnailList'
        );

        const galleryNote = document.getElementById(
            'ctGalleryNote'
        );

        function handleImageError() {

            if (image) {
                image.hidden = true;
            }

            if (placeholder) {
                placeholder.hidden = false;
            }

            if (thumbnails) {
                thumbnails.hidden = true;
            }

            if (galleryNote) {
                galleryNote.hidden = true;
            }

        }

        if (image) {

            image.addEventListener(
                'error',
                handleImageError
            );

            if (
                image.complete &&
                image.naturalWidth === 0
            ) {
                handleImageError();
            }

        }

        // =====================================
        // 3. PHONG TO HINH ANH
        // =====================================

        const modal = document.getElementById(
            'ctImageModal'
        );

        const modalImage = document.getElementById(
            'ctModalImage'
        );

        const closeModal = document.getElementById(
            'ctCloseModal'
        );

        const thumbnail = document.getElementById(
            'ctOpenThumbnail'
        );

        if (
            image &&
            modal &&
            modalImage &&
            closeModal
        ) {

            let previousFocus = null;
            let previousOverflow = '';

            function showModal() {

                if (
                    image.hidden ||
                    !image.complete ||
                    !image.naturalWidth
                ) {
                    return;
                }

                if (modal.classList.contains('is-open')) {
                    return;
                }

                previousFocus = document.activeElement;
                previousOverflow = document.body.style.overflow;

                modalImage.src = image.currentSrc || image.src;

                modal.classList.add('is-open');

                modal.setAttribute(
                    'aria-hidden',
                    'false'
                );

                document.body.style.overflow = 'hidden';

                closeModal.focus();

            }

            function hideModal() {

                modal.classList.remove('is-open');

                modal.setAttribute(
                    'aria-hidden',
                    'true'
                );

                document.body.style.overflow =
                    previousOverflow;

                if (previousFocus) {
                    previousFocus.focus();
                }

            }

            image.addEventListener(
                'click',
                showModal
            );

            image.addEventListener('keydown', (event) => {

                if (
                    event.key === 'Enter' ||
                    event.key === ' '
                ) {

                    event.preventDefault();

                    showModal();

                }

            });

            if (thumbnail) {

                thumbnail.addEventListener(
                    'click',
                    showModal
                );

            }

            closeModal.addEventListener(
                'click',
                hideModal
            );

            modal.addEventListener('click', (event) => {

                if (event.target === modal) {

                    hideModal();

                }

            });

            document.addEventListener(
                'keydown',
                (event) => {

                    if (!modal.classList.contains('is-open')) {
                        return;
                    }

                    if (event.key === 'Escape') {
                        hideModal();
                    }

                    if (event.key === 'Tab') {
                        event.preventDefault();
                        closeModal.focus();
                    }

                }
            );

        }

    })();
</script>