<?php
/**
 * Nova Wood - Shopping Cart Controller
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\CartModel;
use App\Models\ProductModel;

class CartController extends Controller
{
    private CartModel $cartModel;

    public function __construct()
    {
        parent::__construct();
        $this->cartModel = new CartModel();
    }

    public function index(Request $request, Response $response): void
    {
        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $cartWithItems = $this->cartModel->getCartWithItems((int) $cart['id']);

        $this->view('frontend.cart.index', [
            'title' => 'Shopping Cart — Nova Wood',
            'cart'  => $cartWithItems,
        ]);
    }

    public function add(Request $request, Response $response): void
    {
        $productId = (int) $request->post('product_id');
        $quantity  = (int) $request->post('quantity', 1);

        if ($productId <= 0 || $quantity <= 0) {
            $this->error(t('messages.error'));
            return;
        }

        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if (!$product) {
            $this->error(t('messages.error'));
            return;
        }

        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $price = (float) ($product['sale_price'] ?: $product['price']);

        $this->cartModel->addItem((int) $cart['id'], $productId, $quantity, $price);
        $count = $this->cartModel->getItemCount((int) $cart['id']);

        $this->success(t('messages.added_to_cart'), ['cart_count' => $count]);
    }

    public function update(Request $request, Response $response): void
    {
        $productId = (int) $request->post('product_id');
        $quantity  = (int) $request->post('quantity');

        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $this->cartModel->updateItem((int) $cart['id'], $productId, $quantity);
        $count = $this->cartModel->getItemCount((int) $cart['id']);

        $this->success(t('messages.cart_updated'), ['cart_count' => $count]);
    }

    public function remove(Request $request, Response $response): void
    {
        $productId = (int) $request->post('product_id');

        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $this->cartModel->removeItem((int) $cart['id'], $productId);
        $count = $this->cartModel->getItemCount((int) $cart['id']);

        $this->success(t('messages.item_removed'), ['cart_count' => $count]);
    }

    public function clear(Request $request, Response $response): void
    {
        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $this->cartModel->clearCart((int) $cart['id']);

        $this->success(t('messages.cart_cleared'), ['cart_count' => 0]);
    }

    public function applyCoupon(Request $request, Response $response): void
    {
        $code = trim((string) $request->post('coupon_code'));

        if (empty($code)) {
            $this->error(t('messages.error'));
            return;
        }

        $db = \App\Core\Database::getInstance();
        $coupon = $db->fetchOne(
            "SELECT * FROM `coupons`
             WHERE `code` = ? AND `is_active` = 1
             AND (starts_at IS NULL OR starts_at <= NOW())
             AND (expires_at IS NULL OR expires_at >= NOW())
             LIMIT 1",
             [$code]
        );

        if (!$coupon) {
            $this->error(t('messages.invalid_coupon'));
            return;
        }

        // Verify limits
        if ($coupon['usage_limit'] !== null && $coupon['used_count'] >= $coupon['usage_limit']) {
            $this->error(t('messages.invalid_coupon'));
            return;
        }

        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $this->cartModel->applyCoupon((int) $cart['id'], (int) $coupon['id']);

        $this->success(t('messages.coupon_applied'));
    }

    public function count(Request $request, Response $response): void
    {
        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $count = $this->cartModel->getItemCount((int) $cart['id']);

        $this->success('Cart item count.', ['count' => $count]);
    }
}
