<?php
/**
 * Nova Wood - Admin Panel Routes
 *
 * All routes prefixed with /admin and protected by AdminMiddleware.
 */

declare(strict_types=1);

use App\Controllers\Admin;
use App\Middlewares\AdminMiddleware;

// -------------------------------------------------------
// Admin Auth Routes — OUTSIDE middleware (must be accessible without login)
// -------------------------------------------------------
$router->get('/admin/login',  [\App\Controllers\Admin\AdminAuthController::class, 'loginForm'], 'admin.login');
$router->post('/admin/login', [\App\Controllers\Admin\AdminAuthController::class, 'login'],     'admin.login.post');
$router->get('/admin/logout', [\App\Controllers\Admin\AdminAuthController::class, 'logout'],    'admin.logout');

// -------------------------------------------------------
// Admin Protected Routes — require AdminMiddleware
// -------------------------------------------------------
$router->group(['prefix' => 'admin', 'middleware' => AdminMiddleware::class], function ($router) {

    // Dashboard
    $router->get('/',          [\App\Controllers\Admin\DashboardController::class, 'index'], 'admin.dashboard');
    $router->get('/dashboard', [\App\Controllers\Admin\DashboardController::class, 'index'], 'admin.dashboard.alt');

    // -------------------------------------------------------
    // Products
    // -------------------------------------------------------
    $router->get('/products',              [\App\Controllers\Admin\ProductController::class, 'index'],   'admin.products');
    $router->get('/products/create',       [\App\Controllers\Admin\ProductController::class, 'create'],  'admin.products.create');
    $router->post('/products',             [\App\Controllers\Admin\ProductController::class, 'store'],   'admin.products.store');
    $router->get('/products/{id}/edit',    [\App\Controllers\Admin\ProductController::class, 'edit'],    'admin.products.edit');
    $router->post('/products/{id}',        [\App\Controllers\Admin\ProductController::class, 'update'],  'admin.products.update');
    $router->post('/products/{id}/delete', [\App\Controllers\Admin\ProductController::class, 'delete'],  'admin.products.delete');
    $router->post('/products/{id}/toggle', [\App\Controllers\Admin\ProductController::class, 'toggle'],  'admin.products.toggle');

    // -------------------------------------------------------
    // Categories
    // -------------------------------------------------------
    $router->get('/categories',              [\App\Controllers\Admin\CategoryController::class, 'index'],  'admin.categories');
    $router->get('/categories/create',       [\App\Controllers\Admin\CategoryController::class, 'create'], 'admin.categories.create');
    $router->post('/categories',             [\App\Controllers\Admin\CategoryController::class, 'store'],  'admin.categories.store');
    $router->get('/categories/{id}/edit',    [\App\Controllers\Admin\CategoryController::class, 'edit'],   'admin.categories.edit');
    $router->post('/categories/{id}',        [\App\Controllers\Admin\CategoryController::class, 'update'], 'admin.categories.update');
    $router->post('/categories/{id}/delete', [\App\Controllers\Admin\CategoryController::class, 'delete'], 'admin.categories.delete');

    // -------------------------------------------------------
    // Brands
    // -------------------------------------------------------
    $router->get('/brands',              [\App\Controllers\Admin\BrandController::class, 'index'],  'admin.brands');
    $router->post('/brands',             [\App\Controllers\Admin\BrandController::class, 'store'],  'admin.brands.store');
    $router->get('/brands/{id}/edit',    [\App\Controllers\Admin\BrandController::class, 'edit'],   'admin.brands.edit');
    $router->post('/brands/{id}',        [\App\Controllers\Admin\BrandController::class, 'update'], 'admin.brands.update');
    $router->post('/brands/{id}/delete', [\App\Controllers\Admin\BrandController::class, 'delete'], 'admin.brands.delete');

    // -------------------------------------------------------
    // Suppliers
    // -------------------------------------------------------
    $router->get('/suppliers',              [\App\Controllers\Admin\SupplierController::class, 'index'],   'admin.suppliers');
    $router->get('/suppliers/create',       [\App\Controllers\Admin\SupplierController::class, 'create'],  'admin.suppliers.create');
    $router->post('/suppliers',             [\App\Controllers\Admin\SupplierController::class, 'store'],   'admin.suppliers.store');
    $router->get('/suppliers/{id}/edit',    [\App\Controllers\Admin\SupplierController::class, 'edit'],    'admin.suppliers.edit');
    $router->post('/suppliers/{id}',        [\App\Controllers\Admin\SupplierController::class, 'update'],  'admin.suppliers.update');
    $router->post('/suppliers/{id}/delete', [\App\Controllers\Admin\SupplierController::class, 'delete'],  'admin.suppliers.delete');

    // -------------------------------------------------------
    // Orders
    // -------------------------------------------------------
    $router->get('/orders',                    [\App\Controllers\Admin\OrderController::class, 'index'],         'admin.orders');
    $router->get('/orders/{id}',               [\App\Controllers\Admin\OrderController::class, 'show'],          'admin.orders.show');
    $router->post('/orders/{id}/status',       [\App\Controllers\Admin\OrderController::class, 'updateStatus'],  'admin.orders.status');
    $router->get('/orders/{id}/invoice',       [\App\Controllers\Admin\OrderController::class, 'invoice'],       'admin.orders.invoice');

    // -------------------------------------------------------
    // Customers / Users
    // -------------------------------------------------------
    $router->get('/customers',              [\App\Controllers\Admin\CustomerController::class, 'index'],   'admin.customers');
    $router->get('/customers/{id}',         [\App\Controllers\Admin\CustomerController::class, 'show'],    'admin.customers.show');
    $router->post('/customers/{id}/toggle', [\App\Controllers\Admin\CustomerController::class, 'toggle'],  'admin.customers.toggle');
    $router->post('/customers/{id}/delete', [\App\Controllers\Admin\CustomerController::class, 'delete'],  'admin.customers.delete');

    // -------------------------------------------------------
    // Inventory
    // -------------------------------------------------------
    $router->get('/inventory',              [\App\Controllers\Admin\InventoryController::class, 'index'],   'admin.inventory');
    $router->post('/inventory/{id}',        [\App\Controllers\Admin\InventoryController::class, 'update'],  'admin.inventory.update');
    $router->get('/inventory/low-stock',    [\App\Controllers\Admin\InventoryController::class, 'lowStock'],'admin.inventory.low');

    // -------------------------------------------------------
    // Coupons
    // -------------------------------------------------------
    $router->get('/coupons',              [\App\Controllers\Admin\CouponController::class, 'index'],  'admin.coupons');
    $router->get('/coupons/create',       [\App\Controllers\Admin\CouponController::class, 'create'], 'admin.coupons.create');
    $router->post('/coupons',             [\App\Controllers\Admin\CouponController::class, 'store'],  'admin.coupons.store');
    $router->get('/coupons/{id}/edit',    [\App\Controllers\Admin\CouponController::class, 'edit'],   'admin.coupons.edit');
    $router->post('/coupons/{id}',        [\App\Controllers\Admin\CouponController::class, 'update'], 'admin.coupons.update');
    $router->post('/coupons/{id}/delete', [\App\Controllers\Admin\CouponController::class, 'delete'], 'admin.coupons.delete');

    // -------------------------------------------------------
    // Reviews
    // -------------------------------------------------------
    $router->get('/reviews',               [\App\Controllers\Admin\ReviewController::class, 'index'],   'admin.reviews');
    $router->post('/reviews/{id}/approve', [\App\Controllers\Admin\ReviewController::class, 'approve'], 'admin.reviews.approve');
    $router->post('/reviews/{id}/delete',  [\App\Controllers\Admin\ReviewController::class, 'delete'],  'admin.reviews.delete');

    // -------------------------------------------------------
    // Sliders
    // -------------------------------------------------------
    $router->get('/sliders',              [\App\Controllers\Admin\SliderController::class, 'index'],  'admin.sliders');
    $router->get('/sliders/create',       [\App\Controllers\Admin\SliderController::class, 'create'], 'admin.sliders.create');
    $router->post('/sliders',             [\App\Controllers\Admin\SliderController::class, 'store'],  'admin.sliders.store');
    $router->get('/sliders/{id}/edit',    [\App\Controllers\Admin\SliderController::class, 'edit'],   'admin.sliders.edit');
    $router->post('/sliders/{id}',        [\App\Controllers\Admin\SliderController::class, 'update'], 'admin.sliders.update');
    $router->post('/sliders/{id}/delete', [\App\Controllers\Admin\SliderController::class, 'delete'], 'admin.sliders.delete');

    // -------------------------------------------------------
    // Banners
    // -------------------------------------------------------
    $router->get('/banners',              [\App\Controllers\Admin\BannerController::class, 'index'],  'admin.banners');
    $router->post('/banners',             [\App\Controllers\Admin\BannerController::class, 'store'],  'admin.banners.store');
    $router->post('/banners/{id}/delete', [\App\Controllers\Admin\BannerController::class, 'delete'], 'admin.banners.delete');

    // -------------------------------------------------------
    // Contact Messages
    // -------------------------------------------------------
    $router->get('/messages',              [\App\Controllers\Admin\MessageController::class, 'index'],   'admin.messages');
    $router->get('/messages/{id}',         [\App\Controllers\Admin\MessageController::class, 'show'],    'admin.messages.show');
    $router->post('/messages/{id}/status', [\App\Controllers\Admin\MessageController::class, 'status'],  'admin.messages.status');
    $router->post('/messages/{id}/delete', [\App\Controllers\Admin\MessageController::class, 'delete'],  'admin.messages.delete');

    // -------------------------------------------------------
    // Newsletter Subscribers
    // -------------------------------------------------------
    $router->get('/newsletter',              [\App\Controllers\Admin\NewsletterController::class, 'index'],   'admin.newsletter');
    $router->post('/newsletter/{id}/delete', [\App\Controllers\Admin\NewsletterController::class, 'delete'],  'admin.newsletter.delete');
    $router->get('/newsletter/export',       [\App\Controllers\Admin\NewsletterController::class, 'export'],  'admin.newsletter.export');

    // -------------------------------------------------------
    // Activity Logs
    // -------------------------------------------------------
    $router->get('/activity',                [\App\Controllers\Admin\ActivityController::class, 'index'],     'admin.activity');

    // -------------------------------------------------------
    // Reports
    // -------------------------------------------------------
    $router->get('/reports/sales',        [\App\Controllers\Admin\ReportController::class, 'sales'],     'admin.reports.sales');
    $router->get('/reports/products',     [\App\Controllers\Admin\ReportController::class, 'products'],  'admin.reports.products');
    $router->get('/reports/customers',    [\App\Controllers\Admin\ReportController::class, 'customers'], 'admin.reports.customers');
    $router->get('/reports/inventory',    [\App\Controllers\Admin\ReportController::class, 'inventory'], 'admin.reports.inventory');

    // -------------------------------------------------------
    // Settings
    // -------------------------------------------------------
    $router->get('/settings',             [\App\Controllers\Admin\SettingController::class, 'index'],   'admin.settings');
    $router->post('/settings',            [\App\Controllers\Admin\SettingController::class, 'update'],  'admin.settings.update');

    // -------------------------------------------------------
    // Media / File Upload
    // -------------------------------------------------------
    $router->post('/upload',              [\App\Controllers\Admin\UploadController::class, 'upload'],   'admin.upload');
    $router->post('/upload/delete',       [\App\Controllers\Admin\UploadController::class, 'delete'],   'admin.upload.delete');

});
