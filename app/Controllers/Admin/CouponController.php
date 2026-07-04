<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;

class CouponController extends Controller
{
    public function index(Request $req, Response $res): void
    {
        $db = \App\Core\Database::getInstance();
        $coupons = $db->fetchAll("SELECT * FROM `coupons` ORDER BY created_at DESC");
        $this->view('admin.coupons.index', ['title' => 'Coupons', 'coupons' => $coupons]);
    }
    public function create(Request $req, Response $res): void
    {
        $this->view('admin.coupons.form', ['title' => 'Create Coupon', 'coupon' => null]);
    }
    public function store(Request $req, Response $res): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->insert('coupons', [
            'code'        => strtoupper((string)$req->post('code')),
            'type'        => $req->post('type', 'percentage'),
            'value'       => (float)$req->post('value'),
            'usage_limit' => $req->post('usage_limit') ?: null,
            'is_active'   => 1,
            'starts_at'   => $req->post('starts_at') ?: null,
            'expires_at'  => $req->post('expires_at') ?: null,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
        $this->redirectWithSuccess('/admin/coupons', 'Coupon created.');
    }
    public function edit(Request $req, Response $res, array $params): void
    {
        $db = \App\Core\Database::getInstance();
        $coupon = $db->fetchOne("SELECT * FROM `coupons` WHERE id=?", [$params['id']]);
        if (!$coupon) abort(404);
        $this->view('admin.coupons.form', ['title' => 'Edit Coupon', 'coupon' => $coupon]);
    }
    public function update(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->update('coupons', [
            'code'        => strtoupper((string)$req->post('code')),
            'type'        => $req->post('type'),
            'value'       => (float)$req->post('value'),
            'usage_limit' => $req->post('usage_limit') ?: null,
            'is_active'   => (int)(bool)$req->post('is_active'),
            'expires_at'  => $req->post('expires_at') ?: null,
            'updated_at'  => date('Y-m-d H:i:s'),
        ], ['id' => $params['id']]);
        $this->redirectWithSuccess('/admin/coupons', 'Coupon updated.');
    }
    public function delete(Request $req, Response $res, array $params): void
    {
        $this->verifyCsrf();
        $db = \App\Core\Database::getInstance();
        $db->delete('coupons', ['id' => $params['id']]);
        $this->redirectWithSuccess('/admin/coupons', 'Coupon deleted.');
    }
}
