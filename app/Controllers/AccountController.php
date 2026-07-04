<?php
/**
 * Nova Wood - Account Dashboard Controller
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\OrderModel;
use App\Models\UserModel;

class AccountController extends Controller
{
    private OrderModel $orderModel;
    private UserModel  $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth(); // Restricts to logged in users

        $this->orderModel = new OrderModel();
        $this->userModel  = new UserModel();
    }

    public function dashboard(Request $request, Response $response): void
    {
        $userId = $this->session->getUserId();
        
        // Fetch 3 most recent orders
        $db = \App\Core\Database::getInstance();
        $recentOrders = $db->fetchAll(
            "SELECT * FROM `orders` WHERE `user_id` = ? ORDER BY `created_at` DESC LIMIT 3",
            [$userId]
        );

        // Fetch default address
        $defaultAddress = $db->fetchOne(
            "SELECT * FROM `addresses` WHERE `user_id` = ? AND `is_default` = 1 LIMIT 1",
            [$userId]
        );

        $this->view('frontend.account.dashboard', [
            'title'          => 'My Account — Nova Wood',
            'recentOrders'   => $recentOrders,
            'defaultAddress' => $defaultAddress,
        ]);
    }

    public function orders(Request $request, Response $response): void
    {
        $page = (int) $request->get('page', 1);
        $userId = (int) $this->session->getUserId();

        $result = $this->orderModel->getUserOrders($userId, $page, 10);

        $this->view('frontend.account.orders', [
            'title'      => 'My Orders — Nova Wood',
            'orders'     => $result['data'],
            'pagination' => $this->paginate($result['total'], 10, $page),
        ]);
    }

    public function orderDetail(Request $request, Response $response, array $params): void
    {
        $id = (int) ($params['id'] ?? 0);
        $order = $this->orderModel->findWithItems($id);

        if (!$order || (int)$order['user_id'] !== (int)$this->session->getUserId()) {
            abort(404, 'Order not found.');
        }

        $this->view('frontend.account.order-detail', [
            'title' => "Order #{$order['order_number']} — Nova Wood",
            'order' => $order,
        ]);
    }

    public function addresses(Request $request, Response $response): void
    {
        $db = \App\Core\Database::getInstance();
        $addresses = $db->fetchAll(
            "SELECT * FROM `addresses` WHERE `user_id` = ? ORDER BY `is_default` DESC",
            [$this->session->getUserId()]
        );

        $this->view('frontend.account.addresses', [
            'title'     => 'My Addresses — Nova Wood',
            'addresses' => $addresses,
        ]);
    }

    public function storeAddress(Request $request, Response $response): void
    {
        $this->verifyCsrf();

        $fullName     = trim((string) $request->post('full_name'));
        $phone        = trim((string) $request->post('phone'));
        $addressLine1 = trim((string) $request->post('address_line1'));
        $city         = trim((string) $request->post('city'));

        if (!$fullName || !$phone || !$addressLine1 || !$city) {
            $this->redirectWithError('/account/addresses', 'Required fields are missing.');
            return;
        }

        $db = \App\Core\Database::getInstance();
        $isDefault = (bool) $request->post('is_default', false);
        $userId = $this->session->getUserId();

        $db->transaction(function($db) use ($fullName, $phone, $addressLine1, $request, $city, $isDefault, $userId) {
            // Remove previous default addresses if this one is set as default
            if ($isDefault) {
                $db->query("UPDATE `addresses` SET `is_default` = 0 WHERE `user_id` = ?", [$userId]);
            }

            $db->insert('addresses', [
                'user_id'       => $userId,
                'is_default'    => $isDefault ? 1 : 0,
                'full_name'     => $fullName,
                'phone'         => $phone,
                'address_line1' => $addressLine1,
                'address_line2' => $request->post('address_line2'),
                'city'          => $city,
                'state'         => $request->post('state'),
                'country'       => $request->post('country', 'Egypt'),
            ]);
        });

        $this->redirectWithSuccess('/account/addresses', 'Address saved successfully.');
    }

    public function deleteAddress(Request $request, Response $response, array $params): void
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $db = \App\Core\Database::getInstance();
        $db->query(
            "DELETE FROM `addresses` WHERE `id` = ? AND `user_id` = ?",
            [$id, $this->session->getUserId()]
        );

        $this->redirectWithSuccess('/account/addresses', 'Address deleted successfully.');
    }

    public function profile(Request $request, Response $response): void
    {
        $user = $this->userModel->find($this->session->getUserId());

        $this->view('frontend.account.profile', [
            'title' => 'Profile Settings — Nova Wood',
            'user'  => $user,
        ]);
    }

    public function updateProfile(Request $request, Response $response): void
    {
        $this->verifyCsrf();
        $userId = $this->session->getUserId();

        $validator = \App\Validation\Validator::make($request->all(), [
            'first_name' => 'required|min:2|max:80',
            'last_name'  => 'required|min:2|max:80',
            'phone'      => 'required',
        ]);

        if ($validator->fails()) {
            $this->session->flash('errors', $validator->errors());
            $this->redirect('/account/profile');
            return;
        }

        $this->userModel->update($userId, [
            'first_name' => $request->post('first_name'),
            'last_name'  => $request->post('last_name'),
            'phone'      => $request->post('phone'),
        ]);

        // Refresh Session
        $updatedUser = $this->userModel->find($userId);
        $this->session->setUser($updatedUser);

        $this->redirectWithSuccess('/account/profile', 'Profile settings updated.');
    }

    public function passwordForm(Request $request, Response $response): void
    {
        $this->view('frontend.account.password', [
            'title' => 'Change Password — Nova Wood',
        ]);
    }

    public function updatePassword(Request $request, Response $response): void
    {
        $this->verifyCsrf();
        $userId = $this->session->getUserId();

        $validator = \App\Validation\Validator::make($request->all(), [
            'current_password'      => 'required',
            'password'              => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            $this->session->flash('errors', $validator->errors());
            $this->redirect('/account/password');
            return;
        }

        // Verify current password
        $db = \App\Core\Database::getInstance();
        $user = $db->fetchOne("SELECT password FROM `users` WHERE id = ? LIMIT 1", [$userId]);
        if (!$user || !password_verify((string) $request->raw('current_password'), $user['password'])) {
            $this->session->error('Current password is incorrect.');
            $this->redirect('/account/password');
            return;
        }

        $this->userModel->update($userId, [
            'password' => password_hash((string) $request->raw('password'), PASSWORD_BCRYPT, ['cost' => 12]),
        ]);

        $this->redirectWithSuccess('/account/password', 'Password updated successfully.');
    }

    public function invoice(Request $request, Response $response, array $params): void
    {
        $id = (int) ($params['id'] ?? 0);
        $order = $this->orderModel->findWithItems($id);
        if (!$order || (int)$order['user_id'] !== (int)$this->session->getUserId()) {
            abort(404, 'Invoice not found.');
        }
        $this->view('frontend.account.invoice', [
            'title' => "Invoice #{$order['order_number']} — Nova Wood",
            'order' => $order,
        ]);
    }

    public function notifications(Request $request, Response $response): void
    {
        $userId = $this->session->getUserId();
        $notifModel = new \App\Models\NotificationModel();
        $notifications = $notifModel->getForUser((int)$userId, 20);

        $this->view('frontend.account.notifications', [
            'title'         => 'Notifications — Nova Wood',
            'notifications' => $notifications,
        ]);
    }

    public function markRead(Request $request, Response $response, array $params): void
    {
        $id = $params['id'] ?? '';
        $userId = $this->session->getUserId();
        
        if ($id && $userId) {
            $notifModel = new \App\Models\NotificationModel();
            $notifModel->markRead($id, (int)$userId);
            
            if ($request->isAjax()) {
                $this->success('Notification marked as read.');
                return;
            }
        }
        
        $this->back();
    }
}
