<?php

use App\Support\Csrf;

return static function (bool $isRegister, array $data): void {
    $heading = $isRegister ? 'Đăng ký tài khoản' : 'Đăng nhập';
    $action = $isRegister ? '/register' : '/login';
    $submitLabel = $isRegister ? 'Đăng ký' : 'Đăng nhập';
    $passwordAutocomplete = $isRegister ? 'new-password' : 'current-password';
    $error = (string) ($data['error'] ?? '');
    $success = (bool) ($data['success'] ?? false);

    $escape = static fn(mixed $value): string =>
        htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    ?>

    <style>
        .ct-account {
            padding: clamp(24px, 6vw, 64px) 16px;
            background: #f1f5fc;
            color: #172641;
        }

        .ct-account-card {
            box-sizing: border-box;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            padding: clamp(20px, 5vw, 36px);
            border: 1px solid #dbe5f5;
            border-top: 5px solid #2563eb;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 16px 42px #173b7d15;
        }

        .ct-account-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }

        .ct-account-tabs a {
            padding: 8px 14px;
            border-radius: 999px;
            color: #405574;
            font-weight: 700;
            text-decoration: none;
        }

        .ct-account-tabs [aria-current="page"] {
            background: #e9f1ff;
            color: #1747ad;
        }

        .ct-account-card h1 {
            margin: 0 0 20px;
            font-size: clamp(24px, 5vw, 32px);
            font-weight: 800;
        }

        .ct-account-form {
            display: grid;
            gap: 14px;
        }

        .ct-account-field {
            display: grid;
            gap: 6px;
        }

        .ct-account-field label {
            font-weight: 700;
        }

        .ct-account-field input {
            box-sizing: border-box;
            width: 100%;
            min-height: 46px;
            padding: 10px 12px;
            border: 1px solid #cad8eb;
            border-radius: 10px;
            background: #f8fbff;
            color: #172641;
            font: inherit;
        }

        .ct-account-field input:focus-visible {
            outline: 2px solid #2563eb;
            outline-offset: 1px;
        }

        .ct-account-password {
            position: relative;
        }

        .ct-account-password input {
            padding-right: 70px;
        }

        .ct-account-toggle {
            position: absolute;
            top: 0;
            right: 8px;
            bottom: 0;
            padding: 0 8px;
            border: 0;
            background: transparent;
            color: #1d4ed8;
            font-weight: 700;
            cursor: pointer;
        }

        .ct-account-toggle[hidden] {
            display: none;
        }

        .ct-account-submit {
            min-height: 46px;
            padding: 10px 14px;
            border: 0;
            border-radius: 10px;
            background: #1d4ed8;
            color: #fff;
            font-weight: 800;
            cursor: pointer;
        }

        .ct-account-submit:hover {
            background: #1e40af;
        }

        .ct-account-message {
            margin: 0 0 16px;
            padding: 11px 13px;
            border-radius: 10px;
        }

        .ct-account-error {
            background: #fff1f2;
            color: #9f1239;
        }

        .ct-account-success {
            background: #ecfdf3;
            color: #166534;
        }
    </style>

    <section class="ct-account" aria-labelledby="ct-account-title">
        <div class="ct-account-card">
            <nav class="ct-account-tabs" aria-label="Tài khoản">
                <a href="/login" <?= $isRegister ? '' : ' aria-current="page"' ?>>
                    Đăng nhập
                </a>
                <a href="/register" <?= $isRegister ? ' aria-current="page"' : '' ?>>
                    Đăng ký
                </a>
            </nav>

            <h1 id="ct-account-title"><?= $escape($heading) ?></h1>

            <?php if (!$isRegister && $success): ?>
                <p class="ct-account-message ct-account-success" role="status">
                    Đăng ký thành công. Hãy đăng nhập bằng tài khoản vừa tạo.
                </p>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <p class="ct-account-message ct-account-error" role="alert">
                    <?= $escape($error) ?>
                </p>
            <?php endif; ?>

            <form class="ct-account-form" action="<?= $escape($action) ?>" method="post">
                <input type="hidden" name="_csrf" value="<?= $escape(Csrf::token()) ?>">

                <?php if ($isRegister): ?>
                    <div class="ct-account-field">
                        <label for="ct-account-name">Họ và tên</label>
                        <input id="ct-account-name" type="text" name="name" autocomplete="name" maxlength="100"
                            value="<?= $escape($data['name'] ?? '') ?>" required>
                    </div>
                <?php endif; ?>

                <div class="ct-account-field">
                    <label for="ct-account-email">Email</label>
                    <input id="ct-account-email" type="email" name="email" autocomplete="email" maxlength="254"
                        value="<?= $escape($data['email'] ?? '') ?>" required>
                </div>

                <div class="ct-account-field">
                    <label for="ct-account-password">Mật khẩu</label>

                    <div class="ct-account-password">
                        <input id="ct-account-password" type="password" name="password"
                            autocomplete="<?= $escape($passwordAutocomplete) ?>" <?= $isRegister ? 'minlength="8"' : '' ?>
                            required>

                        <button id="ct-account-toggle" class="ct-account-toggle" type="button"
                            aria-controls="ct-account-password" aria-label="Hiện mật khẩu" hidden>
                            Hiện
                        </button>
                    </div>
                </div>

                <?php if ($isRegister): ?>
                    <div class="ct-account-field">
                        <label for="ct-account-confirmation">Nhập lại mật khẩu</label>
                        <input id="ct-account-confirmation" type="password" name="password_confirmation"
                            autocomplete="new-password" minlength="8" required>
                    </div>
                <?php endif; ?>

                <button class="ct-account-submit" type="submit">
                    <?= $escape($submitLabel) ?>
                </button>
            </form>
        </div>
    </section>

    <script>
        (() => {
            const password = document.getElementById('ct-account-password');
            const toggle = document.getElementById('ct-account-toggle');

            if (!password || !toggle) return;

            toggle.hidden = false;

            toggle.addEventListener('click', () => {
                const showPassword = password.type === 'password';

                password.type = showPassword ? 'text' : 'password';
                toggle.textContent = showPassword ? 'Ẩn' : 'Hiện';
                toggle.setAttribute(
                    'aria-label',
                    showPassword ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'
                );
            });
        })();
    </script>

    <?php
};