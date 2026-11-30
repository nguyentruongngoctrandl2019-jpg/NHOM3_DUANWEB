<?php

declare(strict_types=1);

use App\Support\Csrf;

$title = 'Sản phẩm điện máy - CT Tech Store';

$products = $products ?? [];
$categories = $categories ?? [];

$filters = $filters ?? [
    'q' => '',
    'category' => null,
];

$pagination = $pagination ?? [
    'total' => count($products),
    'page' => 1,
    'pages' => 1,
];

$search = (string) ($filters['q'] ?? '');
$selectedCategory = (string) ($filters['category'] ?? '');

$e = $e ?? static fn ($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$money = $money ?? static fn ($value): string =>
    number_format((float) $value, 0, ',', '.') . ' đ';

$csrfToken = is_callable([Csrf::class, 'token'])
    ? Csrf::token()
    : null;

?>

<style>

    .catalog-page {
        background: #f1f5f9;
        min-height: 80vh;
        padding: 25px 0 45px;
    }

    .catalog-container {
        width: 100%;
        max-width: 1440px;
        margin: auto;
        padding: 0 20px;
        box-sizing: border-box;
    }

    .catalog-breadcrumb {
        display: flex;
        gap: 10px;
        color: #64748b;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .catalog-breadcrumb a {
        color: #2563eb;
        text-decoration: none;
    }

    .catalog-banner {
        background: linear-gradient(
            120deg,
            #172554,
            #1d4ed8,
            #3b82f6
        );
        color: white;
        padding: 45px;
        border-radius: 16px;
        margin-bottom: 28px;
    }

    .catalog-banner h1 {
        font-size: clamp(24px, 3vw, 36px);
        font-weight: 800;
        margin: 15px 0;
    }

    .catalog-banner p {
        color: #dbeafe;
        line-height: 1.7;
    }

    .banner-brand {
        font-size: 14px;
        letter-spacing: 3px;
    }

    .banner-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 20px;
    }

    .banner-tags span {
        padding: 10px 16px;
        background: rgba(255, 255, 255, 0.18);
        border-radius: 30px;
        font-size: 13px;
    }

    .catalog-layout {
        display: grid;
        grid-template-columns: 245px minmax(0, 1fr);
        align-items: start;
        gap: 24px;
    }

    .catalog-sidebar {
        min-width: 0;
    }

    .catalog-panel {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
    }

    .catalog-panel h2 {
        font-size: 18px;
        color: #1e293b;
        font-weight: 700;
        margin: 0 0 16px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e2e8f0;
    }

    .category-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 12px;
        margin-bottom: 6px;
        border-radius: 7px;
        color: #334155;
        text-decoration: none;
        font-size: 14px;
    }

    .category-link:hover {
        background: #eff6ff;
        color: #2563eb;
    }

    .category-link.active {
        background: #2563eb;
        color: white;
    }

    .catalog-input {
        width: 100%;
        min-width: 0;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        box-sizing: border-box;
        margin-bottom: 12px;
    }

    .catalog-input:focus {
        border-color: #2563eb;
    }

    .catalog-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px;
        border: 1px solid #2563eb;
        border-radius: 8px;
        background: #2563eb;
        color: white;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        box-sizing: border-box;
    }

    .catalog-btn:hover {
        background: #1d4ed8;
        color: white;
    }

    .catalog-btn-outline {
        background: white;
        color: #2563eb;
    }

    .catalog-btn-outline:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .catalog-btn:disabled {
        background: #94a3b8;
        border-color: #94a3b8;
        cursor: not-allowed;
    }

    .catalog-promo {
        background: #172554;
        color: white;
        border-radius: 12px;
        padding: 24px;
    }

    .catalog-promo h3 {
        font-size: 23px;
        font-weight: 700;
        margin: 12px 0;
    }

    .catalog-promo p {
        font-size: 14px;
        color: #bfdbfe;
        line-height: 1.7;
    }

    .catalog-promo a {
        margin-top: 20px;
    }

    .catalog-main {
        width: 100%;
        min-width: 0;
    }

    .catalog-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 20px;
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
    }

    .catalog-toolbar h2 {
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 6px;
    }

    .catalog-toolbar p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .catalog-sort {
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: white;
        outline: none;
        font-size: 14px;
        max-width: 100%;
    }

    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .catalog-product {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: 0.25s;
    }

    .catalog-product:hover {
        transform: translateY(-4px);
        border-color: #93c5fd;
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.12);
    }

    .catalog-image {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 210px;
        padding: 18px;
        background: white;
        box-sizing: border-box;
    }

    .catalog-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.3s;
    }

    .catalog-image:hover img {
        transform: scale(1.05);
    }

    .catalog-no-image {
        color: #94a3b8;
        font-size: 13px;
        text-align: center;
    }

    .catalog-discount {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 1;
        background: #2563eb;
        color: white;
        font-size: 12px;
        padding: 5px 10px;
        border-radius: 20px;
        font-weight: 700;
    }

    .catalog-product-info {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 16px;
    }

    .catalog-product-category {
        color: #64748b;
        font-size: 12px;
        margin-bottom: 10px;
        overflow-wrap: anywhere;
    }

    .catalog-product-name {
        min-height: 45px;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.5;
        color: #1e293b;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .catalog-product-name:hover {
        color: #2563eb;
    }

    .catalog-price {
        color: #1d4ed8;
        font-size: 20px;
        font-weight: 800;
        margin: 12px 0 4px;
        overflow-wrap: anywhere;
    }

    .catalog-old-price {
        min-height: 22px;
        color: #94a3b8;
        font-size: 13px;
        text-decoration: line-through;
    }

    .catalog-status {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 12px;
        margin: 12px 0 16px;
    }

    .stock-available {
        color: #16a34a;
    }

    .stock-unavailable {
        color: #64748b;
    }

    .catalog-actions {
        display: grid;
        gap: 9px;
        margin-top: auto;
    }

    .catalog-empty {
        background: white;
        padding: 50px 20px;
        text-align: center;
        border-radius: 12px;
    }

    .catalog-empty h3 {
        font-size: 22px;
        font-weight: 700;
        color: #334155;
    }

    .catalog-empty p {
        color: #64748b;
        margin: 15px 0;
    }

    .catalog-empty a {
        max-width: 220px;
        margin: auto;
    }

    .catalog-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 30px;
    }

    .catalog-pagination a,
    .catalog-pagination span {
        padding: 10px 15px;
        background: white;
        color: #334155;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
    }

    .catalog-pagination a:hover,
    .catalog-pagination .current-page {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }

    @media (max-width: 1200px) {

        .catalog-grid {
            grid-template-columns:
                repeat(3, minmax(0, 1fr));
        }

    }

    @media (max-width: 950px) {

        .catalog-layout {
            grid-template-columns: 200px minmax(0, 1fr);
        }

        .catalog-grid {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

    }

    @media (max-width: 700px) {

        .catalog-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .catalog-container {
            padding: 0 12px;
        }

        .catalog-banner {
            padding: 25px;
        }

        .catalog-grid {
            gap: 10px;
        }

        .catalog-image {
            height: 160px;
            padding: 10px;
        }

        .catalog-product-info {
            padding: 12px;
        }

        .catalog-price {
            font-size: 17px;
        }

        .catalog-btn {
            font-size: 12px;
            padding: 10px 6px;
        }

    }

    @media (max-width: 350px) {

        .catalog-grid {
            grid-template-columns: minmax(0, 1fr);
        }

    }

</style>

<div class="catalog-page">

    <div class="catalog-container">

        <!-- DUONG DAN -->
        <div class="catalog-breadcrumb">

            <a href="/">Trang chủ</a>

            <span>/</span>

            <span>Sản phẩm</span>

        </div>

        <!-- BANNER -->
        <section class="catalog-banner">

            <span class="banner-brand">
                CT TECH STORE
            </span>

            <h1>
                KHÁM PHÁ THẾ GIỚI CÔNG NGHỆ
            </h1>

            <p>
                Sản phẩm chính hãng - Giá tốt mỗi ngày
            </p>

            <div class="banner-tags">

                <span>Bảo hành chính hãng</span>

                <span>Giao hàng toàn quốc</span>

                <span>Thanh toán khi nhận hàng</span>

            </div>

        </section>

        <div class="catalog-layout">

            <!-- SIDEBAR -->
            <aside class="catalog-sidebar">

                <!-- DANH MUC -->
                <div class="catalog-panel">

                    <h2>Danh mục sản phẩm</h2>

                    <a href="/products"
                       class="category-link
                       <?= $selectedCategory === ''
                           ? 'active'
                           : '' ?>">

                        <span>Tất cả sản phẩm</span>

                        <span>›</span>

                    </a>

                    <?php foreach ($categories as $item): ?>

                        <?php

                        $categoryId = (string) (
                            $item['id'] ?? ''
                        );

                        $categoryName = (string) (
                            $item['name'] ?? ''
                        );

                        ?>

                        <a
                            href="/products?<?= $e(
                                http_build_query([
                                    'category' => $categoryId,
                                    'q' => $search,
                                ])
                            ) ?>"
                            class="category-link
                            <?= $selectedCategory === $categoryId
                                ? 'active'
                                : '' ?>"
                        >

                            <span>
                                <?= $e($categoryName) ?>
                            </span>

                            <span>›</span>

                        </a>

                    <?php endforeach; ?>

                </div>

                <!-- TIM KIEM -->
                <div class="catalog-panel">

                    <h2>Tìm kiếm sản phẩm</h2>

                    <form action="/products" method="GET">

                        <input
                            type="hidden"
                            name="category"
                            value="<?= $e($selectedCategory) ?>"
                        >

                        <input
                            type="search"
                            name="q"
                            value="<?= $e($search) ?>"
                            placeholder="Nhập tên hoặc mã SKU..."
                            class="catalog-input"
                            maxlength="100"
                        >

                        <button
                            type="submit"
                            class="catalog-btn"
                        >

                            Tìm kiếm

                        </button>

                    </form>

                    <?php if (
                        $search !== ''
                        || $selectedCategory !== ''
                    ): ?>

                        <a href="/products"
                           class="catalog-btn catalog-btn-outline"
                           style="margin-top: 10px">

                            Xóa bộ lọc

                        </a>

                    <?php endif; ?>

                </div>

                <!-- QUANG CAO -->
                <div class="catalog-promo">

                    <p>ƯU ĐÃI ĐẶC BIỆT</p>

                    <h3>Công nghệ chính hãng</h3>

                    <p>
                        Mua sắm dễ dàng, giao hàng tận nơi,
                        bảo hành uy tín.
                    </p>

                    <a href="/products"
                       class="catalog-btn">

                        Khám phá ngay

                    </a>

                </div>

            </aside>

            <!-- DANH SACH SAN PHAM -->
            <section class="catalog-main" id="catalog">

                <div class="catalog-toolbar">

                    <div>

                        <h2>Danh sách sản phẩm</h2>

                        <p>

                            Tìm thấy
                            <?= $e($pagination['total'] ?? count($products)) ?>
                            sản phẩm

                        </p>

                    </div>

                    <select
                        id="sortProducts"
                        class="catalog-sort"
                        aria-label="Sắp xếp sản phẩm"
                    >

                        <option value="default">
                            Sắp xếp mặc định
                        </option>

                        <option value="price-asc">
                            Giá thấp đến cao
                        </option>

                        <option value="price-desc">
                            Giá cao đến thấp
                        </option>

                        <option value="best-seller">
                            Bán chạy nhất
                        </option>

                        <option value="name-asc">
                            Tên A - Z
                        </option>

                    </select>

                </div>

                <?php if (empty($products)): ?>

                    <div class="catalog-empty">

                        <h3>Không tìm thấy sản phẩm</h3>

                        <p>
                            Vui lòng thử tìm kiếm sản phẩm khác.
                        </p>

                        <a href="/products"
                           class="catalog-btn">

                            Xem tất cả sản phẩm

                        </a>

                    </div>

                <?php endif; ?>

                <!-- LUOI SAN PHAM -->
                <div id="productList" class="catalog-grid">

                    <?php foreach ($products as $product): ?>

                        <?php

                        $id = (int) ($product['id'] ?? 0);

                        $name = (string) (
                            $product['name'] ?? 'Sản phẩm'
                        );

                        $price = (float) (
                            $product['price'] ?? 0
                        );

                        $oldPrice = (float) (
                            $product['old_price'] ?? $price
                        );

                        $stock = (int) (
                            $product['stock'] ?? 0
                        );

                        $sold = (int) (
                            $product['sold'] ?? 0
                        );

                        $image = (string) (
                            $product['image_url']
                            ?? $product['image']
                            ?? ''
                        );

                        $categoryName = (string) (
                            $product['category_name']
                            ?? 'Điện máy'
                        );

                        $sku = (string) (
                            $product['sku'] ?? ''
                        );

                        $productUrl = '/products/' . $id;

                        $discount = $oldPrice > $price
                            && $oldPrice > 0
                            ? round(
                                ($oldPrice - $price)
                                / $oldPrice * 100
                            )
                            : 0;

                        ?>

                        <article
                            class="catalog-product"
                            data-price="<?= $e($price) ?>"
                            data-name="<?= $e($name) ?>"
                            data-sold="<?= $sold ?>"
                        >

                            <!-- GIAM GIA -->
                            <?php if ($discount > 0): ?>

                                <span class="catalog-discount">

                                    -<?= $discount ?>%

                                </span>

                            <?php endif; ?>

                            <!-- HINH ANH -->
                            <a
                                href="<?= $e($productUrl) ?>"
                                class="catalog-image"
                            >

                                <?php if ($image !== ''): ?>

                                    <img
                                        src="<?= $e($image) ?>"
                                        alt="<?= $e($name) ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <div class="catalog-no-image">

                                        <svg
                                            width="60"
                                            height="60"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                        >

                                            <rect
                                                x="3"
                                                y="3"
                                                width="18"
                                                height="18"
                                                rx="2"
                                            />

                                            <circle
                                                cx="8.5"
                                                cy="8.5"
                                                r="1.5"
                                            />

                                            <path
                                                d="M21 15l-5-5L5 21"
                                            />

                                        </svg>

                                        <p>Chưa có hình ảnh</p>

                                    </div>

                                <?php endif; ?>

                            </a>

                            <!-- THONG TIN SAN PHAM -->
                            <div class="catalog-product-info">

                                <div class="catalog-product-category">

                                    <?= $e($categoryName) ?>

                                    <?php if ($sku !== ''): ?>

                                        · <?= $e($sku) ?>

                                    <?php endif; ?>

                                </div>

                                <a
                                    href="<?= $e($productUrl) ?>"
                                    class="catalog-product-name"
                                >

                                    <?= $e($name) ?>

                                </a>

                                <!-- GIA BAN -->
                                <p class="catalog-price">

                                    <?= $money(
                                        (string) ($product['price'] ?? 0)
                                    ) ?>

                                </p>

                                <!-- GIA CU -->
                                <div class="catalog-old-price">

                                    <?php if ($oldPrice > $price): ?>

                                        <?= $money(
                                            (string) $oldPrice
                                        ) ?>

                                    <?php endif; ?>

                                </div>

                                <!-- TON KHO -->
                                <div class="catalog-status">

                                    <?php if ($stock > 0): ?>

                                        <span class="stock-available">
                                            Còn hàng
                                        </span>

                                    <?php else: ?>

                                        <span class="stock-unavailable">
                                            Hết hàng
                                        </span>

                                    <?php endif; ?>

                                    <span>

                                        Đã bán <?= $sold ?>

                                    </span>

                                </div>

                                <!-- CAC NUT THAO TAC -->
                                <div class="catalog-actions">

                                    <a
                                        href="<?= $e($productUrl) ?>"
                                        class="catalog-btn catalog-btn-outline"
                                    >

                                        Xem chi tiết

                                    </a>

                                    <?php if (
                                        $stock > 0
                                        && is_string($csrfToken)
                                        && $csrfToken !== ''
                                    ): ?>

                                        <form
                                            action="/cart/add"
                                            method="POST"
                                        >

                                            <input
                                                type="hidden"
                                                name="_csrf"
                                                value="<?= $e($csrfToken) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="<?= $id ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="quantity"
                                                value="1"
                                            >

                                            <button
                                                type="submit"
                                                class="catalog-btn"
                                            >

                                                <svg
                                                    width="18"
                                                    height="18"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                >

                                                    <path
                                                        d="M2 3h3l3 12h11l3-9H6"
                                                    />

                                                    <circle
                                                        cx="9"
                                                        cy="20"
                                                        r="1.5"
                                                    />

                                                    <circle
                                                        cx="19"
                                                        cy="20"
                                                        r="1.5"
                                                    />

                                                </svg>

                                                Thêm vào giỏ

                                            </button>

                                        </form>

                                    <?php elseif ($stock <= 0): ?>

                                        <button
                                            type="button"
                                            class="catalog-btn"
                                            disabled
                                        >

                                            Hết hàng

                                        </button>

                                    <?php else: ?>

                                        <a
                                            href="<?= $e($productUrl) ?>"
                                            class="catalog-btn"
                                        >

                                            Mua ngay

                                        </a>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <!-- PHAN TRANG -->
                <?php

                $currentPage = max(
                    1,
                    (int) ($pagination['page'] ?? 1)
                );

                $totalPages = max(
                    1,
                    (int) ($pagination['pages'] ?? 1)
                );

                $pageUrl = static function (
                    int $page
                ) use ($search, $selectedCategory): string {

                    return '/products?'
                        . http_build_query([
                            'q' => $search,
                            'category' => $selectedCategory,
                            'page' => $page,
                        ])
                        . '#catalog';

                };

                ?>

                <?php if ($totalPages > 1): ?>

                    <nav
                        class="catalog-pagination"
                        aria-label="Phân trang"
                    >

                        <?php if ($currentPage > 1): ?>

                            <a href="<?= $e(
                                $pageUrl($currentPage - 1)
                            ) ?>">

                                ‹ Trang trước

                            </a>

                        <?php endif; ?>

                        <?php for (
                            $page = max(1, $currentPage - 2);
                            $page <= min(
                                $totalPages,
                                $currentPage + 2
                            );
                            $page++
                        ): ?>

                            <?php if ($page === $currentPage): ?>

                                <span
                                    class="current-page"
                                    aria-current="page"
                                >

                                    <?= $page ?>

                                </span>

                            <?php else: ?>

                                <a href="<?= $e(
                                    $pageUrl($page)
                                ) ?>">

                                    <?= $page ?>

                                </a>

                            <?php endif; ?>

                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>

                            <a href="<?= $e(
                                $pageUrl($currentPage + 1)
                            ) ?>">

                                Trang sau ›

                            </a>

                        <?php endif; ?>

                    </nav>

                <?php endif; ?>

            </section>

        </div>

    </div>

</div>

<script>

    (() => {

        const sortSelect =
            document.getElementById('sortProducts');

        const productList =
            document.getElementById('productList');

        if (!sortSelect || !productList) {
            return;
        }

        const originalProducts =
            Array.from(productList.children);

        sortSelect.addEventListener('change', function () {

            const products = [...originalProducts];

            switch (this.value) {

                case 'price-asc':

                    products.sort((a, b) =>
                        Number(a.dataset.price) -
                        Number(b.dataset.price)
                    );

                    break;

                case 'price-desc':

                    products.sort((a, b) =>
                        Number(b.dataset.price) -
                        Number(a.dataset.price)
                    );

                    break;

                case 'best-seller':

                    products.sort((a, b) =>
                        Number(b.dataset.sold) -
                        Number(a.dataset.sold)
                    );

                    break;

                case 'name-asc':

                    products.sort((a, b) =>
                        a.dataset.name.localeCompare(
                            b.dataset.name,
                            'vi'
                        )
                    );

                    break;

                default:
                    break;

            }

            products.forEach(product => {
                productList.appendChild(product);
            });

        });

    })();

</script>