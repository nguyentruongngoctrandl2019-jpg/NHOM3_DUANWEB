<?php

$title = 'Đăng ký tài khoản';

$renderAccountForm = require __DIR__ . '/account-form.php';

$renderAccountForm(true, [
    'name' => $name ?? '',
    'email' => $email ?? '',
    'error' => $error ?? '',
]);