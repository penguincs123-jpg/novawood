<?php
/**
 * Nova Wood - Application Bootstrap
 *
 * Bootstraps the environment, configuration, database, session,
 * and dispatches the HTTP request through the router.
 */

declare(strict_types=1);

use App\Core\Application;
use App\Core\Config;
use App\Core\Database;
use App\Core\Session;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

// -------------------------------------------------------
// 1. Load environment configuration
// -------------------------------------------------------
Config::load(Config::resolveEnvFile(BASE_PATH));

// -------------------------------------------------------
// 2. Configure PHP environment
// -------------------------------------------------------
error_reporting(Config::get('APP_DEBUG', false) ? E_ALL : 0);
ini_set('display_errors', Config::get('APP_DEBUG', false) ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/php-error.log');
date_default_timezone_set(Config::get('APP_TIMEZONE', 'Africa/Cairo'));

// -------------------------------------------------------
// 3. Bootstrap Application (Service Container)
// -------------------------------------------------------
$app = new Application();

// Bind core services
$app->singleton('db',       fn() => Database::getInstance());
$app->singleton('session',  fn() => new Session());
$app->singleton('request',  fn() => new Request());
$app->singleton('response', fn() => new Response());
$app->singleton('router',   fn() => new Router($app));

// -------------------------------------------------------
// 4. Start Session & Initialize Language
// -------------------------------------------------------
$app->make('session')->start();

// Initialize translation system: session > cookie > default 'ar'
$sessionLocale = $app->make('session')->get('locale');
$cookieLocale  = $_COOKIE['nw_locale'] ?? null;
$activeLocale  = $sessionLocale ?? $cookieLocale ?? 'ar';
\App\Libraries\Lang::init($activeLocale);

// -------------------------------------------------------
// 5. Register Routes
// -------------------------------------------------------
$router = $app->make('router');
require_once APP_PATH . '/Routes/web.php';
require_once APP_PATH . '/Routes/admin.php';
require_once APP_PATH . '/Routes/api.php';

// -------------------------------------------------------
// 6. Dispatch Request
// -------------------------------------------------------
return $app;
