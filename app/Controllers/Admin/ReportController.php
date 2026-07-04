<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class ReportController extends Controller
{
    public function sales(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $period = $req->get('period', '30');
        $data = $db->fetchAll("SELECT DATE(created_at) as date, COUNT(*) as orders, SUM(grand_total) as revenue FROM `orders` WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY) AND status NOT IN ('cancelled') GROUP BY DATE(created_at) ORDER BY date ASC", [(int)$period]);
        $this->view('admin.reports.sales', ['title' => 'Sales Report', 'data' => $data, 'period' => $period]);
    }
    public function products(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $data = $db->fetchAll("SELECT p.name, p.sku, SUM(oi.quantity) as total_sold, SUM(oi.total) as revenue FROM `order_items` oi JOIN `products` p ON p.id=oi.product_id GROUP BY p.id ORDER BY total_sold DESC LIMIT 50");
        $this->view('admin.reports.products', ['title' => 'Product Report', 'data' => $data]);
    }
    public function customers(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $data = $db->fetchAll("SELECT u.first_name, u.last_name, u.email, COUNT(o.id) as orders, SUM(o.grand_total) as spent FROM `users` u LEFT JOIN `orders` o ON o.user_id=u.id WHERE u.role_id=3 GROUP BY u.id ORDER BY spent DESC LIMIT 50");
        $this->view('admin.reports.customers', ['title' => 'Customer Report', 'data' => $data]);
    }
    public function inventory(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $data = $db->fetchAll("SELECT p.name, p.sku, i.quantity, i.low_stock_threshold FROM `inventory` i JOIN `products` p ON p.id=i.product_id ORDER BY i.quantity ASC");
        $this->view('admin.reports.inventory', ['title' => 'Inventory Report', 'data' => $data]);
    }
}
