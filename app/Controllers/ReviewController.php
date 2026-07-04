<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Validation\Validator;

class ReviewController extends Controller
{
    public function store(Request $request, Response $response): void
    {
        $this->verifyCsrf();
        $userId = $this->session->getUserId();
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer',
            'rating'     => 'required|integer|min_value:1|max_value:5',
            'comment'    => 'required|min:10|max:1000',
        ]);
        if ($validator->fails()) {
            $this->error('Validation failed.', 422, $validator->errors());
            return;
        }
        $productId = (int) $request->post('product_id');
        $db = \App\Core\Database::getInstance();
        $existing = $db->fetchOne(
            "SELECT id FROM `reviews` WHERE user_id=? AND product_id=? LIMIT 1",
            [$userId, $productId]
        );
        if ($existing) {
            $this->error('You have already reviewed this product.', 422);
            return;
        }
        $db->insert('reviews', [
            'product_id'  => $productId,
            'user_id'     => $userId,
            'rating'      => (int) $request->post('rating'),
            'comment'     => $request->raw('comment'),
            'is_approved' => 0,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
        $this->success('Review submitted! It will appear after approval.');
    }
}
