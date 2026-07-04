<?php
/**
 * Nova Wood - REST API Routes
 *
 * JSON API endpoints for AJAX and future mobile/SPA integration.
 * All return JSON. JWT-ready for future auth.
 */

declare(strict_types=1);

$router->group(['prefix' => 'api/v1'], function ($router) {

    // Products
    $router->get('/products',           [\App\Controllers\Api\ProductApiController::class, 'index'],  'api.products');
    $router->get('/products/{id}',      [\App\Controllers\Api\ProductApiController::class, 'show'],   'api.products.show');
    $router->get('/products/search',    [\App\Controllers\Api\ProductApiController::class, 'search'], 'api.products.search');

    // Categories
    $router->get('/categories',         [\App\Controllers\Api\CategoryApiController::class, 'index'], 'api.categories');

    // Cart
    $router->get('/cart',               [\App\Controllers\Api\CartApiController::class, 'index'],     'api.cart');
    $router->post('/cart/add',          [\App\Controllers\Api\CartApiController::class, 'add'],       'api.cart.add');
    $router->post('/cart/update',       [\App\Controllers\Api\CartApiController::class, 'update'],    'api.cart.update');
    $router->post('/cart/remove',       [\App\Controllers\Api\CartApiController::class, 'remove'],    'api.cart.remove');

    // Orders (authenticated)
    $router->get('/orders',             [\App\Controllers\Api\OrderApiController::class, 'index'],    'api.orders');
    $router->get('/orders/{id}',        [\App\Controllers\Api\OrderApiController::class, 'show'],     'api.orders.show');

    // Dashboard stats (admin)
    $router->get('/stats/dashboard',    [\App\Controllers\Api\StatsApiController::class, 'dashboard'],'api.stats.dashboard');
    $router->get('/stats/chart/sales',  [\App\Controllers\Api\StatsApiController::class, 'salesChart'],'api.stats.sales');

});
