<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class InventoryController extends Controller
{
    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $items = $db->fetchAll("SELECT i.*, p.name, p.sku, p.is_active FROM `inventory` i JOIN `products` p ON p.id = i.product_id ORDER BY i.quantity ASC");
        $this->view('admin.inventory.index', ['title' => 'Inventory', 'items' => $items]);
    }
    public function update(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->update('inventory', ['quantity' => (int)$req->post('quantity'), 'updated_at' => date('Y-m-d H:i:s')], ['id' => $params['id']]);
        $this->json(['success' => true, 'message' => 'Inventory updated.']);
    }
    public function lowStock(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $items = $db->fetchAll("SELECT i.*, p.name, p.sku FROM `inventory` i JOIN `products` p ON p.id = i.product_id WHERE i.quantity <= i.low_stock_threshold ORDER BY i.quantity ASC");
        $this->view('admin.inventory.low_stock', ['title' => 'Low Stock Alerts', 'items' => $items]);
    }
}
