<?php
declare(strict_types=1);
namespace App\Controllers\Api;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class ProductApiController extends Controller
{
    /** Internal columns that must never appear in public responses. */
    private const PRIVATE_FIELDS = ['cost_price' => 1, 'supplier_id' => 1, 'deleted_at' => 1];

    private function publicFields(array $product): array
    {
        return array_diff_key($product, self::PRIVATE_FIELDS);
    }

    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $page = (int)$req->get('page', 1);
        $perPage = (int)$req->get('limit', 20);
        $offset = ($page - 1) * $perPage;
        $products = $db->fetchAll("SELECT * FROM `products` WHERE is_active=1 AND deleted_at IS NULL ORDER BY created_at DESC LIMIT ? OFFSET ?", [$perPage, $offset]);
        $total = (int)$db->fetchColumn("SELECT COUNT(*) FROM `products` WHERE is_active=1 AND deleted_at IS NULL");
        $this->json(['data' => array_map([$this, 'publicFields'], $products), 'meta' => ['total' => $total, 'page' => $page, 'per_page' => $perPage]]);
    }
    public function show(Request $req, Response $res, array $params): void
    {
        $db = \App\Core\Database::getInstance();
        $product = $db->fetchOne("SELECT * FROM `products` WHERE id=? AND is_active=1 AND deleted_at IS NULL", [$params['id']]);
        if (!$product) { $res->status(404)->json(['error' => 'Not found']); return; }
        $this->json(['data' => $this->publicFields($product)]);
    }
    public function search(Request $req, Response $res): void
    {
        $q = (string)$req->get('q', '');
        $db = \App\Core\Database::getInstance();
        $like = "%{$q}%";
        $products = $db->fetchAll("SELECT id, name, slug, thumbnail, price, sale_price FROM `products` WHERE is_active=1 AND deleted_at IS NULL AND (name LIKE ? OR sku LIKE ?) LIMIT 10", [$like, $like]);
        $this->json(['data' => $products]);
    }
}
