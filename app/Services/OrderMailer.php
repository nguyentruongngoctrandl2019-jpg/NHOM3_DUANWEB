<?php

declare(strict_types=1);

namespace App\Services;

use App\Support\Money;
use PHPMailer\PHPMailer\PHPMailer;
use RuntimeException;

final class OrderMailer
{
    public static function sendConfirmation(array $order): void
    {
        $host = trim((string) getenv('SMTP_HOST'));
        $username = trim((string) getenv('SMTP_USERNAME'));
        $password = (string) getenv('SMTP_PASSWORD');
        $from = trim((string) getenv('SMTP_FROM_EMAIL')) ?: $username;
        $port = (int) (getenv('SMTP_PORT') ?: 587);

        if (
            $host === '' || $username === '' || $password === ''
            || !filter_var($from, FILTER_VALIDATE_EMAIL)
            || !in_array($port, [465, 587], true)
        ) {
            throw new RuntimeException('Thiếu hoặc sai cấu hình SMTP.');
        }

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->Port = $port;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->SMTPSecure = $port === 465
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Timeout = 8;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom($from, 'CT TECH STORE');
        $mail->addAddress($order['email']);
        $mail->isHTML(false);
        $mail->Subject = 'CT TECH STORE - Xác nhận đặt hàng';

        $total = Money::display((string) $order['grand_total']);

        $mail->Body = implode("\n", [
            'Chào ' . $order['recipient_name'] . ',',
            '',
            'CT TECH STORE đã nhận được đơn hàng của bạn.',
            'Mã đơn: ' . $order['public_id'],
            'Tổng tiền: ' . $total,
            'Phương thức: Thanh toán khi nhận hàng (COD).',
            '',
            'Bạn có thể theo dõi đơn trong mục Tài khoản → Đơn hàng của tôi.',
            'Cảm ơn bạn đã mua hàng tại CT TECH STORE!',
        ]);

        $mail->send();
    }
}