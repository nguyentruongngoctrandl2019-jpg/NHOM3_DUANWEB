<?php

declare(strict_types=1);

// Chặn layout render đệ quy.
if (defined('CT_MAIN_RENDERING')) {
    throw new RuntimeException('Main layout is being rendered recursively.');
}

define('CT_MAIN_RENDERING', true);

$pageTitle = trim((string) ($pageTitle ?? $title ?? 'CT TECH STORE'));
if ($pageTitle === '') {
    $pageTitle = 'CT TECH STORE';
}

$pageDescription = trim((string) ($pageDescription ?? 'CT TECH STORE - Website bán hàng điện máy trực tuyến'));
$content = (string) ($content ?? '');
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
    <meta name="theme-color" content="#2563eb">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/app.css?v=23">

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
            font-family: 'Be Vietnam Pro', Arial, sans-serif;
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
            font-family: 'Be Vietnam Pro', Arial, sans-serif;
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
            transition: color 0.25s ease, background-color 0.25s ease;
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
    <?php require __DIR__ . '/header.php'; ?>

    <!-- NỘI DUNG CHÍNH -->
    <main id="main" class="site-main">
        <?= $content ?>
    </main>

    <!-- FOOTER -->
    <?php require __DIR__ . '/footer.php'; ?>
</body>

</html>