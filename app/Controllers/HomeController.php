<?php
/**
 * Nova Wood - Home Controller
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\ProductModel;
use App\Services\AgentService;

class HomeController extends Controller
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
        $cache = new \App\Services\CacheService();

        // 1. Fetch active sliders
        $sliders = $cache->remember('home_sliders', 3600, function() use ($db) {
            return $db->fetchAll("SELECT * FROM `sliders` WHERE `is_active` = 1 ORDER BY `sort_order` ASC");
        });

        // 2. Fetch active banners for promo
        $banners = $cache->remember('home_banners', 3600, function() use ($db) {
            return $db->fetchAll("SELECT * FROM `banners` WHERE `is_active` = 1 ORDER BY `sort_order` ASC LIMIT 3");
        });

        // 3. Fetch featured categories
        $check = $db->fetchOne("SELECT `image` FROM `categories` WHERE `slug` = 'office-furniture' LIMIT 1");
        if (empty($check['image'])) {
            $db->query("UPDATE `categories` SET `image` = 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1200&auto=format&fit=crop' WHERE `slug` = 'office-furniture'");
            $db->query("UPDATE `categories` SET `image` = 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?q=80&w=1200&auto=format&fit=crop' WHERE `slug` = 'bedroom'");
            $db->query("UPDATE `categories` SET `image` = 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=1200&auto=format&fit=crop' WHERE `slug` = 'living-room'");
            $db->query("UPDATE `categories` SET `image` = 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=1200&auto=format&fit=crop' WHERE `slug` = 'kitchen'");
            $db->query("UPDATE `categories` SET `image` = 'https://images.unsplash.com/photo-1513694203232-719a280e022f?q=80&w=1200&auto=format&fit=crop' WHERE `slug` = 'doors'");
            $db->query("UPDATE `categories` SET `image` = 'https://images.unsplash.com/photo-1533090161767-e6ffed986c88?q=80&w=1200&auto=format&fit=crop' WHERE `slug` = 'wood-materials'");
            $cache->delete('home_categories');
        }

        $categories = $cache->remember('home_categories', 3600, function() use ($db) {
            return $db->fetchAll("
                SELECT c.*, COUNT(p.id) as product_count 
                FROM `categories` c 
                LEFT JOIN `products` p ON p.category_id = c.id AND p.deleted_at IS NULL AND p.is_active = 1
                WHERE c.`is_active` = 1 AND c.`is_featured` = 1 
                GROUP BY c.id 
                ORDER BY c.`sort_order` ASC 
                LIMIT 6
            ");
        });

        // 4. Fetch office furniture products (hero showcase)
        $officeProducts = $cache->remember('home_office_products', 3600, function() use ($db) {
            return $db->fetchAll("
                SELECT p.*, i.quantity AS stock_quantity,
                       c.name AS category_name, c.slug AS category_slug,
                       COALESCE(AVG(r.rating), 0) AS avg_rating
                FROM `products` p
                LEFT JOIN `categories` c ON c.id = p.category_id
                LEFT JOIN `inventory` i  ON i.product_id = p.id
                LEFT JOIN `reviews` r    ON r.product_id = p.id AND r.is_approved = 1
                WHERE c.slug = 'office-furniture'
                  AND p.is_active = 1 AND p.deleted_at IS NULL
                GROUP BY p.id
                ORDER BY p.is_featured DESC, p.is_best_seller DESC, p.created_at DESC
                LIMIT 8
            ");
        });

        // 5. Fetch products (featured tabs — office first)
        $featuredProducts = $cache->remember('home_featured_products', 3600, function() use ($db) {
            return $db->fetchAll("
                SELECT p.*, i.quantity AS stock_quantity,
                       c.name AS category_name, c.slug AS category_slug,
                       COALESCE(AVG(r.rating), 0) AS avg_rating
                FROM `products` p
                LEFT JOIN `categories` c ON c.id = p.category_id
                LEFT JOIN `inventory` i  ON i.product_id = p.id
                LEFT JOIN `reviews` r    ON r.product_id = p.id AND r.is_approved = 1
                WHERE p.is_featured = 1 AND p.is_active = 1 AND p.deleted_at IS NULL
                GROUP BY p.id
                ORDER BY (c.slug = 'office-furniture') DESC, p.is_best_seller DESC
                LIMIT 8
            ");
        });
        
        $newArrivals = $cache->remember('home_new_arrivals', 3600, function() {
            return $this->productModel->getNewArrivals(8);
        });
        
        $bestSellers = $cache->remember('home_best_sellers', 3600, function() {
            return $this->productModel->getBestSellers(8);
        });

        // 5. Fetch reviews
        $reviews = $cache->remember('home_reviews', 3600, function() use ($db) {
            return $db->fetchAll(
                "SELECT r.*, u.first_name, u.last_name, p.name as product_name
                 FROM `reviews` r
                 JOIN `users` u ON u.id = r.user_id
                 JOIN `products` p ON p.id = r.product_id
                 WHERE r.is_approved = 1
                 ORDER BY r.created_at DESC
                 LIMIT 6"
            );
        });

        // 6. Fetch brands
        $brands = $cache->remember('home_brands', 3600, function() use ($db) {
            return $db->fetchAll("SELECT * FROM `brands` WHERE `is_active` = 1 ORDER BY `sort_order` ASC LIMIT 6");
        });

        $data = [
            'has_markdown'     => true,
            'title'            => 'Nova Wood - Premium Office Furniture & Handcrafted Wood',
            'sliders'          => $sliders,
            'banners'          => $banners,
            'categories'       => $categories,
            'officeProducts'   => $officeProducts,
            'featuredProducts' => $featuredProducts,
            'newArrivals'      => $newArrivals,
            'bestSellers'      => $bestSellers,
            'reviews'          => $reviews,
            'brands'           => $brands,
        ];

        if (AgentService::wantsMarkdown()) {
            AgentService::sendMarkdown(AgentService::homeMarkdown($data));
        }

        $this->view('frontend.home.index', $data);
    }

    public function about(Request $request, Response $response): void
    {
        $this->view('frontend.home.about', [
            'title' => 'About Us — Nova Wood',
        ]);
    }

    public function terms(Request $request, Response $response): void
    {
        $this->view('frontend.home.terms', [
            'title'     => 'Terms & Conditions — Nova Wood',
            'meta_desc' => 'Read the terms and conditions for using Nova Wood services.',
        ]);
    }

    public function privacy(Request $request, Response $response): void
    {
        $this->view('frontend.home.privacy', [
            'title'     => 'Privacy Policy — Nova Wood',
            'meta_desc' => 'Learn how Nova Wood protects your personal data and privacy.',
        ]);
    }

    public function refundPolicy(Request $request, Response $response): void
    {
        $this->view('frontend.home.refund-policy', [
            'title'     => 'Returns & Refunds — Nova Wood',
            'meta_desc' => 'Nova Wood returns and refund policy details.',
        ]);
    }
}
