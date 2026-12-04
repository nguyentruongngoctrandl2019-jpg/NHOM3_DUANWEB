<?php
namespace App\Services;

use RuntimeException;

final class OrderContactCipher
{
    private string $key;

    public function __construct(string $hex)
    {
        $hex = trim($hex);

        if (!preg_match('/\A[0-9a-fA-F]{64}\z/', $hex)) {
            throw new RuntimeException(
                'ORDER_CONTACT_KEY_HEX phải có đúng 64 ký tự HEX. Hãy kiểm tra file .env'
            );
        }

        $key = hex2bin($hex);

        if ($key === false) {
            throw new RuntimeException('Không thể chuyển khóa mã hóa.');
        }

        $this->key = $key;
    }

    public static function fromEnvironment(): self
    {
        $hex = $_ENV['ORDER_CONTACT_KEY_HEX']
            ?? $_SERVER['ORDER_CONTACT_KEY_HEX']
            ?? getenv('ORDER_CONTACT_KEY_HEX');

        if ($hex === false || $hex === null || trim((string) $hex) === '') {
            $envFile = dirname(__DIR__, 2) . '/.env';

            if (!is_file($envFile)) {
                throw new RuntimeException('Không tìm thấy file .env.');
            }

            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line) {
                $line = trim($line);

                if (str_starts_with($line, 'ORDER_CONTACT_KEY_HEX=')) {
                    $hex = trim(substr($line, strlen('ORDER_CONTACT_KEY_HEX=')));
                    $hex = trim($hex, "\"'");
                    break;
                }
            }
        }

        return new self(trim((string) ($hex ?? '')));
    }

    public function encrypt(string $value): string
    {
        if (!function_exists('sodium_crypto_aead_xchacha20poly1305_ietf_encrypt')) {
            throw new RuntimeException('PHP chưa bật extension sodium.');
        }

        $nonce = random_bytes(
            SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES
        );

        $encrypted = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt(
            $value,
            '',
            $nonce,
            $this->key
        );

        return "\x01" . $nonce . $encrypted;
    }

    public function decrypt(string $value): string
    {
        if (!function_exists('sodium_crypto_aead_xchacha20poly1305_ietf_decrypt')) {
            throw new RuntimeException('PHP chưa bật extension sodium.');
        }

        $nonceLength = SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES;

        $minimumLength = 1 + $nonceLength
            + SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_ABYTES;

        if (strlen($value) < $minimumLength || $value[0] !== "\x01") {
            throw new RuntimeException('Dữ liệu liên hệ không đúng định dạng.');
        }

        $nonce = substr($value, 1, $nonceLength);
        $ciphertext = substr($value, 1 + $nonceLength);

        $plain = sodium_crypto_aead_xchacha20poly1305_ietf_decrypt(
            $ciphertext,
            '',
            $nonce,
            $this->key
        );

        if ($plain === false) {
            throw new RuntimeException(
                'Không thể giải mã thông tin liên hệ. Hãy kiểm tra khóa mã hóa.'
            );
        }

        return $plain;
    }
}