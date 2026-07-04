<?php
define('BASE_PATH', 'c:/xampp/htdocs/Nova-wood');
define('APP_PATH',  BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('VIEW_PATH',  APP_PATH  . '/Views');

require_once BASE_PATH . '/app/Core/Autoloader.php';
\App\Core\Autoloader::register();
require_once APP_PATH . '/Helpers/helpers.php';
\App\Core\Config::load(BASE_PATH . '/.env');

// Start output buffering
ob_start();
session_start();

$app = new \App\Core\Application(BASE_PATH);
$app->boot();

$db = \App\Core\Database::getInstance();
$productModel = new \App\Models\ProductModel();

// Set dummy session user
$_SESSION['user'] = [
    'id' => 1,
    'first_name' => 'Test',
    'last_name' => 'User',
    'email' => 'customer@example.com',
    'role_id' => 3
];
$session = $app->make('session');

// Check both products
$products = $db->fetchAll("SELECT id, name, slug, category_id FROM products");

foreach ($products as $p) {
    try {
        echo "Testing view rendering for: " . $p['name'] . PHP_EOL;
        
        $product = $productModel->findBySlug($p['slug']);
        $images = $productModel->getImages((int) $product['id']);
        $reviews = $db->fetchAll(
            "SELECT r.*, u.first_name, u.last_name
             FROM `reviews` r
             JOIN `users` u ON u.id = r.user_id
             WHERE r.product_id = ? AND r.is_approved = 1
             ORDER BY r.created_at DESC",
            [$product['id']]
        );
        $related = $productModel->getRelated((int) $product['category_id'], (int) $product['id'], 4);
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

        $currentUrl = '/products/' . $product['slug'];
        
        // Render
        extract([
            'title' => $product['name'],
            'product' => $product,
            'images' => $images,
            'reviews' => $reviews,
            'related' => $related,
            'frequentlyBought' => $frequentlyBought,
            'session' => $session,
            'currentUrl' => $currentUrl
        ]);
        
        ob_clean();
        require VIEW_PATH . '/frontend/products/show.php';
        echo "  PASS render" . PHP_EOL;
        
    } catch (\Throwable $e) {
        echo "  FAIL render: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine() . PHP_EOL;
    }
}
ob_end_clean();
