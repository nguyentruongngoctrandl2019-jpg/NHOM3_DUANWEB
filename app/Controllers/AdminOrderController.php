<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Order;
use App\Support\Auth;
use App\Support\Http;
use App\Support\Input;

use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class AdminOrderController
{
    public function __construct(
        private Order $orders,
        private \PDO $db
    ) {
    }

    /**
     * Kiểm tra quyền quản lý đơn hàng.
     */
    private function authorize(): ?ResponseInterface
    {
        if (Auth::userId() === null) {
            return Http::redirect('/login');
        }

        if (!Auth::can('orders.manage')) {
            return Http::error(
                403,
                'Bạn không có quyền quản lý đơn hàng.'
            );
        }

        return null;
    }

    /**
     * Hiển thị danh sách đơn hàng.
     */
    public function index(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize();

        if ($denied !== null) {
            return $denied;
        }

        $orders = $this->orders->list();

        return Http::view(
            'admin/orders/index',
            [
                'pageTitle' => 'Quản lý đơn hàng',
                'orders' => $orders,
                'statusLabels' => Order::LABELS,
            ]
        );
    }

    /**
     * Cập nhật trạng thái đơn hàng.
     */
    public function status(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize();

        if ($denied !== null) {
            return $denied;
        }

        $publicId = $params['publicId'] ?? '';

        if (
            !is_string($publicId)
            || trim($publicId) === ''
        ) {
            return Http::error(
                400,
                'Mã đơn hàng không hợp lệ.'
            );
        }

        $form = Input::form($request);

        $newStatus = $form['status'] ?? '';

        if (!is_string($newStatus)) {
            return Http::error(
                400,
                'Trạng thái đơn hàng không hợp lệ.'
            );
        }

        $newStatus = trim($newStatus);

        $order = null;

        foreach ($this->orders->list() as $item) {
            if ($item['public_id'] === $publicId) {
                $order = $item;
                break;
            }
        }

        if ($order === null) {
            return Http::error(
                404,
                'Không tìm thấy đơn hàng.'
            );
        }

        $oldStatus = $order['status'];

        // Kiểm tra trạng thái mới có hợp lệ không.
        $allowedStatuses =
            Order::TRANSITIONS[$oldStatus] ?? [];

        if (!in_array(
            $newStatus,
            $allowedStatuses,
            true
        )) {
            return Http::error(
                422,
                'Không thể chuyển sang trạng thái này.'
            );
        }

        // Cập nhật trạng thái.
        $updated = $this->orders->transition(
            $publicId,
            $oldStatus,
            $newStatus
        );

        if (!$updated) {
            return Http::error(
                409,
                'Đơn hàng đã thay đổi. Vui lòng tải lại trang.'
            );
        }

        return Http::redirect('/admin/orders');
    }
}
