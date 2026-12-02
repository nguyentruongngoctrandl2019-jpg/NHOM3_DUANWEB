<?php

use App\Support\Csrf;
use App\Support\Money;

$title = 'Thanh toán';
$items = $items ?? [];
$contact = $contact ?? [];
$total = $total ?? null;
$canCheckout = $canCheckout ?? false;
$token = $token ?? '';

$escape = static fn(mixed $value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>

<style>
    .ct-checkout {
        max-width: 1120px;
        margin: 28px auto;
        padding: 0 16px;
    }

    .ct-checkout h1 {
        margin: 0 0 10px;
        font-size: 30px;
        font-weight: 800;
    }

    .ct-checkout h2 {
        margin: 0 0 14px;
        font-size: 20px;
        font-weight: 750;
    }

    .ct-checkout-back {
        display: inline-block;
        margin-bottom: 16px;
        color: #1d4ed8;
    }

    .ct-checkout-grid {
        display: grid;
        align-items: start;
        gap: 16px;
    }

    .ct-checkout-card {
        padding: 20px;
        border: 1px solid #dbe5f2;
        border-radius: 16px;
        background: #fff;
    }

    .ct-checkout-form {
        display: grid;
        gap: 14px;
    }

    .ct-checkout-form label {
        display: grid;
        gap: 6px;
        font-weight: 650;
    }

    .ct-checkout-form input:not([type="hidden"]),
    .ct-checkout-form textarea {
        box-sizing: border-box;
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
    }

    .ct-checkout-form button {
        padding: 12px;
        border: 0;
        border-radius: 9px;
        background: #1d4ed8;
        color: #fff;
        font-weight: 750;
        cursor: pointer;
    }

    .ct-checkout-form button:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .ct-checkout-item,
    .ct-checkout-sum {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .ct-checkout-item {
        padding: 12px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .ct-checkout-sum {
        margin-top: 12px;
    }

    .ct-checkout-product {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ct-checkout-product img {
        width: 56px;
        height: 56px;
        object-fit: contain;
    }

    .ct-checkout-warning {
        margin: 10px 0;
        color: #9f1239;
    }

    .ct-checkout-price {
        color: #1d4ed8;
    }

    @media (min-width: 850px) {
        .ct-checkout-grid {
            grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
        }
    }
</style>

<section class="ct-checkout">
    <h1>Thanh toán</h1>
    <a class="ct-checkout-back" href="/cart">← Về giỏ hàng</a>

    <?php if (!empty($error)): ?>
        <p class="ct-checkout-warning" role="alert"><?= $escape($error) ?></p>
    <?php endif; ?>

    <?php if ($token === ''): ?>
        <p class="ct-checkout-warning" role="alert">
            Chưa nhận được mã đặt hàng. Hãy mở lại trang thanh toán từ giỏ hàng.
        </p>
    <?php elseif (empty($items)): ?>
        <div class="ct-checkout-card">
            <p>Giỏ hàng đang trống.</p>
            <a href="/products">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>
        <div class="ct-checkout-grid">
            <div class="ct-checkout-card">
                <h2>Thông tin giao hàng</h2>

                <?php if (!$canCheckout): ?>
                    <p class="ct-checkout-warning" role="alert">
                        Hãy quay lại giỏ để kiểm tra số lượng và tình trạng sản phẩm.
                    </p>
                <?php endif; ?>

                <form class="ct-checkout-form" action="/checkout" method="post">
                    <input type="hidden" name="_csrf" value="<?= $escape(Csrf::token()) ?>">
                    <input type="hidden" name="checkout_token" value="<?= $escape($token) ?>">

                    <label>
                        Họ và tên người nhận
                        <input name="recipient_name" autocomplete="name" maxlength="100"
                            value="<?= $escape($contact['recipient_name'] ?? '') ?>" required>
                    </label>

                    <label>
                        Số điện thoại
                        <input name="phone" type="tel" autocomplete="tel" maxlength="12" placeholder="0901234567"
                            value="<?= $escape($contact['phone'] ?? '') ?>" required>
                    </label>

                    <label>
                        Địa chỉ giao hàng
                        <textarea name="address" autocomplete="street-address" rows="3" minlength="8" maxlength="255"
                            required><?= $escape($contact['address'] ?? '') ?></textarea>
                    </label>

                    <p><strong>Phương thức</strong> · Thanh toán khi nhận hàng (COD)</p>

                    <button type="submit" <?= $canCheckout ? '' : ' disabled' ?>>
                        Đặt hàng COD
                    </button>
                </form>
            </div>

            <aside class="ct-checkout-card">
                <h2>Đơn hàng của bạn</h2>

                <?php foreach ($items as $item): ?>
                    <?php
                    $price = (string) $item['price'];
                    $quantity = (int) $item['quantity'];
                    $image = trim((string) (($item['image_url'] ?? '') ?: ($item['image'] ?? '')));
                    $line = $total === null
                        ? null
                        : Money::toDecimal(Money::addLine(0, $price, $quantity));
                    ?>

                    <div class="ct-checkout-item">
                        <div class="ct-checkout-product">
                            <?php if (preg_match('~^(?:https?://|/(?!/))~i', $image)): ?>
                                <img src="<?= $escape($image) ?>" alt="" width="56" height="56" loading="lazy">
                            <?php endif; ?>

                            <div>
                                <strong><?= $escape($item['name']) ?></strong><br>
                                <small><?= Money::display($price) ?> × <?= $quantity ?></small>
                            </div>
                        </div>

                        <strong><?= $line === null ? '—' : Money::display($line) ?></strong>
                    </div>
                <?php endforeach; ?>

                <p class="ct-checkout-sum"><span>Phí giao hàng</span><span>0 ₫</span></p>

                <p class="ct-checkout-sum">
                    <strong>Tổng thanh toán</strong>
                    <strong class="ct-checkout-price">
                        <?= $total === null ? '—' : Money::display((string) $total) ?>
                    </strong>
                </p>
            </aside>
        </div>
    <?php endif; ?>
</section>