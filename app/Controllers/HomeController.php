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
        $categories = $cache->remember('home_categories', 3600, function() use ($db) {
            return $db->fetchAll("SELECT * FROM `categories` WHERE `is_active` = 1 AND `is_featured` = 1 ORDER BY `sort_order` ASC LIMIT 6");
        });

        // 4. Fetch products
        $featuredProducts = $cache->remember('home_featured_products', 3600, function() {
            return $this->productModel->getFeatured(8);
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

        $this->view('frontend.home.index', [
            'title'            => 'Nova Wood - Premium Handcrafted Wood & Office Furniture',
            'sliders'          => $sliders,
            'banners'          => $banners,
            'categories'       => $categories,
            'featuredProducts' => $featuredProducts,
            'newArrivals'      => $newArrivals,
            'bestSellers'      => $bestSellers,
            'reviews'          => $reviews,
            'brands'           => $brands,
        ]);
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
