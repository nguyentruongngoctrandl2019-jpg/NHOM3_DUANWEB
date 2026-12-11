<?php

namespace App\Controllers;

use App\Models\AdminManagement;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Http;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class AdminManagementController
{
    public function __construct(
        private AdminManagement $admin
    ) {
    }

    // Kiem tra quyen
    private function authorize(string $permission): ?ResponseInterface
    {
        if (Auth::userId() === null) {
            return Http::redirect('/login');
        }

        if (!Auth::can($permission)) {
            return Http::error(403, 'Bạn không có quyền truy cập.');
        }

        return null;
    }

    // Lay du lieu POST
    private function postData(ServerRequestInterface $request): array
    {
        $data = $request->getParsedBody();

        return is_array($data) ? $data : [];
    }

    // =========================
    // DASHBOARD
    // =========================
    public function dashboard(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize('dashboard.view');

        if ($denied) {
            return $denied;
        }

        return Http::view('admin/dashboard', [
            'pageTitle' => 'Tổng quan quản trị',
            'stats' => $this->admin->dashboard()
        ]);
    }

    // =========================
    // DANH MUC
    // =========================
    public function categories(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize('categories.manage');

        if ($denied) {
            return $denied;
        }

        return Http::view('admin/categories/index', [
            'pageTitle' => 'Quản lý danh mục',
            'categories' => $this->admin->categories()
        ]);
    }

    public function saveCategory(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize('categories.manage');

        if ($denied) {
            return $denied;
        }

        $data = $this->postData($request);

        $name = trim((string) ($data['name'] ?? ''));
        $slug = trim((string) ($data['slug'] ?? ''));
        $id = isset($data['id']) && $data['id'] !== ''
            ? (int) $data['id']
            : null;

        if (!Csrf::verify($data['_csrf'] ?? null)) {
            return Http::error(403, 'CSRF không hợp lệ.');
        }

        try {
            $this->admin->saveCategory($name, $slug, $id);
            return Http::redirect('/admin/categories');
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            return Http::error(422, 'Không thể lưu danh mục. Kiểm tra tên và đường dẫn có bị trùng không.');
        }
    }

    public function deleteCategory(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize('categories.manage');

        if ($denied) {
            return $denied;
        }

        $data = $this->postData($request);

        if (!Csrf::verify($data['_csrf'] ?? null)) {
            return Http::error(403, 'CSRF không hợp lệ.');
        }

        $id = (int) ($params['id'] ?? 0);

        try {
            $this->admin->deleteCategory($id);
            return Http::redirect('/admin/categories');
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            return Http::error(422, $e->getMessage());
        }
    }

    // =========================
    // KHO HANG
    // =========================
    public function inventory(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize('inventory.manage');

        if ($denied) {
            return $denied;
        }

        return Http::view('admin/inventory/index', [
            'pageTitle' => 'Quản lý kho hàng',
            'inventory' => $this->admin->inventory()
        ]);
    }

    public function updateStock(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize('inventory.manage');

        if ($denied) {
            return $denied;
        }

        $data = $this->postData($request);

        if (!Csrf::verify($data['_csrf'] ?? null)) {
            return Http::error(403, 'CSRF không hợp lệ.');
        }

        $productId = (int) ($params['id'] ?? 0);
        $quantity = filter_var(
            $data['quantity'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($productId <= 0 || $quantity === false || $quantity < 0) {
            return Http::error(422, 'Dữ liệu tồn kho không hợp lệ.');
        }

        try {
            $this->admin->updateStock(
                $productId,
                $quantity,
                (int) Auth::userId(),
                trim((string) ($data['reason'] ?? 'Điều chỉnh tồn kho'))
            );

            return Http::redirect('/admin/inventory');

        } catch (\Throwable $e) {
            error_log($e->getMessage());
            return Http::error(422, 'Không thể cập nhật tồn kho.');
        }
    }

    // =========================
    // NGUOI DUNG
    // =========================
    public function users(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize('users.manage');

        if ($denied) {
            return $denied;
        }

        return Http::view('admin/users/index', [
            'pageTitle' => 'Quản lý người dùng',
            'users' => $this->admin->users()
        ]);
    }

    public function lockUser(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize('users.manage');

        if ($denied) {
            return $denied;
        }

        $data = $this->postData($request);

        if (!Csrf::verify($data['_csrf'] ?? null)) {
            return Http::error(403, 'CSRF không hợp lệ.');
        }

        $id = (int) ($params['id'] ?? 0);
        $locked = ($data['locked'] ?? '') === '1';

        if ($id <= 0 || $id === (int) Auth::userId()) {
            return Http::error(422, 'Không thể khóa tài khoản hiện tại.');
        }

        $this->admin->setUserLock($id, $locked);

        return Http::redirect('/admin/users');
    }
}
