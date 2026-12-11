
<?php
use App\Support\Csrf;

$inventory = $inventory ?? [];

$e = static fn($value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$totalItems = count($inventory);
$lowStock = 0;
$outOfStock = 0;

foreach ($inventory as $item) {
    $quantity = (int)($item['quantity'] ?? 0);
    if ($quantity <= 5) $lowStock++;
    if ($quantity === 0) $outOfStock++;
}
?>

<style>
.admin-page{display:flex;min-height:calc(100vh - 40px);background:#f1f5f9;color:#1e293b;font-family:Arial,sans-serif}
.admin-sidebar{width:245px;flex-shrink:0;background:#14243d;padding:25px 16px;color:#fff}
.admin-brand{text-align:center;font-size:21px;font-weight:800;margin-bottom:5px}
.admin-brand span{color:#60a5fa}
.admin-caption{text-align:center;color:#94a3b8;font-size:12px;margin-bottom:30px}
.admin-nav a{display:block;padding:13px 15px;margin:5px 0;color:#cbd5e1;text-decoration:none;border-radius:7px}
.admin-nav a:hover,.admin-nav a.active{background:#2563eb;color:#fff}
.admin-main{flex:1;min-width:0}
.admin-topbar{background:#fff;padding:20px 30px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between}
.admin-content{padding:30px}
.admin-heading{margin-bottom:24px}
.admin-heading h1{font-size:27px;margin:0 0 8px}
.admin-heading p,.admin-muted{color:#64748b}
.admin-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:22px}
.admin-card{background:#fff;border:1px solid #e2e8f0;border-radius:9px;padding:20px}
.admin-card span{font-size:13px;color:#64748b}
.admin-card strong{display:block;font-size:25px;margin-top:10px}
.admin-panel{background:#fff;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden}
.admin-panel-head{padding:20px 22px;border-bottom:1px solid #e2e8f0}
.admin-panel-head h2{font-size:17px;margin:0}
.admin-table-wrap{overflow-x:auto}
.admin-table{width:100%;border-collapse:collapse;min-width:850px}
.admin-table th,.admin-table td{padding:13px 12px;text-align:left;border-bottom:1px solid #e2e8f0;font-size:13px}
.admin-table th{background:#f8fafc;color:#475569}
.admin-stock-input{width:85px;padding:8px;border:1px solid #cbd5e1;border-radius:5px}
.admin-btn{border:0;border-radius:6px;padding:9px 12px;background:#2563eb;color:#fff;font-size:13px;cursor:pointer}
.admin-badge{display:inline-block;padding:5px 9px;border-radius:20px;font-size:12px;background:#dcfce7;color:#166534}
.admin-badge-low{background:#fef3c7;color:#92400e}
.admin-badge-out{background:#fee2e2;color:#b91c1c}
@media(max-width:850px){.admin-page{display:block}.admin-sidebar{width:auto}.admin-nav{display:grid;grid-template-columns:repeat(2,1fr)}.admin-content{padding:16px}.admin-cards{grid-template-columns:1fr}}
</style>

<div class="admin-page">
    <aside class="admin-sidebar">
        <div class="admin-brand">CT <span>TECH</span> STORE</div>
        <div class="admin-caption">HỆ THỐNG QUẢN TRỊ</div>
        <nav class="admin-nav">
            <a href="/admin/dashboard">▦ Tổng quan</a>
            <a href="/admin/products">▣ Sản phẩm</a>
            <a href="/admin/categories">▤ Danh mục</a>
            <a class="active" href="/admin/inventory">▥ Kho hàng</a>
            <a href="/admin/orders">▧ Đơn hàng</a>
            <a href="/admin/users">♙ Người dùng</a>
            <a href="/">⌂ Về website</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <strong>Quản lý kho hàng</strong>
            <span class="admin-muted">CT TECH STORE / Admin</span>
        </header>

        <section class="admin-content">
            <div class="admin-heading">
                <h1>Quản lý kho hàng</h1>
                <p>Theo dõi số lượng tồn kho và cập nhật số lượng sản phẩm.</p>
            </div>

            <div class="admin-cards">
                <div class="admin-card">
                    <span>Số sản phẩm trong kho</span>
                    <strong><?= $totalItems ?></strong>
                </div>
                <div class="admin-card">
                    <span>Sản phẩm sắp hết (≤ 5)</span>
                    <strong><?= $lowStock ?></strong>
                </div>
                <div class="admin-card">
                    <span>Sản phẩm đã hết hàng</span>
                    <strong><?= $outOfStock ?></strong>
                </div>
            </div>

            <div class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Danh sách tồn kho</h2>
                </div>

                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Mã sản phẩm</th>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th>Tồn kho hiện tại</th>
                                <th>Tình trạng</th>
                                <th>Cập nhật tồn kho</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($inventory)): ?>
                            <tr><td colspan="6" class="admin-muted">Chưa có dữ liệu kho hàng.</td></tr>
                        <?php else: ?>
                            <?php foreach ($inventory as $item): ?>
                                <?php
                                $quantity = (int)($item['quantity'] ?? 0);
                                $productId = (int)($item['id'] ?? 0);
                                ?>
                                <tr>
                                    <td><?= $productId ?></td>
                                    <td><?= $e($item['name'] ?? '') ?></td>
                                    <td><?= $e($item['category_name'] ?? '') ?></td>
                                    <td><strong><?= $quantity ?></strong></td>
                                    <td>
                                        <?php if ($quantity === 0): ?>
                                            <span class="admin-badge admin-badge-out">Hết hàng</span>
                                        <?php elseif ($quantity <= 5): ?>
                                            <span class="admin-badge admin-badge-low">Sắp hết</span>
                                        <?php else: ?>
                                            <span class="admin-badge">Còn hàng</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form action="/admin/inventory/<?= $productId ?>/update"
                                              method="post"
                                              style="display:flex;gap:7px;align-items:center;flex-wrap:wrap">
                                            <?php require $csrf; ?>
                                            <input class="admin-stock-input" type="number"
                                                   name="quantity" min="0" required
                                                   value="<?= $quantity ?>"
                                                   aria-label="Số lượng tồn kho">
                                            <input type="hidden" name="reason"
                                                   value="Điều chỉnh tồn kho từ trang quản trị">
                                            <button class="admin-btn" type="submit"
                                                onclick="return confirm('Xác nhận cập nhật tồn kho?')">
                                                Cập nhật
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</div>
