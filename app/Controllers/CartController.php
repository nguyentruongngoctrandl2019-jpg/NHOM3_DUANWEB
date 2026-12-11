<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Cart;
use App\Models\Product;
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
    private const GUEST_CART_KEY = 'guest_cart';

    // ==========================================
    // 1. KHOI TAO CONTROLLER
    // ==========================================

    public function __construct(
        private Cart $cart,
        private CartService $service,
        private Product $product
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
            if ($userId !== null) {
                // Da dang nhap: cap nhat gio hang trong Database.
                $this->service->change(
                    (int) $userId,
                    $id,
                    (int) ($quantity ?? 1),
                    $action
                );
            } else {
                // Chua dang nhap: luu tam gio hang trong Session.
                $this->mutateGuestCart(
                    $id,
                    (int) ($quantity ?? 1),
                    $action
                );
            }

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
    // 7. XU LY GIO HANG KHACH VANG LAI (SESSION)
    // ==========================================

    private function mutateGuestCart(
        int $productId,
        int $quantity,
        string $action
    ): void {
        if (
            !isset($_SESSION[self::GUEST_CART_KEY])
            || !is_array($_SESSION[self::GUEST_CART_KEY])
        ) {
            $_SESSION[self::GUEST_CART_KEY] = [];
        }

        $cart = $_SESSION[self::GUEST_CART_KEY];

        if ($action === 'remove') {
            unset($cart[$productId]);
            $_SESSION[self::GUEST_CART_KEY] = $cart;
            return;
        }

        $product = $this->product->findActive($productId);
        if (!is_array($product)) {
            throw new DomainException(
                'Sản phẩm không tồn tại hoặc không khả dụng.'
            );
        }

        $stock = (int) ($product['stock'] ?? 0);
        if ($stock <= 0) {
            throw new DomainException(
                'Sản phẩm hiện đã hết hàng.'
            );
        }

        $currentQty = (int) ($cart[$productId]['quantity'] ?? 0);

        if ($action === 'update' && $currentQty === 0) {
            throw new DomainException(
                'Sản phẩm không có trong giỏ của bạn.'
            );
        }

        $nextQty = $action === 'add'
            ? $currentQty + $quantity
            : $quantity;

        if ($nextQty < 1 || $nextQty > 1000000) {
            throw new DomainException(
                'Số lượng sản phẩm vượt giới hạn.'
            );
        }

        if ($nextQty > $stock) {
            throw new DomainException(
                'Số lượng yêu cầu vượt tồn kho hiện tại.'
            );
        }

        $cart[$productId] = [
            'product_id' => $productId,
            'id' => $productId,
            'name' => (string) ($product['name'] ?? 'Sản phẩm'),
            'price' => (string) ($product['price'] ?? '0'),
            'image_url' => (string) ($product['image_url'] ?? ''),
            'category_name' => (string) ($product['category_name'] ?? ''),
            'category_slug' => (string) ($product['category_slug'] ?? ''),
            'quantity' => $nextQty,
            'stock' => $stock,
            'available' => true,
        ];

        $_SESSION[self::GUEST_CART_KEY] = $cart;
    }

    // ==========================================
    // 8. HIEN THI DU LIEU GIO HANG
    // ==========================================

    private function page(
        ?string $error = null
    ): ResponseInterface {

        $userId = Auth::userId();

        // CHUA DANG NHAP:
        // Hien thi danh sach tam tu Session (cho phep xem, van yeu cau dang nhap khi thanh toan).
        if ($userId === null) {
            $guestItems = (
                isset($_SESSION[self::GUEST_CART_KEY])
                && is_array($_SESSION[self::GUEST_CART_KEY])
            )
                ? array_values($_SESSION[self::GUEST_CART_KEY])
                : [];

            $summary = CartService::summary($guestItems);

            return Http::view(
                'cart/index',
                [
                    'pageTitle' => 'Giỏ hàng - CT TECH STORE',
                    'items' => $guestItems,
                    'total' => $summary['total'],
                    'error' => $error,
                    'canCheckout' => false,
                    'isLoggedIn' => false,
                ],
                $error !== null ? 422 : 200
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