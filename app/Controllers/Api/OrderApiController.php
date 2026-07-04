<?php
declare(strict_types=1);
namespace App\Controllers\Api;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\OrderModel;

class OrderApiController extends Controller
{
    private OrderModel $orderModel;
    public function __construct() { parent::__construct(); $this->requireAuth(); $this->orderModel = new OrderModel(); }
    public function index(Request $req, Response $res): void
    {
        $page = (int)$req->get('page', 1);
        $result = $this->orderModel->getUserOrders($this->session->getUserId(), $page, 20);
        $this->json(['data' => $result['data'], 'meta' => ['total' => $result['total'], 'page' => $page]]);
    }
    public function show(Request $req, Response $res, array $params): void
    {
        $order = $this->orderModel->findWithItems((int)$params['id']);
        if (!$order || (int)$order['user_id'] !== (int)$this->session->getUserId()) { $res->status(404)->json(['error' => 'Not found']); return; }
        $this->json(['data' => $order]);
    }
}
