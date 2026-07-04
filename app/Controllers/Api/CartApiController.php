<?php
declare(strict_types=1);
namespace App\Controllers\Api;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\CartModel;

class CartApiController extends Controller
{
    private CartModel $cartModel;
    public function __construct() { parent::__construct(); $this->cartModel = new CartModel(); }
    public function index(Request $req, Response $res): void
    {
        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $cartWithItems = $this->cartModel->getCartWithItems((int)$cart['id']);
        $this->json(['data' => $cartWithItems]);
    }
    public function add(Request $req, Response $res): void
    {
        $productId = (int)$req->post('product_id');
        $quantity = (int)$req->post('quantity', 1);
        $db = \App\Core\Database::getInstance();
        $product = $db->fetchOne("SELECT price, sale_price FROM `products` WHERE id=?", [$productId]);
        if (!$product) { $res->status(404)->json(['error' => 'Product not found']); return; }
        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $price = (float)($product['sale_price'] ?: $product['price']);
        $this->cartModel->addItem((int)$cart['id'], $productId, $quantity, $price);
        $this->json(['success' => true, 'message' => 'Item added.']);
    }
    public function update(Request $req, Response $res): void
    {
        $productId = (int)$req->post('product_id');
        $quantity = (int)$req->post('quantity');
        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $this->cartModel->updateItem((int)$cart['id'], $productId, $quantity);
        $this->json(['success' => true]);
    }
    public function remove(Request $req, Response $res): void
    {
        $productId = (int)$req->post('product_id');
        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $this->cartModel->removeItem((int)$cart['id'], $productId);
        $this->json(['success' => true]);
    }
}
