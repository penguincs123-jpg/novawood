<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class SearchController extends Controller
{
    public function index(Request $request, Response $response): void
    {
        $q = trim((string) $request->get('q', ''));
        $page = (int) $request->get('page', 1);
        if ($page < 1) $page = 1;
        $perPage = 16;
        $offset = ($page - 1) * $perPage;

        $db = \App\Core\Database::getInstance();
        $products = [];
        $total = 0;

        if (strlen($q) >= 2) {
            // Try fulltext MATCH AGAINST first
            // Note: BOOLEAN MODE search requires modifying terms slightly to support partial match: e.g. "wood*"
            $searchQuery = '';
            $terms = explode(' ', $q);
            foreach ($terms as $term) {
                $term = trim($term);
                if ($term !== '') {
                    $searchQuery .= '+' . $term . '* ';
                }
            }
            $searchQuery = trim($searchQuery);

            $total = (int) $db->fetchColumn(
                "SELECT COUNT(*) FROM `products`
                 WHERE is_active = 1 AND deleted_at IS NULL
                 AND MATCH(name, description, short_description) AGAINST (? IN BOOLEAN MODE)",
                [$searchQuery]
            );

            if ($total === 0) {
                // Fallback to LIKE if fulltext returned nothing
                $like = "%{$q}%";
                $total = (int) $db->fetchColumn(
                    "SELECT COUNT(*) FROM `products`
                     WHERE is_active = 1 AND deleted_at IS NULL
                     AND (name LIKE ? OR short_description LIKE ? OR sku LIKE ?)",
                    [$like, $like, $like]
                );

                $products = $db->fetchAll(
                    "SELECT p.*, c.name AS category_name, COALESCE(AVG(r.rating),0) AS avg_rating
                     FROM `products` p
                     LEFT JOIN `categories` c ON c.id = p.category_id
                     LEFT JOIN `reviews` r ON r.product_id = p.id AND r.is_approved = 1
                     WHERE p.is_active = 1 AND p.deleted_at IS NULL
                     AND (p.name LIKE ? OR p.short_description LIKE ? OR p.sku LIKE ?)
                     GROUP BY p.id
                     ORDER BY p.created_at DESC
                     LIMIT ? OFFSET ?",
                    [$like, $like, $like, $perPage, $offset]
                );
            } else {
                $products = $db->fetchAll(
                    "SELECT p.*, c.name AS category_name, COALESCE(AVG(r.rating),0) AS avg_rating,
                            MATCH(p.name, p.description, p.short_description) AGAINST (? IN BOOLEAN MODE) AS score
                     FROM `products` p
                     LEFT JOIN `categories` c ON c.id = p.category_id
                     LEFT JOIN `reviews` r ON r.product_id = p.id AND r.is_approved = 1
                     WHERE p.is_active = 1 AND p.deleted_at IS NULL
                     AND MATCH(p.name, p.description, p.short_description) AGAINST (? IN BOOLEAN MODE)
                     GROUP BY p.id
                     ORDER BY score DESC, p.created_at DESC
                     LIMIT ? OFFSET ?",
                    [$searchQuery, $searchQuery, $perPage, $offset]
                );
            }
        }

        $this->view('frontend.search.index', [
            'title'      => "Search Results for '" . e($q) . "' — Nova Wood",
            'q'          => $q,
            'products'   => $products,
            'total'      => $total,
            'pagination' => [
                'total'     => $total,
                'per_page'  => $perPage,
                'current'   => $page,
                'last_page' => (int) ceil($total / $perPage),
                'has_next'  => $page < ceil($total / $perPage),
                'has_prev'  => $page > 1,
            ]
        ]);
    }

    public function live(Request $request, Response $response): void
    {
        $q = (string) $request->get('q', '');
        if (strlen($q) < 2) {
            $this->json(['products' => []]);
            return;
        }
        $db = \App\Core\Database::getInstance();
        $like = "%{$q}%";
        $products = $db->fetchAll(
            "SELECT id, name, slug, thumbnail, price, sale_price
             FROM `products`
             WHERE is_active = 1 AND deleted_at IS NULL
             AND (name LIKE ? OR sku LIKE ?)
             LIMIT 8",
            [$like, $like]
        );
        $this->json(['products' => $products]);
    }
}
