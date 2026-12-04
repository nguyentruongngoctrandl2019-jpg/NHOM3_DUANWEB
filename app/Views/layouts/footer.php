<style>

    /* ==========================================
       CT TECH STORE - FOOTER
    ========================================== */

    .ct-footer,
    .ct-footer * {
        box-sizing: border-box;
    }

    .ct-footer {
        width: 100%;
        background: #0f172a;
        color: #cbd5e1;
        font-family: 'Be Vietnam Pro', Arial, sans-serif;
        margin-top: 45px;
        border-top: 4px solid #2563eb;
    }

    .ct-footer-container {
        width: 100%;
        max-width: 1440px;
        margin: 0 auto;
        padding: 0 30px;
    }

    /* ==========================================
       1. BO CUC 4 COT
    ========================================== */

    .ct-footer-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr 1fr 1.2fr;
        gap: 40px;
        padding: 50px 0 40px;
        align-items: start;
    }

    .ct-footer-column {
        min-width: 0;
    }

    /* ==========================================
       2. LOGO VA GIOI THIEU
    ========================================== */

    .ct-footer-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #ffffff !important;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -0.7px;
        text-decoration: none;
        margin: 0 0 22px;
    }

    .ct-footer-logo-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #2563eb;
        border-radius: 10px;
        flex-shrink: 0;
    }

    .ct-footer-logo:hover {
        color: #93c5fd !important;
    }

    .ct-footer p {
        font-size: 13px;
        line-height: 1.9;
        color: #94a3b8;
        margin: 0 0 15px;
    }

    .ct-footer-description {
        color: #93c5fd !important;
        font-size: 13px;
        font-weight: 500;
        margin-top: 20px !important;
    }

    /* ==========================================
       3. TIEU DE CAC COT
    ========================================== */

    .ct-footer-heading {
        position: relative;
        color: #ffffff !important;
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 25px;
        padding-bottom: 14px;
        line-height: 1.5;
    }

    .ct-footer-heading::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 38px;
        height: 3px;
        border-radius: 4px;
        background: #3b82f6;
    }

    /* ==========================================
       4. DANH SACH LIEN KET
    ========================================== */

    .ct-footer-list {
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .ct-footer-list li {
        list-style: none !important;
        margin: 0 0 13px;
        padding: 0;
        font-size: 13px;
        line-height: 1.7;
        color: #cbd5e1;
    }

    .ct-footer-list a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #cbd5e1 !important;
        text-decoration: none;
        font-size: 13px;
        transition: color .25s ease,
                    transform .25s ease;
    }

    .ct-footer-list a::before {
        content: "";
        width: 6px;
        height: 6px;
        border-top: 1.5px solid #64748b;
        border-right: 1.5px solid #64748b;
        transform: rotate(45deg);
        transition: border-color .25s ease;
    }

    /* HIEU UNG RE CHUOT */

    .ct-footer-list a:hover {
        color: #60a5fa !important;
        transform: translateX(5px);
    }

    .ct-footer-list a:hover::before {
        border-color: #60a5fa;
    }

    /* ==========================================
       5. THONG TIN LIEN HE
    ========================================== */

    .ct-footer-contact {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .ct-footer-contact-item {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #cbd5e1;
        font-size: 13px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .ct-footer-contact-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: rgba(37, 99, 235, .12);
        border: 1px solid rgba(96, 165, 250, .15);
        border-radius: 8px;
        color: #60a5fa;
        flex-shrink: 0;
    }

    .ct-footer-contact-icon svg {
        width: 19px;
        height: 19px;
    }

    /* ==========================================
       6. PHUONG THUC THANH TOAN
    ========================================== */

    .ct-footer-payment-title {
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        margin: 25px 0 12px;
    }

    .ct-footer-payment {
        display: flex;
        align-items: center;
        gap: 10px;
        width: fit-content;
        max-width: 100%;
        padding: 10px 15px;
        background: #1e293b;
        border: 1px solid #334155;
        border-radius: 8px;
        color: #e2e8f0;
        font-size: 12px;
    }

    .ct-footer-payment svg {
        width: 23px;
        height: 23px;
        color: #60a5fa;
        flex-shrink: 0;
    }

    .ct-footer-payment strong {
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
    }

    /* ==========================================
       7. THANH BAN QUYEN
    ========================================== */

    .ct-footer-bottom {
        border-top: 1px solid #334155;
        padding: 22px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .ct-footer-bottom p {
        color: #94a3b8;
        font-size: 12px;
        margin: 0;
        line-height: 1.7;
    }

    .ct-footer-bottom strong {
        color: #cbd5e1;
        font-weight: 600;
    }

    .ct-footer-group {
        color: #60a5fa !important;
    }

    /* ==========================================
       8. NUT VE DAU TRANG
    ========================================== */

    .ct-footer-back-top {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        color: #cbd5e1 !important;
        background: #1e293b;
        border: 1px solid #334155;
        border-radius: 7px;
        padding: 9px 13px;
        font-size: 12px;
        cursor: pointer;
        font-family: inherit;
        transition: background .25s ease,
                    color .25s ease,
                    border-color .25s ease;
    }

    .ct-footer-back-top:hover {
        background: #2563eb;
        color: #ffffff !important;
        border-color: #2563eb;
    }

    .ct-footer-back-top svg {
        width: 16px;
        height: 16px;
    }

    .ct-footer a:focus-visible,
    .ct-footer button:focus-visible {
        outline: 2px solid #60a5fa;
        outline-offset: 4px;
    }

    /* ==========================================
       9. RESPONSIVE TABLET
    ========================================== */

    @media (max-width: 1024px) {

        .ct-footer-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 35px;
        }

        .ct-footer-container {
            padding-left: 24px;
            padding-right: 24px;
        }

    }

    /* ==========================================
       10. RESPONSIVE DIEN THOAI
    ========================================== */

    @media (max-width: 600px) {

        .ct-footer {
            margin-top: 30px;
        }

        .ct-footer-container {
            padding-left: 20px;
            padding-right: 20px;
        }

        .ct-footer-grid {
            grid-template-columns: 1fr;
            gap: 30px;
            padding: 35px 0 25px;
        }

        .ct-footer-logo {
            font-size: 21px;
        }

        .ct-footer-heading {
            font-size: 15px;
            margin-bottom: 20px;
        }

        .ct-footer-bottom {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 12px;
        }

    }

    @media (prefers-reduced-motion: reduce) {

        .ct-footer *,
        .ct-footer *::before {
            transition: none !important;
        }

    }

</style>

<footer class="ct-footer">

    <div class="ct-footer-container">

        <div class="ct-footer-grid">

            <!-- ==================================
                 COT 1: GIOI THIEU CUA HANG
            =================================== -->

            <div class="ct-footer-column">

                <a href="/" class="ct-footer-logo">

                    <span class="ct-footer-logo-icon">

                        <svg
                            width="25"
                            height="25"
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

                <p>

                    Website bán hàng điện máy trực tuyến
                    tại Cần Thơ. Cung cấp các sản phẩm
                    công nghệ phục vụ học tập, làm việc
                    và giải trí.

                </p>

                <p class="ct-footer-description">

                    Công nghệ hiện đại - Nâng tầm cuộc sống.

                </p>

            </div>

            <!-- ==================================
                 COT 2: DANH MUC SAN PHAM
            =================================== -->

            <div class="ct-footer-column">

                <h3 class="ct-footer-heading">

                    Danh mục sản phẩm

                </h3>

                <ul class="ct-footer-list">

                    <li>
                        <a href="/products">
                            Tất cả sản phẩm
                        </a>
                    </li>

                    <li>
                        <a href="/products?category=dien-thoai">
                            Điện thoại
                        </a>
                    </li>

                    <li>
                        <a href="/products?category=laptop">
                            Laptop
                        </a>
                    </li>

                    <li>
                        <a href="/products?category=man-hinh">
                            Màn hình
                        </a>
                    </li>

                    <li>
                        <a href="/products?category=tai-nghe">
                            Tai nghe
                        </a>
                    </li>

                    <li>
                        <a href="/products?category=ban-phim">
                            Bàn phím
                        </a>
                    </li>

                    <li>
                        <a href="/products?category=phu-kien">
                            Phụ kiện
                        </a>
                    </li>

                </ul>

            </div>

            <!-- ==================================
                 COT 3: HO TRO KHACH HANG
            =================================== -->

            <div class="ct-footer-column">

                <h3 class="ct-footer-heading">

                    Hỗ trợ khách hàng

                </h3>

                <ul class="ct-footer-list">

                    <li>
                        Hướng dẫn mua hàng
                    </li>

                    <li>
                        Chính sách thanh toán
                    </li>

                    <li>
                        Chính sách giao hàng
                    </li>

                    <li>
                        Chính sách bảo hành
                    </li>

                    <li>
                        Chính sách đổi trả
                    </li>

                    <li>
                        Chính sách bảo mật
                    </li>

                </ul>

            </div>

            <!-- ==================================
                 COT 4: THONG TIN LIEN HE
            =================================== -->

            <div class="ct-footer-column">

                <h3 class="ct-footer-heading">

                    Thông tin liên hệ

                </h3>

                <div class="ct-footer-contact">

                    <!-- DIA CHI -->

                    <div class="ct-footer-contact-item">

                        <span class="ct-footer-contact-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >

                                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z"/>

                                <circle
                                    cx="12"
                                    cy="10"
                                    r="3"
                                />

                            </svg>

                        </span>

                        <span>Cần Thơ, Việt Nam</span>

                    </div>

                    <!-- EMAIL -->

                    <div class="ct-footer-contact-item">

                        <span class="ct-footer-contact-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >

                                <rect
                                    x="3"
                                    y="5"
                                    width="18"
                                    height="14"
                                    rx="2"
                                />

                                <path d="m3 6 9 7 9-7"/>

                            </svg>

                        </span>

                        <span>Email: Đang cập nhật</span>

                    </div>

                    <!-- THOI GIAN HOAT DONG -->

                    <div class="ct-footer-contact-item">

                        <span class="ct-footer-contact-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="9"
                                />

                                <path d="M12 7v5l3 2"/>

                            </svg>

                        </span>

                        <span>Mua sắm trực tuyến 24/7</span>

                    </div>

                </div>

                <!-- THANH TOAN -->

                <h4 class="ct-footer-payment-title">

                    Phương thức thanh toán

                </h4>

                <div class="ct-footer-payment">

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
                            y="5"
                            width="20"
                            height="14"
                            rx="2"
                        />

                        <circle
                            cx="12"
                            cy="12"
                            r="3"
                        />

                        <path d="M6 12h1"/>
                        <path d="M17 12h1"/>

                    </svg>

                    <div>

                        <strong>COD</strong>

                        <span> - Thanh toán khi nhận hàng</span>

                    </div>

                </div>

            </div>

        </div>

        <!-- ==================================
             THANH BAN QUYEN
        =================================== -->

        <div class="ct-footer-bottom">

            <p>

                &copy; <?= date('Y') ?>

                <strong>CT TECH STORE.</strong>

                All rights reserved.

            </p>

            <p>

                Dự án website bán hàng điện máy

                <strong class="ct-footer-group">
                    - Nhóm 3
                </strong>

            </p>

            <!-- NUT VE DAU TRANG -->

            <button
                type="button"
                class="ct-footer-back-top"
                onclick="window.scrollTo({
                    top: 0,
                    behavior: window.matchMedia(
                        '(prefers-reduced-motion: reduce)'
                    ).matches ? 'auto' : 'smooth'
                });"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >

                    <path d="m6 15 6-6 6 6"/>

                </svg>

                Về đầu trang

            </button>

        </div>

    </div>

</footer>