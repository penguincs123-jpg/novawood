<?php
/**
 * Nova Wood - Application Entry Point
 * 
 * All requests are routed through this file via Apache mod_rewrite.
 * Initializes the application and dispatches the request.
 */

declare(strict_types=1);

// -------------------------------------------------------
// Define base paths
// -------------------------------------------------------
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH',  BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('VIEW_PATH',  APP_PATH  . '/Views');

// -------------------------------------------------------
// Autoloader
// -------------------------------------------------------
require_once BASE_PATH . '/app/Core/Autoloader.php';
\App\Core\Autoloader::register();

// Load global helpers
require_once APP_PATH . '/Helpers/helpers.php';

// -------------------------------------------------------
// Bootstrap the application
// -------------------------------------------------------
$app = require_once APP_PATH . '/Core/App.php';
$app->run();
