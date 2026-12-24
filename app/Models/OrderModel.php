<?php
/**
 * Nova Wood - Order Model
 */

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class OrderModel extends Model
{
    protected string $table    = 'orders';
    protected array  $fillable = [
        'order_number', 'user_id', 'coupon_id', 'status', 'payment_status', 'payment_method',
        'subtotal', 'tax_amount', 'shipping_amount', 'discount_amount', 'grand_total',
        'currency', 'notes', 'shipping_address', 'billing_address', 'ip_address',
        'is_guest', 'guest_email', 'guest_name', 'guest_phone',
        'shipped_at', 'delivered_at', 'tracking_number', 'invoice_number',
        'receipt_path', 'payment_receipt_path',
    ];

    public function findWithItems(int $id): ?array
    {
        $order = $this->db->fetchOne(
            "SELECT o.*, u.first_name, u.last_name, u.email AS user_email, u.phone AS user_phone
             FROM `orders` o
             LEFT JOIN `users` u ON u.id = o.user_id
             WHERE o.id = ?
             LIMIT 1",
            [$id]
        );

        if (!$order) return null;

        $order['items'] = $this->db->fetchAll(
            "SELECT * FROM `order_items` WHERE `order_id` = ?",
            [$id]
        );

        $order['status_history'] = $this->db->fetchAll(
            "SELECT osh.*, u.first_name, u.last_name
             FROM `order_status_history` osh
             LEFT JOIN `users` u ON u.id = osh.user_id
             WHERE osh.order_id = ?
             ORDER BY osh.created_at ASC",
            [$id]
        );

        $order['shipping_address'] = json_decode($order['shipping_address'] ?? '{}', true);
        $order['billing_address']  = json_decode($order['billing_address']  ?? '{}', true);

        return $order;
    }

    public function findByNumber(string $orderNumber): ?array
    {
        return $this->findWithItems(
            (int) ($this->db->fetchColumn(
                "SELECT id FROM `orders` WHERE `order_number` = ? LIMIT 1",
                [$orderNumber]
            ) ?: 0)
        );
    }

    public function getAdminList(
        int $page = 1,
        int $perPage = 20,
        string $status = '',
        string $search = ''
    ): array {
        $offset = ($page - 1) * $perPage;
        $where  = ['1=1'];
        $params = [];

        if ($status) {
            $where[]  = 'o.status = ?';
            $params[] = $status;
        }

        if ($search) {
            $where[]  = '(o.order_number LIKE ? OR u.email LIKE ? OR u.first_name LIKE ?)';
            $like     = "%{$search}%";
            array_push($params, $like, $like, $like);
        }

        $whereStr    = 'WHERE ' . implode(' AND ', $where);
        $countParams = $params;

        $total = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `orders` o
             LEFT JOIN `users` u ON u.id = o.user_id
             {$whereStr}",
            $countParams
        );

        $params[] = $perPage;
        $params[] = $offset;

        $rows = $this->db->fetchAll(
            "SELECT o.*, u.first_name, u.last_name, u.email AS user_email,
                    COUNT(oi.id) AS item_count
             FROM `orders` o
             LEFT JOIN `users` u  ON u.id = o.user_id
             LEFT JOIN `order_items` oi ON oi.order_id = o.id
             {$whereStr}
             GROUP BY o.id
             ORDER BY o.created_at DESC
             LIMIT ? OFFSET ?",
            $params
        );

        return [
            'data'      => $rows,
            'total'     => $total,
            'per_page'  => $perPage,
            'current'   => $page,
            'last_page' => (int) ceil($total / $perPage),
        ];
    }

    public function getUserOrders(int $userId, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        $total  = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `orders` WHERE `user_id` = ?",
            [$userId]
        );

        $rows = $this->db->fetchAll(
            "SELECT o.*, COUNT(oi.id) AS item_count
             FROM `orders` o
             LEFT JOIN `order_items` oi ON oi.order_id = o.id
             WHERE o.user_id = ?
             GROUP BY o.id
             ORDER BY o.created_at DESC
             LIMIT ? OFFSET ?",
            [$userId, $perPage, $offset]
        );

        return [
            'data'      => $rows,
            'total'     => $total,
            'per_page'  => $perPage,
            'current'   => $page,
            'last_page' => (int) ceil($total / $perPage),
        ];
    }

    public function addStatusHistory(int $orderId, string $status, ?int $userId = null, ?string $comment = null): void
    {
        $this->db->insert('order_status_history', [
            'order_id'   => $orderId,
            'user_id'    => $userId,
            'status'     => $status,
            'comment'    => $comment,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    // -------------------------------------------------------
    // Statistics
    // -------------------------------------------------------

    public function getTotalRevenue(): float
    {
        return (float) $this->db->fetchColumn(
            "SELECT COALESCE(SUM(grand_total), 0) FROM `orders` WHERE status = 'delivered'"
        );
    }

    public function getTotalOrders(): int
    {
        return (int) $this->db->fetchColumn("SELECT COUNT(*) FROM `orders`");
    }

    public function getPendingOrders(): int
    {
        return (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `orders` WHERE status = 'pending'"
        );
    }

    public function getRevenueByMonth(int $months = 12): array
    {
        return $this->db->fetchAll(
            "SELECT
                DATE_FORMAT(created_at, '%Y-%m') AS month,
                SUM(grand_total) AS revenue,
                COUNT(*) AS orders
             FROM `orders`
             WHERE status != 'cancelled' AND created_at >= DATE_SUB(NOW(), INTERVAL ? MONTH)
             GROUP BY DATE_FORMAT(created_at, '%Y-%m')
             ORDER BY month ASC",
            [$months]
        );
    }

    public function getDailySales(string $from, string $to): array
    {
        return $this->db->fetchAll(
            "SELECT
                DATE(created_at) AS date,
                COUNT(*) AS orders,
                SUM(grand_total) AS revenue
             FROM `orders`
             WHERE status != 'cancelled' AND DATE(created_at) BETWEEN ? AND ?
             GROUP BY DATE(created_at)
             ORDER BY date ASC",
            [$from, $to]
        );
    }

    public function getRecentOrders(int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT o.*, u.first_name, u.last_name
             FROM `orders` o
             LEFT JOIN `users` u ON u.id = o.user_id
             ORDER BY o.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }
}
