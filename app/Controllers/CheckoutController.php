<?php
/**
 * Nova Wood - Checkout Controller
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\ProductModel;

class CheckoutController extends Controller
{
    private CartModel  $cartModel;
    private OrderModel $orderModel;

    public function __construct()
    {
        parent::__construct();
        $this->cartModel  = new CartModel();
        $this->orderModel = new OrderModel();
    }

    public function index(Request $request, Response $response): void
    {
        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $cartWithItems = $this->cartModel->getCartWithItems((int) $cart['id']);

        if (empty($cartWithItems['items'])) {
            $this->redirectWithError('/cart', 'Your cart is empty. Add products before checkout.');
            return;
        }

        // Fetch user saved addresses if authenticated
        $addresses = [];
        if ($this->session->isLoggedIn()) {
            $db = \App\Core\Database::getInstance();
            $addresses = $db->fetchAll(
                "SELECT * FROM `addresses` WHERE `user_id` = ? ORDER BY `is_default` DESC",
                [$this->session->getUserId()]
            );
        }

        $this->view('frontend.checkout.index', [
            'title'     => 'Checkout — Nova Wood',
            'cart'      => $cartWithItems,
            'addresses' => $addresses,
        ]);
    }

    public function placeOrder(Request $request, Response $response): void
    {
        $this->verifyCsrf();

        $cart = $this->cartModel->getOrCreateCart($this->session->getUserId(), session_id());
        $cartWithItems = $this->cartModel->getCartWithItems((int) $cart['id']);

        if (empty($cartWithItems['items'])) {
            $this->error('Your cart is empty.');
            return;
        }

        // Validate Checkout Fields
        $email = trim((string) $request->post('email'));
        $name  = trim((string) $request->post('full_name'));
        $phone = trim((string) $request->post('phone'));
        
        $addressLine1 = trim((string) $request->post('address_line1'));
        $city         = trim((string) $request->post('city'));
        $country      = trim((string) $request->post('country', 'Egypt'));
        $paymentMethod = $request->post('payment_method', 'cash');

        if (!$email || !$name || !$phone || !$addressLine1 || !$city) {
            $this->error('Please fill in all required shipping fields.');
            return;
        }

        // Handle Manual Payment Receipt Upload
        $receiptPath = '';
        if ($paymentMethod === 'vodafone_cash' || $paymentMethod === 'instapay') {
            if (!isset($_FILES['payment_receipt']) || $_FILES['payment_receipt']['error'] !== UPLOAD_ERR_OK) {
                $this->error('Please upload your transfer screenshot / receipt.');
                return;
            }
            $file = $_FILES['payment_receipt'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (!in_array($ext, $allowed)) {
                $this->error('Invalid receipt file type. Only images are allowed.');
                return;
            }
            $filename = uniqid('receipt_', true) . '.' . $ext;
            $destDir = PUBLIC_PATH . '/uploads/payments';
            if (!is_dir($destDir)) {
                mkdir($destDir, 0777, true);
            }
            if (!move_uploaded_file($file['tmp_name'], $destDir . '/' . $filename)) {
                $this->error('Failed to save the receipt image. Please try again.');
                return;
            }
            $receiptPath = '/uploads/payments/' . $filename;
        }

        // Validate Stock Availability in Inventory
        $db = \App\Core\Database::getInstance();
        foreach ($cartWithItems['items'] as $item) {
            if ($item['manage_stock'] && $item['stock_quantity'] < $item['quantity']) {
                $this->error("Oversold Alert: Only {$item['stock_quantity']} units of [{$item['name']}] are available in inventory.");
                return;
            }
        }

        // Create Snapshots
        $shippingAddress = json_encode([
            'full_name'     => $name,
            'phone'         => $phone,
            'address_line1' => $addressLine1,
            'address_line2' => $request->post('address_line2'),
            'city'          => $city,
            'state'         => $request->post('state'),
            'country'       => $country,
        ]);

        $orderNumber = generate_order_number();

        $orderId = $db->transaction(function($db) use ($request, $cartWithItems, $shippingAddress, $orderNumber, $paymentMethod, $email, $name, $phone, $receiptPath) {
            // Determine initial payment status
            $paymentStatus = 'unpaid';
            if ($paymentMethod === 'visa') {
                $paymentStatus = 'paid';
            }

            // 1. Insert Order
            $orderId = $this->orderModel->create([
                'order_number'    => $orderNumber,
                'user_id'         => $this->session->getUserId(),
                'coupon_id'       => $cartWithItems['coupon_id'] ?: null,
                'status'          => 'pending',
                'payment_status'  => $paymentStatus,
                'payment_method'  => $paymentMethod,
                'subtotal'        => $cartWithItems['subtotal'],
                'tax_amount'      => 0.00,
                'shipping_amount' => $cartWithItems['shipping'],
                'discount_amount' => $cartWithItems['discount'],
                'grand_total'     => $cartWithItems['grand_total'],
                'currency'        => 'EGP',
                'notes'           => $request->post('notes'),
                'shipping_address'=> $shippingAddress,
                'billing_address' => $shippingAddress,
                'ip_address'      => $request->ip(),
                'is_guest'        => !$this->session->isLoggedIn() ? 1 : 0,
                'guest_email'     => !$this->session->isLoggedIn() ? $email : null,
                'guest_name'      => !$this->session->isLoggedIn() ? $name : null,
                'guest_phone'     => !$this->session->isLoggedIn() ? $phone : null,
            ]);

            // Save transaction record in payments table
            if ($paymentMethod === 'vodafone_cash' || $paymentMethod === 'instapay') {
                $db->insert('payments', [
                    'order_id'       => $orderId,
                    'user_id'        => $this->session->getUserId(),
                    'transaction_id' => uniqid('TXN_', true),
                    'gateway'        => $paymentMethod,
                    'method'         => 'transfer',
                    'amount'         => $cartWithItems['grand_total'],
                    'currency'       => 'EGP',
                    'status'         => 'pending',
                    'payload'        => json_encode(['receipt_image' => $receiptPath]),
                    'paid_at'        => null,
                    'created_at'     => date('Y-m-d H:i:s'),
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);
            } else if ($paymentMethod === 'visa') {
                $db->insert('payments', [
                    'order_id'       => $orderId,
                    'user_id'        => $this->session->getUserId(),
                    'transaction_id' => uniqid('SIM_TXN_', true),
                    'gateway'        => 'simulation',
                    'method'         => 'card',
                    'amount'         => $cartWithItems['grand_total'],
                    'currency'       => 'EGP',
                    'status'         => 'success',
                    'payload'        => json_encode(['simulated' => true]),
                    'paid_at'        => date('Y-m-d H:i:s'),
                    'created_at'     => date('Y-m-d H:i:s'),
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);
            }

            // 2. Insert Order Items & Deduct Stocks
            foreach ($cartWithItems['items'] as $item) {
                $db->insert('order_items', [
                    'order_id'     => $orderId,
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['name'],
                    'sku'          => $item['sku'],
                    'thumbnail'    => $item['thumbnail'],
                    'quantity'     => $item['quantity'],
                    'unit_price'   => $item['current_price'],
                    'tax_rate'     => 0.00,
                    'discount'     => 0.00,
                    'total'        => $item['subtotal'],
                ]);

                // Update inventory deduction
                if ($item['manage_stock']) {
                    $db->query(
                        "UPDATE `inventory`
                         SET `quantity` = `quantity` - ?
                         WHERE `product_id` = ?",
                        [$item['quantity'], $item['product_id']]
                    );

                    // Log inventory transaction
                    $db->insert('inventory_transactions', [
                        'product_id' => $item['product_id'],
                        'user_id'    => $this->session->getUserId(),
                        'type'       => 'sale',
                        'quantity'   => -$item['quantity'],
                        'before_qty' => (int) $item['stock_quantity'],
                        'after_qty'  => (int) ($item['stock_quantity'] - $item['quantity']),
                        'reference'  => $orderNumber,
                    ]);
                }
            }

            // 3. Increment Coupon usage count
            if ($cartWithItems['coupon_id']) {
                $db->query(
                    "UPDATE `coupons` SET `used_count` = `used_count` + 1 WHERE `id` = ?",
                    [$cartWithItems['coupon_id']]
                );
            }

            // 4. Log status change history
            $this->orderModel->addStatusHistory((int) $orderId, 'pending', $this->session->getUserId(), 'Order created.');

            // 5. Create user notification if authenticated
            if ($this->session->isLoggedIn()) {
                (new \App\Models\NotificationModel())->notify(
                    (int) $this->session->getUserId(),
                    'order_placed',
                    "Order Placed successfully!",
                    "Your order #{$orderNumber} of EGP " . number_format((float)$cartWithItems['grand_total'], 2) . " has been placed and is pending confirmation."
                );
            }

            return $orderId;
        });

        // Clear cart
        $this->cartModel->clearCart((int) $cart['id']);

        // Send order confirmation email
        $orderWithItems = $this->orderModel->findWithItems((int)$orderId);
        if ($orderWithItems) {
            try {
                $mailService = new \App\Services\MailService();
                $mailService->sendOrderConfirmationEmail($orderWithItems, $orderWithItems['items']);
            } catch (\Throwable $e) {
                error_log('[CheckoutController] Failed to send order confirmation email: ' . $e->getMessage());
            }
        }

        $this->success('Order placed successfully!', ['redirect' => "/checkout/success/{$orderNumber}"]);
    }

    public function orderSuccess(Request $request, Response $response, array $params): void
    {
        $orderNumber = $params['order'] ?? '';
        $order = $this->orderModel->findByNumber($orderNumber);

        if (!$order) {
            abort(404, 'Order not found.');
        }

        $this->view('frontend.checkout.success', [
            'title' => 'Order Success — Nova Wood',
            'order' => $order,
        ]);
    }
}
