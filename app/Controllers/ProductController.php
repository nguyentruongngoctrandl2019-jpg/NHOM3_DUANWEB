<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\{Category, Product};
use App\Support\{Http, Input};
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\{ResponseInterface, ServerRequestInterface};

final class ProductController
{
    public function __construct(
        private Product $products,
        private Category $categories
    ) {
    }

    public function index(ServerRequestInterface $request, array$params): ResponseInterface
    {
        $query =$request->getQueryParams();

        // Trả danh sách sản phẩm gợi ý cho ô tìm kiếm trên header.
        if (($query['suggest'] ?? null) === '1') {
            $category = Input::text($query, 'category');
            $keyword = mb_substr(Input::text($query, 'q'), 0, 100, 'UTF-8');

            $products =$this->products->suggestions($category,$keyword);

            return new Response(
                200,
                ['Content-Type' => 'application/json; charset=UTF-8'],
                json_encode(
                    ['products' => $products],
                    JSON_UNESCAPED_UNICODE
                    | JSON_INVALID_UTF8_SUBSTITUTE
                    | JSON_THROW_ON_ERROR
                )
            );
        }

        $categories =$this->categories->all();

        $categoryKey = Input::text($query, 'category');
        $categoryId = Input::positive($query['category'] ?? null);
        $categorySlug =$categoryKey;

        foreach ($categories as$category) {
            if ($category['slug'] ===$categoryKey || (int) $category['id'] ===$categoryId) {
                $categorySlug =$category['slug'];
                break;
            }
        }

        $search = Input::text($query, 'search');

        if ($search === '') {
            $search = Input::text($query, 'q');
        }

        $search = mb_substr($search, 0, 100);

        $filters = [
            'q' => $search,
            'category' => $categorySlug !== '' ?$categorySlug : null,
            'page' => Input::positive($query['page'] ?? null) ?? 1,
        ];

        $data = $this->products->search($filters);

        $totalProductsCount = (int) ($data['total']
            ?? $data['totalCount']
            ?? $data['count']
            ?? (isset($data['products']) && is_array($data['products']) ? count($data['products']) : 0)
        );

        return Http::view('catalog/index', $data + [
            'categories' => $categories,
            'filters' => $filters,
            'category' => $categorySlug,
            'search' => $search,
            'totalProductsCount' => $totalProductsCount,
        ]);
    }

    public function show(ServerRequestInterface $request, array$params): ResponseInterface
    {
        $id = Input::positive($params['id'] ?? null);
        $product =$id === null ? null : $this->products->findActive($id);

        return $product === null
            ? Http::error(404, 'Không tìm thấy sản phẩm.')
            : Http::view('catalog/show', [
                'product' => $product,
                'title' => $product['name'],
            ]);
    }
}