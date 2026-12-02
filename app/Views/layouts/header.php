<header class="site-header">
    <!-- THANH THONG TIN -->
    <div class="header-top">
        <div class="container-custom flex justify-between flex-wrap gap-2">
            <span>CT TECH STORE - Mua sắm công nghệ trực tuyến</span>
            <span>Giao hàng toàn quốc | Hỗ trợ bảo hành</span>
        </div>
    </div>

    <!-- HEADER CHINH -->
    <div class="header-main">
        <div class="container-custom header-inner">
            <!-- LOGO -->
            <a href="/" class="logo">CT TECH STORE</a>

            <!-- TIM KIEM -->
            <form id="header-product-search" action="/products" method="GET" class="search-box">
                <input type="search" name="search" placeholder="Bạn muốn tìm sản phẩm gì?"
                    aria-label="Tìm kiếm sản phẩm" aria-controls="header-search-panel" autocomplete="off">

                <button type="submit" aria-label="Tìm kiếm">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <circle cx="10.5" cy="10.5" r="7" />
                        <path d="m16 16 5 5" />
                    </svg>
                </button>

                <div id="header-search-panel" class="header-search-panel" hidden>
                    <div class="header-search-categories" role="group" aria-label="Danh mục sản phẩm">
                        <button type="button" data-category="dien-thoai" aria-pressed="false">Điện thoại</button>
                        <button type="button" data-category="laptop" aria-pressed="false">Laptop</button>
                        <button type="button" data-category="tai-nghe" aria-pressed="false">Tai nghe</button>
                        <button type="button" data-category="man-hinh" aria-pressed="false">Màn hình</button>
                        <button type="button" data-category="ban-phim" aria-pressed="false">Bàn phím</button>
                        <button type="button" data-category="phu-kien" aria-pressed="false">Phụ kiện</button>
                    </div>

                    <p class="header-search-status" role="status"></p>
                    <div class="header-search-results"></div>
                </div>
            </form>

            <!-- TAI KHOAN VA GIO HANG -->
            <div class="header-actions">
                <details class="ct-header-account">
                    <summary>
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="7" r="4" />
                            <path d="M4 22v-3a8 8 0 0 1 16 0v3" />
                        </svg>
                        <span>Tài khoản</span>
                    </summary>

                    <div class="ct-header-account-menu">
                        <?php if (\App\Support\Auth::userId() === null): ?>
                            <a href="/login">Đăng nhập</a>
                            <a href="/register">Đăng ký</a>
                        <?php else: ?>
                            <a href="/orders">Đơn hàng của tôi</a>

                            <form action="/logout" method="post">
                                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(
                                    \App\Support\Csrf::token(),
                                    ENT_QUOTES | ENT_SUBSTITUTE,
                                    'UTF-8'
                                ) ?>">
                                <button type="submit">Đăng xuất</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </details>

                <a href="/cart">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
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
                <li><a href="/">Trang chủ</a></li>
                <li><a href="/products">Tất cả sản phẩm</a></li>
                <li><a href="/products?category=dien-thoai">Điện thoại</a></li>
                <li><a href="/products?category=laptop">Laptop</a></li>
                <li><a href="/products?category=man-hinh">Màn hình</a></li>
                <li><a href="/products?category=tai-nghe">Tai nghe</a></li>
                <li><a href="/products?category=ban-phim">Bàn phím</a></li>
                <li><a href="/products?category=phu-kien">Phụ kiện</a></li>
            </ul>
        </div>
    </nav>
</header>

<style>
    .ct-header-account {
        position: relative;
    }

    .ct-header-account>summary {
        display: flex;
        align-items: center;
        gap: 8px;
        color: inherit;
        font-weight: 700;
        cursor: pointer;
        list-style: none;
    }

    .ct-header-account>summary::-webkit-details-marker {
        display: none;
    }

    .ct-header-account-menu {
        position: absolute;
        top: calc(100% + 10px);
        left: 0;
        z-index: 110;
        min-width: 185px;
        padding: 6px;
        border: 1px solid #dbe5f2;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 12px 24px #17264126;
    }

    .header-actions .ct-header-account-menu a,
    .header-actions .ct-header-account-menu button {
        display: block;
        box-sizing: border-box;
        width: 100%;
        padding: 10px 12px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: #172641;
        font: inherit;
        text-align: left;
        text-decoration: none;
        cursor: pointer;
    }

    .header-actions .ct-header-account-menu a:hover,
    .header-actions .ct-header-account-menu button:hover,
    .header-actions .ct-header-account-menu a:focus-visible,
    .header-actions .ct-header-account-menu button:focus-visible {
        background: #eff6ff;
        color: #1d4ed8;
    }

    #header-product-search {
        position: relative;
        overflow: visible;
        min-width: 0;
    }

    #header-product-search>input {
        border-radius: 8px 0 0 8px;
    }

    #header-product-search>button {
        border-radius: 0 8px 8px 0;
    }

    #header-search-panel[hidden] {
        display: none;
    }

    #header-search-panel {
        position: absolute;
        z-index: 100;
        top: calc(100% + 8px);
        left: 0;
        right: 0;
        max-height: min(60vh, 520px);
        overflow: auto;
        padding: 12px;
        border: 1px solid #dbe3ef;
        border-radius: 14px;
        background: #fff;
        color: #15213b;
        box-shadow: 0 12px 28px #15213b25;
    }

    .header-search-categories {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }

    #header-search-panel .header-search-categories button {
        padding: 6px 10px;
        border: 1px solid #dbe3ef;
        border-radius: 999px;
        background: #eff6ff;
        color: #1e40af;
        font-size: 13px;
        cursor: pointer;
    }

    #header-search-panel .header-search-categories button[aria-pressed="true"] {
        background: #235de0;
        color: #fff;
    }

    .header-search-status {
        margin: 0 0 8px;
        color: #52627a;
        font-size: 13px;
    }

    #header-search-panel .header-search-result {
        display: grid;
        grid-template-columns: 56px minmax(0, 1fr);
        align-items: center;
        gap: 10px;
        padding: 8px;
        border-radius: 8px;
        color: #15213b;
        text-decoration: none;
    }

    #header-search-panel .header-search-result:hover,
    #header-search-panel .header-search-result:focus-visible {
        background: #eff6ff;
    }

    .header-search-result img {
        display: block;
        width: 56px;
        height: 56px;
        object-fit: contain;
    }

    .header-search-result strong,
    .header-search-result small {
        display: block;
        overflow-wrap: anywhere;
    }

    .header-search-result small {
        margin-top: 3px;
        color: #1e40af;
    }
</style>

<script>
    (() => {
        const account = document.querySelector('.ct-header-account');

        if (account) {
            document.addEventListener('pointerdown', (event) => {
                if (!account.contains(event.target)) {
                    account.open = false;
                }
            });

            account.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && account.open) {
                    account.open = false;
                    account.querySelector('summary').focus();
                }
            });
        }

        const form = document.getElementById('header-product-search');
        if (!form) return;

        const input = form.querySelector('input[name="search"]');
        const panel = form.querySelector('#header-search-panel');
        const status = panel.querySelector('.header-search-status');
        const results = panel.querySelector('.header-search-results');
        const categoryButtons = [...panel.querySelectorAll('[data-category]')];

        const currency = new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND',
        });

        let timer;
        let activeRequest;

        function normalize(value) {
            return value.toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')
                .replace(/[-\s]+/g, ' ')
                .trim();
        }

        function findCategory(value) {
            const keyword = normalize(value);

            return categoryButtons.find((button) =>
                normalize(button.textContent) === keyword
                || normalize(button.dataset.category) === keyword
            )?.dataset.category ?? '';
        }

        function closePanel() {
            panel.hidden = true;
            clearTimeout(timer);
            activeRequest?.abort();
        }

        function renderProducts(products) {
            const fragment = document.createDocumentFragment();

            for (const product of products) {
                const link = document.createElement('a');
                link.className = 'header-search-result';
                link.href = `/products/${encodeURIComponent(product.id)}`;

                const image = document.createElement('img');
                image.alt = '';
                image.loading = 'lazy';

                const imageUrl = new URL(product.image_url, window.location.origin);
                if (imageUrl.protocol === 'https:' || imageUrl.protocol === 'http:') {
                    image.src = imageUrl.href;
                }

                image.addEventListener('error', () => {
                    image.style.visibility = 'hidden';
                }, { once: true });

                const info = document.createElement('span');
                const name = document.createElement('strong');
                const price = document.createElement('small');

                name.textContent = product.name;
                price.textContent = currency.format(product.price);

                info.append(name, price);
                link.append(image, info);
                fragment.append(link);
            }

            results.replaceChildren(fragment);
            status.textContent = products.length
                ? `${products.length} sản phẩm gợi ý`
                : 'Không tìm thấy sản phẩm có ảnh.';
        }

        async function loadProducts() {
            activeRequest?.abort();

            const request = new AbortController();
            activeRequest = request;

            const value = input.value.trim();
            const category = findCategory(value);
            const params = new URLSearchParams({
                suggest: '1',
                category,
                q: category ? '' : value,
            });

            for (const button of categoryButtons) {
                button.setAttribute('aria-pressed', String(button.dataset.category === category));
            }

            results.replaceChildren();
            status.textContent = 'Đang tải sản phẩm…';

            try {
                const response = await fetch(`/products?${params}`, {
                    signal: request.signal,
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const data = await response.json();

                if (!Array.isArray(data.products)) {
                    throw new Error('Dữ liệu gợi ý không hợp lệ');
                }

                if (activeRequest === request && !request.signal.aborted) {
                    renderProducts(data.products);
                }
            } catch {
                if (!request.signal.aborted) {
                    status.textContent = 'Chưa tải được sản phẩm gợi ý.';
                }
            }
        }

        function openPanel() {
            if (!panel.hidden) return;

            panel.hidden = false;
            loadProducts();
        }

        input.addEventListener('focus', openPanel);
        input.addEventListener('click', openPanel);

        input.addEventListener('input', () => {
            panel.hidden = false;
            clearTimeout(timer);
            activeRequest?.abort();
            results.replaceChildren();
            status.textContent = 'Đang tìm sản phẩm…';
            timer = setTimeout(loadProducts, 220);
        });

        for (const button of categoryButtons) {
            button.addEventListener('click', () => {
                clearTimeout(timer);
                input.value = button.textContent.trim();
                loadProducts();
            });
        }

        form.addEventListener('submit', (event) => {
            const category = findCategory(input.value);

            if (category) {
                event.preventDefault();
                window.location.assign(`/products?category=${encodeURIComponent(category)}`);
            }
        });

        form.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !panel.hidden) {
                event.preventDefault();
                input.focus();
                closePanel();
            }
        });

        document.addEventListener('pointerdown', (event) => {
            if (!form.contains(event.target)) closePanel();
        });

        document.addEventListener('focusin', (event) => {
            if (!form.contains(event.target)) closePanel();
        });
    })();
</script>