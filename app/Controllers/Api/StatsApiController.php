<?php
declare(strict_types=1);
namespace App\Controllers\Api;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class StatsApiController extends Controller
{
    public function __construct() { parent::__construct(); $this->requireAdmin(); }
    public function dashboard(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $totalOrders = $db->fetchColumn("SELECT COUNT(*) FROM `orders`");
        $totalRevenue = $db->fetchColumn("SELECT SUM(grand_total) FROM `orders` WHERE status != 'cancelled'");
        $totalCustomers = $db->fetchColumn("SELECT COUNT(*) FROM `users` WHERE role_id=3");
        $this->json(['data' => ['orders' => $totalOrders, 'revenue' => $totalRevenue, 'customers' => $totalCustomers]]);
    }
    public function salesChart(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $data = $db->fetchAll("SELECT DATE(created_at) as date, SUM(grand_total) as revenue FROM `orders` WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) AND status != 'cancelled' GROUP BY DATE(created_at) ORDER BY date ASC");
        $this->json(['data' => $data]);
    }
}
