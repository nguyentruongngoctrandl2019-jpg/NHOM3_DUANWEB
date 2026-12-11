<?php
declare(strict_types=1);

use App\Support\Csrf;
use App\Support\View;

$pageTitle = 'Trang chủ - CT TECH STORE';

$products = $products ?? [];
$saleProducts = $saleProducts ?? [];
$bestSellers = $bestSellers ?? [];
$featuredProducts = $featuredProducts ?? [];

$csrfToken = Csrf::token();

$homeCategories = [
    ['name' => 'Điện thoại', 'slug' => 'dien-thoai', 'icon' => 'M7 2h10v20H7z M10 18h4'],
    ['name' => 'Laptop', 'slug' => 'laptop', 'icon' => 'M4 3h16v14H4z M2 20h20'],
    ['name' => 'Màn hình', 'slug' => 'man-hinh', 'icon' => 'M2 3h20v14H2z M12 17v5 M7 22h10'],
    ['name' => 'Tai nghe', 'slug' => 'tai-nghe', 'icon' => 'M3 14v-3a9 9 0 0 1 18 0v3 M3 13h5v8H3z M16 13h5v8h-5z'],
    ['name' => 'Bàn phím', 'slug' => 'ban-phim', 'icon' => 'M2 5h20v14H2z M5 9h2 M9 9h2 M13 9h2 M17 9h2 M6 15h12'],
    ['name' => 'Phụ kiện', 'slug' => 'phu-kien', 'icon' => 'M12 2a7 7 0 0 1 7 7v6a7 7 0 0 1-14 0V9a7 7 0 0 1 7-7z M12 2v7'],
];

$sections = [
    [
        'title' => 'Sản phẩm giảm giá',
        'class' => 'ct-sec-sale',
        'more_url' => '/products',
        'products' => array_slice($saleProducts, 0, 4),
    ],
    [
        'title' => 'Sản phẩm bán chạy',
        'class' => 'ct-sec-bestseller',
        'more_url' => '/products',
        'products' => array_slice($bestSellers, 0, 4),
    ],
    [
        'title' => 'Sản phẩm nổi bật',
        'class' => 'ct-sec-featured',
        'more_url' => '/products',
        'products' => array_slice($featuredProducts, 0, 4),
    ],
    [
        'title' => 'Tất cả sản phẩm',
        'class' => 'ct-sec-all',
        'more_url' => '/products',
        'products' => $products,
    ],
];

$normalizeHomeImage = static function (string $image): string {
    $image = trim($image);
    if ($image === '') {
        return '';
    }
    if (preg_match('~^https?://~i', $image) === 1 || str_starts_with($image, '/')) {
        return $image;
    }
    return str_contains($image, '/') ? '/' . $image : '/assets/images/' . $image;
};
?>

<style>
    .ct-home,
    .ct-home * {
        box-sizing: border-box;
    }

    .ct-home {
        --c-primary: #1d4ed8;
        --c-primary-hover: #1e40af;
        --c-primary-dark: #172554;
        --c-primary-soft: #eff6ff;
        --c-navy: #0f172a;
        --c-text: #1e293b;
        --c-slate: #475569;
        --c-muted: #64748b;
        --c-border: #e2e8f0;
        --c-surface: #ffffff;
        --c-bg-soft: #f8fafc;
        --c-accent: #facc15;
        --c-danger: #dc2626;

        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding: 22px 24px 52px;
        color: var(--c-text);
        font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .ct-home a {
        text-decoration: none;
    }

    /* 1. SLIDER BANNER */
    .ct-hero-slider {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        margin-bottom: 26px;
        background:
            radial-gradient(circle at 86% 24%, rgba(96, 165, 250, 0.24), transparent 46%),
            linear-gradient(125deg, var(--c-navy) 0%, var(--c-primary-dark) 52%, var(--c-primary) 100%);
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.12);
    }

    .ct-slide {
        display: none;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
        align-items: center;
        gap: 36px;
        min-height: 390px;
        padding: 40px 64px;
        color: var(--c-surface);
    }

    .ct-slide.is-active {
        display: grid;
        animation: ctSlideFade 0.32s ease;
    }

    @keyframes ctSlideFade {
        from {
            opacity: 0.45;
            transform: translateY(5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .ct-slide__content {
        max-width: 560px;
    }

    .ct-slide__badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #dbeafe;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .ct-slide__content h1,
    .ct-slide__content h2 {
        margin: 14px 0 12px;
        font-size: clamp(28px, 3.3vw, 42px);
        font-weight: 800;
        line-height: 1.16;
        letter-spacing: -0.025em;
        color: var(--c-surface);
    }

    .ct-slide__content p {
        margin: 0 0 24px;
        font-size: 15px;
        line-height: 1.65;
        color: #e2e8f0;
    }

    .ct-slide__cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 24px;
        border-radius: 10px;
        background: var(--c-accent);
        color: var(--c-navy);
        font-size: 14px;
        font-weight: 800;
        box-shadow: 0 8px 20px rgba(250, 204, 21, 0.25);
        transition: background-color 0.15s ease, transform 0.14s ease;
    }

    .ct-slide__cta:hover {
        background: #fde047;
        transform: translateY(-1px);
    }

    .ct-slide__media {
        height: 300px;
        border-radius: 14px;
        overflow: hidden;
        background: rgba(15, 23, 42, 0.35);
        box-shadow: 0 14px 30px rgba(2, 6, 23, 0.35);
    }

    .ct-slide__media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .ct-slider-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 4;
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.45);
        color: var(--c-surface);
        font-size: 16px;
        cursor: pointer;
        backdrop-filter: blur(4px);
        transition: background-color 0.15s ease;
    }

    .ct-slider-btn--prev { left: 16px; }
    .ct-slider-btn--next { right: 16px; }

    .ct-slider-btn:hover {
        background: var(--c-primary);
    }

    .ct-slider-dots {
        position: absolute;
        bottom: 16px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 4;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ct-slider-dots button {
        width: 9px;
        height: 9px;
        padding: 0;
        border: 0;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.45);
        cursor: pointer;
        transition: width 0.2s ease, background-color 0.2s ease;
    }

    .ct-slider-dots button.is-active {
        width: 26px;
        background: var(--c-accent);
    }

    /* 2. SECTIONS */
    .ct-sec {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .ct-sec-sale {
        background: linear-gradient(180deg, var(--c-primary-soft) 0%, var(--c-surface) 100%);
        border-color: #bfdbfe;
    }

    .ct-sec__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .ct-sec__head h2 {
        margin: 0;
        padding-left: 12px;
        border-left: 4px solid var(--c-primary);
        font-size: 20px;
        font-weight: 800;
        letter-spacing: -0.015em;
        color: var(--c-navy);
    }

    .ct-sec__more {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        color: var(--c-primary);
        font-size: 13.5px;
        font-weight: 700;
        white-space: nowrap;
        transition: color 0.15s ease, gap 0.15s ease;
    }

    .ct-sec__more:hover {
        color: var(--c-primary-hover);
        gap: 7px;
    }

    /* CATEGORIES */
    .ct-cat-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 14px;
    }

    .ct-cat-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 138px;
        padding: 18px 12px;
        border: 1px solid var(--c-border);
        border-radius: 12px;
        background: var(--c-bg-soft);
        color: var(--c-navy);
        text-align: center;
        transition: transform 0.16s ease, border-color 0.16s ease, background-color 0.16s ease, box-shadow 0.16s ease;
    }

    .ct-cat-card:hover {
        transform: translateY(-3px);
        border-color: #93c5fd;
        background: var(--c-surface);
        box-shadow: 0 10px 22px rgba(29, 78, 216, 0.08);
    }

    .ct-cat-card__icon {
        display: grid;
        place-items: center;
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: var(--c-primary-soft);
        color: var(--c-primary);
        transition: background-color 0.16s ease, color 0.16s ease;
    }

    .ct-cat-card:hover .ct-cat-card__icon {
        background: var(--c-primary);
        color: var(--c-surface);
    }

    .ct-cat-card strong {
        font-size: 14px;
        font-weight: 700;
    }

    /* PRODUCT CARDS */
    .ct-prod-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .ct-prod-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        border: 1px solid var(--c-border);
        border-radius: 12px;
        background: var(--c-surface);
        overflow: hidden;
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .ct-prod-card:hover {
        transform: translateY(-4px);
        border-color: #93c5fd;
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
    }

    .ct-prod-card__thumb {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 205px;
        padding: 16px;
        background: var(--c-bg-soft);
        border-bottom: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .ct-prod-card__img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.24s ease;
    }

    .ct-prod-card:hover .ct-prod-card__img {
        transform: scale(1.04);
    }

    .ct-prod-card__badge {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 2;
        padding: 4px 8px;
        border-radius: 6px;
        background: var(--c-danger);
        color: var(--c-surface);
        font-size: 11.5px;
        font-weight: 800;
    }

    .ct-prod-card__empty-img {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
    }

    .ct-prod-card__body {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 15px;
    }

    .ct-prod-card__title {
        margin: 0 0 10px;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.42;
        min-height: 42.6px;
        color: var(--c-navy);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .ct-prod-card__title a {
        color: inherit;
    }

    .ct-prod-card__title a:hover {
        color: var(--c-primary);
    }

    .ct-prod-card__prices {
        margin-top: auto;
        margin-bottom: 14px;
    }

    .ct-prod-card__price {
        margin: 0;
        color: var(--c-primary);
        font-size: 17.5px;
        font-weight: 800;
    }

    .ct-prod-card__old {
        margin: 3px 0 0;
        color: #94a3b8;
        font-size: 13px;
        text-decoration: line-through;
    }

    .ct-prod-card__actions {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 8px;
    }

    .ct-btn-detail,
    .ct-btn-cart {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 38px;
        padding: 0 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .ct-btn-detail {
        background: var(--c-surface);
        color: var(--c-primary);
        border: 1px solid #bfdbfe;
    }

    .ct-btn-detail:hover {
        background: var(--c-primary-soft);
        border-color: var(--c-primary);
    }

    .ct-add-form {
        margin: 0;
    }

    .ct-btn-cart {
        width: 100%;
        border: 1px solid var(--c-primary);
        background: var(--c-primary);
        color: var(--c-surface);
        cursor: pointer;
    }

    .ct-btn-cart:hover {
        background: var(--c-primary-hover);
        border-color: var(--c-primary-hover);
    }

    .ct-empty-box {
        padding: 34px 20px;
        text-align: center;
        color: var(--c-muted);
        background: var(--c-bg-soft);
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        font-size: 14px;
    }

    /* 4 & 5. BENEFITS + ABOUT */
    .ct-benefits {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin: 28px 0;
    }

    .ct-benefit {
        padding: 20px 18px;
        border: 1px solid var(--c-border);
        border-top: 3.5px solid var(--c-primary);
        border-radius: 12px;
        background: var(--c-surface);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .ct-benefit h3 {
        margin: 0 0 6px;
        color: var(--c-navy);
        font-size: 15.5px;
        font-weight: 800;
    }

    .ct-benefit p {
        margin: 0;
        color: var(--c-slate);
        font-size: 13.5px;
        line-height: 1.55;
    }

    .ct-about {
        padding: 28px 32px;
        border: 1px solid #dbeafe;
        border-radius: 16px;
        background: linear-gradient(180deg, var(--c-primary-soft) 0%, var(--c-surface) 100%);
    }

    .ct-about h2 {
        margin: 0 0 10px;
        font-size: 21px;
        font-weight: 800;
        color: var(--c-navy);
    }

    .ct-about p {
        margin: 0;
        max-width: 900px;
        font-size: 14.5px;
        line-height: 1.75;
        color: var(--c-slate);
    }

    @media (max-width: 1024px) {
        .ct-cat-grid,
        .ct-prod-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .ct-benefits {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 780px) {
        .ct-slide.is-active {
            grid-template-columns: 1fr;
            min-height: auto;
            padding: 28px 20px 44px;
            gap: 20px;
        }

        .ct-slide__media {
            height: 200px;
            order: -1;
        }
    }

    @media (max-width: 640px) {
        .ct-home {
            padding: 14px 12px 36px;
        }

        .ct-sec {
            padding: 16px;
            border-radius: 12px;
        }

        .ct-cat-grid,
        .ct-prod-grid,
        .ct-benefits {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .ct-prod-card__thumb {
            height: 155px;
            padding: 10px;
        }

        .ct-prod-card__body {
            padding: 12px;
        }

        .ct-prod-card__actions {
            grid-template-columns: 1fr;
        }

        .ct-about {
            padding: 20px 16px;
        }
    }
</style>

<div class="ct-home">

    <!-- 1. BANNER -->
    <section class="ct-hero-slider" id="ctHomeSlider" aria-label="Banner nổi bật">
        <div class="ct-slide is-active">
            <div class="ct-slide__content">
                <span class="ct-slide__badge">CT TECH STORE</span>
                <h1>Công nghệ hiện đại<br>Nâng tầm cuộc sống</h1>
                <p>Khám phá các sản phẩm công nghệ chính hãng với mức giá hấp dẫn.</p>
                <a href="/products" class="ct-slide__cta">Mua sắm ngay</a>
            </div>
            <div class="ct-slide__media">
                <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=900" alt="Sản phẩm công nghệ">
            </div>
        </div>

        <div class="ct-slide">
            <div class="ct-slide__content">
                <span class="ct-slide__badge">LAPTOP CHÍNH HÃNG</span>
                <h2>Hiệu năng mạnh mẽ<br>Làm việc hiệu quả</h2>
                <p>Laptop dành cho học tập, làm việc và giải trí.</p>
                <a href="/products?category=laptop" class="ct-slide__cta">Khám phá ngay</a>
            </div>
            <div class="ct-slide__media">
                <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=900" alt="Laptop chính hãng" loading="lazy">
            </div>
        </div>

        <div class="ct-slide">
            <div class="ct-slide__content">
                <span class="ct-slide__badge">PHỤ KIỆN CÔNG NGHỆ</span>
                <h2>Trải nghiệm tuyệt vời<br>Giá cả hợp lý</h2>
                <p>Tai nghe, bàn phím và các phụ kiện công nghệ tiện ích.</p>
                <a href="/products?category=phu-kien" class="ct-slide__cta">Xem sản phẩm</a>
            </div>
            <div class="ct-slide__media">
                <img src="https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=900" alt="Phụ kiện công nghệ" loading="lazy">
            </div>
        </div>

        <button type="button" class="ct-slider-btn ct-slider-btn--prev" aria-label="Banner trước">&#10094;</button>
        <button type="button" class="ct-slider-btn ct-slider-btn--next" aria-label="Banner tiếp theo">&#10095;</button>

        <div class="ct-slider-dots" role="tablist" aria-label="Chọn banner">
            <button type="button" class="is-active" aria-label="Banner 1" aria-selected="true"></button>
            <button type="button" aria-label="Banner 2" aria-selected="false"></button>
            <button type="button" aria-label="Banner 3" aria-selected="false"></button>
        </div>
    </section>

    <!-- 2. DANH MỤC NỔI BẬT -->
    <section class="ct-sec">
        <div class="ct-sec__head">
            <h2>Danh mục nổi bật</h2>
        </div>

        <div class="ct-cat-grid">
            <?php foreach ($homeCategories as $category): ?>
                <a href="/products?category=<?= View::e($category['slug']) ?>" class="ct-cat-card">
                    <div class="ct-cat-card__icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="<?= View::e($category['icon']) ?>"/>
                        </svg>
                    </div>
                    <strong><?= View::e($category['name']) ?></strong>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 3. CÁC NHÓM SẢN PHẨM -->
    <?php foreach ($sections as $section): ?>
        <?php $sectionProducts = $section['products']; ?>
        <section class="ct-sec <?= View::e($section['class']) ?>">
            <div class="ct-sec__head">
                <h2><?= View::e($section['title']) ?></h2>
                <a href="<?= View::e($section['more_url']) ?>" class="ct-sec__more">Xem tất cả &#8594;</a>
            </div>

            <?php if (empty($sectionProducts)): ?>
                <div class="ct-empty-box">Sản phẩm đang được cập nhật.</div>
            <?php else: ?>
                <div class="ct-prod-grid">
                    <?php foreach ($sectionProducts as $product): ?>
                        <?php
                        $id = (int) ($product['id'] ?? 0);
                        $name = (string) ($product['name'] ?? '');
                        $price = max(0.0, (float) ($product['price'] ?? 0));
                        $oldPrice = max(0.0, (float) ($product['old_price'] ?? 0));
                        $rawImage = (string) ($product['image_url'] ?? $product['image'] ?? '');
                        $image = $normalizeHomeImage($rawImage);
                        $hasDiscount = $oldPrice > $price && $price > 0;
                        $discountPercent = $hasDiscount
                            ? (int) round((($oldPrice - $price) / $oldPrice) * 100)
                            : 0;
                        ?>
                        <article class="ct-prod-card">
                            <a href="/products/<?= $id ?>" class="ct-prod-card__thumb">
                                <?php if ($discountPercent > 0): ?>
                                    <span class="ct-prod-card__badge">-<?= $discountPercent ?>%</span>
                                <?php endif; ?>

                                <?php if ($image !== ''): ?>
                                    <img src="<?= View::e($image) ?>"
                                         alt="<?= View::e($name) ?>"
                                         class="ct-prod-card__img"
                                         loading="lazy"
                                         onerror="this.hidden=true;if(this.nextElementSibling)this.nextElementSibling.hidden=false;">
                                <?php endif; ?>

                                <div class="ct-prod-card__empty-img" <?= $image !== '' ? 'hidden' : '' ?>>
                                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        <circle cx="8" cy="8" r="2"/>
                                        <path d="m3 17 5-5 4 4 4-6 5 7"/>
                                    </svg>
                                    <span>Chưa có ảnh</span>
                                </div>
                            </a>

                            <div class="ct-prod-card__body">
                                <h3 class="ct-prod-card__title">
                                    <a href="/products/<?= $id ?>"><?= View::e($name) ?></a>
                                </h3>

                                <div class="ct-prod-card__prices">
                                    <p class="ct-prod-card__price"><?= View::money($price) ?></p>
                                    <?php if ($hasDiscount): ?>
                                        <p class="ct-prod-card__old"><?= View::money($oldPrice) ?></p>
                                    <?php endif; ?>
                                </div>

                                <div class="ct-prod-card__actions">
                                    <a href="/products/<?= $id ?>" class="ct-btn-detail">Chi tiết</a>

                                    <form action="/cart/add" method="POST" class="ct-add-form">
                                        <input type="hidden" name="_csrf" value="<?= View::e($csrfToken) ?>">
                                        <input type="hidden" name="product_id" value="<?= $id ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="ct-btn-cart">Thêm giỏ</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>

    <!-- 4. CAM KẾT CỬA HÀNG -->
    <section class="ct-benefits" aria-label="Cam kết cửa hàng">
        <div class="ct-benefit">
            <h3>Sản phẩm chính hãng</h3>
            <p>Nguồn gốc sản phẩm rõ ràng.</p>
        </div>
        <div class="ct-benefit">
            <h3>Giao hàng toàn quốc</h3>
            <p>Mua sắm trực tuyến tiện lợi.</p>
        </div>
        <div class="ct-benefit">
            <h3>Hỗ trợ bảo hành</h3>
            <p>Chính sách bảo hành sản phẩm.</p>
        </div>
        <div class="ct-benefit">
            <h3>Hỗ trợ khách hàng</h3>
            <p>Tư vấn lựa chọn sản phẩm.</p>
        </div>
    </section>

    <!-- 5. GIỚI THIỆU -->
    <section class="ct-about">
        <h2>Về CT TECH STORE</h2>
        <p>
            CT TECH STORE là website bán hàng điện máy trực tuyến tại Cần Thơ, chuyên cung cấp
            điện thoại, laptop, màn hình và phụ kiện công nghệ. Chúng tôi hướng đến trải nghiệm
            mua sắm thuận tiện và hỗ trợ khách hàng trên toàn quốc.
        </p>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const slider = document.querySelector('#ctHomeSlider');
    if (!slider) return;

    const slides = slider.querySelectorAll('.ct-slide');
    const dots = slider.querySelectorAll('.ct-slider-dots button');
    const prev = slider.querySelector('.ct-slider-btn--prev');
    const next = slider.querySelector('.ct-slider-btn--next');

    if (!slides.length) return;

    let current = 0;
    let timerId = null;

    function showSlide(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, idx) => slide.classList.toggle('is-active', idx === current));
        dots.forEach((dot, idx) => {
            const active = idx === current;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', active ? 'true' : 'false');
        });
    }

    function startAuto() {
        stopAuto();
        timerId = window.setInterval(() => showSlide(current + 1), 5000);
    }

    function stopAuto() {
        if (timerId !== null) {
            window.clearInterval(timerId);
            timerId = null;
        }
    }

    next?.addEventListener('click', () => { showSlide(current + 1); startAuto(); });
    prev?.addEventListener('click', () => { showSlide(current - 1); startAuto(); });
    dots.forEach((dot, idx) => dot.addEventListener('click', () => { showSlide(idx); startAuto(); }));

    slider.addEventListener('mouseenter', stopAuto);
    slider.addEventListener('mouseleave', startAuto);
    startAuto();
});
</script>