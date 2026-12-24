<?php
/**
 * Nova Wood - Product Details Controller
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\ProductModel;
use App\Services\AgentService;

class ProductController extends Controller
{
    private ProductModel $productModel;

    public function __construct()
    {
        parent::__construct();
        $this->productModel = new ProductModel();
    }

    public function index(Request $request, Response $response): void
    {
        $db = \App\Core\Database::getInstance();
        
        $page = (int) $request->get('page', 1);
        $search = $request->get('q', '');

        // Fetch products lists (paginated)
        $where = ['p.is_active = 1', 'p.deleted_at IS NULL'];
        $params = [];

        if ($search) {
            $where[] = '(p.name LIKE ? OR p.short_description LIKE ?)';
            $like = "%{$search}%";
            $params[] = $like;
            $params[] = $like;
        }

        $whereStr = implode(' AND ', $where);
        
        $total = (int) $db->fetchColumn(
            "SELECT COUNT(*) FROM `products` p WHERE {$whereStr}",
            $params
        );

        $perPage = 16;
        $offset = ($page - 1) * $perPage;

        $params[] = $perPage;
        $params[] = $offset;

        $products = $db->fetchAll(
            "SELECT p.*, COALESCE(AVG(r.rating), 0) AS avg_rating, COUNT(r.id) AS review_count
             FROM `products` p
             LEFT JOIN `reviews` r ON r.product_id = p.id AND r.is_approved = 1
             WHERE {$whereStr}
             GROUP BY p.id
             ORDER BY p.created_at DESC
             LIMIT ? OFFSET ?",
            $params
        );

        $pagination = $this->paginate($total, $perPage, $page);

        if (AgentService::wantsMarkdown()) {
            AgentService::sendMarkdown(AgentService::listMarkdown('Nova Wood products', $products, $pagination));
        }

        $this->view('frontend.products.index', [
            'has_markdown' => true,
            'title' => 'Shop Luxury Furniture — Nova Wood',
            'products' => $products,
            'total' => $total,
            'pagination' => $pagination,
            'search' => $search,
        ]);
    }

    public function show(Request $request, Response $response, array $params): void
    {
        $slug = $params['slug'] ?? '';

        // 1. Fetch main product details
        $product = $this->productModel->findBySlug($slug);

        if (!$product) {
            abort(404, 'Product not found.');
        }

        // Increment Views for popularity stats
        $this->productModel->incrementViews((int) $product['id']);

        if (AgentService::wantsMarkdown()) {
            AgentService::sendMarkdown(AgentService::productMarkdown($product));
        }

        // 2. Fetch supplementary images gallery
        $images = $this->productModel->getImages((int) $product['id']);

        // 3. Fetch approved reviews
        $db = \App\Core\Database::getInstance();
        $reviews = $db->fetchAll(
            "SELECT r.*, u.first_name, u.last_name
             FROM `reviews` r
             JOIN `users` u ON u.id = r.user_id
             WHERE r.product_id = ? AND r.is_approved = 1
             ORDER BY r.created_at DESC",
            [$product['id']]
        );

        // 4. Fetch related products matching category
        $related = $this->productModel->getRelated((int) $product['category_id'], (int) $product['id'], 4);

        // 5. Frequently Bought Together (Products in similar sub-category, randomly queried)
        $frequentlyBought = $db->fetchAll(
            "SELECT p.*, COALESCE(AVG(r.rating), 0) AS avg_rating
             FROM `products` p
             LEFT JOIN `reviews` r ON r.product_id = p.id AND r.is_approved = 1
             WHERE p.category_id = ? AND p.id != ? AND p.is_active = 1 AND p.deleted_at IS NULL
             GROUP BY p.id
             ORDER BY RAND()
             LIMIT 2",
             [$product['category_id'], $product['id']]
        );

        $this->view('frontend.products.show', [
            'has_markdown'     => true,
            'title'            => e($product['name']) . ' — Nova Wood',
            'product'          => $product,
            'images'           => $images,
            'reviews'          => $reviews,
            'related'          => $related,
            'frequentlyBought' => $frequentlyBought,
        ]);
    }

    public function byBrand(Request $request, Response $response, array $params): void
    {
        $slug = $params['slug'] ?? '';
        $db = \App\Core\Database::getInstance();

        // 1. Fetch brand details
        $brand = $db->fetchOne("SELECT * FROM `brands` WHERE `slug` = ? AND `is_active` = 1 LIMIT 1", [$slug]);
        if (!$brand) {
            abort(404, 'Brand not found.');
        }

        // 2. Pagination setup
        $page = (int) $request->get('page', 1);
        if ($page < 1) $page = 1;
        $perPage = 16;
        $offset = ($page - 1) * $perPage;

        // 3. Count products in brand
        $total = (int) $db->fetchColumn(
            "SELECT COUNT(*) FROM `products` WHERE `brand_id` = ? AND `is_active` = 1 AND `deleted_at` IS NULL",
            [$brand['id']]
        );

        // 4. Fetch products
        $products = $db->fetchAll(
            "SELECT p.*, COALESCE(AVG(r.rating), 0) AS avg_rating
             FROM `products` p
             LEFT JOIN `reviews` r ON r.product_id = p.id AND r.is_approved = 1
             WHERE p.brand_id = ? AND p.is_active = 1 AND p.deleted_at IS NULL
             GROUP BY p.id
             ORDER BY p.created_at DESC
             LIMIT ? OFFSET ?",
            [$brand['id'], $perPage, $offset]
        );

        $pagination = $this->paginate($total, $perPage, $page);

        // 5. Render view with SEO metadata
        $this->view('frontend.products.brand', [
            'title'       => e($brand['name']) . ' Luxury Collection — Nova Wood',
            'meta_desc'   => e(truncate($brand['description'] ?? "Browse luxury woodwork items from {$brand['name']}.", 160)),
            'brand'       => $brand,
            'products'    => $products,
            'total'       => $total,
            'pagination'  => $pagination,
        ]);
    }
}
