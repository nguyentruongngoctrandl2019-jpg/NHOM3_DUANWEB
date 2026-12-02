<?php

use App\Support\Csrf;
use App\Support\Money;

$title = 'Giỏ hàng của bạn';
$items = $items ?? [];
$total = $total ?? null;
$error = $error ?? null;

$escape = static fn(mixed $value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$csrfToken = empty($items) ? '' : Csrf::token();
?>

<style>
    .ct-cart {
        max-width: 1180px;
        margin: 28px auto;
        padding: 0 16px;
        color: #172641;
    }

    .ct-cart-head,
    .ct-cart-nav,
    .ct-cart-actions,
    .ct-cart-qty,
    .ct-cart-total {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }

    .ct-cart-head,
    .ct-cart-total {
        justify-content: space-between;
    }

    .ct-cart-head {
        margin-bottom: 18px;
    }

    .ct-cart h1 {
        margin: 0;
        font-size: clamp(24px, 4vw, 32px);
        font-weight: 800;
    }

    .ct-cart h2 {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 750;
    }

    .ct-cart-grid {
        display: grid;
        gap: 16px;
        align-items: start;
    }

    .ct-cart-card {
        margin-bottom: 14px;
        padding: 20px;
        border: 1px solid #dce5f2;
        border-radius: 16px;
        background: #fff;
    }

    .ct-cart-product {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 14px;
    }

    .ct-cart-product img {
        width: 80px;
        height: 80px;
        object-fit: contain;
    }

    .ct-cart-nav a,
    .ct-cart-product a,
    .ct-cart-price {
        color: #1d4ed8;
    }

    .ct-cart-price {
        font-weight: 800;
    }

    .ct-cart-qty input[type="number"] {
        width: 78px;
        padding: 8px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
    }

    .ct-cart-button {
        display: inline-block;
        padding: 9px 14px;
        border: 0;
        border-radius: 9px;
        background: #1d4ed8;
        color: #fff;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .ct-cart-button:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .ct-cart-remove {
        background: #b91c1c;
    }

    .ct-cart-checkout {
        margin-top: 16px;
    }

    .ct-cart-warning {
        margin-top: 10px;
        color: #9f1239;
    }

    .ct-cart-line,
    .ct-cart-total {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid #e2e8f0;
    }

    @media (min-width: 900px) {
        .ct-cart-grid {
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
        }
    }
</style>

<section class="ct-cart">
    <div class="ct-cart-head">
        <h1>Giỏ hàng của bạn</h1>

        <div class="ct-cart-nav">
            <a href="/products">Tiếp tục mua sắm</a>
            <a href="/orders">Đơn hàng của tôi</a>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <p class="ct-cart-warning" role="alert"><?= $escape($error) ?></p>
    <?php endif; ?>

    <?php if (empty($items)): ?>
        <div class="ct-cart-card">
            <p>Giỏ hàng đang trống.</p>
            <a class="ct-cart-button ct-cart-checkout" href="/products">Xem sản phẩm</a>
        </div>
    <?php else: ?>
        <div class="ct-cart-grid">
            <div>
                <?php foreach ($items as $item): ?>
                    <?php
                    $id = (int) $item['product_id'];
                    $name = (string) $item['name'];
                    $quantity = (int) $item['quantity'];
                    $stock = (int) $item['stock'];
                    $price = (string) $item['price'];
                    $editable = (bool) $item['available'] && $stock > 0;
                    $unitCents = Money::fromDecimal($price);
                    $image = trim((string) (($item['image_url'] ?? '') ?: ($item['image'] ?? '')));

                    try {
                        $subtotal = Money::toDecimal(Money::addLine(0, $price, $quantity));
                    } catch (\InvalidArgumentException) {
                        $subtotal = null;
                    }
                    ?>

                    <article class="ct-cart-card" data-cart-row data-unit-cents="<?= $unitCents ?>">
                        <div class="ct-cart-product">
                            <?php if (preg_match('~^(?:https?://|/(?!/))~i', $image)): ?>
                                <a href="/products/<?= $id ?>">
                                    <img src="<?= $escape($image) ?>" alt="<?= $escape($name) ?>" width="80" height="80"
                                        loading="lazy">
                                </a>
                            <?php endif; ?>

                            <div>
                                <h2><a href="/products/<?= $id ?>"><?= $escape($name) ?></a></h2>
                                <p class="ct-cart-price">
                                    <?= Money::display($price) ?> / sản phẩm
                                </p>

                                <?php if (!$item['available']): ?>
                                    <p class="ct-cart-warning">Sản phẩm đã ngừng bán.</p>
                                <?php elseif ($stock < $quantity): ?>
                                    <p class="ct-cart-warning">Kho hiện còn <?= $stock ?> sản phẩm.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="ct-cart-actions">
                            <?php if ($editable): ?>
                                <form class="ct-cart-qty" method="post" action="/cart/update" data-cart-quantity>
                                    <input type="hidden" name="_csrf" value="<?= $escape($csrfToken) ?>">
                                    <input type="hidden" name="product_id" value="<?= $id ?>">

                                    <label for="cart-qty-<?= $id ?>">Số lượng</label>
                                    <input id="cart-qty-<?= $id ?>" type="number" name="quantity" value="<?= $quantity ?>" min="1"
                                        max="<?= min(1000000, $stock) ?>" required>

                                    <button type="submit" class="ct-cart-button">Cập nhật</button>
                                </form>
                            <?php else: ?>
                                <span>Số lượng <?= $quantity ?></span>
                            <?php endif; ?>

                            <form method="post" action="/cart/remove">
                                <input type="hidden" name="_csrf" value="<?= $escape($csrfToken) ?>">
                                <input type="hidden" name="product_id" value="<?= $id ?>">

                                <button type="submit" class="ct-cart-button ct-cart-remove">
                                    Xóa sản phẩm
                                </button>
                            </form>
                        </div>

                        <p class="ct-cart-line">
                            Thành tiền
                            <strong class="ct-cart-price" data-cart-line-total>
                                <?= $subtotal === null ? '—' : Money::display($subtotal) ?>
                            </strong>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>

            <aside class="ct-cart-card">
                <h2>Tổng đơn hàng</h2>

                <div class="ct-cart-total">
                    <span>Tạm tính</span>
                    <strong class="ct-cart-price" id="ct-cart-grand-total" aria-live="polite">
                        <?= $total === null ? '—' : Money::display((string) $total) ?>
                    </strong>
                </div>

                <a class="ct-cart-button ct-cart-checkout" id="ct-cart-checkout" href="/checkout">
                    Tiến hành thanh toán
                </a>

                <p class="ct-cart-warning" id="ct-cart-feedback" role="status"></p>
            </aside>
        </div>
    <?php endif; ?>
</section>

<script>
    (() => {
        const cart = document.querySelector('.ct-cart');
        const checkout = document.getElementById('ct-cart-checkout');
        const grandTotal = document.getElementById('ct-cart-grand-total');
        const feedback = document.getElementById('ct-cart-feedback');

        if (!cart || !checkout || !grandTotal || !feedback) return;

        const rows = [...cart.querySelectorAll('[data-cart-row]')];
        const forms = [...cart.querySelectorAll('[data-cart-quantity]')];
        const formatter = new Intl.NumberFormat('vi-VN');
        const moneyLimit = BigInt('<?= Money::MAX ?>');
        let saving = false;

        function formatMoney(cents) {
            const whole = formatter.format(cents / 100n);
            const fraction = cents % 100n;

            return fraction === 0n
                ? whole + ' ₫'
                : whole + ',' + String(fraction).padStart(2, '0') + ' ₫';
        }

        function recalculate() {
            let total = 0n;
            let valid = true;

            for (const row of rows) {
                const input = row.querySelector('[data-cart-quantity] input[name="quantity"]');
                const output = row.querySelector('[data-cart-line-total]');

                if (!input) {
                    valid = false;
                    continue;
                }

                if (!input.validity.valid || !/^[1-9]\d*$/.test(input.value)) {
                    output.textContent = '—';
                    valid = false;
                    continue;
                }

                const line = BigInt(row.dataset.unitCents) * BigInt(input.value);
                output.textContent = line <= moneyLimit ? formatMoney(line) : '—';
                total += line;
            }

            valid = valid && total <= moneyLimit;
            grandTotal.textContent = valid ? formatMoney(total) : '—';

            return valid;
        }

        for (const form of forms) {
            form.elements.quantity.addEventListener('input', () => {
                feedback.textContent = '';
                recalculate();
            });
        }

        checkout.addEventListener('click', async (event) => {
            event.preventDefault();

            if (saving) return;

            if (!recalculate()) {
                forms.find((form) => !form.checkValidity())?.reportValidity();
                feedback.textContent =
                    'Hãy nhập số lượng trong giới hạn tồn kho và xóa sản phẩm không còn bán.';
                return;
            }

            const changes = forms
                .filter((form) => form.elements.quantity.value !== form.elements.quantity.defaultValue)
                .map((form) => ({ form, data: new FormData(form) }));

            if (changes.length === 0) {
                window.location.assign(checkout.href);
                return;
            }

            saving = true;
            feedback.textContent = 'Đang lưu số lượng đã chọn…';

            const controls = [...cart.querySelectorAll('form input, form button')]
                .filter((control) => !control.disabled);

            for (const control of controls) {
                control.disabled = true;
            }

            try {
                for (const { form, data } of changes) {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: data,
                        credentials: 'same-origin',
                    });

                    const destination = new URL(response.url);

                    if (!response.ok || destination.pathname !== '/cart') {
                        throw new Error('Không lưu được số lượng.');
                    }

                    form.elements.quantity.defaultValue = String(data.get('quantity'));
                }

                window.location.assign(checkout.href);
            } catch {
                feedback.textContent =
                    'Một số số lượng chưa được lưu. Hãy kiểm tra tồn kho hoặc đăng nhập lại rồi thử lại.';
            } finally {
                saving = false;

                for (const control of controls) {
                    control.disabled = false;
                }
            }
        });
    })();
</script>