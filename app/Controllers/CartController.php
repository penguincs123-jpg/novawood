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
            $this->error('Invalid product or quantity.');
            return;
        }

        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if (!$product) {
            $this->error('Product not found.');
            return;
        }

        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $price = (float) ($product['sale_price'] ?: $product['price']);

        $this->cartModel->addItem((int) $cart['id'], $productId, $quantity, $price);

        $this->success('Product added to cart!');
    }

    public function update(Request $request, Response $response): void
    {
        $productId = (int) $request->post('product_id');
        $quantity  = (int) $request->post('quantity');

        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $this->cartModel->updateItem((int) $cart['id'], $productId, $quantity);

        $this->success('Cart updated successfully.');
    }

    public function remove(Request $request, Response $response): void
    {
        $productId = (int) $request->post('product_id');

        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $this->cartModel->removeItem((int) $cart['id'], $productId);

        $this->success('Item removed from cart.');
    }

    public function clear(Request $request, Response $response): void
    {
        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $this->cartModel->clearCart((int) $cart['id']);

        $this->success('Cart cleared.');
    }

    public function applyCoupon(Request $request, Response $response): void
    {
        $code = trim((string) $request->post('coupon_code'));

        if (empty($code)) {
            $this->error('Please enter a coupon code.');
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
            $this->error('Invalid or expired coupon code.');
            return;
        }

        // Verify limits
        if ($coupon['usage_limit'] !== null && $coupon['used_count'] >= $coupon['usage_limit']) {
            $this->error('This coupon has reached its usage limit.');
            return;
        }

        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $this->cartModel->applyCoupon((int) $cart['id'], (int) $coupon['id']);

        $this->success('Coupon applied successfully!');
    }

    public function count(Request $request, Response $response): void
    {
        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $count = $this->cartModel->getItemCount((int) $cart['id']);

        $this->success('Cart item count.', ['count' => $count]);
    }
}
