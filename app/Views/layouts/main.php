<?php

declare(strict_types=1);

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

    <title>
        <?= htmlspecialchars(
            (string) $pageTitle,
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </title>

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/app.css?v=4">

    <style>

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: #f1f5f9;
            color: #1e293b;
        }

        .site-main {
            flex: 1;
            width: 100%;
            min-width: 0;
        }

        img {
            max-width: 100%;
        }

    </style>

</head>

<body>

    <!-- HEADER -->
    <?php require __DIR__ . '/header.php'; ?>

    <!-- NOI DUNG CHINH -->
    <main id="main" class="site-main">

        <?= $content ?>

    </main>

    <!-- FOOTER -->
    <?php require __DIR__ . '/footer.php'; ?>

</body>

</html>