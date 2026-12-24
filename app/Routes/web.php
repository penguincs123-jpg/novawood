<?php
/**
 * Nova Wood - Frontend Web Routes
 *
 * All customer-facing routes.
 */

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\ProductController;
use App\Controllers\CategoryController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\OrderController;
use App\Controllers\AuthController;
use App\Controllers\AccountController;
use App\Controllers\WishlistController;
use App\Controllers\ReviewController;
use App\Controllers\SearchController;
use App\Controllers\ContactController;
use App\Controllers\NewsletterController;
use App\Controllers\LangController;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\CsrfMiddleware;

// -------------------------------------------------------
// Public Routes
// -------------------------------------------------------

// Language Switcher
$router->post('/lang/switch', [LangController::class, 'switch'], 'lang.switch');

// Home
$router->get('/',               [HomeController::class, 'index'],    'home');
$router->get('/about',          [HomeController::class, 'about'],    'about');
$router->get('/contact',        [ContactController::class, 'index'], 'contact');
$router->post('/contact',       [ContactController::class, 'store'], 'contact.store');

// Static / Legal pages
$router->get('/terms',          [HomeController::class, 'terms'],       'terms');
$router->get('/privacy',        [HomeController::class, 'privacy'],     'privacy');
$router->get('/refund-policy',  [HomeController::class, 'refundPolicy'],'refund.policy');

// Newsletter
$router->post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'], 'newsletter.subscribe');

// Products
$router->get('/products',              [ProductController::class, 'index'],    'products');
$router->get('/products/{slug}',       [ProductController::class, 'show'],     'products.show');
$router->get('/category/{slug}',       [CategoryController::class, 'show'],    'category.show');
$router->get('/brand/{slug}',          [ProductController::class, 'byBrand'],  'products.brand');

// Search
$router->get('/search',                [SearchController::class, 'index'],     'search');
$router->get('/search/live',           [SearchController::class, 'live'],      'search.live');

// Cart (AJAX-enabled)
$router->get('/cart',                  [CartController::class, 'index'],       'cart');
$router->post('/cart/add',             [CartController::class, 'add'],         'cart.add');
$router->post('/cart/update',          [CartController::class, 'update'],      'cart.update');
$router->post('/cart/remove',          [CartController::class, 'remove'],      'cart.remove');
$router->post('/cart/clear',           [CartController::class, 'clear'],       'cart.clear');
$router->post('/cart/coupon',          [CartController::class, 'applyCoupon'], 'cart.coupon');
$router->get('/cart/count',            [CartController::class, 'count'],       'cart.count');

// Auth
$router->get('/login',                 [AuthController::class, 'loginForm'],   'login');
$router->post('/login',                [AuthController::class, 'login'],       'login.post');
$router->get('/register',              [AuthController::class, 'registerForm'],'register');
$router->post('/register',             [AuthController::class, 'register'],    'register.post');
$router->get('/logout',                [AuthController::class, 'logout'],      'logout');
$router->get('/verify-email/{token}',  [AuthController::class, 'verifyEmail'], 'verify.email');
$router->get('/resend-verification',   [AuthController::class, 'resendVerificationForm'], 'resend.verification');
$router->post('/resend-verification',  [AuthController::class, 'resendVerification'], 'resend.verification.post');
$router->get('/forgot-password',       [AuthController::class, 'forgotForm'],  'forgot.password');
$router->post('/forgot-password',      [AuthController::class, 'forgotPassword'],'forgot.password.post');
$router->get('/reset-password/{token}',[AuthController::class, 'resetForm'],  'reset.password');
$router->post('/reset-password',       [AuthController::class, 'resetPassword'],'reset.password.post');

// -------------------------------------------------------
// Authenticated Customer Routes
// -------------------------------------------------------

$router->group(['middleware' => AuthMiddleware::class, 'prefix' => 'account'], function ($router) {

    $router->get('/',              [\App\Controllers\AccountController::class, 'dashboard'],       'account');
    $router->get('/profile',       [\App\Controllers\AccountController::class, 'profile'],         'account.profile');
    $router->post('/profile',      [\App\Controllers\AccountController::class, 'updateProfile'],   'account.profile.update');
    $router->get('/password',      [\App\Controllers\AccountController::class, 'passwordForm'],    'account.password');
    $router->post('/password',     [\App\Controllers\AccountController::class, 'updatePassword'],  'account.password.update');
    $router->get('/orders',        [\App\Controllers\AccountController::class, 'orders'],          'account.orders');
    $router->get('/orders/{id}',   [\App\Controllers\AccountController::class, 'orderDetail'],     'account.orders.show');
    $router->get('/invoices/{id}', [\App\Controllers\AccountController::class, 'invoice'],         'account.invoice');
    $router->get('/addresses',     [\App\Controllers\AccountController::class, 'addresses'],       'account.addresses');
    $router->post('/addresses',    [\App\Controllers\AccountController::class, 'storeAddress'],    'account.addresses.store');
    $router->post('/addresses/{id}/delete', [\App\Controllers\AccountController::class, 'deleteAddress'], 'account.addresses.delete');
    $router->get('/notifications', [\App\Controllers\AccountController::class, 'notifications'],   'account.notifications');
    $router->post('/notifications/{id}/read', [\App\Controllers\AccountController::class, 'markRead'], 'account.notifications.read');

});

// Wishlist
$router->group(['middleware' => AuthMiddleware::class], function ($router) {
    $router->get('/wishlist',                [WishlistController::class, 'index'],   'wishlist');
    $router->post('/wishlist/add',           [WishlistController::class, 'add'],     'wishlist.add');
    $router->post('/wishlist/remove',        [WishlistController::class, 'remove'],  'wishlist.remove');
    $router->post('/wishlist/toggle',        [WishlistController::class, 'toggle'],  'wishlist.toggle');
});

// Reviews
$router->group(['middleware' => AuthMiddleware::class], function ($router) {
    $router->post('/reviews',                [ReviewController::class, 'store'],     'reviews.store');
});

// Compare (session-based, no auth needed)
$router->post('/compare/add',              [\App\Controllers\CompareController::class, 'add'],    'compare.add');
$router->post('/compare/remove',           [\App\Controllers\CompareController::class, 'remove'], 'compare.remove');
$router->post('/compare/clear',            [\App\Controllers\CompareController::class, 'clear'],  'compare.clear');
$router->get('/compare',                   [\App\Controllers\CompareController::class, 'index'],  'compare');

// Checkout
$router->get('/checkout',                  [CheckoutController::class, 'index'],    'checkout');
$router->post('/checkout/place-order',     [CheckoutController::class, 'placeOrder'],'checkout.place');
$router->get('/checkout/success/{order}',  [CheckoutController::class, 'orderSuccess'],  'checkout.success');
$router->get('/orders/{number}/track',     [OrderController::class, 'track'],       'orders.track');

// Sitemap & Robots
$router->get('/sitemap.xml',               [\App\Controllers\SeoController::class, 'sitemap'],  'sitemap');
$router->get('/robots.txt',                [\App\Controllers\SeoController::class, 'robots'],   'robots');
$router->get('/llms.txt',                  [\App\Controllers\SeoController::class, 'llms'],     'llms');
