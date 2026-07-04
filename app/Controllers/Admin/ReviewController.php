<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class ReviewController extends Controller
{
    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $reviews = $db->fetchAll("SELECT r.*, p.name as product_name, u.first_name, u.last_name FROM `reviews` r JOIN `products` p ON p.id=r.product_id JOIN `users` u ON u.id=r.user_id ORDER BY r.created_at DESC");
        $this->view('admin.reviews.index', ['title' => 'Reviews', 'reviews' => $reviews]);
    }
    public function approve(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->update('reviews', ['is_approved' => 1, 'updated_at' => date('Y-m-d H:i:s')], ['id' => $params['id']]);
        $this->redirectWithSuccess('/admin/reviews', 'Review approved.');
    }
    public function delete(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->delete('reviews', ['id' => $params['id']]);
        $this->redirectWithSuccess('/admin/reviews', 'Review deleted.');
    }
}
