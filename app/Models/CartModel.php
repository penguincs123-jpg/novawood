<?php
/**
 * Nova Wood - Cart Model
 */

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class CartModel extends Model
{
    protected string $table = 'carts';

    public function getOrCreateCart(?int $userId, string $sessionId): array
    {
        if ($userId) {
            $cart = $this->db->fetchOne(
                "SELECT * FROM `carts` WHERE `user_id` = ? LIMIT 1",
                [$userId]
            );
        } else {
            $cart = $this->db->fetchOne(
                "SELECT * FROM `carts` WHERE `session_id` = ? AND `user_id` IS NULL LIMIT 1",
                [$sessionId]
            );
        }

        if (!$cart) {
            $id   = $this->db->insert('carts', [
                'user_id'    => $userId,
                'session_id' => $sessionId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $cart = $this->db->fetchOne("SELECT * FROM `carts` WHERE `id` = ?", [$id]);

            if (!$cart) {
                throw new \RuntimeException("Failed to create or retrieve cart after insert (id={$id}).");
            }
        }

        return $cart;
    }

    /**
     * Get cart with all items, product details, and totals.
     */
    public function getCartWithItems(int $cartId): ?array
    {
        $cart = $this->db->fetchOne(
            "SELECT c.*, co.code AS coupon_code, co.type AS coupon_type, co.value AS coupon_value
             FROM `carts` c
             LEFT JOIN `coupons` co ON co.id = c.coupon_id
             WHERE c.id = ?",
            [$cartId]
        );

        if (!$cart) return null;

        $items = $this->db->fetchAll(
            "SELECT ci.*, p.name, p.slug, p.thumbnail, p.sku,
                    COALESCE(p.sale_price, p.price) AS current_price,
                    i.quantity AS stock_quantity
             FROM `cart_items` ci
             JOIN `products` p ON p.id = ci.product_id
             LEFT JOIN `inventory` i ON i.product_id = ci.product_id
             WHERE ci.cart_id = ?
             ORDER BY ci.created_at ASC",
            [$cartId]
        );

        // Calculate totals
        $subtotal = 0;
        foreach ($items as &$item) {
            $item['subtotal'] = $item['current_price'] * $item['quantity'];
            $subtotal += $item['subtotal'];
        }
        unset($item);

        $cart['items']     = $items;
        $cart['item_count']= array_sum(array_column($items, 'quantity'));

        $cart['subtotal']       = $subtotal;
        $cart['discount']       = 0;
        $cart['shipping']       = $subtotal > 500 ? 0 : 50;

        // Apply coupon
        if (!empty($cart['coupon_code'])) {
            $cart['discount'] = $this->calculateDiscount($subtotal, $cart['coupon_type'], $cart['coupon_value']);
        }

        $cart['grand_total'] = max(0, $subtotal - $cart['discount'] + $cart['shipping']);

        return $cart;
    }

    public function addItem(int $cartId, int $productId, int $quantity, float $price, array $options = []): void
    {
        $existing = $this->db->fetchOne(
            "SELECT * FROM `cart_items` WHERE `cart_id` = ? AND `product_id` = ?",
            [$cartId, $productId]
        );

        if ($existing) {
            $this->db->update('cart_items', [
                'quantity'   => $existing['quantity'] + $quantity,
                'updated_at' => date('Y-m-d H:i:s'),
            ], ['id' => $existing['id']]);
        } else {
            $this->db->insert('cart_items', [
                'cart_id'    => $cartId,
                'product_id' => $productId,
                'quantity'   => $quantity,
                'price'      => $price,
                'options'    => !empty($options) ? json_encode($options) : null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function updateItem(int $cartId, int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->removeItem($cartId, $productId);
            return;
        }
        $this->db->update('cart_items', ['quantity' => $quantity, 'updated_at' => date('Y-m-d H:i:s')],
            ['cart_id' => $cartId, 'product_id' => $productId]);
    }

    public function removeItem(int $cartId, int $productId): void
    {
        $this->db->delete('cart_items', ['cart_id' => $cartId, 'product_id' => $productId]);
    }

    public function clearCart(int $cartId): void
    {
        $this->db->query("DELETE FROM `cart_items` WHERE `cart_id` = ?", [$cartId]);
        $this->db->update('carts', ['coupon_id' => null, 'updated_at' => date('Y-m-d H:i:s')], ['id' => $cartId]);
    }

    public function applyCoupon(int $cartId, int $couponId): void
    {
        $this->db->update('carts', ['coupon_id' => $couponId, 'updated_at' => date('Y-m-d H:i:s')], ['id' => $cartId]);
    }

    public function removeCoupon(int $cartId): void
    {
        $this->db->update('carts', ['coupon_id' => null, 'updated_at' => date('Y-m-d H:i:s')], ['id' => $cartId]);
    }

    public function getItemCount(int $cartId): int
    {
        $result = $this->db->fetchColumn(
            "SELECT COALESCE(SUM(quantity), 0) FROM `cart_items` WHERE `cart_id` = ?",
            [$cartId]
        );
        return (int) $result;
    }

    /**
     * Merge a guest cart into a user's cart after login.
     */
    public function mergeGuestCart(string $sessionId, int $userId): void
    {
        $guestCart = $this->db->fetchOne(
            "SELECT * FROM `carts` WHERE `session_id` = ? AND `user_id` IS NULL LIMIT 1",
            [$sessionId]
        );

        if (!$guestCart) return;

        $userCart = $this->getOrCreateCart($userId, $sessionId);

        $guestItems = $this->db->fetchAll(
            "SELECT * FROM `cart_items` WHERE `cart_id` = ?",
            [$guestCart['id']]
        );

        foreach ($guestItems as $item) {
            $this->addItem($userCart['id'], $item['product_id'], $item['quantity'], $item['price']);
        }

        // Delete guest cart
        $this->db->query("DELETE FROM `cart_items` WHERE `cart_id` = ?", [$guestCart['id']]);
        $this->db->delete('carts', ['id' => $guestCart['id']]);
    }

    private function calculateDiscount(float $subtotal, string $type, float $value): float
    {
        return match ($type) {
            'percentage'   => $subtotal * ($value / 100),
            'fixed'        => min($value, $subtotal),
            'free_shipping'=> 0,
            default        => 0,
        };
    }
}
