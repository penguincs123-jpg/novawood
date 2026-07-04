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

$db = \App\Core\Database::getInstance();
$products = $db->fetchAll("SELECT id, name, slug, category_id, brand_id, thumbnail, is_active FROM products");
echo "=== Products List ===" . PHP_EOL;
print_r($products);

foreach ($products as $p) {
    try {
        echo "Testing product: " . $p['name'] . " (slug: " . $p['slug'] . ")..." . PHP_EOL;
        
        // Let's call ProductController::show logic for this product
        $productModel = new \App\Models\ProductModel();
        $product = $productModel->findBySlug($p['slug']);
        if (!$product) {
            echo "  Error: findBySlug failed to find product" . PHP_EOL;
            continue;
        }
        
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
        
        echo "  PASS controller logic" . PHP_EOL;
        
    } catch (\Throwable $e) {
        echo "  FAIL: " . $e->getMessage() . PHP_EOL;
    }
}
echo "Done!" . PHP_EOL;
