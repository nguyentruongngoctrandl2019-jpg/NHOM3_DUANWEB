<?php

$title = 'Đăng nhập';

$renderAccountForm = require __DIR__ . '/account-form.php';

$renderAccountForm(false, [
    'email' => $email ?? '',
    'error' => $error ?? '',
    'success' => $success ?? false,
]);