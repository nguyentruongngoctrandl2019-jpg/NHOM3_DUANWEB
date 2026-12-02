<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Product
{
    private const FROM = ' FROM products p
        JOIN categories c ON c.id = p.category_id AND c.deleted_at IS NULL
        LEFT JOIN inventory i ON i.product_id = p.id
        WHERE p.is_active = 1 AND p.deleted_at IS NULL';

    private const SELECT = 'SELECT p.*, c.name AS category_name,
        c.slug AS category_slug, COALESCE(i.quantity, 0) AS stock';

    public function __construct(private PDO $db)
    {
    }

    public function search(array $filters): array
    {
        $from = self::FROM;
        $params = [];

        if ($filters['q'] !== '') {
            $keyword = '%' . strtr($filters['q'], [
                '!' => '!!',
                '%' => '!%',
                '_' => '!_',
            ]) . '%';

            $from .= " AND (p.name LIKE ? ESCAPE '!' OR p.sku LIKE ? ESCAPE '!')";
            $params = [$keyword, $keyword];
        }

        if ($filters['category'] !== null) {
            $from .= ' AND c.slug = ?';
            $params[] = $filters['category'];
        }

        $count = $this->db->prepare('SELECT COUNT(*)' . $from);
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $limit = 12;
        $pages = max(1, (int) ceil($total / $limit));
        $page = min($filters['page'], $pages);
        $offset = ($page - 1) * $limit;

        $query = $this->db->prepare(
            self::SELECT . $from . " ORDER BY p.id LIMIT $limit OFFSET $offset"
        );
        $query->execute($params);

        return [
            'products' => array_map(self::image(...), $query->fetchAll()),
            'pagination' => compact('total', 'page', 'pages'),
        ];
    }

    public function suggestions(string $category, string $keyword): array
    {
        $sql = 'SELECT p.id, p.name, p.price, p.image_url, c.name AS category_name'
            . self::FROM
            . " AND p.image_url IS NOT NULL AND TRIM(p.image_url) <> ''";

        $params = [];

        if ($category !== '') {
            $sql .= ' AND c.slug = ?';
            $params[] = $category;
        }

        if ($keyword !== '') {
            $pattern = '%' . strtr($keyword, [
                '!' => '!!',
                '%' => '!%',
                '_' => '!_',
            ]) . '%';

            $sql .= " AND (p.name LIKE ? ESCAPE '!'"
                . " OR p.sku LIKE ? ESCAPE '!'"
                . " OR c.name LIKE ? ESCAPE '!')";

            array_push($params, $pattern, $pattern, $pattern);
        }

        $statement = $this->db->prepare($sql . ' ORDER BY p.id DESC');
        $statement->execute($params);

        $products = [];
        $seenNames = [];

        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            $name = trim((string) $row['name']);
            $image = trim((string) $row['image_url']);
            $nameKey = mb_strtolower(
                preg_replace('/\s+/u', ' ', $name) ?? $name,
                'UTF-8'
            );

            if (
                $nameKey === ''
                || isset($seenNames[$nameKey])
                || str_contains(strtolower($image), 'placeholder')
            ) {
                continue;
            }

            $seenNames[$nameKey] = true;
            $products[] = [
                'id' => (int) $row['id'],
                'name' => $name,
                'price' => (float) $row['price'],
                'image_url' => $image,
                'category_name' => $row['category_name'],
            ];

            if (count($products) === 20) {
                break;
            }
        }

        return $products;
    }

    public function findActive(int $id): ?array
    {
        $query = $this->db->prepare(self::SELECT . self::FROM . ' AND p.id = ?');
        $query->execute([$id]);
        $product = $query->fetch();

        return $product ? self::image($product) : null;
    }

    private static function image(array $product): array
    {
        if (!empty($product['image_url'])) {
            return $product;
        }

        $slug = $product['category_slug'];
        $image = in_array($slug, ['tivi', 'tu-lanh', 'may-giat', 'dieu-hoa', 'gia-dung'], true)
            ? $slug
            : 'placeholder';

        $product['image_url'] = '/assets/images/' . $image . '.webp';

        return $product;
    }
}