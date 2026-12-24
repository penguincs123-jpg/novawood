<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\OrderModel;

class OrderController extends Controller
{
    private OrderModel $orderModel;
    public function __construct()
    {
        parent::__construct();
        $this->orderModel = new OrderModel();
    }
    public function index(Request $req, Response $res): void
    {
        $page = (int)$req->get('page', 1);
        $status = $req->get('status', '');
        $db = \App\Core\Database::getInstance();
        $where = $status ? "WHERE o.status = ?" : "WHERE 1";
        $params = $status ? [$status] : [];
        $total = (int)$db->fetchColumn("SELECT COUNT(*) FROM `orders` o {$where}", $params);
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        $params[] = $perPage; $params[] = $offset;
        $orders = $db->fetchAll("SELECT o.*, u.first_name, u.last_name, u.email FROM `orders` o LEFT JOIN `users` u ON u.id = o.user_id {$where} ORDER BY o.created_at DESC LIMIT ? OFFSET ?", $params);
        $this->view('admin.orders.index', ['title' => 'Orders', 'orders' => $orders, 'pagination' => $this->paginate($total, $perPage, $page), 'status' => $status]);
    }
    public function show(Request $req, Response $res, array $params): void
    {
        $order = $this->orderModel->findWithItems((int)$params['id']);
        if (!$order) abort(404);

        // Load associated payment record to fetch receipt image (if any)
        $db = \App\Core\Database::getInstance();
        $payment = $db->fetchOne("SELECT `payload` FROM `payments` WHERE `order_id` = ? LIMIT 1", [$order['id']]);
        $order['payment_receipt'] = null;
        if ($payment && !empty($payment['payload'])) {
            $payload = json_decode($payment['payload'], true);
            $order['payment_receipt'] = $payload['receipt_image'] ?? null;
        }

        $this->view('admin.orders.show', [
            'title' => "Order #{$order['order_number']}",
            'order' => $order,
        ]);
    }
    public function updateStatus(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $status = $req->post('status');
        $note   = $req->raw('note') ?? '';
        $db = \App\Core\Database::getInstance();
        
        // Fetch order details for notification
        $order = $db->fetchOne("SELECT user_id, order_number FROM `orders` WHERE id = ? LIMIT 1", [(int)$params['id']]);
        
        $db->update('orders', ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')], ['id' => $params['id']]);
        $this->orderModel->addStatusHistory((int)$params['id'], $status, $this->session->getUserId(), $note);
        
        // Notify the user if they are registered (not a guest)
        if ($order && !empty($order['user_id'])) {
            $statusTitles = [
                'processing' => 'Order is being processed',
                'confirmed'  => 'Order Confirmed!',
                'shipped'    => 'Order Shipped!',
                'delivered'  => 'Order Delivered!',
                'cancelled'  => 'Order Cancelled',
                'refunded'   => 'Order Refunded',
            ];
            $title = $statusTitles[$status] ?? "Order status updated: {$status}";
            $body = "Your order #{$order['order_number']} status has been changed to " . ucfirst($status) . ".";
            if ($note) {
                $body .= " Note: {$note}";
            }
            
            (new \App\Models\NotificationModel())->notify((int)$order['user_id'], 'order_status_updated', $title, $body);
        }
        
        $this->redirectWithSuccess("/admin/orders/{$params['id']}", 'Order status updated.');
    }
    public function invoice(Request $req, Response $res, array $params): void
    {
        $order = $this->orderModel->findWithItems((int)$params['id']);
        if (!$order) abort(404);
        $this->view('admin.orders.invoice', ['title' => "Invoice #{$order['order_number']}", 'order' => $order]);
    }
}
