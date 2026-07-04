<?php
declare(strict_types=1);
namespace App\Controllers;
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

    public function track(Request $request, Response $response, array $params): void
    {
        $number = $params['number'] ?? '';
        $order  = $this->orderModel->findByNumber($number);
        if (!$order) {
            abort(404, 'Order not found.');
        }
        $this->view('frontend.orders.track', [
            'title' => "Track Order #{$number} — Nova Wood",
            'order' => $order,
        ]);
    }
}
