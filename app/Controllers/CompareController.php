<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class CompareController extends Controller
{
    private const MAX_ITEMS = 4;
    private const SESSION_KEY = 'compare_items';

    public function index(Request $request, Response $response): void
    {
        $ids = $_SESSION[self::SESSION_KEY] ?? [];
        $products = [];
        if (!empty($ids)) {
            $db = \App\Core\Database::getInstance();
            $in = implode(',', array_map('intval', $ids));
            $products = $db->fetchAll(
                "SELECT p.*, c.name as category_name FROM `products` p
                 LEFT JOIN `categories` c ON c.id = p.category_id
                 WHERE p.id IN ({$in}) AND p.deleted_at IS NULL"
            );
        }
        $this->view('frontend.compare.index', [
            'title'    => 'Compare Products — Nova Wood',
            'products' => $products,
        ]);
    }

    public function add(Request $request, Response $response): void
    {
        $productId = (int) $request->post('product_id');
        if (!$productId) { $this->error('Invalid product.'); return; }
        $items = $_SESSION[self::SESSION_KEY] ?? [];
        if (!in_array($productId, $items)) {
            if (count($items) >= self::MAX_ITEMS) {
                $this->error('You can only compare up to ' . self::MAX_ITEMS . ' products at a time.');
                return;
            }
            $items[] = $productId;
            $_SESSION[self::SESSION_KEY] = $items;
        }
        $this->success('Product added to comparison.', ['count' => count($items)]);
    }

    public function remove(Request $request, Response $response): void
    {
        $productId = (int) $request->post('product_id');
        $items = $_SESSION[self::SESSION_KEY] ?? [];
        $items = array_values(array_filter($items, fn($id) => $id !== $productId));
        $_SESSION[self::SESSION_KEY] = $items;
        
        if ($request->isAjax()) {
            $this->success('Product removed from comparison.', ['count' => count($items)]);
            return;
        }
        $this->redirect('/compare');
    }

    public function clear(Request $request, Response $response): void
    {
        $this->verifyCsrf();
        $_SESSION[self::SESSION_KEY] = [];
        
        if ($request->isAjax()) {
            $this->success('Comparison list cleared.');
            return;
        }
        $this->redirect('/compare');
    }
}
