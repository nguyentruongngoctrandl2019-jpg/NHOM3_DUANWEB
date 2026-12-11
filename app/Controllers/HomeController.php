<?php

declare(strict_types=1);

namespace App\Controllers;

use PDO;
use Throwable;

final class HomeController
{
    public function __construct(
        private readonly PDO $pdo
    ) {}

    public function index(): void
    {
        $categories = [];
        $products = [];
        $totalProductsCount = 0;

        try {
            // 1. Lấy danh sách danh mục từ DB
            $catStmt = $this->pdo->query("
                SELECT id, slug, name
                FROM categories
                ORDER BY id ASC
            ");
            if ($catStmt !== false) {
                $categories = $catStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            }

            // 2. Lấy danh sách sản phẩm kèm danh mục từ DB
            $prodStmt = $this->pdo->query("
                SELECT
                    p.id,
                    p.name,
                    p.price,
                    p.badge,
                    p.spec,
                    p.image,
                    p.category_id,
                    c.slug AS category_slug,
                    c.name AS category_label
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                ORDER BY p.id DESC
            ");
            if ($prodStmt !== false) {
                $products = $prodStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            }

            // 3. Tổng số sản phẩm trong DB
            $totalProductsCount = (int) ($this->pdo
                ->query("SELECT COUNT(*) FROM products")
                ->fetchColumn() ?? count($products));
        } catch (Throwable) {
            // Giữ mảng rỗng để view vẫn render an toàn nếu DB lỗi tạm thời
        }

        // Chuẩn hóa dữ liệu danh mục cho JS
        $categoriesForJs = array_map(static function (array $c): array {
            $slug = trim((string) ($c['slug'] ?? ''));
            $id = (string) ($c['id'] ?? '');

            return [
                'id'      => $slug !== '' ? $slug : $id,
                'name'    => (string) ($c['name'] ?? 'Danh mục'),
                'subcats' => ['Hàng mới về', 'Giá tốt mỗi ngày', 'Bán chạy nhất'],
                'promo'   => 'Sản phẩm chính hãng tại CT Tech Store, bảo hành rõ ràng.',
            ];
        }, $categories);

        array_unshift($categoriesForJs, [
            'id'      => 'all',
            'name'    => 'Tất cả sản phẩm',
            'subcats' => ['Hàng mới về', 'Giá tốt mỗi ngày', 'Bán chạy nhất'],
            'promo'   => 'Tổng hợp đầy đủ thiết bị công nghệ chính hãng tại CT Tech Store.',
        ]);

        // Chuẩn hóa dữ liệu sản phẩm cho JS
        $productsForJs = array_map(function (array $p): array {
            $id = (int) ($p['id'] ?? 0);
            $categorySlug = trim((string) ($p['category_slug'] ?? ''));
            $categoryId = (string) ($p['category_id'] ?? '');
            $badge = trim((string) ($p['badge'] ?? ''));

            return [
                'id'            => $id,
                'name'          => (string) ($p['name'] ?? ''),
                'category'      => $categorySlug !== '' ? $categorySlug : $categoryId,
                'categoryLabel' => (string) ($p['category_label'] ?? 'Công nghệ'),
                'price'         => max(0, (int) round((float) ($p['price'] ?? 0))),
                'badge'         => $badge !== '' ? $badge : 'Chính hãng',
                'spec'          => (string) ($p['spec'] ?? ''),
                'image'         => $this->normalizeImageUrl((string) ($p['image'] ?? '')),
                'url'           => '/products/' . $id,
            ];
        }, $products);

        $initialQuery = trim((string) ($_GET['q'] ?? ''));
        $initialCategory = trim((string) ($_GET['category'] ?? 'all'));

        $viewPath = dirname(__DIR__, 2) . '/views/home.php';
        if (!is_file($viewPath)) {
            $viewPath = dirname(__DIR__) . '/Views/home.php';
        }

        require $viewPath;
    }

    private function normalizeImageUrl(string $image): string
    {
        $image = trim($image);
        if ($image === '') {
            return '';
        }

        if (preg_match('~^https?://~i', $image) === 1 || str_starts_with($image, '/')) {
            return $image;
        }

        return str_contains($image, '/')
            ? '/' . $image
            : '/assets/images/' . $image;
    }
}