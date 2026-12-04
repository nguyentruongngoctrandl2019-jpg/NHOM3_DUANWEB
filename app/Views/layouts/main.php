<?php

declare(strict_types=1);

// Ngan layout goi lap.
if (defined('CT_MAIN_RENDERING')) {
    throw new RuntimeException('Main layout is being rendered recursively.');
}

define('CT_MAIN_RENDERING', true);

$pageTitle = $pageTitle ?? $title ?? 'CT TECH STORE';
$content = $content ?? '';

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="CT TECH STORE - Website bán hàng điện máy trực tuyến">

    <meta name="theme-color" content="#2563eb">

    <title>
        <?= htmlspecialchars(
            (string) $pageTitle,
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </title>

    <!-- GOOGLE FONT -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- CSS -->

    <link rel="stylesheet" href="/assets/app.css?v=20">

    <style>

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            margin: 0;
            padding: 0;
            scroll-behavior: smooth;
            font-family: 'Be Vietnam Pro', Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100vh;

            display: flex;
            flex-direction: column;

            font-family: 'Be Vietnam Pro', Arial, sans-serif !important;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.7;

            background: #f1f5f9;
            color: #1e293b;

            -webkit-font-smoothing: antialiased;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Be Vietnam Pro', Arial, sans-serif !important;
            letter-spacing: -0.4px;
        }

        button,
        input,
        textarea,
        select {
            font-family: inherit;
        }

        a {
            text-decoration: none;
            transition: color .25s ease,
                        background-color .25s ease;
        }

        button {
            cursor: pointer;
        }

        img {
            max-width: 100%;
        }

        .site-main {
            flex: 1;
            width: 100%;
            min-width: 0;
        }

        .ct-detail,
        .ct-cart-page,
        .product-detail,
        .cart-page {
            font-family: 'Be Vietnam Pro', Arial, sans-serif !important;
        }

        ::selection {
            background: #bfdbfe;
            color: #172554;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 2px solid #60a5fa;
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {

            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                transition: none !important;
                animation: none !important;
            }

        }

    </style>

</head>

<body>

    <!-- HEADER -->

    <?php require_once __DIR__ . '/header.php'; ?>

    <!-- NOI DUNG CHINH -->

    <main id="main" class="site-main">

        <?= $content ?>

    </main>

    <!-- FOOTER -->

    <?php require_once __DIR__ . '/footer.php'; ?>

</body>

</html>