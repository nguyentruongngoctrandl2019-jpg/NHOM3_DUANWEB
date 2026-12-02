<?php

use App\Models\Order;
use App\Support\Money;

$title = 'Lịch sử đơn hàng';
$orders = $orders ?? [];

$escape = static fn(mixed $value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>

<style>
    .ct-orders {
        max-width: 1080px;
        margin: 28px auto;
        padding: 0 16px;
        color: #172641;
    }

    .ct-orders h1 {
        margin: 0 0 20px;
        font-size: clamp(24px, 4vw, 32px);
        font-weight: 800;
    }

    .ct-orders-card {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 16px;
        align-items: center;
        margin-bottom: 14px;
        padding: 18px;
        border: 1px solid #dbe5f2;
        border-radius: 14px;
        background: #fff;
    }

    .ct-orders-card h2 {
        margin: 8px 0;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .ct-orders-date {
        color: #52627a;
    }

    .ct-orders-summary {
        display: grid;
        gap: 8px;
        justify-items: end;
    }

    .ct-orders-total {
        color: #1d4ed8;
        font-weight: 800;
    }

    .ct-orders-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 999px;
        background: #eaf1ff;
        color: #1e40af;
        font-weight: 700;
    }

    .ct-orders-status.is-cancelled {
        background: #fff1f2;
        color: #9f1239;
    }

    .ct-orders-button {
        display: inline-block;
        padding: 9px 14px;
        border-radius: 8px;
        background: #1d4ed8;
        color: #fff;
        font-weight: 700;
        text-decoration: none;
    }

    @media (max-width: 640px) {
        .ct-orders-card {
            grid-template-columns: minmax(0, 1fr);
        }

        .ct-orders-summary {
            justify-items: start;
        }
    }
</style>

<section class="ct-orders" aria-labelledby="ct-orders-heading">
    <h1 id="ct-orders-heading">Lịch sử đơn hàng</h1>

    <?php if (empty($orders)): ?>
        <div class="ct-orders-card">
            <p>Bạn chưa có đơn hàng.</p>
            <a class="ct-orders-button" href="/products">Xem sản phẩm</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <?php
            $publicId = (string) $order['public_id'];
            $status = (string) $order['status'];
            $statusLabel = Order::LABELS[$status] ?? $status;
            $detailUrl = '/orders/' . rawurlencode($publicId);
            ?>

            <article class="ct-orders-card">
                <div>
                    <span class="ct-orders-status<?= $status === 'cancelled' ? ' is-cancelled' : '' ?>">
                        <?= $escape($statusLabel) ?>
                    </span>

                    <h2>Mã đơn <?= $escape($publicId) ?></h2>
                    <p class="ct-orders-date">Ngày đặt: <?= $escape($order['created_at']) ?></p>
                </div>

                <div class="ct-orders-summary">
                    <p>
                        Tổng tiền
                        <strong class="ct-orders-total">
                            <?= Money::display((string) $order['grand_total']) ?>
                        </strong>
                    </p>

                    <a class="ct-orders-button" href="<?= $escape($detailUrl) ?>">
                        Xem chi tiết
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>