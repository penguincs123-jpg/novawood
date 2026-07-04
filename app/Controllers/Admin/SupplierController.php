<?php
/**
 * Nova Wood - Admin Supplier Controller
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Validation\Validator;

class SupplierController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
    }

    public function index(Request $request, Response $response): void
    {
        $db = \App\Core\Database::getInstance();
        $page = (int) $request->get('page', 1);
        if ($page < 1) $page = 1;
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $total = (int) $db->fetchColumn("SELECT COUNT(*) FROM `suppliers`");
        $suppliers = $db->fetchAll(
            "SELECT s.*, COUNT(p.id) AS product_count 
             FROM `suppliers` s
             LEFT JOIN `products` p ON p.supplier_id = s.id AND p.deleted_at IS NULL
             GROUP BY s.id
             ORDER BY s.name ASC
             LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );

        $this->view('admin.suppliers.index', [
            'title'      => 'Manage Suppliers — Nova Wood Panel',
            'suppliers'  => $suppliers,
            'pagination' => $this->paginate($total, $perPage, $page),
        ]);
    }

    public function create(Request $request, Response $response): void
    {
        $this->view('admin.suppliers.create', [
            'title' => 'Add Supplier — Nova Wood Panel',
        ]);
    }

    public function store(Request $request, Response $response): void
    {
        $this->verifyCsrf();

        $validator = Validator::make($request->all(), [
            'name'    => 'required|max:160',
            'company' => 'max:160',
            'email'   => 'email|max:180',
            'phone'   => 'max:20',
        ]);

        if ($validator->fails()) {
            $this->session->flash('errors', $validator->errors());
            $this->session->flash('old', $request->all());
            $this->redirect('/admin/suppliers/create');
            return;
        }

        $db = \App\Core\Database::getInstance();
        $db->insert('suppliers', [
            'name'       => $request->post('name'),
            'company'    => $request->post('company'),
            'email'      => $request->post('email'),
            'phone'      => $request->post('phone'),
            'address'    => $request->post('address'),
            'country'    => $request->post('country', 'Egypt'),
            'is_active'  => $request->post('is_active') !== null ? 1 : 0,
            'notes'      => $request->post('notes'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        \App\Services\ActivityLogger::log('supplier_create', 'suppliers', null, 'Created supplier: ' . $request->post('name'));
        $this->redirectWithSuccess('/admin/suppliers', 'Supplier added successfully.');
    }

    public function edit(Request $request, Response $response, array $params): void
    {
        $id = (int) ($params['id'] ?? 0);
        $db = \App\Core\Database::getInstance();
        $supplier = $db->fetchOne("SELECT * FROM `suppliers` WHERE `id` = ? LIMIT 1", [$id]);

        if (!$supplier) {
            abort(404, 'Supplier not found.');
        }

        $this->view('admin.suppliers.edit', [
            'title'    => 'Edit Supplier — Nova Wood Panel',
            'supplier' => $supplier,
        ]);
    }

    public function update(Request $request, Response $response, array $params): void
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $validator = Validator::make($request->all(), [
            'name'    => 'required|max:160',
            'company' => 'max:160',
            'email'   => 'email|max:180',
            'phone'   => 'max:20',
        ]);

        if ($validator->fails()) {
            $this->session->flash('errors', $validator->errors());
            $this->redirect("/admin/suppliers/{$id}/edit");
            return;
        }

        $db = \App\Core\Database::getInstance();
        $db->update('suppliers', [
            'name'       => $request->post('name'),
            'company'    => $request->post('company'),
            'email'      => $request->post('email'),
            'phone'      => $request->post('phone'),
            'address'    => $request->post('address'),
            'country'    => $request->post('country', 'Egypt'),
            'is_active'  => $request->post('is_active') !== null ? 1 : 0,
            'notes'      => $request->post('notes'),
            'updated_at' => date('Y-m-d H:i:s'),
        ], ['id' => $id]);

        \App\Services\ActivityLogger::log('supplier_update', 'suppliers', $id, 'Updated supplier ID: ' . $id);
        $this->redirectWithSuccess('/admin/suppliers', 'Supplier updated successfully.');
    }

    public function delete(Request $request, Response $response, array $params): void
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        $db = \App\Core\Database::getInstance();
        // Remove supplier relationship from products first (set to null)
        $db->query("UPDATE `products` SET `supplier_id` = NULL WHERE `supplier_id` = ?", [$id]);
        $db->delete('suppliers', ['id' => $id]);

        \App\Services\ActivityLogger::log('supplier_delete', 'suppliers', $id, 'Deleted supplier ID: ' . $id);
        $this->redirectWithSuccess('/admin/suppliers', 'Supplier deleted successfully.');
    }
}
