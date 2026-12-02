<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Cart;
use App\Services\CartService;

use App\Support\Auth;
use App\Support\Http;
use App\Support\Input;

use DomainException;
use InvalidArgumentException;
use OverflowException;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;

final class CartController
{
    // ==========================================
    // 1. KHOI TAO CONTROLLER
    // ==========================================

    public function __construct(
        private Cart $cart,
        private CartService $service
    ) {
    }

    // ==========================================
    // 2. HIEN THI GIO HANG
    // ==========================================

    public function index(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {

        return $this->page();
    }

    // ==========================================
    // 3. THEM SAN PHAM
    // ==========================================

    public function add(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {

        return $this->mutate($request, 'add');
    }

    // ==========================================
    // 4. CAP NHAT SO LUONG
    // ==========================================

    public function update(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {

        return $this->mutate($request, 'update');
    }

    // ==========================================
    // 5. XOA SAN PHAM
    // ==========================================

    public function remove(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {

        return $this->mutate($request, 'remove');
    }

    // ==========================================
    // 6. XU LY THAO TAC GIO HANG
    // ==========================================

    private function mutate(
        ServerRequestInterface $request,
        string $action
    ): ResponseInterface {

        $userId = Auth::userId();

        // Yeu cau dang nhap khi thay doi gio hang.
        if ($userId === null) {
            return Http::redirect('/login');
        }

        // Lay du lieu tu form.
        $form = Input::form($request);

        $id = Input::positive(
            $form['product_id'] ?? null
        );

        $quantity = Input::positive(
            $form['quantity'] ?? null,
            1000000
        );

        // Kiem tra du lieu dau vao.
        if (
            $id === null
            || (
                $action !== 'remove'
                && $quantity === null
            )
        ) {
            return $this->page(
                'Mã sản phẩm hoặc số lượng không hợp lệ.'
            );
        }

        try {

            // Cap nhat gio hang trong Database.
            $this->service->change(
                (int) $userId,
                $id,
                $quantity,
                $action
            );

            return Http::redirect('/cart');

        } catch (
            DomainException |
            InvalidArgumentException |
            OverflowException $error
        ) {

            return $this->page(
                $error->getMessage()
            );
        }
    }

    // ==========================================
    // 7. HIEN THI DU LIEU GIO HANG
    // ==========================================

    private function page(
        ?string $error = null
    ): ResponseInterface {

        $userId = Auth::userId();

        // CHUA DANG NHAP:
        // Van cho phep xem giao dien gio hang.
        if ($userId === null) {

            return Http::view(
                'cart/index',
                [
                    'pageTitle' => 'Giỏ hàng - CT TECH STORE',
                    'items' => [],
                    'total' => '0.00',
                    'error' => $error,
                    'canCheckout' => false,
                    'isLoggedIn' => false,
                ],
                200
            );
        }

        // DA DANG NHAP:
        // Lay gio hang cua nguoi dung tu Database.
        $items = $this->cart->activeItems(
            (int) $userId
        );

        // Tinh tong tien.
        $summary = CartService::summary($items);

        // Truyen du lieu sang View.
        $data = [
            'pageTitle' => 'Giỏ hàng - CT TECH STORE',

            'items' => $items,

            'error' => $error,

            'total' => $summary['total'],

            'canCheckout' => $summary['canCheckout'],

            'isLoggedIn' => true,
        ];

        return Http::view(
            'cart/index',
            $data,
            $error !== null ? 422 : 200
        );
    }
}