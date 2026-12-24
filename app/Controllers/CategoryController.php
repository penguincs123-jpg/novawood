<?php
/**
 * Nova Wood - Category Controller
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\ProductModel;
use App\Services\AgentService;

class CategoryController extends Controller
{
    private ProductModel $productModel;

    public function __construct()
    {
        parent::__construct();
        $this->productModel = new ProductModel();
    }

    public function show(Request $request, Response $response, array $params): void
    {
        $slug = $params['slug'] ?? '';
        $db   = \App\Core\Database::getInstance();

        // 1. Fetch category details
        $category = $db->fetchOne(
            "SELECT * FROM `categories` WHERE `slug` = ? AND `is_active` = 1 LIMIT 1",
            [$slug]
        );

        if (!$category) {
            abort(404, 'Category not found.');
        }

        // 2. Collect filter values from request query
        $filters = [
            'brand_id'  => $request->get('brand'),
            'min_price' => $request->get('min_price'),
            'max_price' => $request->get('max_price'),
            'wood_type' => $request->get('wood_type'),
            'material'  => $request->get('material'),
            'in_stock'  => (bool) $request->get('in_stock', false),
        ];

        $sort = $request->get('sort', 'created_at DESC');
        $page = (int) $request->get('page', 1);

        // 3. Fetch products inside this category with filters
        $productsResult = $this->productModel->getByCategory(
            (int) $category['id'],
            $filters,
            $sort,
            $page,
            16
        );

        // 4. Fetch brands in DB for filter options
        $brands = $db->fetchAll(
            "SELECT id, name FROM `brands` WHERE `is_active` = 1 ORDER BY `name` ASC"
        );

        // 5. Fetch unique wood types and materials for filters
        $woodTypes = $db->fetchAll(
            "SELECT DISTINCT `wood_type` FROM `products` WHERE `category_id` = ? AND `wood_type` IS NOT NULL AND `wood_type` != ''",
            [$category['id']]
        );

        $materials = $db->fetchAll(
            "SELECT DISTINCT `material` FROM `products` WHERE `category_id` = ? AND `material` IS NOT NULL AND `material` != ''",
            [$category['id']]
        );

        // Calculate current active pagination info
        $pagination = $this->paginate($productsResult['total'], 16, $page);

        if (AgentService::wantsMarkdown()) {
            AgentService::sendMarkdown(AgentService::listMarkdown($category['name'], $productsResult['data'], $pagination));
        }

        $this->view('frontend.products.category', [
            'has_markdown' => true,
            'title'      => e($category['name']) . ' Collection — Nova Wood',
            'category'   => $category,
            'products'   => $productsResult['data'],
            'total'      => $productsResult['total'],
            'brands'     => $brands,
            'woodTypes'  => $woodTypes,
            'materials'  => $materials,
            'filters'    => $filters,
            'sort'       => $sort,
            'pagination' => $pagination,
        ]);
    }
}
