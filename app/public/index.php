<?php

declare(strict_types=1);

use App\Support\Kernel;
use App\Support\Session;
use GuzzleHttp\Psr7\ServerRequest;


$root = dirname(__DIR__);
date_default_timezone_set('Asia/Ho_Chi_Minh');

$debug = PHP_SAPI === 'cli-server'
    && in_array(
        $_SERVER['REMOTE_ADDR'] ?? '',
        ['127.0.0.1', '::1'],
        true
    );

error_reporting(E_ALL);

ini_set('display_errors', $debug ? '1' : '0');

ini_set('display_startup_errors', $debug ? '1' : '0');

ini_set('log_errors', '1');

ini_set(
    'error_log',
    $root . '/php-errors.log'
);


$autoload = dirname(__DIR__, 2) . '/vendor/autoload.php';
if (!is_file($autoload)) {

    http_response_code(503);

    header(
        'Content-Type: text/plain; charset=UTF-8'
    );

    exit(
        'Hãy chạy composer install trong thư mục dự án.'
    );
}

try {

   require_once $autoload;



    if (session_status() === PHP_SESSION_NONE) {

        Session::start();
    }

    $request = ServerRequest::fromGlobals();


    $kernel = new Kernel();


    $response = $kernel->handle($request);


    if (session_status() === PHP_SESSION_ACTIVE) {

        session_write_close();
    }


    $kernel->send($response);

} catch (Throwable $error) {


    error_log(
        'CT TECH STORE: '
        . get_class($error)
        . ' - '
        . $error->getMessage()
        . ' - File: '
        . $error->getFile()
        . ' - Line: '
        . $error->getLine()
        . PHP_EOL
        . $error->getTraceAsString()
    );

    if (session_status() === PHP_SESSION_ACTIVE) {

        session_write_close();
    }

    if (!headers_sent()) {

        http_response_code(500);

        header(
            'Content-Type: text/plain; charset=UTF-8'
        );
    }

    if (
        strtoupper(
            $_SERVER['REQUEST_METHOD'] ?? 'GET'
        ) === 'HEAD'
    ) {
        exit;
    }

    if ($debug) {

        echo "CT TECH STORE - SYSTEM ERROR\n\n";

        echo 'Loại lỗi: '
            . get_class($error)
            . "\n\n";

        echo 'Nội dung: '
            . $error->getMessage()
            . "\n\n";

        echo 'File: '
            . $error->getFile()
            . "\n\n";

        echo 'Dòng: '
            . $error->getLine()
            . "\n\n";

    } else {

        echo 'Hệ thống đang gặp lỗi. '
            . 'Vui lòng thử lại sau.';
    }
}