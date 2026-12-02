<?php

use App\Models\Order;
use App\Support\Csrf;
use App\Support\Money;

$title = 'Chi tiết đơn hàng';
$order = $order ?? null;
$items = $items ?? [];
$phone = $phone ?? '';
$address = $address ?? '';
$placed = $placed ?? false;

$escape = static fn(mixed $value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

if (!is_array($order) || empty($order['public_id'])) {
    ?>
    <section class="container-custom" style="padding: 24px 16px">
        <h1>Không tìm thấy thông tin đơn hàng.</h1>
        <a href="/orders">Về danh sách đơn hàng</a>
    </section>
    <?php
    return;
}

$status = (string) $order['status'];
$steps = array_diff_key(Order::LABELS, ['cancelled' => true]);
$orderPath = '/orders/' . rawurlencode((string) $order['public_id']);
?>

<style>
    .ct-order {
        max-width: 1080px;
        margin: 24px auto;
        padding: 0 16px;
        color: #172641;
    }

    .ct-order h1 {
        margin: 0 0 12px;
        font-size: clamp(24px, 4vw, 32px);
        font-weight: 800;
    }

    .ct-order h2 {
        margin: 0 0 12px;
        font-size: 19px;
        font-weight: 750;
    }

    .ct-order-back {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .ct-order-grid {
        display: grid;
        align-items: start;
        gap: 16px;
    }

    @media (min-width: 850px) {
        .ct-order-grid {
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
        }
    }

    .ct-order-card {
        min-width: 0;
        padding: 20px;
        border: 1px solid #dbe5f2;
        border-radius: 16px;
        background: #fff;
    }

    .ct-order-card p {
        margin: 8px 0;
        overflow-wrap: anywhere;
    }

    .ct-order-success {
        margin: 16px 0;
        padding: 14px;
        border-radius: 12px;
        background: #ecfdf3;
        color: #166534;
    }

    .ct-order-cancelled {
        margin: 16px 0;
        color: #9f1239;
        font-weight: 700;
    }

    .ct-order-track {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 16px 0;
        padding: 0;
        list-style: none;
    }

    .ct-order-track li {
        padding: 7px 12px;
        border-radius: 20px;
        background: #eef2ff;
    }

    .ct-order-track [aria-current="step"] {
        background: #1d4ed8;
        color: #fff;
    }

    .ct-order-table-wrap {
        overflow-x: auto;
    }

    .ct-order-table {
        width: 100%;
        border-collapse: collapse;
    }

    .ct-order-table th,
    .ct-order-table td {
        padding: 9px;
        border-bottom: 1px solid #dbe5f2;
        text-align: left;
    }

    .ct-order-sum {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    .ct-order-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
    }

    .ct-order-actions button {
        padding: 9px 12px;
        border: 0;
        border-radius: 8px;
        background: #1d4ed8;
        color: #fff;
        cursor: pointer;
    }

    .ct-order-actions .ct-order-cancel {
        background: #b91c1c;
    }

    .ct-order-print-only {
        display: none;
    }

    @media print {

        body>header,
        body>footer,
        .site-header,
        .site-footer,
        .ct-order-no-print {
            display: none !important;
        }

        body {
            background: #fff !important;
            color: #111 !important;
        }

        .ct-order {
            max-width: none;
            margin: 0;
            padding: 0;
        }

        .ct-order-print-only,
        .ct-order-grid {
            display: block;
        }

        .ct-order-table-wrap {
            overflow: visible;
        }

        .ct-order-card {
            margin-bottom: 12px;
        }

        .ct-order-table tr {
            break-inside: avoid;
        }
    }
</style>

<section class="ct-order">
    <div class="ct-order-no-print">
        <h1>Chi tiết đơn hàng</h1>
        <a class="ct-order-back" href="/orders">← Theo dõi đơn hàng</a>

        <?php if ($placed && $status !== 'cancelled'): ?>
            <div class="ct-order-success" role="status">
                <strong>Đặt hàng thành công!</strong>
                <p>Cảm ơn bạn đã mua hàng tại CT TECH STORE. Bạn sẽ thanh toán khi nhận hàng.</p>
            </div>
        <?php endif; ?>

        <?php if ($status === 'cancelled'): ?>
            <p class="ct-order-cancelled" role="status">Đơn hàng đã hủy.</p>
        <?php else: ?>
            <ol class="ct-order-track" aria-label="Tiến độ đơn hàng">
                <?php foreach ($steps as $step => $label): ?>
                    <li<?= $step === $status ? ' aria-current="step"' : '' ?>>
                        <?= $escape($label) ?>
                        </li>
                    <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </div>

    <h1 class="ct-order-print-only">CT TECH STORE — Phiếu đơn hàng</h1>

    <div class="ct-order-grid">
        <div class="ct-order-card">
            <h2>Sản phẩm đã đặt</h2>

            <div class="ct-order-table-wrap">
                <table class="ct-order-table">
                    <thead>
                        <tr>
                            <th scope="col">Sản phẩm</th>
                            <th scope="col">Số lượng</th>
                            <th scope="col">Đơn giá</th>
                            <th scope="col">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <?php
                            $price = (string) $item['unit_price'];
                            $quantity = (int) $item['quantity'];
                            $line = Money::toDecimal(Money::addLine(0, $price, $quantity));
                            ?>
                            <tr>
                                <td><?= $escape($item['product_name']) ?></td>
                                <td><?= $quantity ?></td>
                                <td><?= Money::display($price) ?></td>
                                <td><?= Money::display($line) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <p class="ct-order-sum">
                <span>Phí giao hàng</span>
                <span><?= Money::display((string) $order['shipping_fee']) ?></span>
            </p>

            <p class="ct-order-sum">
                <strong>Tổng đơn hàng</strong>
                <strong><?= Money::display((string) $order['grand_total']) ?></strong>
            </p>
        </div>

        <aside class="ct-order-card">
            <h2>Thông tin đơn hàng</h2>
            <p>Mã đơn: <?= $escape($order['public_id']) ?></p>
            <p>Ngày đặt: <?= $escape($order['created_at']) ?></p>
            <p>Trạng thái: <?= $escape(Order::LABELS[$status] ?? $status) ?></p>
            <p>Người nhận: <?= $escape($order['recipient_name']) ?></p>
            <p>Điện thoại: <?= $escape($phone) ?></p>
            <p>Địa chỉ: <?= $escape($address) ?></p>
            <p>Phương thức: Thanh toán khi nhận hàng (COD)</p>

            <div class="ct-order-actions ct-order-no-print">
                <button type="button" onclick="window.print()">In / lưu hóa đơn PDF</button>

                <?php if ($status === 'pending'): ?>
                    <form method="post" action="<?= $escape($orderPath . '/cancel') ?>"
                        onsubmit="return confirm('Bạn muốn hủy đơn hàng này?');">
                        <input type="hidden" name="_csrf" value="<?= $escape(Csrf::token()) ?>">
                        <button class="ct-order-cancel" type="submit">Hủy đơn</button>
                    </form>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</section>