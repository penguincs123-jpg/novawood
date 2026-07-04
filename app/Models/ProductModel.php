<?php
/**
 * Nova Wood - Product Model
 */

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class ProductModel extends Model
{
    protected string $table      = 'products';
    protected bool   $softDelete = true;
    protected array  $fillable   = [
        'category_id', 'brand_id', 'supplier_id', 'name', 'slug', 'sku', 'barcode',
        'short_description', 'description', 'specifications', 'material', 'wood_type',
        'color', 'dimensions', 'weight', 'price', 'sale_price', 'cost_price', 'tax_rate',
        'thumbnail', 'gallery', 'warranty', 'is_active', 'is_featured', 'is_new_arrival',
        'is_best_seller', 'allow_review', 'meta_title', 'meta_desc', 'meta_keywords',
    ];

    /**
     * Get product with category, brand, and inventory.
     */
    public function findWithDetails(int|string $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT p.*,
                    c.name AS category_name, c.slug AS category_slug,
                    b.name AS brand_name,
                    i.quantity AS stock_quantity, i.reserved,
                    i.low_stock_alert, i.manage_stock, i.allow_backorder,
                    COALESCE(AVG(r.rating), 0) AS avg_rating,
                    COUNT(DISTINCT r.id) AS review_count
             FROM `products` p
             LEFT JOIN `categories` c ON c.id = p.category_id
             LEFT JOIN `brands` b     ON b.id = p.brand_id
             LEFT JOIN `inventory` i  ON i.product_id = p.id
             LEFT JOIN `reviews` r    ON r.product_id = p.id AND r.is_approved = 1
             WHERE p.id = ? AND p.deleted_at IS NULL
             GROUP BY p.id
             LIMIT 1",
            [$id]
        );
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->db->fetchOne(
            "SELECT p.*,
                    c.name AS category_name, c.slug AS category_slug,
                    b.name AS brand_name,
                    i.quantity AS stock_quantity, i.reserved, i.manage_stock, i.allow_backorder,
                    COALESCE(AVG(r.rating), 0) AS avg_rating,
                    COUNT(DISTINCT r.id) AS review_count
             FROM `products` p
             LEFT JOIN `categories` c ON c.id = p.category_id
             LEFT JOIN `brands` b     ON b.id = p.brand_id
             LEFT JOIN `inventory` i  ON i.product_id = p.id
             LEFT JOIN `reviews` r    ON r.product_id = p.id AND r.is_approved = 1
             WHERE p.slug = ? AND p.is_active = 1 AND p.deleted_at IS NULL
             GROUP BY p.id
             LIMIT 1",
            [$slug]
        );
    }

    public function getFeatured(int $limit = 8): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, i.quantity AS stock_quantity,
                    COALESCE(AVG(r.rating), 0) AS avg_rating,
                    COUNT(DISTINCT r.id) AS review_count
             FROM `products` p
             LEFT JOIN `inventory` i ON i.product_id = p.id
             LEFT JOIN `reviews` r  ON r.product_id = p.id AND r.is_approved = 1
             WHERE p.is_featured = 1 AND p.is_active = 1 AND p.deleted_at IS NULL
             GROUP BY p.id
             ORDER BY p.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getNewArrivals(int $limit = 8): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, i.quantity AS stock_quantity,
                    COALESCE(AVG(r.rating), 0) AS avg_rating
             FROM `products` p
             LEFT JOIN `inventory` i ON i.product_id = p.id
             LEFT JOIN `reviews` r  ON r.product_id = p.id AND r.is_approved = 1
             WHERE p.is_new_arrival = 1 AND p.is_active = 1 AND p.deleted_at IS NULL
             GROUP BY p.id
             ORDER BY p.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getBestSellers(int $limit = 8): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, i.quantity AS stock_quantity,
                    COALESCE(AVG(r.rating), 0) AS avg_rating,
                    COUNT(DISTINCT oi.id) AS total_sold
             FROM `products` p
             LEFT JOIN `inventory` i  ON i.product_id = p.id
             LEFT JOIN `order_items` oi ON oi.product_id = p.id
             LEFT JOIN `reviews` r  ON r.product_id = p.id AND r.is_approved = 1
             WHERE p.is_best_seller = 1 AND p.is_active = 1 AND p.deleted_at IS NULL
             GROUP BY p.id
             ORDER BY total_sold DESC, p.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getByCategory(
        int $categoryId,
        array $filters = [],
        string $sort = 'created_at DESC',
        int $page = 1,
        int $perPage = 16
    ): array {
        $offset = ($page - 1) * $perPage;
        $where  = ['p.is_active = 1', 'p.deleted_at IS NULL', 'p.category_id = ?'];
        $params = [$categoryId];

        // Filters
        if (!empty($filters['brand_id'])) {
            $where[]  = 'p.brand_id = ?';
            $params[] = $filters['brand_id'];
        }
        if (!empty($filters['min_price'])) {
            $where[]  = 'COALESCE(p.sale_price, p.price) >= ?';
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[]  = 'COALESCE(p.sale_price, p.price) <= ?';
            $params[] = $filters['max_price'];
        }
        if (!empty($filters['wood_type'])) {
            $where[]  = 'p.wood_type = ?';
            $params[] = $filters['wood_type'];
        }
        if (!empty($filters['material'])) {
            $where[]  = 'p.material = ?';
            $params[] = $filters['material'];
        }
        if (isset($filters['in_stock']) && $filters['in_stock']) {
            $where[] = 'i.quantity > 0';
        }

        $whereStr = implode(' AND ', $where);

        $countParams = $params;
        $total = (int) $this->db->fetchColumn(
            "SELECT COUNT(DISTINCT p.id) FROM `products` p
             LEFT JOIN `inventory` i ON i.product_id = p.id
             WHERE {$whereStr}",
            $countParams
        );

        // Validate sort
        $allowedSorts = [
            'created_at DESC', 'price ASC', 'price DESC',
            'p.name ASC', 'avg_rating DESC', 'total_sold DESC',
        ];
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at DESC';

        $params[] = $perPage;
        $params[] = $offset;

        $rows = $this->db->fetchAll(
            "SELECT p.*, i.quantity AS stock_quantity,
                    COALESCE(p.sale_price, p.price) AS effective_price,
                    COALESCE(AVG(r.rating), 0) AS avg_rating,
                    COUNT(DISTINCT r.id) AS review_count,
                    COUNT(DISTINCT oi.id) AS total_sold
             FROM `products` p
             LEFT JOIN `inventory` i  ON i.product_id = p.id
             LEFT JOIN `reviews` r    ON r.product_id = p.id AND r.is_approved = 1
             LEFT JOIN `order_items` oi ON oi.product_id = p.id
             WHERE {$whereStr}
             GROUP BY p.id
             ORDER BY {$sort}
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

    public function search(string $query, int $limit = 10): array
    {
        $like = "%{$query}%";
        return $this->db->fetchAll(
            "SELECT p.id, p.name, p.slug, p.thumbnail, p.price, p.sale_price
             FROM `products` p
             WHERE p.is_active = 1 AND p.deleted_at IS NULL
             AND (p.name LIKE ? OR p.short_description LIKE ? OR p.sku LIKE ?)
             ORDER BY p.name ASC
             LIMIT ?",
            [$like, $like, $like, $limit]
        );
    }

    public function getRelated(int $categoryId, int $excludeId, int $limit = 4): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, i.quantity AS stock_quantity
             FROM `products` p
             LEFT JOIN `inventory` i ON i.product_id = p.id
             WHERE p.category_id = ? AND p.id != ?
               AND p.is_active = 1 AND p.deleted_at IS NULL
             ORDER BY RAND()
             LIMIT ?",
            [$categoryId, $excludeId, $limit]
        );
    }

    public function incrementViews(int $id): void
    {
        $this->db->query("UPDATE `products` SET `views` = `views` + 1 WHERE `id` = ?", [$id]);
    }

    public function getImages(int $productId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM `product_images` WHERE `product_id` = ? ORDER BY `sort_order` ASC",
            [$productId]
        );
    }

    public function getAdminList(int $page = 1, int $perPage = 20, string $search = '', int $categoryId = 0): array
    {
        $offset = ($page - 1) * $perPage;
        $where  = ['p.deleted_at IS NULL'];
        $params = [];

        if ($search) {
            $where[]  = '(p.name LIKE ? OR p.sku LIKE ?)';
            $like     = "%{$search}%";
            $params[] = $like;
            $params[] = $like;
        }
        if ($categoryId) {
            $where[]  = 'p.category_id = ?';
            $params[] = $categoryId;
        }

        $whereStr   = 'WHERE ' . implode(' AND ', $where);
        $countParams = $params;

        $total = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `products` p {$whereStr}", $countParams
        );

        $params[] = $perPage;
        $params[] = $offset;

        $rows = $this->db->fetchAll(
            "SELECT p.id, p.name, p.sku, p.price, p.sale_price, p.thumbnail,
                    p.is_active, p.is_featured, p.created_at,
                    c.name AS category_name,
                    COALESCE(i.quantity, 0) AS stock_quantity
             FROM `products` p
             LEFT JOIN `categories` c ON c.id = p.category_id
             LEFT JOIN `inventory` i  ON i.product_id = p.id
             {$whereStr}
             ORDER BY p.created_at DESC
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

    public function getTotalProducts(): int
    {
        return (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM `products` WHERE deleted_at IS NULL"
        );
    }

    public function getTopProducts(int $limit = 5): array
    {
        return $this->db->fetchAll(
            "SELECT p.id, p.name, p.thumbnail,
                    SUM(oi.quantity) AS total_sold,
                    SUM(oi.total) AS total_revenue
             FROM `products` p
             JOIN `order_items` oi ON oi.product_id = p.id
             JOIN `orders` o ON o.id = oi.order_id AND o.status = 'delivered'
             WHERE p.deleted_at IS NULL
             GROUP BY p.id
             ORDER BY total_sold DESC
             LIMIT ?",
            [$limit]
        );
    }
}
