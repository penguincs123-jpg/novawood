<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class WishlistController extends Controller
{
    public function index(Request $request, Response $response): void
    {
        $userId = $this->session->getUserId();
        $db = \App\Core\Database::getInstance();
        $items = $db->fetchAll(
            "SELECT w.*, p.name, p.slug, p.thumbnail, p.price, p.sale_price
             FROM `wishlists` w
             JOIN `products` p ON p.id = w.product_id
             WHERE w.user_id = ?
             ORDER BY w.created_at DESC",
            [$userId]
        );
        $this->view('frontend.wishlist.index', [
            'title' => 'My Wishlist — Nova Wood',
            'items' => $items,
        ]);
    }

    public function add(Request $request, Response $response): void
    {
        $productId = (int) $request->post('product_id');
        $userId    = $this->session->getUserId();
        if (!$productId) { $this->error('Invalid product.'); return; }
        $db = \App\Core\Database::getInstance();
        $existing = $db->fetchOne("SELECT id FROM `wishlists` WHERE user_id=? AND product_id=?", [$userId, $productId]);
        if (!$existing) {
            $db->insert('wishlists', ['user_id'=>$userId,'product_id'=>$productId,'created_at'=>date('Y-m-d H:i:s')]);
        }
        $this->success('Added to wishlist!');
    }

    public function remove(Request $request, Response $response): void
    {
        $productId = (int) $request->post('product_id');
        $userId    = $this->session->getUserId();
        $db = \App\Core\Database::getInstance();
        $db->delete('wishlists', ['user_id'=>$userId,'product_id'=>$productId]);
        $this->success('Removed from wishlist.');
    }

    public function toggle(Request $request, Response $response): void
    {
        $productId = (int) $request->post('product_id');
        $userId    = $this->session->getUserId();
        if (!$productId) { $this->error('Invalid product.'); return; }
        $db = \App\Core\Database::getInstance();
        $existing = $db->fetchOne("SELECT id FROM `wishlists` WHERE user_id=? AND product_id=?", [$userId, $productId]);
        if ($existing) {
            $db->delete('wishlists', ['id' => $existing['id']]);
            $this->success('Removed from wishlist.', ['wishlisted' => false]);
        } else {
            $db->insert('wishlists', ['user_id'=>$userId,'product_id'=>$productId,'created_at'=>date('Y-m-d H:i:s')]);
            $this->success('Added to wishlist!', ['wishlisted' => true]);
        }
    }
}
