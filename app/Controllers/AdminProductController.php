<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\AdminProduct;
use App\Models\Category;
use App\Support\Auth;
use App\Support\Http;
use App\Support\Input;
use App\Support\Money;

use DomainException;
use InvalidArgumentException;
use OverflowException;
use PDOException;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;

final class AdminProductController
{
    public function __construct(
        private AdminProduct $products,
        private Category $categories
    ) {
    }

    /**
     * Kiểm tra quyền quản lý sản phẩm.
     */
    private function authorize(): ?ResponseInterface
    {
        if (Auth::userId() === null) {
            return Http::redirect('/login');
        }

        if (!Auth::can('products.manage')) {
            return Http::error(
                403,
                'Bạn không có quyền quản lý sản phẩm.'
            );
        }

        return null;
    }

    /**
     * Danh sách sản phẩm.
     */
    public function index(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize();

        if ($denied !== null) {
            return $denied;
        }

        $query = $request->getQueryParams();
        $keyword = $query['q'] ?? '';

        if (!is_string($keyword)) {
            return Http::error(
                400,
                'Từ khóa tìm kiếm không hợp lệ.'
            );
        }

        $keyword = trim($keyword);

        return Http::view(
            'admin/products/index',
            [
                'pageTitle' => 'Quản lý sản phẩm',
                'products' => $this->products->all($keyword),
                'keyword' => $keyword,
            ]
        );
    }

    /**
     * Hiển thị form thêm sản phẩm.
     */
    public function create(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize();

        if ($denied !== null) {
            return $denied;
        }

        if ($request->getMethod() === 'POST') {
            return $this->store($request, $params);
        }

        return $this->renderForm(null, []);
    }

    /**
     * Lưu sản phẩm mới.
     */
    public function store(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize();

        if ($denied !== null) {
            return $denied;
        }

        return $this->saveProduct($request, null, []);
    }

    /**
     * Hiển thị form chỉnh sửa sản phẩm.
     */
    public function edit(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize();

        if ($denied !== null) {
            return $denied;
        }

        if ($request->getMethod() === 'POST') {
            return $this->update($request, $params);
        }

        $id = $this->getId($params);

        if ($id === null) {
            return $this->notFound();
        }

        $product = $this->products->find($id);

        if ($product === null) {
            return $this->notFound();
        }

        return $this->renderForm($id, $product);
    }

    /**
     * Cập nhật sản phẩm.
     */
    public function update(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize();

        if ($denied !== null) {
            return $denied;
        }

        $id = $this->getId($params);

        if ($id === null) {
            return $this->notFound();
        }

        $product = $this->products->find($id);

        if ($product === null) {
            return $this->notFound();
        }

        return $this->saveProduct(
            $request,
            $id,
            $product
        );
    }

    /**
     * Ngừng kinh doanh sản phẩm.
     */
    public function disable(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize();

        if ($denied !== null) {
            return $denied;
        }

        $id = $this->getId($params);

        if (
            $id === null ||
            $this->products->find($id) === null
        ) {
            return $this->notFound();
        }

        $this->products->disable(
            $id,
            (int) Auth::userId()
        );

        return Http::redirect('/admin/products');
    }

    /**
     * Điều chỉnh tồn kho.
     */
    public function adjustStock(
        ServerRequestInterface $request,
        array $params = []
    ): ResponseInterface {
        $denied = $this->authorize();

        if ($denied !== null) {
            return $denied;
        }

        $id = $this->getId($params);

        if ($id === null) {
            return $this->notFound();
        }

        $product = $this->products->find($id);

        if ($product === null) {
            return $this->notFound();
        }

        $form = Input::form($request);

        $change = filter_var(
            $form['quantity_change'] ?? '',
            FILTER_VALIDATE_INT
        );

        try {
            if ($change === false || $change === 0) {
                throw new InvalidArgumentException(
                    'Số lượng điều chỉnh không hợp lệ.'
                );
            }

            $this->products->adjustStock(
                $id,
                $change,
                (int) Auth::userId()
            );

            return Http::redirect(
                '/admin/products/' . $id . '/edit'
            );
        } catch (
            DomainException |
            InvalidArgumentException |
            OverflowException $error
        ) {
            return $this->renderForm(
                $id,
                $this->products->find($id) ?? $product,
                $error->getMessage(),
                422
            );
        }
    }

    /**
     * Xử lý lưu sản phẩm.
     */
    private function saveProduct(
        ServerRequestInterface $request,
        ?int $id,
        array $product
    ): ResponseInterface {
        $form = Input::form($request);

        $fields = [
            'category_id',
            'sku',
            'name',
            'description',
            'price',
            'stock',
            'stock_expected',
            'warranty_months',
            'is_active',
        ];

        $data = [];

        foreach ($fields as $field) {
            if (array_key_exists($field, $form)) {
                $data[$field] = Input::text(
                    $form,
                    $field
                );
            }
        }

        $data['sku'] = strtoupper(
            trim($data['sku'] ?? '')
        );

        $data['name'] = trim(
            $data['name'] ?? ''
        );

        $data['description'] =
            $data['description'] ?? '';

        $data['price'] =
            $data['price'] ?? '';

        $data['warranty_months'] =
            $data['warranty_months']
            ?? $product['warranty_months']
            ?? 0;

        $data['is_active'] =
            $data['is_active'] ?? '0';

        if ($id === null) {
            $data['stock'] = $data['stock'] ?? '0';
        }

        try {
            // Kiểm tra danh mục.
            $categories = $this->categories->all();

            $categoryIds = array_map(
                'intval',
                array_column($categories, 'id')
            );

            $categoryId = Input::positive(
                $data['category_id'] ?? null
            );

            if (
                $categoryId === null ||
                !in_array($categoryId, $categoryIds, true)
            ) {
                throw new InvalidArgumentException(
                    'Danh mục sản phẩm không hợp lệ.'
                );
            }

            // Kiểm tra SKU.
            if (!preg_match(
                '/\A[A-Z0-9][A-Z0-9_-]{0,39}\z/',
                $data['sku']
            )) {
                throw new InvalidArgumentException(
                    'Mã SKU không hợp lệ.'
                );
            }

            // Kiểm tra tên.
            if (
                $data['name'] === '' ||
                preg_match(
                    '/\A.{1,160}\z/us',
                    $data['name']
                ) !== 1
            ) {
                throw new InvalidArgumentException(
                    'Tên sản phẩm phải từ 1 đến 160 ký tự.'
                );
            }

            // Kiểm tra mô tả.
            if (!preg_match(
                '/\A.{0,3000}\z/us',
                $data['description']
            )) {
                throw new InvalidArgumentException(
                    'Mô tả không được vượt quá 3000 ký tự.'
                );
            }

            // Chuẩn hóa giá tiền.
            $data['price'] = Money::toDecimal(
                Money::fromDecimal($data['price'])
            );

            // Kiểm tra trạng thái.
            if (!in_array(
                $data['is_active'],
                ['0', '1'],
                true
            )) {
                throw new InvalidArgumentException(
                    'Trạng thái sản phẩm không hợp lệ.'
                );
            }

            // Kiểm tra số lượng tồn kho.
            if (isset($data['stock'])) {
                $stock = filter_var(
                    $data['stock'],
                    FILTER_VALIDATE_INT,
                    [
                        'options' => [
                            'min_range' => 0,
                            'max_range' => 1000000,
                        ],
                    ]
                );

                if ($stock === false) {
                    throw new InvalidArgumentException(
                        'Số lượng tồn kho không hợp lệ.'
                    );
                }

                $data['stock'] = $stock;
            }

            // Không ghi đè tồn kho khi thiếu dữ liệu đối chiếu.
            if (
                $id !== null &&
                !isset($data['stock_expected'])
            ) {
                unset($data['stock']);
            }

            // Lưu dữ liệu.
            $this->products->save(
                $id,
                $data,
                (int) Auth::userId()
            );

            return Http::redirect('/admin/products');

        } catch (
            DomainException |
            InvalidArgumentException |
            OverflowException $error
        ) {
            return $this->renderForm(
                $id,
                array_replace($product, $data),
                $error->getMessage(),
                422,
                $data
            );

        } catch (PDOException $error) {
            if (
                (int) ($error->errorInfo[1] ?? 0) !== 1062
            ) {
                throw $error;
            }

            return $this->renderForm(
                $id,
                array_replace($product, $data),
                'Mã SKU đã tồn tại.',
                422,
                $data
            );
        }
    }

    /**
     * Hiển thị form thêm hoặc sửa.
     */
    private function renderForm(
        ?int $id,
        array $product,
        ?string $error = null,
        int $status = 200,
        array $old = []
    ): ResponseInterface {
        $categories = $this->categories->all();

        $base = __DIR__ . '/../Views/admin/products/';

        if (is_file($base . 'form.php')) {
            $view = 'admin/products/form';
        } else {
            $view = $id === null
                ? 'admin/products/create'
                : 'admin/products/edit';
        }

        return Http::view(
            $view,
            [
                'pageTitle' => $id === null
                    ? 'Thêm sản phẩm'
                    : 'Chỉnh sửa sản phẩm',

                'id' => $id,
                'product' => $product,
                'categories' => $categories,
                'old' => $old,
                'error' => $error,
            ],
            $status
        );
    }

    /**
     * Lấy ID sản phẩm.
     */
    private function getId(array $params): ?int
    {
        $id = filter_var(
            $params['id'] ?? '',
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                ],
            ]
        );

        return $id === false ? null : $id;
    }

    /**
     * Trả về lỗi 404.
     */
    private function notFound(): ResponseInterface
    {
        return Http::error(
            404,
            'Không tìm thấy sản phẩm.'
        );
    }
}
