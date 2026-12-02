<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Order;
use App\Services\OrderContactCipher;
use App\Support\{Auth, Http};
use Psr\Http\Message\{ResponseInterface, ServerRequestInterface};

final class OrderController
{
    public function __construct(private Order $orders)
    {
    }

    public function index(ServerRequestInterface $request, array $params): ResponseInterface
    {
        $userId = Auth::userId();

        if ($userId === null) {
            return Http::redirect('/login');
        }

        return Http::view('orders/index', ['orders' => $this->orders->list($userId)]);
    }

    public function show(ServerRequestInterface $request, array $params): ResponseInterface
    {
        $userId = Auth::userId();

        if ($userId === null) {
            return Http::redirect('/login');
        }

        $publicId = self::publicId($params);
        $order = $publicId === null ? null : $this->orders->findOwned($publicId, $userId);

        if ($order === null) {
            return Http::error(404, 'Không tìm thấy đơn hàng.');
        }

        $cipher = OrderContactCipher::fromEnvironment();
        $phone = $cipher->decrypt($order['phone_encrypted']);
        $address = $cipher->decrypt($order['address_encrypted']);
        $items = $this->orders->items((int) $order['id']);

        $justPlaced = ($_SESSION['checkout_completed_order'] ?? null) === $publicId;
        $placed = $justPlaced && $order['status'] !== 'cancelled';

        if ($justPlaced) {
            unset($_SESSION['checkout_completed_order']);
        }

        return Http::view('orders/show', compact('order', 'phone', 'address', 'items', 'placed'));
    }

    public function cancel(ServerRequestInterface $request, array $params): ResponseInterface
    {
        $userId = Auth::userId();

        if ($userId === null) {
            return Http::redirect('/login');
        }

        $publicId = self::publicId($params);

        if ($publicId === null || $this->orders->findOwned($publicId, $userId) === null) {
            return Http::error(404, 'Không tìm thấy đơn hàng.');
        }

        if (!$this->orders->cancelPendingForUser($publicId, $userId)) {
            return Http::error(409, 'Chỉ có thể hủy đơn đang chờ xác nhận.');
        }

        return Http::redirect('/orders/' . $publicId);
    }

    private static function publicId(array $params): ?string
    {
        $id = $params['publicId'] ?? '';

        return is_string($id)
            && preg_match('/\A[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\z/', $id)
            ? $id
            : null;
    }
}