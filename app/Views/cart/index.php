<?php

declare(strict_types=1);

use App\Support\Csrf;
use App\Support\Money;

$title = 'Giỏ hàng của bạn';
$items = $items ?? [];
$error = $error ?? '';
$csrfToken = $items === [] ? '' : Csrf::token();

$escape = static fn(mixed $value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$rows = [];
$totalMinor = 0;
$totalValid = true;

foreach ($items as $item) {
    $id = (int) ($item['product_id'] ?? $item['id'] ?? 0);
    $name = (string) ($item['name'] ?? $item['product_name'] ?? 'Sản phẩm');
    $sku = (string) ($item['sku'] ?? '');
    $price = (string) ($item['price'] ?? $item['unit_price'] ?? '');
    $quantity = max(1, (int) ($item['quantity'] ?? 1));
    $stockValue = $item['stock'] ?? $item['stock_quantity'] ?? null;
    $stock = $stockValue === null ? null : max(0, (int) $stockValue);
    $maxQuantity = min(1000000, $stock ?? 1000000);
    $available = (bool) ($item['available'] ?? $item['is_active'] ?? true);
    $image = trim((string) (($item['image_url'] ?? '') ?: ($item['image'] ?? '')));
    $hasImage = preg_match('~\A(?:https?://|/(?![/\\\\]))~i', $image) === 1;

    $unitMinor = null;
    $lineMinor = null;

    try {
        $unitMinor = Money::fromDecimal($price);
        $lineMinor = Money::addLine(0, $price, $quantity);

        if ($totalValid) {
            $totalMinor = Money::addLine($totalMinor, $price, $quantity);
        }
    } catch (\InvalidArgumentException | \OverflowException) {
        $totalValid = false;
    }

    $editable = $id > 0 && $available && $maxQuantity > 0 && $unitMinor !== null;

    $rows[] = compact(
        'id',
        'name',
        'sku',
        'price',
        'quantity',
        'stock',
        'maxQuantity',
        'available',
        'image',
        'hasImage',
        'unitMinor',
        'lineMinor',
        'editable'
    );
}
?>

<style>
    .ct-cart {
        max-width: 1180px;
        margin: 32px auto;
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

    .ct-cart a {
        color: #1d4ed8;
    }

    .ct-cart-grid {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
        gap: 16px;
        align-items: start;
    }

    .ct-cart-items {
        display: grid;
        gap: 12px;
    }

    .ct-cart-card {
        padding: 18px;
        background: #fff;
        border: 1px solid #dce3ed;
        border-radius: 14px;
    }

    .ct-cart-product {
        display: flex;
        gap: 14px;
        align-items: center;
    }

    .ct-cart-product img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        border-radius: 8px;
    }

    .ct-cart-sku {
        margin: 4px 0;
        color: #475569;
    }

    .ct-cart-price {
        color: #1d4ed8;
        font-weight: 750;
    }

    .ct-cart-actions {
        margin-top: 14px;
    }

    .ct-cart-qty input[type="number"] {
        width: 76px;
        padding: 7px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
    }

    .ct-cart-button {
        display: inline-block;
        padding: 8px 12px;
        border: 0;
        border-radius: 8px;
        background: #1d4ed8;
        color: #fff;
        font: inherit;
        text-decoration: none;
        cursor: pointer;
    }

    .ct-cart-button:disabled {
        opacity: .55;
        cursor: wait;
    }

    .ct-cart a.ct-cart-button {
        color: #fff;
    }

    .ct-cart-remove {
        background: #b91c1c;
    }

    .ct-cart-warning {
        color: #991b1b;
    }

    .ct-cart-warning:empty {
        display: none;
    }

    .ct-cart-line,
    .ct-cart-total {
        border-top: 1px solid #e2e8f0;
        margin-top: 14px;
        padding-top: 14px;
    }

    .ct-cart-note {
        color: #475569;
        margin: 8px 0 14px;
    }

    @media (max-width: 760px) {
        .ct-cart-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>

<section class="ct-cart" id="ct-cart">
    <div class="ct-cart-head">
        <h1>Giỏ hàng của bạn</h1>
        <nav class="ct-cart-nav" aria-label="Liên kết giỏ hàng">
            <a href="/products">Tiếp tục mua sắm</a>
            <a href="/orders">Đơn hàng của tôi</a>
        </nav>
    </div>

    <?php if ($error !== '' && $error !== null): ?>
        <p class="ct-cart-warning" role="alert" data-cart-error><?= $escape($error) ?></p>
    <?php endif; ?>

    <?php if ($rows === []): ?>
        <div class="ct-cart-card">
            <p>Giỏ hàng của bạn đang trống.</p>
            <a href="/products">Xem sản phẩm</a>
        </div>
    <?php else: ?>
        <div class="ct-cart-grid">
            <div class="ct-cart-items">
                <div class="ct-cart-nav">
                    <strong>Sản phẩm (<?= count($rows) ?>)</strong>

                    <form method="post" action="/cart/clear" onsubmit="return confirm('Bạn muốn xóa toàn bộ giỏ hàng?');">
                        <input type="hidden" name="_csrf" value="<?= $escape($csrfToken) ?>">
                        <button class="ct-cart-button ct-cart-remove" type="submit">Xóa toàn bộ</button>
                    </form>
                </div>

                <?php foreach ($rows as $row): ?>
                    <article class="ct-cart-card" data-cart-row data-unit-minor="<?= $escape($row['unitMinor'] ?? '') ?>">
                        <div class="ct-cart-product">
                            <?php if ($row['hasImage']): ?>
                                <a href="/products/<?= $row['id'] ?>">
                                    <img src="<?= $escape($row['image']) ?>" alt="<?= $escape($row['name']) ?>" width="80"
                                        height="80" loading="lazy">
                                </a>
                            <?php endif; ?>

                            <div>
                                <h2>
                                    <a href="/products/<?= $row['id'] ?>"><?= $escape($row['name']) ?></a>
                                </h2>

                                <?php if ($row['sku'] !== ''): ?>
                                    <p class="ct-cart-sku"><?= $escape($row['sku']) ?></p>
                                <?php endif; ?>

                                <p class="ct-cart-price">
                                    <?= $row['unitMinor'] === null ? '—' : Money::display($row['price']) ?>
                                    / sản phẩm
                                </p>

                                <?php if (!$row['available']): ?>
                                    <p class="ct-cart-warning">Sản phẩm đã ngừng bán.</p>
                                <?php elseif ($row['stock'] === 0): ?>
                                    <p class="ct-cart-warning">Sản phẩm đã hết hàng.</p>
                                <?php elseif ($row['stock'] !== null && $row['quantity'] > $row['stock']): ?>
                                    <p class="ct-cart-warning">Kho hiện còn <?= $row['stock'] ?> sản phẩm.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="ct-cart-actions">
                            <?php if ($row['editable']): ?>
                                <form class="ct-cart-qty" method="post" action="/cart/update" data-cart-quantity>
                                    <input type="hidden" name="_csrf" value="<?= $escape($csrfToken) ?>">
                                    <input type="hidden" name="product_id" value="<?= $row['id'] ?>">

                                    <label for="cart-qty-<?= $row['id'] ?>">Số lượng</label>
                                    <button class="ct-cart-button" type="button" data-step="-1"
                                        aria-label="Giảm số lượng">−</button>

                                    <input id="cart-qty-<?= $row['id'] ?>" type="number" name="quantity"
                                        value="<?= $row['quantity'] ?>" min="1" max="<?= $row['maxQuantity'] ?>" step="1" required>

                                    <button class="ct-cart-button" type="button" data-step="1" aria-label="Tăng số lượng">+</button>
                                    <button class="ct-cart-button" type="submit">Cập nhật</button>
                                </form>
                            <?php else: ?>
                                <span>Số lượng <?= $row['quantity'] ?></span>
                            <?php endif; ?>

                            <?php if ($row['id'] > 0): ?>
                                <form method="post" action="/cart/remove">
                                    <input type="hidden" name="_csrf" value="<?= $escape($csrfToken) ?>">
                                    <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                    <button class="ct-cart-button ct-cart-remove" type="submit">
                                        Xóa sản phẩm
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <p class="ct-cart-line">
                            Thành tiền
                            <strong class="ct-cart-price" data-cart-line-total>
                                <?= $row['lineMinor'] === null
                                    ? '—'
                                    : Money::display(Money::toDecimal($row['lineMinor'])) ?>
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
                        <?= $totalValid ? Money::display(Money::toDecimal($totalMinor)) : '—' ?>
                    </strong>
                </div>

                <p class="ct-cart-note">Phí vận chuyển được tính khi thanh toán.</p>
                <a class="ct-cart-button" id="ct-cart-checkout" href="/checkout">
                    Tiến hành thanh toán
                </a>

                <p class="ct-cart-warning" id="ct-cart-feedback" role="status"></p>
            </aside>
        </div>
    <?php endif; ?>
</section>

<?php if ($rows !== []): ?>
    <script>
        (() => {
            const cart = document.getElementById('ct-cart');
            const checkout = document.getElementById('ct-cart-checkout');
            const grandTotal = document.getElementById('ct-cart-grand-total');
            const feedback = document.getElementById('ct-cart-feedback');
            const rows = [...cart.querySelectorAll('[data-cart-row]')];
            const forms = [...cart.querySelectorAll('[data-cart-quantity]')];
            const formatter = new Intl.NumberFormat('vi-VN');
            const moneyLimit = BigInt('<?= Money::MAX ?>');
            let saving = false;

            function formatMoney(minor) {
                const whole = formatter.format(minor / 100n);
                const fraction = minor % 100n;

                return fraction === 0n
                    ? `${whole} ₫`
                    : `${whole},${String(fraction).padStart(2, '0')} ₫`;
            }

            function recalculate() {
                let total = 0n;
                let valid = true;

                for (const row of rows) {
                    const input = row.querySelector('input[name="quantity"]');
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

                    const line = BigInt(row.dataset.unitMinor) * BigInt(input.value);
                    output.textContent = line <= moneyLimit ? formatMoney(line) : '—';
                    total += line;
                }

                valid = valid && total <= moneyLimit;
                grandTotal.textContent = valid ? formatMoney(total) : '—';

                return valid;
            }

            for (const form of forms) {
                const input = form.elements.namedItem('quantity');

                input.addEventListener('input', () => {
                    feedback.textContent = '';
                    recalculate();
                });

                for (const button of form.querySelectorAll('[data-step]')) {
                    button.addEventListener('click', () => {
                        const current = input.valueAsNumber || 1;
                        const next = current + Number(button.dataset.step);

                        input.value = String(Math.max(1, Math.min(Number(input.max), next)));
                        input.dispatchEvent(new Event('input'));
                    });
                }
            }

            recalculate();

            checkout.addEventListener('click', async (event) => {
                event.preventDefault();

                if (saving) return;

                if (!recalculate()) {
                    forms.find((form) => !form.checkValidity())?.reportValidity();
                    feedback.textContent = 'Kiểm tra số lượng và xóa sản phẩm không thể đặt trước khi thanh toán.';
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

                for (const control of controls) control.disabled = true;

                try {
                    for (const { form, data } of changes) {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: new URLSearchParams(data),
                            credentials: 'same-origin',
                        });

                        if (!response.ok || new URL(response.url).pathname !== '/cart') {
                            throw new Error('Giỏ hàng không xác nhận cập nhật.');
                        }

                        const html = new DOMParser().parseFromString(await response.text(), 'text/html');
                        const savedForm = [...html.querySelectorAll('#ct-cart [data-cart-quantity]')]
                            .find((candidate) => candidate.elements.product_id.value === data.get('product_id'));

                        if (html.querySelector('#ct-cart [data-cart-error]')
                            || savedForm?.elements.quantity.value !== data.get('quantity')) {
                            throw new Error('Số lượng đã lưu không khớp.');
                        }

                        form.elements.quantity.defaultValue = String(data.get('quantity'));
                    }

                    window.location.assign(checkout.href);
                } catch {
                    feedback.textContent = 'Chưa lưu được tất cả số lượng. Hãy bấm Cập nhật ở sản phẩm cần sửa rồi thử lại.';
                } finally {
                    saving = false;
                    for (const control of controls) control.disabled = false;
                }
            });
        })();
    </script>
<?php endif; ?>