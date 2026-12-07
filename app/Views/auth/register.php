<?php

declare(strict_types=1);

$title = 'Đăng ký tài khoản - CT TECH STORE';

$e = static fn(mixed $value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$name = $name ?? '';
$email = $email ?? '';
$error = $error ?? '';
$csrf = __DIR__ . '/../layouts/csrf.php';

?>

declare(strict_types=1);

$title = 'Đăng ký tài khoản - CT TECH STORE';

$e = $e ?? static fn($value): string =>
htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$name = $name ?? '';
$email = $email ?? '';
$error = $error ?? '';

?>

<style>
    .register-page {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 70vh;
        padding: 45px 15px;
        background: #f1f5f9;
    }

    .register-card {
        width: 100%;
        max-width: 480px;
        padding: 35px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        box-sizing: border-box;
    }

    .register-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 75px;
        height: 75px;
        margin: 0 auto 20px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 50%;
    }

    .register-title {
        font-size: 28px;
        font-weight: 800;
        color: #1e293b;
        text-align: center;
        margin-bottom: 10px;
    }

    .register-description {
        color: #64748b;
        font-size: 14px;
        text-align: center;
        margin-bottom: 28px;
    }

    .register-group {
        margin-bottom: 20px;
    }

    .register-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .register-input {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        background: #ffffff;
        color: #1e293b;
        font-size: 14px;
        box-sizing: border-box;
    }

    .register-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px #dbeafe;
    }

    .register-password {
        position: relative;
    }

    .register-password input {
        padding-right: 48px;
    }

    .register-toggle {
        position: absolute;
        top: 50%;
        right: 14px;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #64748b;
        cursor: pointer;
    }

    .register-hint {
        font-size: 12px;
        color: #64748b;
        margin-top: 7px;
    }

    .register-button {
        display: block;
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 8px;
        background: #2563eb;
        color: #ffffff;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .register-button:hover {
        background: #1d4ed8;
    }

    .register-login {
        margin-top: 25px;
        text-align: center;
        color: #64748b;
        font-size: 14px;
    }

    .register-login a {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
    }

    .register-back {
        display: block;
        margin-top: 20px;
        text-align: center;
        color: #64748b;
        font-size: 14px;
        text-decoration: none;
    }

    .register-back:hover {
        color: #2563eb;
    }

    .register-error {
        padding: 12px;
        margin-bottom: 20px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 8px;
        font-size: 14px;
    }

    @media (max-width: 500px) {

        .register-card {
            padding: 25px 20px;
        }

        .register-title {
            font-size: 24px;
        }

    }
</style>

<section class="register-page">

    <div class="register-card">

        <!-- ICON DANG KY -->
        <div class="register-icon">

            <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round">

                <circle cx="9" cy="7" r="4" />

                <path d="M2 21v-2a7 7 0 0 1 14 0v2" />

                <path d="M19 8v6M16 11h6" />

            </svg>

        </div>

        <h1 class="register-title">
            Đăng ký tài khoản
        </h1>

        <p class="register-description">
            Tạo tài khoản để mua sắm tại CT TECH STORE
        </p>

        <!-- THONG BAO LOI -->
        <?php if (!empty($error)): ?>

            <div class="register-error" role="alert">

                <?= $e($error) ?>

            </div>

        <?php endif; ?>

        <!-- FORM DANG KY -->
        <form method="POST" action="/register" id="registerForm">

            <!-- BAO MAT CSRF -->
            <?php require $csrf; ?>

            <!-- HO VA TEN -->
            <div class="register-group">

                <label for="registerName">
                    Họ và tên
                </label>

                <input type="text" id="registerName" name="name" value="<?= $e($name) ?>" placeholder="Nhập họ và tên"
                    class="register-input" autocomplete="name" maxlength="100" required>

            </div>

            <!-- EMAIL -->
            <div class="register-group">

                <label for="registerEmail">
                    Email
                </label>

                <input type="email" id="registerEmail" name="email" value="<?= $e($email) ?>"
                    placeholder="Nhập địa chỉ email" class="register-input" autocomplete="email" maxlength="254"
                    required>

            </div>

            <!-- MAT KHAU -->
            <div class="register-group">

                <label for="registerPassword">
                    Mật khẩu
                </label>

                <div class="register-password">

                    <input type="password" id="registerPassword" name="password" placeholder="Nhập mật khẩu"
                        class="register-input" autocomplete="new-password" minlength="8" required>

                    <button type="button" class="register-toggle" data-target="registerPassword"
                        aria-label="Hiện mật khẩu">

                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">

                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />

                            <circle cx="12" cy="12" r="3" />

                        </svg>

                    </button>

                </div>

                <p class="register-hint">
                    Mật khẩu phải có ít nhất 8 ký tự.
                </p>

            </div>

            <!-- NHAP LAI MAT KHAU -->
            <div class="register-group">

                <label for="confirmPassword">
                    Nhập lại mật khẩu
                </label>

                <div class="register-password">

                    <input type="password" id="confirmPassword" name="password_confirmation"
                        placeholder="Nhập lại mật khẩu" class="register-input" autocomplete="new-password" minlength="8"
                        required>

                    <button type="button" class="register-toggle" data-target="confirmPassword"
                        aria-label="Hiện mật khẩu">

                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">

                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />

                            <circle cx="12" cy="12" r="3" />

                        </svg>

                    </button>

                </div>

            </div>

            <!-- NUT DANG KY -->
            <button type="submit" class="register-button">

                Đăng ký tài khoản

            </button>

        </form>

        <!-- DANG NHAP -->
        <div class="register-login">

            Đã có tài khoản?

            <a href="/login">
                Đăng nhập ngay
            </a>

        </div>

        <a href="/products" class="register-back">

            ← Quay lại mua sắm

        </a>

    </div>

</section>

<script>

    (() => {

        const password =
            document.getElementById('registerPassword');

        const confirmation =
            document.getElementById('confirmPassword');

        // Hien an mat khau
        document.querySelectorAll('.register-toggle')
            .forEach(button => {

                button.addEventListener('click', function () {

                    const input = document.getElementById(
                        this.dataset.target
                    );

                    if (!input) {
                        return;
                    }

                    const show = input.type === 'password';

                    input.type = show
                        ? 'text'
                        : 'password';

                    this.setAttribute(
                        'aria-label',
                        show
                            ? 'Ẩn mật khẩu'
                            : 'Hiện mật khẩu'
                    );

                });

            });

        // Kiem tra mat khau nhap lai
        function validatePassword() {

            if (password.value !== confirmation.value) {

                confirmation.setCustomValidity(
                    'Mật khẩu nhập lại không khớp.'
                );

            } else {

                confirmation.setCustomValidity('');

            }

        }

        password.addEventListener(
            'input',
            validatePassword
        );

        confirmation.addEventListener(
            'input',
            validatePassword
        );

    })();

</script>