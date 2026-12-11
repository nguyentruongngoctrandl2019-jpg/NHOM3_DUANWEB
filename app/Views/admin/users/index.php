
<?php
use App\Support\Csrf;

$users = $users ?? [];

$e = static fn($value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$totalUsers = count($users);
$lockedUsers = 0;

foreach ($users as $user) {
    if (
        !empty($user['locked_until'])
        && strtotime((string)$user['locked_until']) > time()
    ) {
        $lockedUsers++;
    }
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
.admin-cards{display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin-bottom:22px}
.admin-card{background:#fff;border:1px solid #e2e8f0;border-radius:9px;padding:20px}
.admin-card span{font-size:13px;color:#64748b}
.admin-card strong{display:block;font-size:25px;margin-top:10px}
.admin-panel{background:#fff;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden}
.admin-panel-head{padding:20px 22px;border-bottom:1px solid #e2e8f0}
.admin-panel-head h2{font-size:17px;margin:0}
.admin-table-wrap{overflow-x:auto}
.admin-table{width:100%;border-collapse:collapse;min-width:800px}
.admin-table th,.admin-table td{padding:14px 12px;text-align:left;border-bottom:1px solid #e2e8f0;font-size:13px}
.admin-table th{background:#f8fafc;color:#475569}
.admin-badge{display:inline-block;padding:5px 9px;border-radius:20px;background:#dcfce7;color:#166534;font-size:12px}
.admin-badge-locked{background:#fee2e2;color:#b91c1c}
.admin-btn{border:0;border-radius:6px;padding:9px 12px;background:#2563eb;color:#fff;font-size:13px;cursor:pointer}
.admin-btn-danger{background:#fee2e2;color:#b91c1c}
.admin-btn-light{background:#e2e8f0;color:#334155}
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
            <a href="/admin/inventory">▥ Kho hàng</a>
            <a href="/admin/orders">▧ Đơn hàng</a>
            <a class="active" href="/admin/users">♙ Người dùng</a>
            <a href="/">⌂ Về website</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <strong>Quản lý người dùng</strong>
            <span class="admin-muted">CT TECH STORE / Admin</span>
        </header>

        <section class="admin-content">
            <div class="admin-heading">
                <h1>Quản lý người dùng</h1>
                <p>Theo dõi tài khoản và trạng thái hoạt động của người dùng.</p>
            </div>

            <div class="admin-cards">
                <div class="admin-card">
                    <span>Tổng số tài khoản</span>
                    <strong><?= $totalUsers ?></strong>
                </div>
                <div class="admin-card">
                    <span>Tài khoản đang bị khóa</span>
                    <strong><?= $lockedUsers ?></strong>
                </div>
            </div>

            <div class="admin-panel">
                <div class="admin-panel-head">
                    <h2>Danh sách người dùng</h2>
                </div>

                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Email</th>
                                <th>Vai trò</th>
                                <th>Ngày tạo</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($users)): ?>
                            <tr><td colspan="6" class="admin-muted">Chưa có tài khoản người dùng.</td></tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <?php
                                $userId = (int)($user['id'] ?? 0);
                                $isLocked = !empty($user['locked_until'])
                                    && strtotime((string)$user['locked_until']) > time();
                                ?>
                                <tr>
                                    <td><?= $userId ?></td>
                                    <td><?= $e($user['email'] ?? '') ?></td>
                                    <td><?= $e($user['roles'] ?? 'Chưa phân quyền') ?></td>
                                    <td><?= $e($user['created_at'] ?? '') ?></td>
                                    <td>
                                        <?php if ($isLocked): ?>
                                            <span class="admin-badge admin-badge-locked">Đang khóa</span>
                                        <?php else: ?>
                                            <span class="admin-badge">Đang hoạt động</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form action="/admin/users/<?= $userId ?>/lock"
                                              method="post"
                                              onsubmit="return confirm('Bạn có chắc muốn <?= $isLocked ? 'mở khóa' : 'khóa' ?> tài khoản này?')">
                                            <?php require $csrf; ?>
                                            <input type="hidden" name="locked"
                                                   value="<?= $isLocked ? '0' : '1' ?>">

                                            <?php if ($isLocked): ?>
                                                <button type="submit" class="admin-btn">
                                                    Mở khóa
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" class="admin-btn admin-btn-danger">
                                                    Khóa tài khoản
                                                </button>
                                            <?php endif; ?>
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
