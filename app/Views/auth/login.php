<?php

declare(strict_types=1);

use App\Support\Csrf;

$title = 'Đăng nhập - CT TECH STORE';

$e = $e ?? static fn($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$email = $email ?? '';
$error = $error ?? '';
$success = (bool) ($success ?? false);
$csrfToken = $csrfToken ?? Csrf::token();

?>

<style>
    .login-page {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 65vh;
        padding: 45px 15px;
        background: #f1f5f9;
    }

    .login-card {
        width: 100%;
        max-width: 450px;
        padding: 35px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    .login-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 75px;
        height: 75px;
        margin: 0 auto 20px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 50%;
    }

    .login-title {
        font-size: 28px;
        font-weight: 800;
        color: #1e293b;
        text-align: center;
        margin-bottom: 10px;
    }

    .login-description {
        text-align: center;
        color: #64748b;
        font-size: 14px;
        margin-bottom: 28px;
    }

    .login-group {
        margin-bottom: 20px;
    }

    .login-group label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        color: #334155;
        margin-bottom: 9px;
    }

    .login-input {
        width: 100%;
        padding: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        background: #ffffff;
        box-sizing: border-box;
    }

    .login-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px #dbeafe;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        padding-right: 50px;
    }

    .password-toggle {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #64748b;
        cursor: pointer;
    }

    .login-button {
        display: block;
        width: 100%;
        padding: 15px;
        background: #2563eb;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .login-button:hover {
        background: #1d4ed8;
    }

    .login-register {
        margin-top: 25px;
        text-align: center;
        color: #64748b;
        font-size: 14px;
    }

    .login-register a {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
    }

    .login-back {
        display: block;
        text-align: center;
        color: #64748b;
        margin-top: 20px;
        text-decoration: none;
        font-size: 14px;
    }

    .login-back:hover {
        color: #2563eb;
    }

    .login-error {
        background: #fef2f2;
        color: #b91c1c;
        padding: 12px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .login-success {
        background: #ecfdf3;
        color: #166534;
        padding: 12px;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    @media (max-width: 500px) {
        .login-card {
            padding: 25px 20px;
        }
    }
</style>

<section class="login-page">

    <div class="login-card">

        <!-- ICON TAI KHOAN -->
        <div class="login-icon">

            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">

                <circle cx="12" cy="7" r="4" />

                <path d="M4 22v-3a8 8 0 0 1 16 0v3" />

            </svg>

        </div>

        <h1 class="login-title">
            Đăng nhập
        </h1>

        <p class="login-description">
            Chào mừng bạn đến với CT TECH STORE
        </p>

        <!-- THONG BAO DANG KY THANH CONG -->
        <?php if ($success): ?>

            <div class="login-success" role="status">
                Đăng ký thành công. Hãy đăng nhập bằng tài khoản vừa tạo.
            </div>

        <?php endif; ?>

        <!-- THONG BAO LOI -->
        <?php if (is_string($error) && $error !== ''): ?>

            <div class="login-error">
                <?= $e($error) ?>
            </div>

        <?php endif; ?>

        <!-- FORM DANG NHAP -->
        <form action="/login" method="POST">

            <!-- BAO MAT CSRF -->
            <input type="hidden" name="_csrf" value="<?= $e($csrfToken) ?>">

            <!-- EMAIL -->
            <div class="login-group">

                <label for="loginEmail">
                    Email
                </label>

                <input type="email" id="loginEmail" name="email" value="<?= $e($email) ?>"
                    placeholder="Nhập địa chỉ email" class="login-input" autocomplete="email" required>

            </div>

            <!-- MAT KHAU -->
            <div class="login-group">

                <label for="loginPassword">
                    Mật khẩu
                </label>

                <div class="password-wrapper">

                    <input type="password" id="loginPassword" name="password" placeholder="Nhập mật khẩu"
                        class="login-input" autocomplete="current-password" required>

                    <button type="button" id="togglePassword" class="password-toggle" aria-label="Hiện mật khẩu">

                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">

                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />

                            <circle cx="12" cy="12" r="3" />

                        </svg>

                    </button>

                </div>

            </div>

            <!-- NUT DANG NHAP -->
            <button type="submit" class="login-button">

                Đăng nhập

            </button>

        </form>

        <!-- DANG KY -->
        <div class="login-register">

            Chưa có tài khoản?

            <a href="/register">
                Đăng ký ngay
            </a>

        </div>

        <a href="/products" class="login-back">
            ← Quay lại mua sắm
        </a>

    </div>

</section>

<script>
    (() => {
        const password =
            document.getElementById('loginPassword');

        const toggle =
            document.getElementById('togglePassword');

        if (!password || !toggle) {
            return;
        }

        toggle.addEventListener('click', function () {
            const show = password.type === 'password';

            password.type = show ? 'text' : 'password';

            toggle.setAttribute(
                'aria-label',
                show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'
            );
        });
    })();
</script>