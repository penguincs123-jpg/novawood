<?php
/**
 * Nova Wood - Admin Dashboard Controller
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class DashboardController extends Controller
{
    private OrderModel   $orderModel;
    private ProductModel $productModel;
    private UserModel    $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin(); // Guards access

        $this->orderModel   = new OrderModel();
        $this->productModel = new ProductModel();
        $this->userModel    = new UserModel();
    }

    public function index(Request $request, Response $response): void
    {
        // 1. Core counters
        $totalRevenue = $this->orderModel->getTotalRevenue();
        $totalOrders  = $this->orderModel->getTotalOrders();
        $totalUsers   = $this->userModel->getTotalCustomers();
        $totalProds   = $this->productModel->getTotalProducts();

        // 2. Pending and inventory alert counts
        $pendingCount = $this->orderModel->getPendingOrders();
        
        // Low stock products alert
        $db = \App\Core\Database::getInstance();
        $lowStockAlerts = $db->fetchAll(
            "SELECT p.id, p.name, p.sku, i.quantity, i.low_stock_alert
             FROM `products` p
             JOIN `inventory` i ON i.product_id = p.id
             WHERE p.deleted_at IS NULL AND i.quantity <= i.low_stock_alert AND i.manage_stock = 1
             LIMIT 10"
        );

        // 3. Recent orders list
        $recentOrders = $this->orderModel->getRecentOrders(5);

        // 4. Best Selling Products list
        $bestSellers = $this->productModel->getTopProducts(5);

        // 5. Monthly Sales chart data (last 6 months)
        $chartData = $this->orderModel->getRevenueByMonth(6);

        $this->view('admin.dashboard.index', [
            'title'        => 'Dashboard — Nova Wood Panel',
            'revenue'      => $totalRevenue,
            'ordersCount'  => $totalOrders,
            'usersCount'   => $totalUsers,
            'productsCount'=> $totalProds,
            'pendingCount' => $pendingCount,
            'lowStock'     => $lowStockAlerts,
            'recentOrders' => $recentOrders,
            'bestSellers'  => $bestSellers,
            'chartData'    => $chartData,
        ]);
    }
}
