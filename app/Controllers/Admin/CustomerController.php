<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\UserModel;

class CustomerController extends Controller
{
    private UserModel $userModel;
    public function __construct() { parent::__construct(); $this->userModel = new UserModel(); }
    public function index(Request $req, Response $res): void
    {
        $page = (int)$req->get('page', 1);
        $search = (string)$req->get('search', '');
        $result = $this->userModel->getCustomers($page, 20, $search);
        $this->view('admin.customers.index', ['title' => 'Customers', 'customers' => $result['data'], 'pagination' => $this->paginate($result['total'], 20, $page), 'search' => $search]);
    }
    public function show(Request $req, Response $res, array $params): void
    {
        $user = $this->userModel->find((int)$params['id']);
        if (!$user) abort(404);
        $db = \App\Core\Database::getInstance();
        $orders = $db->fetchAll("SELECT * FROM `orders` WHERE user_id=? ORDER BY created_at DESC LIMIT 10", [$params['id']]);
        $this->view('admin.customers.show', ['title' => 'Customer Detail', 'user' => $user, 'orders' => $orders]);
    }
    public function toggle(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $user = $db->fetchOne("SELECT is_active FROM `users` WHERE id=?", [$params['id']]);
        if (!$user) abort(404);
        $db->update('users', ['is_active' => $user['is_active'] ? 0 : 1, 'updated_at' => date('Y-m-d H:i:s')], ['id' => $params['id']]);
        $this->redirectWithSuccess('/admin/customers', 'Customer status updated.');
    }
    public function delete(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $this->userModel->delete((int)$params['id']);
        $this->redirectWithSuccess('/admin/customers', 'Customer deleted.');
    }
}
